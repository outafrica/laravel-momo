package momo

import (
	"bytes"
	"encoding/json"
	"fmt"
	"os"
	"path/filepath"
	"reflect"
	"regexp"
	"slices"
	"strings"
	"testing"
	"time"

	countryutils "github.com/outafrica/laravel-country-utils/go"
)

// The checks of docs/data-file.md, on every file in data/. PHP and Rust make the same checks.

// node is a JSON value that keeps its object keys in order.
type node struct {
	keys  []string
	obj   map[string]*node
	arr   []*node
	value any
}

func parse(decoder *json.Decoder) (*node, error) {
	token, err := decoder.Token()
	if err != nil {
		return nil, err
	}
	switch token {
	case json.Delim('{'):
		n := &node{obj: map[string]*node{}}
		for decoder.More() {
			key, err := decoder.Token()
			if err != nil {
				return nil, err
			}
			child, err := parse(decoder)
			if err != nil {
				return nil, err
			}
			n.keys = append(n.keys, key.(string))
			n.obj[key.(string)] = child
		}
		_, err = decoder.Token()
		return n, err
	case json.Delim('['):
		n := &node{arr: []*node{}}
		for decoder.More() {
			child, err := parse(decoder)
			if err != nil {
				return nil, err
			}
			n.arr = append(n.arr, child)
		}
		_, err = decoder.Token()
		return n, err
	}
	return &node{value: token}, nil
}

func readNode(t *testing.T, path string) *node {
	t.Helper()
	data, err := os.ReadFile(path)
	if err != nil {
		t.Fatal(err)
	}
	n, err := parse(json.NewDecoder(bytes.NewReader(data)))
	if err != nil {
		t.Fatal(err)
	}
	return n
}

// get gives a child, or nil.
func (n *node) get(key string) *node {
	if n == nil || n.obj == nil {
		return nil
	}
	return n.obj[key]
}

func (n *node) has(key string) bool { return n.get(key) != nil }

// str gives a string value, and whether it is one.
func (n *node) str() (string, bool) {
	if n == nil {
		return "", false
	}
	s, ok := n.value.(string)
	return s, ok
}

func (n *node) text() string {
	if s, ok := n.str(); ok {
		return s
	}
	if n == nil || n.value == nil {
		return ""
	}
	return fmt.Sprint(n.value)
}

func (n *node) items() []*node {
	if n == nil {
		return nil
	}
	return n.arr
}

func (n *node) nonEmpty() bool {
	s, ok := n.str()
	return ok && s != ""
}

var (
	serviceKeys = []string{"service", "name", "provider", "telcos", "currencies", "journeys"}
	journeyKeys = []string{"label", "fields", "lookups", "source"}
	fieldKeys   = []string{"name", "kind", "required", "label", "min_length", "max_length", "characters"}
	phoneOnly   = []string{"top_up", "pay_business_phone"}
	fieldName   = regexp.MustCompile(`^[a-z][a-z0-9_]*$`)
)

type checker struct {
	codes    map[string][]string
	services map[string]bool
}

func (c *checker) problems(data *node, file string) []string {
	var problems []string
	country, _ := data.get("country").str()
	if !slices.Equal(data.keys, []string{"country", "services"}) {
		problems = append(problems, "keys "+strings.Join(data.keys, ", ")+", want country, services")
	}
	if found, ok := countryutils.Find(country); !ok || found.ISO2 != country {
		problems = append(problems, "unknown country "+country)
	}
	if file != strings.ToLower(country)+".json" {
		problems = append(problems, "the file for "+country+" is "+file)
	}
	code := regexp.MustCompile(`^` + regexp.QuoteMeta(strings.ToLower(country)) + `\.[a-z0-9_]+$`)
	for _, service := range data.get("services").items() {
		name := service.get("service").text()
		if !slices.Equal(service.keys, serviceKeys) {
			problems = append(problems, name+": keys "+strings.Join(service.keys, ", "))
		}
		if !code.MatchString(name) {
			problems = append(problems, name+": a service code is the country, a dot and a name")
		}
		if c.services[name] {
			problems = append(problems, name+": repeated")
		}
		c.services[name] = true
		for _, key := range []string{"name", "provider"} {
			if !service.get(key).nonEmpty() {
				problems = append(problems, name+": no "+key)
			}
		}
		for _, telco := range service.get("telcos").items() {
			if !telco.nonEmpty() {
				problems = append(problems, name+": a telco isn't a name")
			}
		}
		if len(service.get("currencies").items()) == 0 {
			problems = append(problems, name+": no currency")
		}
		for _, currency := range service.get("currencies").items() {
			s, ok := currency.str()
			if _, known := countryutils.DecimalsOf(s); !ok || !known || s != strings.ToUpper(s) {
				problems = append(problems, name+": unknown currency "+currency.text())
			}
		}
		journeys := service.get("journeys")
		if journeys == nil || len(journeys.keys) == 0 {
			problems = append(problems, name+": no journey")
		}
		if journeys != nil {
			for _, journey := range journeys.keys {
				problems = append(problems, c.journeyProblems(name+" "+journey, journey, journeys.obj[journey])...)
			}
		}
	}
	return problems
}

func (c *checker) journeyProblems(at, name string, journey *node) []string {
	var problems []string
	if !slices.Contains(c.codes["journeys"], name) {
		problems = append(problems, at+": unknown journey")
	}
	if !slices.Equal(journey.keys, journeyKeys) {
		problems = append(problems, at+": keys "+strings.Join(journey.keys, ", "))
	}
	if !journey.get("label").nonEmpty() {
		problems = append(problems, at+": no label")
	}
	for _, lookup := range journey.get("lookups").items() {
		if !slices.Contains(c.codes["lookups"], lookup.text()) {
			problems = append(problems, at+": unknown lookup "+lookup.text())
		}
	}
	fields := journey.get("fields").items()
	if len(fields) == 0 {
		problems = append(problems, at+": no field")
	}
	if slices.Contains(phoneOnly, name) && (len(fields) != 1 || fields[0].get("kind").text() != "phone") {
		problems = append(problems, at+": "+name+" has one phone field")
	}
	if name == "buy_goods" && journey.get("label").text() != "Buy Goods" {
		problems = append(problems, at+": buy_goods is labelled Buy Goods")
	}
	seen := map[string]bool{}
	for _, field := range fields {
		fieldName := field.get("name").text()
		if seen[fieldName] {
			problems = append(problems, at+": field "+fieldName+" twice")
		}
		seen[fieldName] = true
		problems = append(problems, c.fieldProblems(at+" "+fieldName, field)...)
	}
	source := journey.get("source")
	var sourceKeys []string
	if source != nil {
		sourceKeys = source.keys
	}
	if !slices.Equal(sourceKeys, []string{"name", "url", "date"}) {
		problems = append(problems, at+": source keys "+strings.Join(sourceKeys, ", ")+", want name, url, date")
	}
	if !source.get("name").nonEmpty() {
		problems = append(problems, at+": source has no name")
	}
	if url, ok := source.get("url").str(); !ok || !strings.HasPrefix(url, "https://") {
		problems = append(problems, at+": source url must be https")
	}
	date, _ := source.get("date").str()
	day, err := time.Parse(time.DateOnly, date)
	if err != nil || day.Format(time.DateOnly) != date || date > time.Now().Format(time.DateOnly) {
		problems = append(problems, at+`: source date "`+date+`" is not a real day in the past`)
	}
	return problems
}

func (c *checker) fieldProblems(at string, field *node) []string {
	var problems []string
	keys := field.keys
	if len(keys) < 4 || !slices.Equal(keys[:4], fieldKeys[:4]) || slices.ContainsFunc(keys, func(k string) bool { return !slices.Contains(fieldKeys, k) }) {
		problems = append(problems, at+": keys "+strings.Join(keys, ", "))
	}
	if name, ok := field.get("name").str(); !ok || !fieldName.MatchString(name) {
		problems = append(problems, at+": a field name is small letters, digits and _")
	}
	kind, _ := field.get("kind").str()
	if !slices.Contains(c.codes["kinds"], kind) {
		problems = append(problems, at+": unknown kind")
	}
	if _, ok := field.get("required").value.(bool); field.get("required") == nil || !ok {
		problems = append(problems, at+": required is true or false")
	}
	if !field.get("label").nonEmpty() {
		problems = append(problems, at+": no label")
	}
	if (kind == "phone" || kind == "phone_check_digit" || kind == "phone_or_email") && (field.has("min_length") || field.has("max_length") || field.has("characters")) {
		problems = append(problems, at+": a phone field's rules are the country's")
	}
	lengths := map[string]float64{}
	for _, key := range []string{"min_length", "max_length"} {
		if !field.has(key) {
			continue
		}
		number, ok := field.get(key).value.(float64)
		if !ok || number < 1 || number != float64(int(number)) {
			problems = append(problems, at+": "+key+" is a whole number from 1")
		} else {
			lengths[key] = number
		}
	}
	if min, ok := lengths["min_length"]; ok {
		if max, ok := lengths["max_length"]; ok && min > max {
			problems = append(problems, at+": min_length is over max_length")
		}
	}
	if field.has("characters") && !slices.Contains(c.codes["characters"], field.get("characters").text()) {
		problems = append(problems, at+": unknown characters")
	}
	return problems
}

func newChecker(t *testing.T) *checker {
	t.Helper()
	c := &checker{services: map[string]bool{}}
	readCases(t, "codes.json", &c.codes)
	return c
}

func TestEveryDataFileIsWellFormedAndSourced(t *testing.T) {
	c := newChecker(t)
	files, _ := filepath.Glob("data/*.json")
	if len(files) == 0 {
		t.Fatal("no data files")
	}
	for _, path := range files {
		if problems := c.problems(readNode(t, path), filepath.Base(path)); len(problems) > 0 {
			t.Errorf("%s: %v", path, problems)
		}
	}
}

func TestABrokenFileGivesTheSharedProblems(t *testing.T) {
	c := newChecker(t)
	var want []string
	readCases(t, "bad-data/problems.json", &want)
	if got := c.problems(readNode(t, "../e2e/bad-data/ke.json"), "ke.json"); !reflect.DeepEqual(got, want) {
		t.Errorf("got %q\nwant %q", got, want)
	}
}
