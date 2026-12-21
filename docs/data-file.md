# The data files

Laravel Momo's data is one JSON file per country, in `data/`, named by the country's two-letter code in small letters, such as `data/ke.json`. PHP, Rust and Go read the same files. The Go module and the Rust crate are published from their own folders and can't reach a file above them, so each carries a copy, in `go/data/` and `rust/data/`. CI fails if a copy differs.

The files hold only facts about payments. Countries, currencies and phone number ranges are laravel-country-utils', and never appear here.

No entry ships until the maintainer has approved its sources in [data-sources.md](data-sources.md).

## Layout

```json
{
    "country": "KE",
    "services": [
        {
            "service": "ke.mpesa",
            "name": "M-PESA",
            "provider": "Safaricom",
            "telcos": ["Safaricom"],
            "currencies": ["KES"],
            "journeys": {
                "send_money": {
                    "label": "Send Money",
                    "fields": [
                        {"name": "phone", "kind": "phone", "required": true, "label": "Phone number"}
                    ],
                    "lookups": ["name_check"],
                    "source": {"name": "…", "url": "https://…", "date": "2026-12-18"}
                },
                "pay_bill": {
                    "label": "Lipa na M-PESA Pay Bill",
                    "fields": [
                        {"name": "business", "kind": "business_number", "required": true, "label": "Business number",
                         "min_length": 5, "max_length": 7, "characters": "digits"},
                        {"name": "account", "kind": "account_reference", "required": true, "label": "Account number",
                         "min_length": 1, "max_length": 20, "characters": "any"}
                    ],
                    "lookups": [],
                    "source": {"name": "…", "url": "https://…", "date": "2026-12-18"}
                }
            }
        }
    ]
}
```

The values above show the layout only; they are not checked facts.

| Key | Meaning |
|---|---|
| `country` | The two-letter country, the same as the file's name. |
| `services` | The country's services, in the order options are listed. |
| `service` | The service's code: the country in small letters, a dot, and a short name of small letters, digits and `_`. Unique across all files. |
| `name`, `provider` | As the provider writes them. |
| `telcos` | The telcos whose numbers the service's wallets use, spelled as Google's phone data names their carriers in English, which is what laravel-country-utils' `carrier` returns. A phone number given to another telco gets the `other_telco` warning. Empty for a service that isn't tied to telcos. |
| `currencies` | The ISO 4217 currencies its wallets hold in this country. The country's own currency makes its options `domestic`, any other `international`. |
| `journeys` | Only the journeys the service has, each with its `label`, `fields`, `lookups` and `source`, as in [answers.md](answers.md). A `buy_goods` journey's label is always `Buy Goods`. |
| `min_length`, `max_length`, `characters` | Left out for a `phone`, `phone_check_digit` or `phone_or_email` field. Left out otherwise means no limit, and `characters` defaults to `any`. Where the provider documents no exact rule, the loosest rule its documents allow, and the source's `name` says so. |

Every journey has its own `source`, because a provider often documents each journey on its own page. A `date` is the day someone last checked the entry against that source, not the day the source was published.

## Checks on the files

Each language's tests read every file and fail when:

- a key is missing or unknown, or a code isn't one of [`e2e/codes.json`](../e2e/codes.json);
- the country or a currency isn't laravel-country-utils', or the file's name doesn't match its country;
- a service code is repeated, or a field name is repeated within a journey;
- a `top_up` or `pay_business_phone` journey has anything but one `phone` field, or a `buy_goods` journey's label isn't `Buy Goods`;
- a `phone`, `phone_check_digit` or `phone_or_email` field has its own length or characters (the country's phone rules apply), or a length isn't a whole number from 1, or `min_length` is over `max_length`;
- a source has no `name`, an `url` that isn't `https`, or a `date` that isn't a real day, not in the future.
