// Package momo gives the fields a mobile money payment needs, and checks them, with the same answers
// as the PHP and Rust packages.
package momo

import "encoding/json"

// Journey is what the payment is for. The app's screen decides it.
type Journey string

const (
	// JourneySendMoney is money sent to a person's wallet.
	JourneySendMoney Journey = "send_money"
	// JourneyPayBill is a payment to a business number and an account at that business.
	JourneyPayBill Journey = "pay_bill"
	// JourneyBuyGoods is a payment to a till number.
	JourneyBuyGoods Journey = "buy_goods"
	// JourneyPayBusinessPhone is a payment to a business's own wallet, reached by its phone number.
	JourneyPayBusinessPhone Journey = "pay_business_phone"
	// JourneyTopUp is a prompt on the wallet holder's phone to pay.
	JourneyTopUp Journey = "top_up"
)

// Journeys lists every Journey, in the order of e2e/codes.json.
var Journeys = []Journey{JourneySendMoney, JourneyPayBill, JourneyBuyGoods, JourneyPayBusinessPhone, JourneyTopUp}

// Scope says whether an option's currency is the country's own, or a foreign one a wallet there holds.
type Scope string

const (
	ScopeDomestic      Scope = "domestic"
	ScopeInternational Scope = "international"
)

// Scopes lists every Scope, in the order of e2e/codes.json.
var Scopes = []Scope{ScopeDomestic, ScopeInternational}

// Kind is what a field holds.
type Kind string

const (
	KindPhone Kind = "phone"
	// KindPhoneCheckDigit is a mobile number that may end with one more digit, the account's check
	// digit.
	KindPhoneCheckDigit Kind = "phone_check_digit"
	// KindPhoneOrEmail is a mobile number or an email address, whichever the account is under.
	KindPhoneOrEmail     Kind = "phone_or_email"
	KindBusinessNumber   Kind = "business_number"
	KindTillNumber       Kind = "till_number"
	KindAccountReference Kind = "account_reference"
	KindName             Kind = "name"
	KindReason           Kind = "reason"
)

// Kinds lists every Kind, in the order of e2e/codes.json.
var Kinds = []Kind{KindPhone, KindPhoneCheckDigit, KindPhoneOrEmail, KindBusinessNumber, KindTillNumber, KindAccountReference, KindName, KindReason}

// Characters says which characters a field allows.
type Characters string

const (
	CharactersDigits        Characters = "digits"
	CharactersLettersDigits Characters = "letters_digits"
	CharactersAny           Characters = "any"
)

// AllCharacters lists every Characters, in the order of e2e/codes.json.
var AllCharacters = []Characters{CharactersDigits, CharactersLettersDigits, CharactersAny}

// Lookup is a check the provider offers for a journey. Laravel Momo never calls it.
type Lookup string

// LookupNameCheck means the provider can show the account holder's name before paying.
const LookupNameCheck Lookup = "name_check"

// Lookups lists every Lookup, in the order of e2e/codes.json.
var Lookups = []Lookup{LookupNameCheck}

// Reason says why a value isn't valid, or can't become valid.
type Reason string

const (
	ReasonEmpty          Reason = "empty"
	ReasonBadCharacters  Reason = "bad_characters"
	ReasonBadLength      Reason = "bad_length"
	ReasonBadFormat      Reason = "bad_format"
	ReasonBadCheckDigits Reason = "bad_check_digits"
	// ReasonInvalidNumber means not a mobile number of the country.
	ReasonInvalidNumber Reason = "invalid_number"
)

// Reasons lists every Reason, in the order of e2e/codes.json.
var Reasons = []Reason{
	ReasonEmpty, ReasonBadCharacters, ReasonBadLength, ReasonBadFormat, ReasonBadCheckDigits, ReasonInvalidNumber,
}

// Warning is something to tell the user without stopping them.
type Warning string

const (
	// WarningOtherTelco means the phone number was first given to another telco than the service's.
	// People keep their number when they move network, so it may still be right.
	WarningOtherTelco Warning = "other_telco"
	// WarningUnknownPrefix means the number has a mobile number's length, but its range isn't in
	// Google's phone data yet.
	WarningUnknownPrefix Warning = "unknown_prefix"
)

// Warnings lists every Warning, in the order of e2e/codes.json.
var Warnings = []Warning{WarningOtherTelco, WarningUnknownPrefix}

// Source is where an entry comes from, and the day it was last checked against it (YYYY-MM-DD).
type Source struct {
	Name string `json:"name"`
	URL  string `json:"url"`
	Date string `json:"date"`
}

// Field is one thing the user types for an option. A nil length means no limit.
type Field struct {
	Name       string     `json:"name"`
	Kind       Kind       `json:"kind"`
	Required   bool       `json:"required"`
	Label      string     `json:"label"`
	MinLength  *int       `json:"min_length"`
	MaxLength  *int       `json:"max_length"`
	Characters Characters `json:"characters"`
}

// PaymentOption is a mobile money option that can receive a payment. The same in PHP, Rust and Go: see
// docs/answers.md.
type PaymentOption struct {
	Service     string   `json:"service"`
	ServiceName string   `json:"service_name"`
	Provider    string   `json:"provider"`
	Country     string   `json:"country"`
	Currency    string   `json:"currency"`
	Scope       Scope    `json:"scope"`
	Journey     Journey  `json:"journey"`
	Label       string   `json:"label"`
	Fields      []Field  `json:"fields"`
	Lookups     []Lookup `json:"lookups"`
	Source      Source   `json:"source"`
}

// MarshalJSON writes no fields or lookups as empty lists, as PHP and Rust do, rather than null.
func (o PaymentOption) MarshalJSON() ([]byte, error) {
	type plain PaymentOption
	if o.Fields == nil {
		o.Fields = []Field{}
	}
	if o.Lookups == nil {
		o.Lookups = []Lookup{}
	}
	return json.Marshal(plain(o))
}

// Answer is what a check says about a value. The same in PHP, Rust and Go: see docs/answers.md.
type Answer struct {
	Service     string    `json:"service"`
	Journey     Journey   `json:"journey"`
	Field       string    `json:"field"`
	Valid       bool      `json:"valid"`
	Complete    bool      `json:"complete"`
	CanComplete bool      `json:"can_complete"`
	Formatted   string    `json:"formatted"`
	Source      Source    `json:"source"`
	Reason      *Reason   `json:"reason"`
	Warnings    []Warning `json:"warnings"`
}

// MarshalJSON writes no warnings as an empty list, as PHP and Rust do, rather than null.
func (a Answer) MarshalJSON() ([]byte, error) {
	type plain Answer
	if a.Warnings == nil {
		a.Warnings = []Warning{}
	}
	return json.Marshal(plain(a))
}
