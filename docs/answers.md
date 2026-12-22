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
| `label` | text | The service's own name for the journey, such as `Lipa na M-PESA Pay Bill`. Every `buy_goods` journey is labelled `Buy Goods`. |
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
| `min_length` | number or null | The fewest characters, once spaces are removed or, for names and reasons, made single. |
| `max_length` | number or null | The most characters, counted the same way. |
| `characters` | text | Which characters are allowed: `digits`, `letters_digits` or `any`. |

The three kinds of phone field have no lengths: the country's phone rules, and those of email addresses, decide.

## Countries

`countries(journey)` gives the two-letter codes of the countries with at least one service for that journey, in alphabetical order. An app uses it to narrow laravel-country-utils' country list; Laravel Momo keeps no list of its own. An unknown journey is a programming mistake, as above.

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

### How a value is read

- Spaces are removed first: Unicode's White_Space characters, such as the no-break space that copying from a page brings. Names and reasons are words, so they keep one space wherever there were spaces between words, and lose those at the start and end.
- **Nothing left:** for a required field, `valid` and `complete` are false, `can_complete` is true and the reason is `empty`. For an optional field, the answer is valid and complete.
- `formatted` is the value so cleaned, unless a rule below says otherwise.

### Phone fields

The service's country and telcos decide, through laravel-country-utils (Google's libphonenumber). South Africa has one rule of its own: a number needs all 10 digits, counting the trunk 0, though Google's data allows fewer.

1. Hyphens, dots, brackets and slashes are removed too. A `+` is allowed only first. Any other character but a digit: `bad_characters`, and it can't complete.
2. A number written with `+` must go on with the country's calling code. While what is typed is still the start of the code, such as `+25` for Kenya, it can complete. Once it isn't: `invalid_number`, and it can't complete.
3. **Not yet the length of the country's mobile numbers:** if more digits could give that length, it can complete and has no reason. If not: `invalid_number`.
4. **The length of the country's mobile numbers** is complete, then:
   - a valid mobile number is valid, in E.164. If Google's data gives it to a telco that isn't one of the service's, the warning is `other_telco`. A number with no telco in the data gets no warning, and nor does any number for a service with no telcos, such as AzamPesa, which takes every network's numbers;
   - a valid number that isn't mobile, such as a landline or toll-free number: `invalid_number`;
   - not a valid number, but more digits could still give one of the country's mobile lengths: not complete yet, with no reason. Some countries, such as Liberia, have mobile numbers of several lengths, and a short one that Google's data doesn't know is more likely half-typed;
   - a number Google's data gives to another country with the same calling code, such as a Russian number for a Kazakh service (both are +7): `invalid_number`, and it can't complete;
   - otherwise a range Google's data doesn't have yet: valid, with the warning `unknown_prefix`, in E.164 too. Its E.164 drops the country's trunk prefix, which is 0 in most countries but 8 in Kazakhstan, Russia, Belarus and Turkmenistan, 06 in Hungary and 1 in the Marshall Islands.

`formatted` is E.164 once valid, and the cleaned value (digits, and `+` if typed) before.

A `phone_check_digit` field follows the same rules. If the value isn't valid but is without its last digit, that digit is the check digit: the value is valid, and `formatted` is the E.164 number with the digit after it, such as `+88017123456783`. The provider doesn't publish how the digit is worked out, so any digit is accepted.

### Phone or email fields

A `phone_or_email` field holds a mobile number or an email address, whichever the account is under.

1. With an `@`, it is checked as an email address, below. Without one, it is checked as a phone number, as above.
2. Without an `@`, characters a phone number can't have are taken as the start of an email address: `sita.r` isn't complete yet, with no reason. An email address can start with digits too, so a wrong phone number keeps its reason, `invalid_number`, but can still complete unless it has brackets.

An email address follows these rules, in this order. They cover the addresses people have, not every one the standards allow:

1. Before the `@`: a to z, A to Z, 0 to 9 and ``.!#$%&'*+/=?^_`{|}~-``. After it: a to z, A to Z, 0 to 9, `.` and `-`. Anything else, such as a second `@`: `bad_characters`, and it can't complete.
2. At most 254 characters in all, 64 before the `@`, and 63 in each part between dots after it. More: `bad_length`, and it can't complete.
3. `bad_format`, and it can't complete: nothing before the `@`; a dot at either end of what is before it; two dots together; or a part after it that starts with a dot or hyphen, or ends with a hyphen before a dot.
4. It is complete and valid once it has an `@`, a dot after it, and a last part of two characters or more that isn't all digits and doesn't end with a hyphen. Until then it isn't complete, with no reason.

`formatted` is the address as typed, without spaces. Nothing checks that it exists.

### Other fields

Business numbers, tills, account references, names and reasons follow the field's rules:

1. A character its `characters` doesn't allow is `bad_characters`, and it can't complete. `digits` allows 0 to 9, `letters_digits` a to z, A to Z and 0 to 9. `any` allows everything but control characters.
2. Lengths are counted in characters, once the value is cleaned:
   - over `max_length` is `bad_length`, and it can't complete;
   - under `min_length` isn't complete yet, with no reason.
3. Otherwise it's complete and valid. A field without lengths is complete as soon as anything is typed.

The age of the data is for developers, not end users, so answers never warn about it. Instead, `stale(today)` lists the journeys whose source was last checked more than a year before `today` (a `YYYY-MM-DD` date): each with its `service`, `journey` and `date`, in the order of the data files. It's `Momo::stale()` and `php artisan momo:report` in PHP, `Stale` in Go and `stale` in Rust. CI prints the report on every run without failing.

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
| `phone_check_digit` | A mobile number that may end with one more digit, the account's check digit, as in Rocket's account numbers. |
| `phone_or_email` | A mobile number or an email address, whichever the account is under, such as an eSewa ID. |
| `business_number` | A business's number, such as an M-PESA paybill number. |
| `till_number` | A till's number. |
| `account_reference` | The account at the business, such as an invoice or meter number, or a person's wallet reference (Dobra Digital). |
| `name` | A person's or business's name. |
| `reason` | What the payment is for, in the payer's words, such as MTN MoMo's "Reason for sending". |

Business numbers, tills, references and reasons are checked for format only: length, characters, and any check digit the provider publishes.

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

Unfinished input has no reason while it can still complete. A `phone_or_email` field's wrong phone number is the exception: see its rules.

### Warnings

| Code | Meaning |
|---|---|
| `other_telco` | The phone number was first given to another telco than the service's. People keep their number when they move to another network, so it may still be right. |
| `unknown_prefix` | The phone number has the length of the country's mobile numbers, but its range isn't in Google's phone data yet. A telco may have started using it since. |

A number can't have both warnings. With either, `valid` is true.

The fields and codes are listed for machines in [`e2e/codes.json`](../e2e/codes.json). Each language's tests check that its answers have exactly these fields, in this order, and that it knows exactly these codes.
