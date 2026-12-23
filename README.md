# Laravel Momo

[![OpenSSF Best Practices](https://www.bestpractices.dev/projects/18596/badge)](https://www.bestpractices.dev/projects/18596)
[![OpenSSF Scorecard](https://api.scorecard.dev/projects/github.com/outafrica/laravel-momo/badge)](https://scorecard.dev/viewer/?uri=github.com/outafrica/laravel-momo)

The fields a mobile money payment needs, such as M-PESA's paybill and till numbers, and checks for what users type into them, for Laravel apps in PHP, Rust and Go, with the same answers in all three.

This is a community package. It is not made or endorsed by Laravel or by any provider it lists.

## What it does

- **Options:** for the country and currency a payment is fulfilled in, and the journey the user picked, every mobile money service that can receive it, with the fields to ask for and the service's own labels.
- **Checks:** whether a value typed into one of those fields is right, as the user types it, so a form can react early.
- **Countries:** the countries with a service for a journey, to narrow [laravel-country-utils](https://github.com/outafrica/laravel-country-utils)' country picker.

It works offline and never sends what users type anywhere. Countries, currencies and phone numbers come from laravel-country-utils; this package adds only payment facts, each with its source and the day it was last checked.

It never handles amounts, routes payments, calls a provider or checks whether an account exists. Every answer is described in [docs/answers.md](docs/answers.md).

## What you need

- **PHP:** 8.3 or later, and Laravel 12 or 13. `composer require outafrica/laravel-momo`
- **Rust:** 1.99 or later. `cargo add laravel-momo`
- **Go:** 1.27 or later. `go get github.com/outafrica/laravel-momo/go`

## Journeys

The app's screen decides the journey; the package never guesses it.

| Journey | Pays | Asks for |
|---|---|---|
| `send_money` | a person's wallet | their phone number, or a wallet reference (Dobra Digital) |
| `pay_bill` | a business account | its business number and an account reference |
| `buy_goods` | a business till | its till number |
| `pay_business_phone` | a business's own wallet, such as M-PESA's Pochi La Biashara | its phone number |
| `top_up` | a person's wallet, prompted on their phone to pay | their phone number |

## Coverage

| Country | Service | Journeys |
|---|---|---|
| Kenya | M-PESA (Safaricom) | `send_money`, `pay_bill`, `buy_goods`, `pay_business_phone`, `top_up` |
| Kenya | Airtel Money | `send_money`, `buy_goods` |
| Kenya | T-Kash (Telkom) | `send_money`, `pay_bill`, `buy_goods` |
| Kenya | Equitel | `send_money`, `buy_goods` |
| Tanzania | M-Pesa (Vodacom) | `send_money`, `buy_goods` |
| Tanzania | Airtel Money | `send_money`, `pay_bill`, `buy_goods` |
| Tanzania | Mixx by Yas | `send_money`, `pay_bill`, `buy_goods` |
| Tanzania | HaloPesa (Halotel) | `send_money` |
| Tanzania | T-Pesa (TTCL) | `send_money`, `buy_goods` |
| Tanzania | AzamPesa, on any network | `send_money`, `buy_goods` |
| Uganda | MTN MoMo | `send_money`, `buy_goods` |
| Uganda | Airtel Money | `send_money`, `pay_bill` |
| Rwanda | MTN MoMo | `send_money`, `buy_goods` |
| Rwanda | Airtel Money | `send_money`, `buy_goods` |
| Burundi | Lumicash (Lumitel) | `send_money` |
| South Sudan | MTN MoMo | `send_money`, `buy_goods` |
| South Sudan | m-GURUSH (Zain), in pounds or dollars | `send_money`, `buy_goods` |
| DR Congo | M-Pesa (Vodacom), in francs or dollars | `send_money`, `buy_goods` |
| DR Congo | Orange Money, in francs or dollars | `send_money` |
| DR Congo | Airtel Money, in francs or dollars | `send_money`, `buy_goods` |
| Somalia | EVC Plus (Hormuud), in dollars or shillings | `send_money` |
| Somalia | ZAAD (Telesom), in dollars | `send_money`, `buy_goods` |
| Somalia | Sahal (Golis), in dollars | `buy_goods`, `pay_bill` |
| Ethiopia | telebirr (Ethio Telecom) | `send_money`, `pay_bill`, `buy_goods` |
| Ethiopia | M-PESA (Safaricom) | `send_money`, `pay_bill`, `buy_goods` |
| Zambia | MTN MoMo | `send_money`, `buy_goods` |
| Mozambique | M-Pesa (Vodacom) | `send_money`, `buy_goods` |
| Mozambique | e-Mola (Movitel) | `send_money` |
| Zimbabwe | EcoCash (Econet) | `send_money`, `buy_goods` |
| Zimbabwe | OneMoney (NetOne) | `send_money` |
| Madagascar | MVola (Yas) | `send_money`, `buy_goods` |
| Madagascar | Orange Money | `send_money`, `buy_goods` |
| Madagascar | Airtel Money | `send_money` |
| Lesotho | M-Pesa (Vodacom) | `send_money`, `buy_goods` |
| Lesotho | EcoCash (Econet) | `send_money`, `buy_goods` |
| Eswatini | MTN MoMo | `send_money`, `buy_goods` |
| Eswatini | e-Mali (Eswatini Mobile) | `send_money`, `buy_goods` |
| Congo | MTN MoMo | `send_money`, `buy_goods` |
| Congo | Airtel Money | `send_money`, `buy_goods` |
| Botswana | Orange Money | `send_money`, `buy_goods` |
| Botswana | MyZaka (Mascom) | `send_money` |
| Botswana | Smega (BTC) | `send_money` |
| Ghana | MTN MoMo | `send_money`, `buy_goods` |
| Ghana | Telecel Cash | `send_money` |
| Ghana | AT Money | `send_money` |
| Liberia | Orange Money | `send_money`, `buy_goods` |
| Liberia | MTN MoMo (Lonestar Cell) | `send_money`, `buy_goods` |
| Sierra Leone | Orange Money | `send_money`, `buy_goods` |
| Sierra Leone | Afrimoney (Africell) | `send_money` |
| The Gambia | Afrimoney (Africell) | `send_money` |
| Senegal | Orange Money | `send_money`, `buy_goods` |
| Senegal | Wave | `send_money` |
| Côte d'Ivoire | Moov Money | `send_money` |
| Côte d'Ivoire | Orange Money | `send_money`, `buy_goods` |
| Côte d'Ivoire | Wave | `send_money` |
| Mali | Orange Money | `send_money`, `buy_goods` |
| Mali | Wave | `send_money` |
| Burkina Faso | Moov Money | `send_money` |
| Burkina Faso | Orange Money | `send_money` |
| Burkina Faso | Wave | `send_money` |
| Guinea | Wave | `send_money` |
| Niger | Airtel Money | `send_money`, `buy_goods` |
| Niger | Moov Money | `send_money` |
| Niger | Wave | `send_money` |
| Benin | MTN MoMo | `send_money`, `buy_goods` |
| Benin | Moov Money | `send_money`, `buy_goods` |
| Benin | Celtiis Cash | `send_money`, `buy_goods` |
| Cameroon | MTN MoMo | `send_money` |
| Cameroon | Orange Money | `send_money`, `buy_goods` |
| Cameroon | Wave | `send_money` |
| Gabon | Airtel Money | `send_money`, `buy_goods` |
| Chad | Airtel Money | `send_money`, `buy_goods` |
| Chad | Moov Money | `send_money`, `buy_goods` |
| Central African Republic | Telecel Money | `send_money` |
| Equatorial Guinea | Muni Dinero | `send_money` |
| Comoros | MVola | `send_money`, `buy_goods` |
| Djibouti | D-Money | `send_money`, `buy_goods` |
| Mauritania | Moov Money | `send_money`, `buy_goods` |
| Mauritania | Bankily | `send_money`, `buy_goods` |
| Mauritania | Masrvi | `send_money`, `buy_goods` |
| Egypt | Vodafone Cash | `send_money` |
| Egypt | etisalat money | `send_money` |
| Egypt | Orange Cash | `send_money` |
| Egypt | WE Pay | `send_money` |
| Morocco | inwi money | `send_money`, `buy_goods` |
| Morocco | Orange Money | `send_money` |
| Morocco | MT Cash | `send_money`, `buy_goods` |
| Morocco | Cash Plus | `send_money` |
| Morocco | JIBI | `send_money`, `buy_goods` |
| Tunisia | Flouci | `send_money` |
| Tunisia | walletii | `send_money` |
| Tunisia | Kashy | `send_money` |
| Tunisia | IZI | `send_money` |
| Tunisia | Enda Tao | `send_money`, `buy_goods` |
| Algeria | WIMPAY BNA | `send_money` |
| Libya | SADAD | `send_money`, `buy_goods` |
| Libya | Hawelli | `send_money` |
| Sudan | Sah | `send_money` |
| Sudan | Bede | `send_money` |
| Sudan | MyCashi | `send_money` |
| Angola | UNITEL Money | `send_money`, `buy_goods` |
| Angola | Afrimoney | `send_money`, `buy_goods` |
| Angola | é-Kwanza | `send_money`, `buy_goods` |
| Angola | PayPay | `send_money` |
| Namibia | MTC Maris | `send_money`, `buy_goods` |
| Namibia | PayPulse | `send_money`, `buy_goods` |
| Namibia | eWallet | `send_money` |
| Namibia | EasyWallet | `send_money` |
| Namibia | MobiMoney | `send_money` |
| Guinea-Bissau | Orange Money | `send_money`, `buy_goods` |
| Guinea-Bissau | TeleTaku | `send_money` |
| São Tomé and Príncipe | Dobra Digital | `send_money`, `buy_goods` |
| Mauritius | my.t money (Mauritius Telecom) | `send_money`, `buy_goods` |
| Mauritius | blink (Emtel) | `send_money`, `buy_goods` |
| Mauritius | MCB Juice | `send_money` |
| Mauritius | Pop (Bank One) | `send_money` |
| Mauritius | SBM Tag | `send_money` |
| Seychelles | Airtel Money | `send_money` |
| Seychelles | eboo | `send_money` |
| Eritrea | M-Nakfa | `send_money` |
| Nigeria | MoMo PSB (MTN) | `send_money` |
| Nigeria | SmartCash (Airtel) | `send_money` |
| Nigeria | G-Kala (MoneyMaster PSB) | `send_money`, `buy_goods` |
| Nigeria | 9PSB | `send_money` |
| Nigeria | Hope PSBank | `send_money` |
| Nigeria | OPay | `send_money` |
| Nigeria | PalmPay | `send_money` |
| Nigeria | Paga | `send_money` |
| South Africa | MTN MoMo | `send_money` |
| South Africa | VodaPay (Vodacom) | `send_money` |
| South Africa | eWallet (FNB) | `send_money` |
| South Africa | Instant Money (Standard Bank) | `send_money` |
| South Africa | ChatWallet (Absa) | `send_money` |
| South Africa | Money Market Account (Shoprite) | `send_money` |
| Bangladesh | bKash | `send_money`, `buy_goods` |
| Bangladesh | Nagad | `send_money`, `buy_goods` |
| Bangladesh | Rocket (Dutch-Bangla Bank) | `send_money` |
| Bangladesh | upay (UCB Fintech) | `send_money` |
| Bangladesh | tap (Trust Axiata Digital) | `send_money` |
| Pakistan | easypaisa | `send_money`, `buy_goods` |
| Pakistan | JazzCash | `send_money` |
| Pakistan | UPaisa (Ufone and U Bank) | `send_money` |
| Pakistan | Konnect (HBL) | `send_money` |
| Pakistan | NayaPay | `send_money` |
| Pakistan | UBL Omni | `send_money` |
| Sri Lanka | eZ Cash (Dialog) | `send_money`, `buy_goods`, `pay_bill` |
| Sri Lanka | mCash (SLT-Mobitel) | `send_money`, `buy_goods` |
| Sri Lanka | FriMi (Nations Trust Bank) | `send_money` |
| Nepal | eSewa | `send_money` |
| Nepal | Khalti by IME | `send_money` |
| Nepal | Moru (Pay Nep) | `send_money` |
| Nepal | Namaste Pay (Nepal Digital Payments Company) | `send_money` |
| Bhutan | eTeeru (TashiCell) | `send_money` |
| Bhutan | MyPay (Bhutan National Bank) | `send_money` |
| Bhutan | goBoB (Bank of Bhutan) | `send_money` |
| Bhutan | B-Ngul (Bhutan Telecom) | `send_money` |
| Maldives | m-Faisaa (Ooredoo) | `send_money` |
| Maldives | DhiraaguPay | `send_money` |
| Maldives | Swipe (Bank of Maldives) | `send_money`, `buy_goods` |
| Afghanistan | ATOMA Pay | `send_money`, `buy_goods` |
| Afghanistan | e& money (Etisalat) | `send_money`, `buy_goods` |
| Afghanistan | My Money (Afghan Wireless) | `send_money` |
| Afghanistan | HesabPay | `send_money` |
| India | FinoPay (Fino Payments Bank) | `send_money` |
| India | MobiKwik | `send_money` |
| India | Airtel wallet (Airtel Payments Bank) | `send_money` |
| Iran | Iran Wallet (Shaparak) | `send_money` |
| Iran | JibJet (Irancell) | `send_money` |
| Cambodia | TrueMoney | `send_money` |
| Cambodia | Asia Weiluy | `send_money` |
| Cambodia | eMoney (Metfone) | `send_money` |
| Indonesia | GoPay | `send_money` |
| Indonesia | OVO | `send_money` |
| Indonesia | DANA | `send_money` |
| Indonesia | LinkAja | `send_money` |
| Indonesia | ShopeePay | `send_money` |
| Indonesia | i.saku | `send_money` |
| Indonesia | AstraPay | `send_money` |
| Laos | Umoney | `send_money` |
| Laos | M-Money | `send_money` |
| Laos | MSP | `send_money` |
| Malaysia | Touch 'n Go eWallet | `send_money` |
| Malaysia | GrabPay | `send_money` |
| Malaysia | ShopeePay | `send_money` |
| Malaysia | BigPay | `send_money` |
| Malaysia | Kiple | `send_money` |
| Myanmar | KBZPay | `send_money` |
| Myanmar | WavePay | `send_money` |
| Myanmar | AYA Pay | `send_money` |
| Myanmar | OK$ | `send_money`, `buy_goods` |
| Myanmar | MytelPay | `send_money` |
| Philippines | GCash | `send_money` |
| Philippines | Maya | `send_money` |
| Philippines | ShopeePay | `send_money` |
| Philippines | Coins.ph | `send_money` |
| Philippines | PalawanPay | `send_money` |
| Singapore | GrabPay | `send_money` |
| Singapore | ShopeePay | `send_money` |
| Singapore | Dash | `send_money` |
| Singapore | DBS PayLah! | `send_money` |
| Thailand | TrueMoney Wallet | `send_money` |
| Thailand | ShopeePay | `send_money` |
| Viet Nam | MoMo | `send_money` |
| Viet Nam | Viettel Money | `send_money` |
| Viet Nam | Zalopay | `send_money` |
| Viet Nam | ShopeePay | `send_money` |
| Timor-Leste | Mosan | `send_money` |
| Brunei Darussalam | MyDST Wallet | `send_money` |
| Iraq | Zain Cash | `send_money` |
| Jordan | Orange Money | `send_money` |
| Jordan | Zain Cash | `send_money` |
| Qatar | Ooredoo Money | `send_money` |
| Turkey | Paycell | `send_money` |
| United Arab Emirates | etisalat money | `send_money` |
| United Arab Emirates | du Pay | `send_money` |
| Yemen | ONE Cash | `send_money` |
| Kazakhstan | Qplus | `send_money` |
| Kyrgyzstan | O!Dengi | `send_money` |
| Tajikistan | MegaFon Life | `send_money` |
| Armenia | Telcell Wallet | `send_money` |
| Armenia | MobiDram | `send_money` |
| Azerbaijan | m10 | `send_money` |
| Azerbaijan | MPAY | `send_money` |
| Lebanon | Whish Money | `send_money` |
| Syria | Syriatel Cash | `send_money`, `buy_goods` |
| Bahrain | stc pay BH | `send_money` |
| Israel | PayBox | `send_money` |
| Oman | Thawani Pay | `send_money` |
| Dominican Republic | Billet | `send_money` |
| Haiti | MonCash | `send_money` |
| Haiti | Natcash | `send_money` |
| Belize | DigiWallet | `send_money` |
| Honduras | TENGO | `send_money` |
| Bolivia | Tigo Money | `send_money` |
| Guyana | MMG | `send_money` |
| Paraguay | Tigo Money | `send_money` |
| Fiji | MyCash | `send_money` |
| Fiji | M-PAiSA | `send_money` |
| Solomon Islands | M-SELEN | `send_money` |
| Vanuatu | MyCash | `send_money` |
| Vanuatu | M-VATU | `send_money` |
| Cook Islands | E-Moni | `send_money` |
| Samoa | MyCash | `send_money` |
| Samoa | M-Tala | `send_money` |
| Tonga | MyCash | `send_money` |
| Moldova | moldcell money | `send_money` |
| Russia | ЮMoney | `send_money` |
| Togo | Mixx by Yas | `send_money` |
| Togo | Flooz | `send_money` |
| Malawi | Airtel Money | `send_money` |
| Malawi | TNM Mpamba | `send_money` |
| China | 和包 | `send_money` |
| China | 微信支付 (WeChat Pay) | `send_money` |
| Japan | PayPay | `send_money` |
| Bahamas | Cash N Go | `send_money` |
| Peru | Bim | `send_money` |
| Hong Kong | AlipayHK | `send_money` |

Each journey's source, from the provider's own pages, is in [docs/data-sources.md](docs/data-sources.md). Where a provider publishes no rule for a field, the field has none, so a real payment is never refused on a guess. Where a provider shows a service works but publishes no prompts, as in Rwanda and Burundi, the fields are the same provider's, or a sister service's, from a country already listed.

## Phone numbers

A phone number is checked with Google's libphonenumber, through laravel-country-utils, against the service's country and telcos:

| The number | Answer |
|---|---|
| A mobile number of the service's telco | valid, in E.164, such as `+254712345678` |
| A mobile number of another telco | valid, with the warning `other_telco`: people keep their number when they change network |
| The length of the country's mobile numbers, in a range Google's data doesn't have yet | valid, with the warning `unknown_prefix`: telcos get new ranges before the data has them |
| A landline, a toll-free number, a wrong length or another country's number | invalid, `invalid_number` |

Warnings never stop the user.

## In Laravel

```php
use Outafrica\Momo\Facades\Momo;

Momo::options('KE', 'KES', 'pay_bill');   // M-PESA and T-Kash, with the fields each needs
Momo::check('ke.mpesa', 'pay_bill', 'business', '888 880');   // an Answer
Momo::countries('send_money');            // ['AE', 'AF', 'AM', 'AO', 'AZ', 'BD', 'BF', 'BH', 'BI', 'BJ', 'BN', 'BO', 'BS', 'BT', 'BW', 'BZ', 'CD', 'CF', 'CG', 'CI', 'CK', 'CM', 'CN', 'DJ', 'DO', 'DZ', 'EG', 'ER', 'ET', 'FJ', 'GA', 'GH', 'GM', 'GN', 'GQ', 'GW', 'GY', 'HK', 'HN', 'HT', 'ID', 'IL', 'IN', 'IQ', 'IR', 'JO', 'JP', 'KE', 'KG', 'KH', 'KM', 'KZ', 'LA', 'LB', 'LK', 'LR', 'LS', 'LY', 'MA', 'MD', 'MG', 'ML', 'MM', 'MR', 'MU', 'MV', 'MW', 'MY', 'MZ', 'NA', 'NE', 'NG', 'NP', 'OM', 'PE', 'PH', 'PK', 'PY', 'QA', 'RU', 'RW', 'SB', 'SC', 'SD', 'SG', 'SL', 'SN', 'SO', 'SS', 'ST', 'SY', 'SZ', 'TD', 'TG', 'TH', 'TJ', 'TL', 'TN', 'TO', 'TR', 'TZ', 'UG', 'VN', 'VU', 'WS', 'YE', 'ZA', 'ZM', 'ZW']
```

A validation rule for form requests fails only when the value isn't valid, so a warning never blocks:

```php
$request->validate([
    'phone' => ['required', 'momo:ke.mpesa,send_money,phone'],
    'business' => ['required', 'momo:ke.mpesa,pay_bill,business'],
]);

// Or as a rule object:
use Outafrica\Momo\Rules\Field;
['till' => [new Field('ke.mpesa', 'buy_goods', 'till')]];
```

The messages are translatable: publish them with `php artisan vendor:publish --tag=momo-lang`.

`php artisan momo:report` lists the data entries not checked against their source for over a year. It is for developers; answers never warn about the data's age.

## In Rust and Go

```rust
let options = laravel_momo::options("KE", "KES", "pay_bill")?;
let answer = laravel_momo::check("ke.mpesa", "send_money", "phone", "0712 345678")?;
```

```go
options, err := momo.Options("KE", "KES", momo.JourneyPayBill)
answer, err := momo.Check("ke.mpesa", momo.JourneySendMoney, "phone", "0712 345678")
```

An unknown country, currency, journey, service or field is a programming mistake: PHP throws, and Rust and Go return an error.

## Documentation

- [Answers](docs/answers.md): what options and checks give, in every language.
- [The data files](docs/data-file.md), and [their sources](docs/data-sources.md).
- [Shared cases](e2e/README.md) that PHP, Rust and Go all pass.
- [Assurance case](docs/assurance-case.md): why the package is safe to put in front of users.
- [Releasing](RELEASING.md).

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md). Security problems go to [SECURITY.md](SECURITY.md), not to issues.

## License

MIT. See [LICENSE](LICENSE).
