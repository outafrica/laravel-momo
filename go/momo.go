package momo

import (
	"bytes"
	"embed"
	"encoding/json"
	"fmt"
	"regexp"
	"slices"
	"sort"
	"strings"
	"sync"
	"time"
	"unicode"
	"unicode/utf8"

	countryutils "github.com/outafrica/laravel-country-utils/go"
)

// The country files, copies of the repository's data/. CI fails if the copies drift.
//
//go:embed data/*.json
var dataFiles embed.FS

// phoneSeparators is what a phone number may be written with, besides spaces.
const phoneSeparators = "-.()/"

// maxPhoneDigits is the longest national number in Google's phone data.
const maxPhoneDigits = 17

// What an email address may hold before and after its @.
var (
	emailLocal  = regexp.MustCompile("^[A-Za-z0-9.!#$%&'*+/=?^_`{|}~-]*$")
	emailDomain = regexp.MustCompile("^[A-Za-z0-9.-]*$")
)

type dataField struct {
	Name       string     `json:"name"`
	Kind       Kind       `json:"kind"`
	Required   bool       `json:"required"`
	Label      string     `json:"label"`
	MinLength  *int       `json:"min_length"`
	MaxLength  *int       `json:"max_length"`
	Characters Characters `json:"characters"`
}

type dataJourney struct {
	name    Journey
	Label   string      `json:"label"`
	Fields  []dataField `json:"fields"`
	Lookups []Lookup    `json:"lookups"`
	Source  Source      `json:"source"`
}

// dataJourneys keeps the journeys in the order of the file.
type dataJourneys []dataJourney

func (j *dataJourneys) UnmarshalJSON(data []byte) error {
	decoder := json.NewDecoder(bytes.NewReader(data))
	if _, err := decoder.Token(); err != nil {
		return err
	}
	for decoder.More() {
		key, err := decoder.Token()
		if err != nil {
			return err
		}
		var journey dataJourney
		if err := decoder.Decode(&journey); err != nil {
			return err
		}
		journey.name = Journey(key.(string))
		*j = append(*j, journey)
	}
	return nil
}

func (j dataJourneys) find(name Journey) (dataJourney, bool) {
	for _, journey := range j {
		if journey.name == name {
			return journey, true
		}
	}
	return dataJourney{}, false
}

type dataService struct {
	Service    string       `json:"service"`
	Name       string       `json:"name"`
	Provider   string       `json:"provider"`
	Telcos     []string     `json:"telcos"`
	Currencies []string     `json:"currencies"`
	Journeys   dataJourneys `json:"journeys"`
}

type dataFile struct {
	Country  string        `json:"country"`
	Services []dataService `json:"services"`
}

// files gives every country's file, in alphabetical order of country.
var files = sync.OnceValue(func() []dataFile {
	entries, err := dataFiles.ReadDir("data")
	if err != nil {
		panic(err)
	}
	var out []dataFile
	for _, entry := range entries {
		data, err := dataFiles.ReadFile("data/" + entry.Name())
		if err != nil {
			panic(err)
		}
		var file dataFile
		if err := json.Unmarshal(data, &file); err != nil {
			panic(fmt.Sprintf("momo: data/%s can't be read: %v", entry.Name(), err))
		}
		out = append(out, file)
	}
	sort.Slice(out, func(a, b int) bool { return out[a].Country < out[b].Country })
	return out
})

func knownJourney(journey Journey) error {
	if !slices.Contains(Journeys, journey) {
		return fmt.Errorf("momo: there is no journey %q", journey)
	}
	return nil
}

func (f dataField) field() Field {
	characters := f.Characters
	if characters == "" {
		characters = CharactersAny
	}
	return Field{f.Name, f.Kind, f.Required, f.Label, f.MinLength, f.MaxLength, characters}
}

// Options lists every option that can receive money in the currency, in the country, for the
// journey. The country is an alpha-2 or alpha-3 code, the currency an ISO 4217 code. An unknown
// country, currency or journey is an error.
func Options(country, currency string, journey Journey) ([]PaymentOption, error) {
	found, ok := countryutils.Find(country)
	if !ok {
		return nil, fmt.Errorf("momo: there is no country with the code %q", country)
	}
	code := strings.ToUpper(strings.TrimSpace(currency))
	if _, ok := countryutils.DecimalsOf(code); !ok {
		return nil, fmt.Errorf("momo: there is no currency with the code %q", currency)
	}
	if err := knownJourney(journey); err != nil {
		return nil, err
	}
	options := []PaymentOption{}
	for _, file := range files() {
		if file.Country != found.ISO2 {
			continue
		}
		for _, service := range file.Services {
			entry, ok := service.Journeys.find(journey)
			if !ok || !slices.Contains(service.Currencies, code) {
				continue
			}
			scope := ScopeInternational
			if code == found.CurrencyCode {
				scope = ScopeDomestic
			}
			fields := make([]Field, len(entry.Fields))
			for i, f := range entry.Fields {
				fields[i] = f.field()
			}
			options = append(options, PaymentOption{
				service.Service, service.Name, service.Provider, found.ISO2, code, scope, journey,
				entry.Label, fields, slices.Clone(entry.Lookups), entry.Source,
			})
		}
	}
	return options, nil
}

// Countries gives the alpha-2 codes of the countries with a service for the journey, in
// alphabetical order. An unknown journey is an error.
func Countries(journey Journey) ([]string, error) {
	if err := knownJourney(journey); err != nil {
		return nil, err
	}
	countries := []string{}
	for _, file := range files() {
		for _, service := range file.Services {
			if _, ok := service.Journeys.find(journey); ok {
				countries = append(countries, file.Country)
				break
			}
		}
	}
	return countries, nil
}

// StaleEntry is a journey whose source was last checked long ago.
type StaleEntry struct {
	Service string  `json:"service"`
	Journey Journey `json:"journey"`
	Date    string  `json:"date"`
}

// Stale lists the journeys whose source was last checked more than a year before today, a
// YYYY-MM-DD date, in the order of the data files. A today that isn't such a date is an error.
func Stale(today string) ([]StaleEntry, error) {
	day, err := time.Parse(time.DateOnly, today)
	if err != nil || day.Format(time.DateOnly) != today {
		return nil, fmt.Errorf("momo: %q isn't a date written YYYY-MM-DD", today)
	}
	// A year before, with 29 February going back to the 28th.
	date := day.Day()
	if day.Month() == time.February && date == 29 {
		date = 28
	}
	cutoff := fmt.Sprintf("%04d-%02d-%02d", day.Year()-1, int(day.Month()), date)
	stale := []StaleEntry{}
	for _, file := range files() {
		for _, service := range file.Services {
			for _, journey := range service.Journeys {
				if journey.Source.Date < cutoff {
					stale = append(stale, StaleEntry{service.Service, journey.name, journey.Source.Date})
				}
			}
		}
	}
	return stale, nil
}

// Check checks what was typed into one field of one option. An unknown service, a journey it
// hasn't or a field the journey hasn't is an error.
func Check(service string, journey Journey, field, value string) (Answer, error) {
	var country string
	var entry *dataService
	for _, file := range files() {
		for i := range file.Services {
			if file.Services[i].Service == service {
				country, entry = file.Country, &file.Services[i]
			}
		}
	}
	if entry == nil {
		return Answer{}, fmt.Errorf("momo: there is no mobile money service %q", service)
	}
	if err := knownJourney(journey); err != nil {
		return Answer{}, err
	}
	rules, ok := entry.Journeys.find(journey)
	if !ok {
		return Answer{}, fmt.Errorf("momo: %s has no %s journey", service, journey)
	}
	var found *Field
	for _, f := range rules.Fields {
		if f.Name == field {
			converted := f.field()
			found = &converted
		}
	}
	if found == nil {
		return Answer{}, fmt.Errorf("momo: %s %s has no field %q", service, journey, field)
	}
	base := Answer{Service: service, Journey: journey, Field: field, Source: rules.Source}

	if !utf8.ValidString(value) {
		return answer(base, false, false, false, "", ReasonBadCharacters), nil
	}
	isPhone := found.Kind == KindPhone || found.Kind == KindPhoneCheckDigit
	var cleaned string
	if found.Kind == KindName || found.Kind == KindReason {
		// Words keep one space between them; codes and numbers lose every space.
		cleaned = strings.Join(strings.FieldsFunc(value, unicode.IsSpace), " ")
	} else {
		cleaned = strings.Map(func(r rune) rune {
			if unicode.IsSpace(r) || (isPhone && strings.ContainsRune(phoneSeparators, r)) {
				return -1
			}
			return r
		}, value)
	}
	if cleaned == "" {
		if found.Required {
			return answer(base, false, false, true, "", ReasonEmpty), nil
		}
		return answer(base, true, true, true, ""), nil
	}
	switch found.Kind {
	case KindPhone:
		return checkPhone(base, country, entry.Telcos, cleaned), nil
	case KindPhoneCheckDigit:
		return checkPhoneCheckDigit(base, country, entry.Telcos, cleaned), nil
	case KindPhoneOrEmail:
		return checkPhoneOrEmail(base, country, entry.Telcos, cleaned), nil
	}
	return checkOther(base, *found, cleaned), nil
}

func answer(base Answer, valid, complete, canComplete bool, formatted string, reasonAndWarnings ...any) Answer {
	base.Valid, base.Complete, base.CanComplete, base.Formatted = valid, complete, canComplete, formatted
	base.Warnings = []Warning{}
	for _, item := range reasonAndWarnings {
		switch v := item.(type) {
		case Reason:
			base.Reason = &v
		case Warning:
			base.Warnings = append(base.Warnings, v)
		}
	}
	return base
}

func isDigits(s string) bool {
	for _, r := range s {
		if r < '0' || r > '9' {
			return false
		}
	}
	return true
}

var southAfrican = regexp.MustCompile(`^(0|\+?270?)?[1-9][0-9]{8}$`)

// hasMobileLength asks country-utils; the country comes from the data, so it is always known.
// Google's data allows short South African numbers, but ICASA, the regulator, gives every number
// 10 digits, counting the trunk 0: see docs/data-sources.md.
func hasMobileLength(number, country string) bool {
	ok, err := countryutils.HasMobilePhoneLength(number, country)
	return err == nil && ok && (country != "ZA" || southAfrican.MatchString(number))
}

func checkPhone(base Answer, country string, telcos []string, cleaned string) Answer {
	if !isDigits(strings.TrimPrefix(cleaned, "+")) {
		return answer(base, false, false, false, cleaned, ReasonBadCharacters)
	}
	found, _ := countryutils.Find(country)
	code := strings.TrimPrefix(found.CallingCode, "+")
	if digits, plus := strings.CutPrefix(cleaned, "+"); plus {
		if len(digits) < len(code) {
			if strings.HasPrefix(code, digits) {
				return answer(base, false, false, true, cleaned)
			}
			return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
		}
		if !strings.HasPrefix(digits, code) {
			return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
		}
	}

	if !hasMobileLength(cleaned, country) {
		if canGrow(cleaned, country) {
			return answer(base, false, false, true, cleaned)
		}
		return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
	}
	if mobile, _ := countryutils.IsMobilePhone(cleaned, country); mobile {
		formatted, _ := countryutils.FormatPhone(cleaned, country, countryutils.E164)
		carrier, _ := countryutils.Carrier(cleaned, country, "en")
		// A service with no telcos, such as AzamPesa, takes numbers of every network.
		if len(telcos) > 0 && carrier != "" && !slices.Contains(telcos, carrier) {
			return answer(base, true, true, true, formatted, WarningOtherTelco)
		}
		return answer(base, true, true, true, formatted)
	}
	if valid, _ := countryutils.IsValidPhone(cleaned, country); valid {
		return answer(base, false, true, canGrow(cleaned, country), cleaned, ReasonInvalidNumber)
	}
	formatted := e164(cleaned, code, country)
	if formatted == "" {
		return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
	}
	// Some countries have mobile numbers of several lengths, so an unknown number of a shorter one
	// is more likely half-typed than new.
	if canGrow(formatted, country) {
		return answer(base, false, false, true, cleaned)
	}
	// Countries can share a calling code, as Kazakhstan and Russia share +7: a number Google gives
	// to the other one is not a new range of this one. A half-typed one stays half-typed.
	if owner := countryutils.CountryOfPhone(formatted); owner != "" && owner != country {
		return answer(base, false, false, false, cleaned, ReasonInvalidNumber)
	}
	return answer(base, true, true, true, formatted, WarningUnknownPrefix)
}

// checkPhoneCheckDigit checks a phone number, or one with a check digit after it. Nothing says how
// the digit is worked out, so any digit is right.
func checkPhoneCheckDigit(base Answer, country string, telcos []string, cleaned string) Answer {
	whole := checkPhone(base, country, telcos, cleaned)
	rest, digit := cleaned[:len(cleaned)-1], cleaned[len(cleaned)-1:]
	if whole.Valid || rest == "" || !isDigits(digit) {
		return whole
	}
	phone := checkPhone(base, country, telcos, rest)
	if !phone.Valid {
		return whole
	}
	phone.Formatted += digit
	return phone
}

// checkPhoneOrEmail checks a phone number, or an email address. Without an @ it can still be either:
// what a phone number can't hold is the start of an email address.
func checkPhoneOrEmail(base Answer, country string, telcos []string, cleaned string) Answer {
	email := checkEmail(base, cleaned)
	number := strings.Map(func(r rune) rune {
		if strings.ContainsRune(phoneSeparators, r) {
			return -1
		}
		return r
	}, cleaned)
	if number == "" || strings.Contains(cleaned, "@") {
		return email
	}
	phone := checkPhone(base, country, telcos, number)
	if phone.Reason != nil && *phone.Reason == ReasonBadCharacters {
		return email
	}
	phone.CanComplete = phone.CanComplete || email.CanComplete
	return phone
}

// checkEmail checks an email address as people have them: plain letters, digits and a few signs, an
// @, and a domain with a dot. See docs/answers.md.
func checkEmail(base Answer, cleaned string) Answer {
	local, domain, at := strings.Cut(cleaned, "@")
	if !emailLocal.MatchString(local) || !emailDomain.MatchString(domain) {
		return answer(base, false, false, false, cleaned, ReasonBadCharacters)
	}
	parts := strings.Split(domain, ".")
	if len(cleaned) > 254 || len(local) > 64 || slices.ContainsFunc(parts, func(part string) bool { return len(part) > 63 }) {
		return answer(base, false, false, false, cleaned, ReasonBadLength)
	}
	parts, last := parts[:len(parts)-1], parts[len(parts)-1]
	badLocal := strings.HasPrefix(local, ".") || strings.Contains(local, "..") || (at && (local == "" || strings.HasSuffix(local, ".")))
	badPart := slices.ContainsFunc(parts, func(part string) bool {
		return part == "" || strings.HasPrefix(part, "-") || strings.HasSuffix(part, "-")
	})
	if badLocal || badPart || strings.HasPrefix(last, "-") {
		return answer(base, false, false, false, cleaned, ReasonBadFormat)
	}
	done := len(parts) > 0 && len(last) > 1 && !strings.HasSuffix(last, "-") && !isDigits(last)
	return answer(base, done, done, true, cleaned)
}

// canGrow reports whether more digits could give the length of the country's mobile numbers. It
// tries 1s: the Rust port reads a number of 0s differently from PHP's and Go's.
func canGrow(cleaned, country string) bool {
	for more := 1; len(cleaned)+more <= maxPhoneDigits+4; more++ {
		if hasMobileLength(cleaned+strings.Repeat("1", more), country) {
			return true
		}
	}
	return false
}

// trunkPrefixes are the trunk prefixes that aren't 0, from Google's data: e2e/codes.json has the
// list. The +1 countries' 1 is their calling code too, so they are left out.
var trunkPrefixes = map[string]string{"BY": "8", "HU": "06", "KZ": "8", "MH": "1", "RU": "8", "TM": "8"}

// e164 writes a number of mobile length that Google's data doesn't know in E.164: the national
// number is what follows the calling code or the trunk 0. In countries such as Côte d'Ivoire the
// leading 0 is part of the number: without it, what is left hasn't the length of a mobile number.
// The trunk prefix is mostly 0, but 8 in Kazakhstan. It gives "" when no way of writing it has that
// length, as when Google's data read an international prefix such as 00 that this doesn't.
func e164(cleaned, code, country string) string {
	if strings.HasPrefix(cleaned, "+") {
		return cleaned
	}
	trunk, ok := trunkPrefixes[country]
	if !ok {
		trunk = "0"
	}
	if national, ok := strings.CutPrefix(cleaned, trunk); ok && hasMobileLength("+"+code+national, country) {
		return "+" + code + national
	}
	if rest, ok := strings.CutPrefix(cleaned, code); ok && rest != "" && hasMobileLength("+"+code+rest, country) {
		return "+" + cleaned
	}
	if hasMobileLength("+"+code+cleaned, country) {
		return "+" + code + cleaned
	}
	return ""
}

func checkOther(base Answer, field Field, cleaned string) Answer {
	allowed := true
	for _, r := range cleaned {
		switch field.Characters {
		case CharactersDigits:
			allowed = r >= '0' && r <= '9'
		case CharactersLettersDigits:
			allowed = (r >= '0' && r <= '9') || (r >= 'a' && r <= 'z') || (r >= 'A' && r <= 'Z')
		default:
			allowed = !unicode.IsControl(r)
		}
		if !allowed {
			return answer(base, false, false, false, cleaned, ReasonBadCharacters)
		}
	}
	length := utf8.RuneCountInString(cleaned)
	if field.MaxLength != nil && length > *field.MaxLength {
		return answer(base, false, false, false, cleaned, ReasonBadLength)
	}
	if field.MinLength != nil && length < *field.MinLength {
		return answer(base, false, false, true, cleaned)
	}
	return answer(base, true, true, true, cleaned)
}
