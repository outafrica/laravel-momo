# Data sources

Every entry in `data/` names its source and the day it was last checked. This page lists the sources each country uses, and whether the maintainer has approved them. No country's entries ship until its sources are approved here.

A source must be the provider's own published document: its website, terms, developer documentation or tariff guide. Never a payment gateway's site, and never scraped. Phone numbers, countries and currencies aren't sourced here: they come from [laravel-country-utils](https://github.com/outafrica/laravel-country-utils), which takes phone data from Google's libphonenumber.

Where a provider documents no rule for a field, the entry uses the loosest rule its documents allow, usually none, so a real payment is never refused because a rule was guessed.

## Kenya

**Status:** M-PESA, Airtel Money and T-Kash approved by the maintainer on 2026-12-18; Equitel not ready. Every source below was read on the provider's site on 2026-12-18.

The telco names are those Google's phone data gives Kenya's numbers, which laravel-country-utils' `carrier` returns.

### M-PESA (`ke.mpesa`)

Provider Safaricom. Telco `Safaricom`. Currency KES: Safaricom documents no M-PESA wallet in Kenya holding another currency.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone No." | `name_check`: "Another message will pop up with the name of the person" | [M-PESA transactions](https://www.safaricom.co.ke/main-mpesa/m-pesa-services/transactions) |
| `pay_bill` | Lipa na M-PESA Pay Bill | `business` business number "Business Number", digits; `account` account reference "Account Number", at most 20 characters | `name_check`: Hakikisha "will also apply when customers are making payments to Lipa Na M-PESA (PayBill option)" | [Lipa na M-PESA](https://www.safaricom.co.ke/main-mpesa/m-pesa-services/lipa-na-m-pesa/pay-online); [Hakikisha](https://www.safaricom.co.ke/media-center-landing/press-releases/safaricom-introduces-hakikisha-feature-to-m-pesa); [Daraja](https://developer.safaricom.co.ke/apis/MpesaExpressSimulate) |
| `buy_goods` | Buy Goods | `till` till number "Till Number", digits | none documented | [Lipa na M-PESA](https://www.safaricom.co.ke/main-mpesa/m-pesa-services/lipa-na-m-pesa/pay-online) |
| `pay_business_phone` | Pochi La Biashara | `phone` "merchant's Phone Number" | none documented | [Lipa na M-PESA](https://www.safaricom.co.ke/main-mpesa/m-pesa-services/lipa-na-m-pesa/pay-online) |
| `top_up` | M-PESA Express | `phone` | none | [Daraja, M-Pesa Express](https://developer.safaricom.co.ke/apis/MpesaExpressSimulate) |

- **Number lengths:** Safaricom publishes no length for business or till numbers. Daraja only requires digits ("Must be a valid short code"), so neither has a length rule.
- **Account number:** Daraja's C2B simulator allows 20 characters ("Bill Reference No. must not exceed 20 characters"), its M-Pesa Express one 12 ("Account Reference must not exceed 12 characters long"). A customer paying a bill types the C2B reference, so `pay_bill` takes the looser 20. No character rule is documented.
- **Pochi La Biashara** is a business's own M-PESA wallet on its owner's line. Customers pay it under Lipa na M-PESA, or Send Money, by entering the "merchant's Phone Number", so its journey is `pay_business_phone`.

### Airtel Money (`ke.airtel_money`)

Provider Airtel Money Kenya. Telco `Airtel`. Currency KES.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money To Any Network | `phone` "Recipient Mobile Number" | none documented | [Getting started](https://www.airtelmoney.ke/gettingstarted) |
| `buy_goods` | Buy Goods with Airtel Money Till | `till` till number "Till number" | none documented | [Buy goods and pay bill](https://www.airtelmoney.ke/buygood_and_paybill) |

- **Till number:** Airtel publishes no length or character rule, so the field has none.
- **Left out:**
  - `pay_bill`: Airtel's page names Paybill but gives no steps or fields.
  - `top_up`: Airtel's collection API documents are behind a developer login.

### T-Kash (`ke.tkash`)

Provider Telkom Kenya. Telco `Telkom`. Currency KES.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone Number" | none: Telkom's FAQ promises "recipient details", not a name | [Send Money](https://telkom.co.ke/t-kash/t-kash-personal/t-kash-sending-money/) |
| `pay_bill` | T-kash Paybill | `business` business number "Paybill Number", digits; `account` account reference "Account" | none documented | [T-kash Paybill](https://telkom.co.ke/t-kash/t-kash-business/t-kash-pay-bills/) |
| `buy_goods` | T-kash Till | `till` till number "Till Number" | none documented | [Buy Goods](https://telkom.co.ke/t-kash/t-kash-personal/buy-goods/) |

- **Paybill numbers** are "currently 6 digits". "Currently" means Telkom may lengthen them, so the field requires digits but no length.
- **Account and till numbers:** "The company defines their clients accounts", so the account field has no rule. Telkom gives none for till numbers either.
- **Left out:** `top_up`. Telkom documents no prompt a business can push to a customer's phone.

### Equitel (`ke.equitel`)

**Not ready.** Equity's sites ask for a CAPTCHA before showing a page, so none of its documents has been read yet.

- **Telcos:** Equitel runs on Airtel's network. Google's data gives its 0763–0766 numbers to `Airtel` and its 0124 range to `Finserve`, Equity's telecoms company, so its entry would list both.
- **Its sources to read:**
  - [equitel.com: send money](https://equitel.com/my-money/send-money)
  - [Pay with Equity](https://equitygroupholdings.com/ke/pay-send-money/sme-pay-with-equity)
  - [Jenga: Equitel STK/USSD push](https://developer.jengahq.io/api-explorer/receive-money/equitel-stk-ussd-push/Equitel-stk-ussd-push)
