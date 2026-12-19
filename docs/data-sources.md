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

## Tanzania

**Status:** M-Pesa, Airtel Money, Mixx by Yas, HaloPesa, T-Pesa and AzamPesa approved by the maintainer on 2026-12-18, with two changes: Mixx's business numbers have no length rule, and M-Pesa's send money has no name check. Every source below was read on the provider's site on 2026-12-18.

The telco names are those Google's phone data gives Tanzania's numbers, which laravel-country-utils' `carrier` returns.

### M-Pesa (`tz.mpesa`)

Provider Vodacom Tanzania. Telco `Vodacom`. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Enter phone number" | none documented | [Customer Guide 2022, Edition 3](https://vodacom.co.tz/uploads/CUSTOMER_EN_eb1ec50414.pdf) |
| `buy_goods` | Lipa Kwa Simu ("Pay by M-Pesa", "Pay by phone") | `till` till number "Enter Lipa Number" | none documented | [Lipa Kwa Simu](https://vodacom.co.tz/lipa-kwa-simu) |

- **Number lengths:** Vodacom publishes no length or character rule for Lipa numbers, so the field has none.
- **Lookups:** the customer guide tells payers to "Confirm the number and name you want to send money to", but no page says the name is shown, so send money has no name check. Lipa Kwa Simu has none documented: the guide's "Confirm the M-Pesa agent till number and name" covers withdrawals, not payments.
- **Left out:**
  - `pay_bill`: Vodacom's [Business payment](https://vodacom.co.tz/business-payment) page describes C2B collection accounts but gives no steps or fields for the payer. The customer guide only names "Pay bill via M-Pesa" in a list of points-earning services.
  - `pay_business_phone`: the Lipa Kwa Simu page has a privacy supplement for Pochi la Biashara, "the service that enables SMSEs to collect payment services through your M-Pesa numbers". It gives no steps or fields for the payer, so the journey has no source yet.
  - `top_up`: M-Pesa's developer documents at openapiportal.m-pesa.com are behind a developer login.

### Airtel Money (`tz.airtel_money`)

Provider Airtel Money Tanzania. Telco `Airtel`. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Send to Phone Number" | none documented | [Smart Banking with Airtel Money](https://www.airtel.co.tz/airtelmoney/howItWork) |
| `pay_bill` | Make Payment | `business` business number "Enter Business Number"; `account` account reference "Enter reference number" | none documented | [Lipa Ada kwa Airtel Money](https://www.airtel.co.tz/lipa-ada-kwa-airtel-money) |
| `buy_goods` | Lipa Kwa Simu ("Pay by Phone All Networks") | `till` till number "Enter Airtel Pay Number" | none documented | [Lipa kwa simu mitandao yote](https://www.airtel.co.tz/LIPA-KWA-SIMU-MITANDAO-YOTE) |

- **Number lengths:** Airtel publishes no length or character rule for business, pay (Lipa) or reference numbers, so the fields have none.
- **Pay bill** is documented only on the school-fees page: "Select 4 Enter Business Number", "Enter School Paybill number", then "Enter reference number (Student ID or Name and Grade)". The menu step is the general one, but the page is about schools.
- **Send money:** Airtel's page gives the menu option but no prompt for the number itself, so the field label comes from the menu option.
- **Left out:**
  - `pay_business_phone`: Airtel documents no way to pay a business by its phone number.
  - `top_up`: Airtel's developer portal (developers.airtel.africa) sends every documentation page to a country login.

### Mixx by Yas (`tz.mixx`)

Provider Yas, formerly Tigo Pesa. Telco `Yas`. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Enter receiver number" | `name_check`: "A page will appear displaying the receiver's name" (Super App only) | [Send and receive money](https://mixx.co.tz/consumers/send-and-receive-money-with-mixx-by-yas/) |
| `pay_bill` | Pay Bills | `business` business number "Enter Business Number", digits; `account` account reference "Enter the reference number" | none documented | [Bill payments](https://mixx.co.tz/consumers/bill-payments/) |
| `buy_goods` | Lipa Kwa Simu | `till` till number "Enter Merchant number" | none: the page says "Verify the merchant information", not a name | [Lipa Kwa Simu](https://mixx.co.tz/consumers/lipa-kwa-simu-for-consumer/) |

- **Business numbers:** the page says "enter your billers' the 6 digits business number". The field requires digits but no length, so a real payment is never refused if Mixx lengthens its numbers. In the Super App, payers can also search for a biller by name instead.
- **Reference and merchant numbers:** Mixx publishes no length or character rule for either, so neither field has one.
- **Name check:** only the Super App shows the receiver's name. The page's USSD steps say nothing about it.
- **Left out:**
  - `pay_business_phone`: Mixx documents no way to pay a business by its phone number.
  - `top_up`: the [Collection services](https://mixx.co.tz/corporate/collection-services/) page mentions "Platform Integration" but links no developer documents and describes no payment prompt.

### HaloPesa (`tz.halopesa`)

Provider Viettel Ecommerce Limited (HaloPesa), Halotel. Telco `Viettel`. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send and receive money ("send to HaloPesa") | `phone` (no prompt named) | none documented | [HaloPesa services](https://www.halopesa.co.tz/services) |

- **Send money:** HaloPesa's page gives only the menu path, Select "1" to send money, then "1 send to HaloPesa". It names no prompt for the number, so the field has no provider label.
- **Left out:**
  - `buy_goods`: the page names merchant payments, "HaloPesa Nilipe Kwa simu", but gives no steps or fields.
  - `pay_bill`: the page names Pay Bill and lists billers but gives no steps or fields. Halotel's [payment guideline](https://halotel.co.tz/payment-guideline/) covers paying only Halotel's own HaloFiber bill, so it can't stand for pay bill in general.
  - `pay_business_phone` and `top_up`: HaloPesa documents neither.

### T-Pesa (`tz.tpesa`)

Provider TTCL. Telco `Tanzania Telecom`. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send money | `phone` "Enter Recipient Mobile Number" | none documented | [Getting started with T-PESA](https://www.ttcl.co.tz/get-started-t-pesa) |
| `buy_goods` | Lipa kwa T-PESA ("Pay by T-PESA") | `till` till number "Enter Lipa number" | none documented | [Lipa kwa T-PESA](https://www.ttcl.co.tz/t-pesa-lipa) |

- **Lipa numbers:** TTCL publishes no length or character rule, so the field has none.
- **Left out:**
  - `pay_bill`: payers choose a biller from a menu (LUKU, N-CARD and others), and [Government payments](https://www.ttcl.co.tz/government-payments) asks for a "Control Number" under a fixed menu option. Neither asks for a business number. See [Bill payments](https://www.ttcl.co.tz/bill-payments).
  - `pay_business_phone` and `top_up`: TTCL documents neither.

### AzamPesa (`tz.azampesa`)

Provider AzamPesa Tanzania Limited. No telco: "It is not tied to a specific mobile network", so `telcos` is empty and no number gets the `other_telco` warning. Currency TZS.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Enter the recipient's AzamPesa registered number" | none documented | [Send & withdraw money](https://azampesa.co.tz/en/sending-cash-out) |
| `buy_goods` | Lipa Hapa | `till` till number "Enter the AzamPesa Lipa Number" | `name_check`: "Verify the business name, then enter your PIN" | [Lipa Hapa](https://azampesa.co.tz/en/lipa-hapa-na-azampesa) |

- **Wallets:** AzamPesa is a wallet any phone number can register, so the payee's number can be on any network. Its USSD menu, though, is "Via Tigo, TTCL or Airtel" only. App users on other networks can still pay.
- **Lipa numbers:** AzamPesa publishes no length or character rule, so the field has none. The same page also calls it the "business number".
- **Left out:**
  - `pay_bill`: [Bill payments](https://azampesa.co.tz/en/bill-payments) has payers "select Company" from a list, then "Enter Reference Number". There is no business number to type, so it doesn't fit `pay_bill`.
  - `pay_business_phone` and `top_up`: AzamPesa documents neither. Its business pages link no developer documents.
