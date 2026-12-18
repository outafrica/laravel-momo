# Laravel Momo

The fields a mobile money payment needs, such as M-PESA's paybill and till numbers, and checks for what users type into them, for Laravel PHP, Rust and Go, with the same answers in all three.

**Not released yet.** The answers are settled in [docs/answers.md](docs/answers.md); the data, starting with Kenya, and the checks are being built.

## What it does

- **Options:** for a country, a currency and a journey (`send_money`, `pay_bill`, `buy_goods` or `top_up`), every mobile money service that can receive the payment, with the fields to ask for and the service's own labels.
- **Checks:** whether a value typed into one of those fields is right, as the user types it. A phone number is invalid only when it can't be a mobile number of the country. Another telco's number, or a range Google's data doesn't know yet, is a warning that never blocks.

It works offline, and never sends what users type anywhere. Countries, currencies and phone numbers come from [laravel-country-utils](https://github.com/outafrica/laravel-country-utils); this package adds only payment facts, each with its source and the day it was checked.

It never handles amounts, routes payments or calls a provider.

## Documentation

- [Answers](docs/answers.md): what options and checks give, in every language.
- [The data files](docs/data-file.md), and [their sources](docs/data-sources.md).
- [Shared cases](e2e/README.md) that PHP, Rust and Go all pass.

## License

MIT. See [LICENSE](LICENSE).
