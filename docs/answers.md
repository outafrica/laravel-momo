# Answers

Laravel Momo answers two questions, in PHP, Rust and Go alike: which mobile money options can receive a payment, and whether what a user typed into one of their fields is right. This page is the contract the three languages follow, and the shared cases in [`e2e/`](../e2e/README.md) hold them to it.

In JSON, and in the shared cases, names are written in `snake_case`. Each language spells them its own way: `canComplete` in PHP, `CanComplete` in Go, `can_complete` in Rust. Codes, such as `send_money`, are the same text everywhere.

| | PHP (`Outafrica\Momo`) | Go (`momo`) | Rust (`laravel_momo`) |
|---|---|---|---|
| An option | `PaymentOption` | `PaymentOption` | `PaymentOption` |
| An answer | `Answer` | `Answer` | `Answer` |
| A field, a source | `Field`, `Source` | `Field`, `Source` | `Field`, `Source` |
| A code, such as `pay_bill` | an enum case, `Journey::PayBill` | a constant, `JourneyPayBill` | an enum variant, `Journey::PayBill` |
| Every code of a list | `Journey::cases()` | `Journeys` | `Journey::ALL` |
| A field's name in JSON, `min_length` | `minLength` | `MinLength` | `min_length` |

## Options

`options(country, currency, journey)` lists every option that can receive money in that currency, in that country, for that journey. The country and currency are where, and in what, the payment is fulfilled. The country is a two- or three-letter ISO 3166 code and the currency an ISO 4217 code, both as laravel-country-utils knows them.

- An unknown country, currency or journey is a programming mistake, and throws (PHP), returns an error (Go) or `Err` (Rust).
- A known country and currency with no option gives an empty list, so an app can offer something else, such as a bank.
- Domestic and international options come back in one list, in the order of the data file.

Each option has these fields:

| Field | Type | Meaning |
|---|---|---|
| `service` | text | The service's code, such as `ke.mpesa`: the country in small letters, a dot, and a name. |
| `service_name` | text | Its name as the provider writes it, such as `M-PESA`. |
| `provider` | text | Who runs it, such as `Safaricom`. |
| `country` | text | The two-letter country. |
| `currency` | text | The currency asked for. |
| `scope` | text | `domestic` when the currency is the country's own, `international` when it is a foreign currency a wallet there holds. |
| `journey` | text | The journey asked for. |
| `label` | text | The service's own name for the journey, such as `Lipa na M-PESA Pay Bill`. |
| `fields` | list of objects | What the user types, in order. See below. |
| `lookups` | list of text | Checks the provider offers for this journey, such as `name_check`, for information. Laravel Momo never calls them. |
| `source` | object | Where the entry comes from: `name`, `url` and `date` (`YYYY-MM-DD`), the day it was last checked against the source. |

### Fields of an option

| Field | Type | Meaning |
|---|---|---|
| `name` | text | The field's code, unique in the option, such as `phone` or `account`. |
| `kind` | text | What it holds. One code from the list below. |
| `required` | true or false | Whether the user must fill it. |
| `label` | text | The service's own label, such as `Business number`. |
| `min_length` | number or null | The fewest characters, once spaces are removed. |
| `max_length` | number or null | The most characters, once spaces are removed. |
| `characters` | text | Which characters are allowed: `digits`, `letters_digits` or `any`. |

A `phone` field has no lengths: the country's phone rules decide.

## Checks

`check(service, journey, field, value)` checks what was typed into one field of one option. An unknown service, journey of that service, or field of that journey is a programming mistake, as above. The answer has the same shape as laravel-bank's, so an app can handle both the same way:

| Field | Type | Meaning |
|---|---|---|
| `service` | text | The service checked. |
| `journey` | text | The journey checked. |
| `field` | text | The field checked. |
| `valid` | true or false | The value is complete and right. |
| `complete` | true or false | Nothing more needs typing. |
| `can_complete` | true or false | What is typed can still become valid. False as soon as it can't, so a form can say so early. |
| `formatted` | text | The value as it is usually written, so far. A valid phone number is in E.164, such as `+254712345678`. |
| `source` | object | As for options: where the field's rule comes from. |
| `reason` | text or null | Why it isn't valid, or can't become valid. One code from the list below. |
| `warnings` | list of text | Things to tell the user without stopping them. Codes from the list below. |

A form should stop the user only when `valid` is false. Laravel validation rules fail only then.

The age of the data is for developers, not end users, so answers never warn about it. A report lists entries not checked for over a year: `php artisan momo:report` in PHP, and a function in Rust and Go.

## Codes

### Journeys

The app's screen decides the journey: Laravel Momo never guesses it.

| Code | Account | Meaning |
|---|---|---|
| `send_money` | a person's wallet | Money sent to a person. |
| `pay_bill` | a business account with a reference | A payment to a business number and an account at that business. |
| `buy_goods` | a business till | A payment to a till number. |
| `pay_business_phone` | a business's own wallet | A payment to a business by its phone number, such as M-PESA's Pochi La Biashara. The only field is that phone number. |
| `top_up` | a person's wallet | The wallet holder gets a prompt on their phone to pay. The only field is their phone number. |

A service lists only the journeys it has.

### Scopes

`domestic`, `international`, as above.

### Field kinds

| Code | Meaning |
|---|---|
| `phone` | A mobile number, checked with laravel-country-utils. |
| `business_number` | A business's number, such as an M-PESA paybill number. |
| `till_number` | A till's number. |
| `account_reference` | The account at the business, such as an invoice or meter number. |
| `name` | A person's or business's name. |

Business numbers, tills and references are checked for format only: length, characters, and any check digit the provider publishes.

### Lookups

| Code | Meaning |
|---|---|
| `name_check` | The provider can show the account holder's name before paying. |

### Reasons

| Code | Meaning |
|---|---|
| `empty` | Nothing was given for a required field. |
| `bad_characters` | A character the field never allows. |
| `bad_length` | Too long, or complete but too short. |
| `bad_format` | Characters in a layout the field doesn't allow. |
| `bad_check_digits` | The provider's check digit is wrong. |
| `invalid_number` | Not a mobile number of the country: a wrong length, a landline, a toll-free number, or another country's number. |

Unfinished input has no reason while it can still complete.

### Warnings

| Code | Meaning |
|---|---|
| `other_telco` | The phone number was first given to another telco than the service's. People keep their number when they move to another network, so it may still be right. |
| `unknown_prefix` | The phone number has the length of the country's mobile numbers, but its range isn't in Google's phone data yet. A telco may have started using it since. |

A number can't have both warnings. With either, `valid` is true.

The fields and codes are listed for machines in [`e2e/codes.json`](../e2e/codes.json). Each language's tests check that its answers have exactly these fields, in this order, and that it knows exactly these codes.
