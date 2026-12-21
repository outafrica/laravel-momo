package momo

import (
	"encoding/json"
	"os"
	"regexp"
	"strings"
	"testing"
	"unicode"
	"unicode/utf8"
)

// Fuzz tests, as tests/RandomInputTest.php does in PHP: whatever comes in, nothing panics, answers
// keep the promises of docs/answers.md, and a code is either answered or refused as a programming
// mistake. Each corpus starts from the cases in e2e/. A plain go test runs only those; to fuzz one:
//
//	go test -run '^$' -fuzz '^FuzzCheck$' -fuzztime 60s .

type fieldOf struct{ service, journey, field string }

// fieldsOf gives every field of the shared cases, to fuzz what is typed into each.
func fieldsOf(f *testing.F) ([]fieldOf, []string) {
	f.Helper()
	data, err := os.ReadFile("../e2e/checks.json")
	if err != nil {
		f.Skip("only the repository has e2e/checks.json")
	}
	var cases []struct {
		Service, Journey, Field, Value string
		Error                          bool
	}
	if err := json.Unmarshal(data, &cases); err != nil {
		f.Fatal(err)
	}
	var fields []fieldOf
	var values []string
	seen := map[fieldOf]bool{}
	for _, c := range cases {
		if c.Error {
			continue
		}
		key := fieldOf{c.Service, c.Journey, c.Field}
		if !seen[key] {
			seen[key] = true
			fields = append(fields, key)
		}
		values = append(values, c.Value)
	}
	return fields, values
}

var validE164 = regexp.MustCompile(`^\+[1-9][0-9]{6,19}$`)

func FuzzCheck(f *testing.F) {
	fields, values := fieldsOf(f)
	for i, value := range values {
		f.Add(uint8(i), value)
	}
	f.Fuzz(func(t *testing.T, which uint8, value string) {
		at := fields[int(which)%len(fields)]
		answer, err := Check(at.service, Journey(at.journey), at.field, value)
		if err != nil {
			t.Fatalf("%v %q: %v", at, value, err)
		}
		kind := KindPhone
		for _, option := range mustOptions(t, at) {
			for _, field := range option.Fields {
				if field.Name == at.field {
					kind = field.Kind
				}
			}
		}
		fail := func(promise string) { t.Fatalf("%v %q: %s: %+v", at, value, promise, answer) }
		if !utf8.ValidString(answer.Formatted) {
			fail("formatted is UTF-8")
		}
		if kind == KindName || kind == KindReason {
			// Words keep single spaces between them, and none at either end.
			if answer.Formatted != strings.Join(strings.FieldsFunc(answer.Formatted, unicode.IsSpace), " ") {
				fail("words have single spaces between them")
			}
		} else if strings.IndexFunc(answer.Formatted, unicode.IsSpace) >= 0 {
			fail("formatted has no spaces")
		}
		if answer.Valid && (!answer.Complete || !answer.CanComplete || answer.Reason != nil) {
			fail("valid is complete, with no reason")
		}
		if !answer.Valid && answer.Reason == nil && (!answer.CanComplete || answer.Complete) {
			fail("no reason only while it can still complete")
		}
		if !answer.CanComplete && answer.Reason == nil {
			fail("what can't complete says why")
		}
		if answer.Reason != nil && *answer.Reason == ReasonEmpty && answer.Formatted != "" {
			fail("empty formats as nothing")
		}
		isPhone := kind == KindPhone || kind == KindPhoneCheckDigit || (kind == KindPhoneOrEmail && !strings.Contains(answer.Formatted, "@"))
		if len(answer.Warnings) > 1 || (len(answer.Warnings) == 1 && (!answer.Valid || !isPhone)) {
			fail("one warning at most, only on valid phone numbers")
		}
		if answer.Valid && isPhone && !validE164.MatchString(answer.Formatted) {
			fail("a valid number is in E.164")
		}
	})
}

// mustOptions gives the options of a field's journey in its country's own currency.
func mustOptions(t *testing.T, at fieldOf) []PaymentOption {
	t.Helper()
	// The service's code starts with its country; its data file names the currency.
	country, _, _ := strings.Cut(at.service, ".")
	data, err := os.ReadFile("../data/" + country + ".json")
	if err != nil {
		t.Fatal(err)
	}
	var file struct {
		Services []struct{ Currencies []string }
	}
	if err := json.Unmarshal(data, &file); err != nil {
		t.Fatal(err)
	}
	options, err := Options(strings.ToUpper(country), file.Services[0].Currencies[0], Journey(at.journey))
	if err != nil {
		t.Fatal(err)
	}
	var mine []PaymentOption
	for _, option := range options {
		if option.Service == at.service {
			mine = append(mine, option)
		}
	}
	return mine
}

func FuzzCodes(f *testing.F) {
	codes := []string{"KE", "KEN", "ke", " KE ", "TZ", "XX", "KES", "USD", "send_money", "pay_bill", "ke.mpesa", "phone", "business", "2027-12-19", "2028-02-29", ""}
	for i := range codes {
		f.Add(codes[i], codes[(i+1)%len(codes)], codes[(i+2)%len(codes)], codes[(i+3)%len(codes)])
	}
	f.Fuzz(func(t *testing.T, a, b, c, d string) {
		// Each either answers or returns an error; none may panic.
		_, _ = Options(a, b, Journey(c))
		_, _ = Countries(Journey(a))
		_, _ = Check(a, Journey(b), c, d)
		_, _ = Stale(a)
	})
}
