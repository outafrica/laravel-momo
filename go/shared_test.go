package momo

import (
	"bytes"
	"encoding/json"
	"os"
	"reflect"
	"sort"
	"testing"
)

// The cases in e2e/ that PHP and Rust must pass too.

func readCases(t *testing.T, name string, into any) {
	t.Helper()
	data, err := os.ReadFile("../e2e/" + name)
	if err != nil {
		t.Skip("only the repository has e2e/" + name)
	}
	if err := json.Unmarshal(data, into); err != nil {
		t.Fatal(err)
	}
}

func asStrings[T ~string](values []T) []string {
	out := make([]string, len(values))
	for i, v := range values {
		out[i] = string(v)
	}
	return out
}

func TestItKnowsExactlyTheSharedCodes(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	for name, got := range map[string][]string{
		"journeys":   asStrings(Journeys),
		"scopes":     asStrings(Scopes),
		"kinds":      asStrings(Kinds),
		"characters": asStrings(AllCharacters),
		"lookups":    asStrings(Lookups),
		"reasons":    asStrings(Reasons),
		"warnings":   asStrings(Warnings),
		"trunk_prefixes": func() []string {
			var out []string
			for country, prefix := range trunkPrefixes {
				out = append(out, country+" "+prefix)
			}
			sort.Strings(out)
			return out
		}(),
	} {
		if !reflect.DeepEqual(got, want[name]) {
			t.Errorf("%s: %v, want %v", name, got, want[name])
		}
	}
}

// keys gives an object's keys in the order the JSON has them.
func keys(t *testing.T, data []byte) []string {
	t.Helper()
	decoder := json.NewDecoder(bytes.NewReader(data))
	if _, err := decoder.Token(); err != nil {
		t.Fatal(err)
	}
	var out []string
	for decoder.More() {
		key, err := decoder.Token()
		if err != nil {
			t.Fatal(err)
		}
		out = append(out, key.(string))
		var skip json.RawMessage
		if err := decoder.Decode(&skip); err != nil {
			t.Fatal(err)
		}
	}
	return out
}

var source = Source{Name: "A page", URL: "https://example.com", Date: "2026-12-18"}

func TestAnOptionHasExactlyTheSharedFields(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	five, seven := 5, 7
	option := PaymentOption{
		Service: "ke.mpesa", ServiceName: "M-PESA", Provider: "Safaricom", Country: "KE", Currency: "KES",
		Scope: ScopeDomestic, Journey: JourneyPayBill, Label: "Lipa na M-PESA Pay Bill",
		Fields: []Field{{Name: "business", Kind: KindBusinessNumber, Required: true, Label: "Business number",
			MinLength: &five, MaxLength: &seven, Characters: CharactersDigits}},
		Lookups: []Lookup{LookupNameCheck}, Source: source,
	}
	data, err := json.Marshal(option)
	if err != nil {
		t.Fatal(err)
	}
	if got := keys(t, data); !reflect.DeepEqual(got, want["option"]) {
		t.Errorf("option %v, want %v", got, want["option"])
	}
	var decoded struct {
		Fields  []json.RawMessage `json:"fields"`
		Source  json.RawMessage   `json:"source"`
		Lookups []string          `json:"lookups"`
	}
	if err := json.Unmarshal(data, &decoded); err != nil {
		t.Fatal(err)
	}
	if got := keys(t, decoded.Fields[0]); !reflect.DeepEqual(got, want["field"]) {
		t.Errorf("field %v, want %v", got, want["field"])
	}
	if got := keys(t, decoded.Source); !reflect.DeepEqual(got, want["source"]) {
		t.Errorf("source %v, want %v", got, want["source"])
	}
	if !reflect.DeepEqual(decoded.Lookups, []string{"name_check"}) {
		t.Errorf("got %s", data)
	}
	// No fields or lookups are empty lists, as in PHP and Rust, not null.
	data, _ = json.Marshal(PaymentOption{})
	var empty struct{ Fields, Lookups []any }
	_ = json.Unmarshal(data, &empty)
	if empty.Fields == nil || empty.Lookups == nil {
		t.Errorf("a list is null in %s", data)
	}
}

func TestAnAnswerHasExactlyTheSharedFields(t *testing.T) {
	var want map[string][]string
	readCases(t, "codes.json", &want)
	answer := Answer{
		Service: "ke.mpesa", Journey: JourneySendMoney, Field: "phone", Valid: true, Complete: true,
		CanComplete: true, Formatted: "+254712345678", Source: source, Warnings: []Warning{WarningOtherTelco},
	}
	data, err := json.Marshal(answer)
	if err != nil {
		t.Fatal(err)
	}
	if got := keys(t, data); !reflect.DeepEqual(got, want["answer"]) {
		t.Errorf("answer %v, want %v", got, want["answer"])
	}
	var decoded struct {
		Reason   *string  `json:"reason"`
		Warnings []string `json:"warnings"`
	}
	if err := json.Unmarshal(data, &decoded); err != nil {
		t.Fatal(err)
	}
	if decoded.Reason != nil || !reflect.DeepEqual(decoded.Warnings, []string{"other_telco"}) {
		t.Errorf("got %s", data)
	}
	data, _ = json.Marshal(Answer{})
	var empty struct{ Warnings []string }
	_ = json.Unmarshal(data, &empty)
	if empty.Warnings == nil {
		t.Errorf("warnings is null in %s", data)
	}
}
