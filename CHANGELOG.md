# Changelog

Every release is listed here, newest first.

## 0.2.0 (2026-12-19)

- Tanzania: M-Pesa, Airtel Money, Mixx by Yas, HaloPesa, T-Pesa and AzamPesa, each journey with the provider's own source.
- A service with no telcos, such as AzamPesa, which takes numbers of every network, never gives the `other_telco` warning.
- Needs laravel-country-utils 0.3.1, so a number a digit short in Tanzania, Uganda and 51 other countries isn't taken for a mobile number of a new range.

## 0.1.0

The first release, with Kenya.

- `options()` lists the mobile money options that can receive a currency in a country for a journey: send money, pay bill, buy goods, pay a business by its phone number (such as Pochi La Biashara) and top up by a prompt.
- `check()` checks what is typed into an option's fields, as the user types. A phone number is invalid only when it can't be a mobile number of the country; another telco's number, or a range Google's phone data doesn't know yet, is a warning that never blocks.
- `countries()` gives the countries with a service for a journey, to narrow laravel-country-utils' country picker.
- `stale()`, and `php artisan momo:report` in Laravel, list data entries not checked against their source for over a year.
- Laravel: the `Momo` facade, and the validation rule `momo:<service>,<journey>,<field>`, also as `Rules\Field`.
- Kenya's data: M-PESA, Airtel Money and T-Kash, each journey with the provider's own source.
- The same answers in PHP, Rust and Go, held to shared cases and fuzz tested in all three.
