package momo

import (
	"encoding/json"
	"fmt"
	"reflect"
	"testing"
)

// The cases in e2e/, which PHP and Rust answer too.

// asJSON gives a value as plain JSON values, to compare with a case.
func asJSON(t *testing.T, value any) any {
	t.Helper()
	data, err := json.Marshal(value)
	if err != nil {
		t.Fatal(err)
	}
	var plain any
	if err := json.Unmarshal(data, &plain); err != nil {
		t.Fatal(err)
	}
	return plain
}

func TestOptionsAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "options.json", &cases)
	for i, c := range cases {
		t.Run(fmt.Sprint(i), func(t *testing.T) {
			options, err := Options(c["country"].(string), c["currency"].(string), Journey(c["journey"].(string)))
			if c["error"] == true {
				if err == nil {
					t.Fatalf("%v: want an error", c)
				}
				return
			}
			if err != nil {
				t.Fatal(err)
			}
			if want, ok := c["options"]; ok {
				if got := asJSON(t, options); !reflect.DeepEqual(got, want) {
					t.Errorf("%v:\ngot  %v\nwant %v", c, got, want)
				}
				return
			}
			got := []any{}
			for _, option := range options {
				got = append(got, option.Service)
			}
			if !reflect.DeepEqual(got, c["services"]) {
				t.Errorf("%v: got %v", c, got)
			}
		})
	}
}

func TestCountriesAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "countries.json", &cases)
	for _, c := range cases {
		countries, err := Countries(Journey(c["journey"].(string)))
		if c["error"] == true {
			if err == nil {
				t.Errorf("%v: want an error", c)
			}
			continue
		}
		if err != nil || !reflect.DeepEqual(asJSON(t, countries), c["countries"]) {
			t.Errorf("%v: got %v, %v", c, countries, err)
		}
	}
}

func TestStaleAnswersTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "stale.json", &cases)
	for _, c := range cases {
		stale, err := Stale(c["today"].(string))
		if c["error"] == true {
			if err == nil {
				t.Errorf("%v: want an error", c)
			}
			continue
		}
		if err != nil || !reflect.DeepEqual(asJSON(t, stale), c["stale"]) {
			t.Errorf("%v: got %v, %v", c, stale, err)
		}
	}
}

func TestChecksAnswerTheSharedCases(t *testing.T) {
	var cases []map[string]any
	readCases(t, "checks.json", &cases)
	for i, c := range cases {
		t.Run(fmt.Sprint(i), func(t *testing.T) {
			answer, err := Check(c["service"].(string), Journey(c["journey"].(string)), c["field"].(string), c["value"].(string))
			if c["error"] == true {
				if err == nil {
					t.Fatalf("%v: want an error", c)
				}
				return
			}
			if err != nil {
				t.Fatal(err)
			}
			got := asJSON(t, answer).(map[string]any)
			want := map[string]any{"reason": nil, "warnings": []any{}}
			for key, value := range c {
				if key != "value" && key != "why" {
					want[key] = value
				}
			}
			for key, value := range want {
				if !reflect.DeepEqual(got[key], value) {
					t.Errorf("%q: %s is %v, want %v", c["value"], key, got[key], value)
				}
			}
		})
	}
}
