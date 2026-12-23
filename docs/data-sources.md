# Data sources

Every entry in `data/` names its source and the day it was last checked. This page lists the sources each country uses, and whether the maintainer has approved them. No country's entries ship until its sources are approved here.

A source must be the provider's own published document: its website, terms, developer documentation or tariff guide. Never a payment gateway's site, and never scraped. Phone numbers, countries and currencies aren't sourced here: they come from [laravel-country-utils](https://github.com/outafrica/laravel-country-utils), which takes phone data from Google's libphonenumber.

Where a provider documents no rule for a field, the entry uses the loosest rule its documents allow, usually none, so a real payment is never refused because a rule was guessed.

Where a provider's own pages show a service works but don't publish its prompts, the journey takes its fields from the same provider's journey in a country already listed, unless what the new country does publish differs: the maintainer's rule of 2026-12-19. A sister service of the same group, such as Viettel's Lumicash and HaloPesa, counts as the same provider. Its source is still the new country's own page that shows the service, and the source's note names the journey the fields come from.

Every `buy_goods` journey's label is "Buy Goods", whatever the provider calls it, so apps show the same journey the same way: the maintainer's decision on 2026-12-19. The tables below keep each provider's own name for it, so payers' menus can be matched to it.

## Kenya

**Status:** M-PESA, Airtel Money and T-Kash approved by the maintainer on 2026-12-18; Equitel on 2026-12-19. Every source below was read on the provider's site on 2026-12-18, except Equitel's, read on 2026-12-19.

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

**Status:** approved by the maintainer on 2026-12-19, when Equitel's site no longer asked for a CAPTCHA. Its sources were read on 2026-12-19.

Provider Finserve Africa, Equity's telecoms company. Telcos `Airtel` and `Finserve`: Equitel runs on Airtel's network, and Google's data gives its 0763–0766 numbers to `Airtel` and its 0124 range to `Finserve`. Currency KES.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | none documented | [Equitel FAQs](https://equitel.com/faqs/); [Send Money](https://equitel.com/my-money/send-money) | Equitel's own pages |
| `buy_goods` | Buy Goods (Pay for goods & services) | `till` "Till number" | none documented | [Pay with Equity](https://equitygroupholdings.com/ke/pay-send-money/sme-small-business/payment-services/pay-with-equity/) | Equity's own steps |

- **Send money:** money sent to an Equitel line is sent to "the recipient's mobile phone number"; the Send Money page offers free Equitel to Equitel transfers. An Equitel line is tied to an Equity bank account.
- **Pay for goods & services:** "Equitel: Menu > My Money > Pay for goods & services", to "one merchant Till Number". No format is published, so the number has no rule. M-PESA and Airtel Money users pay an Equity till through Paybill 247247, which their own `pay_bill` journeys already cover.
- **Left out:** `pay_bill` (nothing typed is shown); `top_up`: the only source is Equity's Jenga developer site, which refused this browser, so it wasn't read; `pay_business_phone` (nothing found).

## Tanzania

**Status:** M-Pesa, Airtel Money, Mixx by Yas, HaloPesa, T-Pesa and AzamPesa approved by the maintainer on 2026-12-18, with two changes: Mixx's business numbers have no length rule, and M-Pesa's send money has no name check. Every source below was read on the provider's site on 2026-12-18, except Equitel's, read on 2026-12-19.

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

## Uganda

**Status:** MTN MoMo and Airtel Money approved by the maintainer on 2026-12-19, with these decisions: MTN's merchant codes are digits with no length rule; the reason both providers ask for is a required `reason` field; every `buy_goods` is labelled "Buy Goods"; each service keeps its telco, so another network's number gets the `other_telco` warning. Every source below was read on the provider's site on 2026-12-19.

The telco names are those Google's phone data gives Uganda's numbers, which laravel-country-utils' `carrier` returns.

### MTN MoMo (`ug.mtn_momo`)

Provider MTN Mobile Money Uganda. Telco `MTN`. Currency UGX.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Enter Recipient's Phone Number"; `reason` "Enter Reason for sending" | none documented | [Customer](https://www.mtn.co.ug/momo/customer/) |
| `buy_goods` | Pay with MOMO, MoMoPay ("Option 1: Merchant Code") | `till` merchant code "Enter the merchant code provided", digits | none: the page says only "Confirm the details", not a name | [Pay with MOMO](https://www.mtn.co.ug/momo/pay-with-momo/); [MoMoPay FAQs](https://www.mtn.co.ug/helppersonal/momopay/); [Merchant](https://www.mtn.co.ug/momo/merchant/) |

- **Send money:** the steps are "Dial *165#", "Select Send Money", "Choose to send Money to a Mobile User", then the number, the amount and "Enter Reason for sending". The page says nothing about skipping the reason, so it is required. MTN publishes no rule for it, so it has none.
- **Other networks:** the page says money can also go to a number "on MTN or another network", by a secret code the receiver cashes at an agent. That way has no number to type, so the `phone` field is for MoMo wallets, and a number another telco was given gets the `other_telco` warning. It never blocks.
- **Merchant codes:** the FAQs say merchant premises display "a 6 digit merchant code", and the merchant page calls it "a 6-digit unique number". The field requires digits but no length, so a real payment is never refused if MTN lengthens its codes.
- **Lookups:** no MTN page says the recipient's or merchant's name is shown before the payer confirms. The send money steps go straight from the reason to "Confirm Enter PIN Code".
- **Left out:**
  - `pay_bill`: billers such as KCCA, URA and schools are picked from a menu, then a reference is typed. There is no business number to type, so it doesn't fit `pay_bill`, as with AzamPesa in Tanzania.
  - `pay_business_phone`: MTN documents payments to merchants only by merchant code.
  - `top_up`: MTN Uganda's [MTN Open API FAQ](https://www.mtn.co.ug/helppersonal/mtn-open-api/) names RequestToPay and points to momodeveloper.mtn.com, whose documentation shows only its menu and "Sign in" without an account.

### Airtel Money (`ug.airtel_money`)

Provider Airtel Money Uganda. Telco `Airtel`. Currency UGX.

Airtel Uganda's Airtel Money site is [airtelmoney.ug](https://www.airtelmoney.ug/), linked from airtel.co.ug. The airtel.co.ug pages found by search refuse every reader (403), but airtelmoney.ug reads normally. It was read in a browser without signing in, declining optional cookies.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Enter the phone number (person you are sending to)" | none documented | [Getting started](https://www.airtelmoney.ug/getting_started) |
| `pay_bill` | Pay bill ("Select Other") | `business` business number "Enter Business Number"; `reason` "Enter Reason" | none documented | [Getting started](https://www.airtelmoney.ug/getting_started), Bill Payment |

- **Send money:** the steps are "*185# > 1. Send Money", then the number, the amount and the PIN. The page's fee table has a column for "Sending to MTN", and its Q&A says money can go "to any phone owner or user in Uganda". Airtel keeps its telco, so an MTN number gets the `other_telco` warning, which never blocks.
- **Pay bill:** documented under Bill Payment for Total and Mo Gas stations: "Select Pay bill", "Select Other", "Enter Business Number", then the amount and "Enter Reason". The examples are fuel stations, but "Other" is pay bill's general entry. Billers with their own menu entry (water, UMEME, pay TV, school fees) are picked from a menu, so they aren't `pay_bill`.
- **Business numbers and reasons:** Airtel publishes no length or character rule for either, so neither field has one. The page says nothing about skipping the reason, so it is required.
- **Left out:**
  - `buy_goods`: Airtel Money Pay's [merchant FAQ](https://cdn-webportal.airtelstream.net/website/uganda/assets/pdf/Airtel-Money-Pay-Merchant-FAQs-2026.pdf), linked from [Airtel Money Pay](https://www.airtelmoney.ug/airtelmoneypay), is written for merchants. It says each merchant gets "a seven-digit merchant code" but gives no steps or prompts for the payer, so the journey has no source yet.
  - `pay_business_phone`: Airtel documents no way to pay a business by its phone number.
  - `top_up`: Airtel's developer portal sent every documentation page to a country login for Kenya and Tanzania.

### Not included

- **Wave (Wave Transfer Limited):** it operates in Uganda, but its only Uganda document, its [terms](https://wave.com/en/terms_ug), gives no steps, prompts or merchant payments.
- **Lyca Money:** not launched. LycaMobile's site documents no mobile money service.
- **M-Sente (UTL):** no current UTL page documents it.
- **Africell Money:** Africell left Uganda in 2021.

## Rwanda

**Status:** MTN MoMo and Airtel Money approved by the maintainer on 2026-12-19, under the rule above: neither provider publishes the prompts for sending money in Rwanda, and MTN publishes none for MoMoPay, so those journeys take their fields from Uganda's. Every source below was read on 2026-12-19: first in Claude's built-in browser, then again in the maintainer's Chrome, which reached airtelmoney.rw where the first browser couldn't.

The telco names are those Google's phone data gives Rwanda's numbers: Airtel (072, 073), KtRN (077) and MTN (078, 079).

### MTN MoMo (`rw.mtn_momo`)

Provider Mobile Money Rwanda, "MTN Rwanda's FinTech subsidiary". Telco `MTN`. Currency RWF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending", optional | none documented | [MoMo Tarrifs](https://www.mtn.co.rw/momo-tarrif/) | MTN Uganda's `send_money` |
| `buy_goods` | MoMoPay | `till` "Merchant Code", digits | none documented | [Half-year results](https://www.mtn.co.rw/newsabout/mtn-rwandacell-plc-half-year-financial-results/) | MTN Uganda's `buy_goods` |

- **Send money:** the tariffs say "Fees per transfer, paid by the sender. Receiving money is free.", with a column for sending to MTN numbers and one for other wallets or banks via eKash. The [MoMo App](https://www.mtn.co.rw/momo-app/) page has "Send money" as a heading, with no steps.
- **Reason:** MTN Uganda asks for one, but nothing in Rwanda shows it, so it is optional here and a payer is never held up by a prompt Rwanda may not have.
- **MoMoPay:** MTN's half-year results count 682,000 active merchants, and its news says customers pay "via their MoMoPay codes". The [MoMo Pay FAQs](https://www.mtn.co.rw/helppersonal/momo-pay/) cover only fees. No code length is published, so the field requires digits but no length.
- **Left out:** `pay_bill` (the MoMo App's billers, RRA, WASAC, REG and Startimes, are picked from a menu, with an account or meter number); `pay_business_phone` and `top_up` (nothing found).

### Airtel Money (`rw.airtel_money`)

Provider Airtel Money Rwanda. Telco `Airtel`. Currency RWF.

Airtel Rwanda's Airtel Money site is [airtelmoney.rw](https://airtelmoney.rw/), linked from airtel.co.rw's "AIRTEL MONEY" menu. Its FAQ still covers Tigo Cash, which merged into Airtel.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send money | `phone` "Phone number" | none documented | [FAQs](https://airtelmoney.rw/faq); [About Airtel Money](https://airtelmoney.rw/about_airtelmoney) | Airtel Uganda's `send_money` |
| `buy_goods` | Merchant Payment, "Pay Business" | `till` "Merchant code", digits | none documented | [FAQs](https://airtelmoney.rw/faq), 8. Merchant Payment | Rwanda's own steps |

- **Send money:** money can go "to other Airtel Money/Tigo Cash customers and other networks in Rwanda". The only steps with a recipient prompt are for sending to Tanzania or Congo, so the field is Airtel Uganda's.
- **Merchant payment:** "Dial *500#", "Select Option 4: Payments", "Select Option 2: Pay Business", "Enter the Merchant code", "Enter Amount", "Enter Pin". `*500#` is Tigo Cash's menu; airtel.co.rw now advertises `*182*8*1#` for paying merchants. Only the prompt is used. No code length is published, so none is set.
- **Left out:** `pay_bill` (billers are picked from a menu, "Choose your Biller", then a reference: Airtel Uganda's typed business number doesn't carry over); `pay_business_phone` and `top_up` (nothing found).

### Other networks

Both providers say money can go to other networks. Each service keeps its telco, so another network's number, including KtRN's, gets the `other_telco` warning. It never blocks.

### Not checked

KtRN as a mobile money provider; the National Bank of Rwanda's list of licensed payment service providers.

## Burundi

**Status:** Lumicash's send money approved by the maintainer on 2026-12-19; Lumicash's merchant payments and EcoCash not ready. Every source below was read on the provider's site on 2026-12-19.

Burundi's numbers have eight digits and no trunk 0. The telco names are those Google's phone data gives them: Lumitel (6x), Leo (29, 71, 72, 76, 79), Smart Mobile (75, 78) and Onatel (77).

### Lumicash (`bi.lumicash`)

Provider Lumitel S.A., part of Viettel, as Halotel is in Tanzania. Telco `Lumitel`. Currency BIF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send money to any Lumitel customer | `phone` "Phone number" | none documented | [Lumicash](https://lumitel.bi/package-vas/1629461669794) | HaloPesa Tanzania's `send_money` |

- **Send money:** the page lists "Send money to any Lumitel customer", says to dial *163# and follow the instructions, and has a transfer tariff for registered and unregistered receivers. It names no prompts. HaloPesa's send money, another Viettel service, is a phone number with no named prompt, so Lumicash's is too.
- **Other networks:** the page names only Lumitel customers. Lumicash keeps its telco, so another network's number gets the `other_telco` warning. It never blocks.
- **Left out:**
  - `buy_goods`: the page lists "Pay merchants" and a merchant payment tariff, but no steps or fields, and no Viettel service here documents a merchant field to take one from.
  - `pay_bill`: OBR and town hall payments are picked from a menu, with no business number.
  - `pay_business_phone` and `top_up`: nothing found. Lumitel's FAQ page has no Lumicash entries.

### Not included

- **EcoCash (Econet Leo):** [EcoCash Burundi](https://econet.bi/index.php/ecocash) lists bank services, WorldRemit, town hall and StarTimes payments and loans, and "composez *100#". No page documents sending to another wallet in Burundi or paying a merchant, its tariffs page is empty, and no EcoCash in another listed country has fields to take.
- **Smart Pesa (Smart Mobile)** and **Onatel:** no current page found.

### Not checked

The Bank of the Republic of Burundi's list of licensed e-money issuers, which isn't published online.

## South Sudan

**Status:** MTN MoMo and m-GURUSH approved by the maintainer on 2026-12-19, with m-GURUSH holding South Sudanese pounds and US dollars. Every source below was read on the provider's site on 2026-12-19.

South Sudan's numbers have nine digits after a trunk 0. The telco names are those Google's phone data gives them: Zain (091), MTN (092, 099), Digitel (098), Gemtel (097), Network of the World (095) and Sudatel (012).

### MTN MoMo (`ss.mtn_momo`)

Provider MTN South Sudan. Telco `MTN`. Currency SSP.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send and receive money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending", optional | none documented | [MoMo](https://www.mtn.com.ss/momo-ss/) | MTN Uganda's `send_money` |
| `buy_goods` | Pay for goods and Services, MoMo Pay | `till` "Merchant Code", digits | none documented | [MoMo](https://www.mtn.com.ss/momo-ss/) | MTN Uganda's `buy_goods` |

- **Send money:** the page says MoMo "allows you to send and receive money, pay bills, receive money from abroad", with no steps. The reason is optional, as in Rwanda.
- **MoMo Pay:** "Pay for goods and Services", dialled on `*200*4#`. No code length is published, so the field requires digits but no length.
- **Left out:** `pay_bill` (no business number is shown; electricity tokens are a menu item); `pay_business_phone` and `top_up` (nothing found).

### m-GURUSH (`ss.mgurush`)

Provider Trinity Technologies Limited, on Zain's network. Telco `Zain`. Currencies SSP and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [FAQs](https://mgurush.com/assets/doc/m-GURUSH-FAQ-SHEET-2-1.pdf), 6; [Offerings](https://mgurush.com/offerings.html) | m-GURUSH's own steps |
| `buy_goods` | m-GURUSH Pay | `till` "Merchant Code" | none documented | [FAQs](https://mgurush.com/assets/doc/m-GURUSH-FAQ-SHEET-2-1.pdf), 8 and 18 | m-GURUSH's own steps |

- **Send money:** "dial *355#, select Send Money and enter details such as phone number and amount". The FAQ is a PDF whose text only some readers can extract.
- **m-GURUSH Pay:** "select m-GURUSH Pay, enter the Merchant Code displayed at the shop/ service point". Merchants get "a unique merchant code". No format is published, so the code has no rule.
- **Currencies:** the [customer page](https://mgurush.com/customer.html) says customers "Manage your money in both South Sudanese pounds (SSP) and US dollars (USD)". The older FAQ says "All in South Sudanese Pounds"; the maintainer chose the current page. A dollar option is `international`, as for any foreign currency a wallet holds.
- **Left out:** `pay_bill` (option 8 of `*355#`, but no page says what is typed); `pay_business_phone` and `top_up` (nothing found).

### Not included

- **DigiCash (Digitel):** news and the Bank of South Sudan's pages show it runs, but no DigiCash page of its own was found.
- **NilePay (on Zain):** only launch coverage from 2019; no current page of its own.
- Gemtel, Network of the World and Sudatel: no mobile money found.

### Not checked

The Bank of South Sudan's register of e-money issuers, which isn't published online.

## DR Congo

**Status:** M-Pesa, Orange Money and Airtel Money approved by the maintainer on 2026-12-19, each in Congolese francs and US dollars. Every source below was read on the provider's site on 2026-12-19.

DR Congo's mobile numbers have nine digits after a trunk 0. The telco names are those Google's phone data gives them: Vodacom (081, 082, 083, 086), Orange (080, 084, 085, 089), Airtel (096 to 099) and Africell (090, 091).

The providers write in French. Field labels are English, with the French prompt quoted in each source; journey labels are the provider's own names, as everywhere else.

Every wallet holds francs and dollars. Dollars are used every day in DR Congo, but they are not the country's own currency, so a dollar option is `international`, as in South Sudan.

### M-Pesa (`cd.mpesa`)

Provider Vodacash, on Vodacom's network. Telco `Vodacom`. Currencies CDF and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Envoi Argent | `phone` "Recipient's phone number" | none documented | [Comment envoyer de l'argent](https://www.vodacom.cd/particulier/m-pesa/transferer-de-l-argent) | M-Pesa's own steps |
| `buy_goods` | Buy Goods (Achat Produit) | `till` "Till number" | none documented | [Tous les paiements par mpesa](https://www.vodacom.cd/fr/particulier/m-pesa/service-financier/mes-paiements-par-mpesa) | M-Pesa's own steps |

- **Send money:** `*1122#`, the USD or FC account, Envoi Argent, then "Insérez le numéro de Téléphone du Bénéficiaire (Vodacom ou autre réseau)". Sending to other networks is allowed, so another telco's number only warns.
- **Achat Produit:** Mes Paiements, Achat Produit, then "Entrez le numéro de la Caisse". No format is published, so the number has no rule.
- **Left out:** `pay_bill` (bills are named menu items, with nothing typed shown); `pay_business_phone` and `top_up` (nothing found).

### Orange Money (`cd.orange_money`)

Provider Orange RDC. Telco `Orange`. Currencies CDF and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Je transfère l'argent | `phone` "Recipient's number" | none documented | [Transfert d'argent](https://www.orange.cd/fr/orange-money-transfert-dargent/transferts-national.html) | Orange's own steps |

- **Send money:** `*144#`, the Franc or Dollar account, Je transfère l'argent, transfert National, then "Saisissez le numéro du bénéficiaire". The recipient's name is shown before the secret code, but no lookup is published to call.
- **Left out:** `buy_goods`: the [merchant page](https://www.orange.cd/fr/paiement-marchand.html) says to pay on `*144#` or by scanning a QR code in the app, and never says what a payer types. No Orange service is listed in another country to borrow from. `pay_bill`, `pay_business_phone` and `top_up`: nothing found.

### Airtel Money (`cd.airtel_money`)

Provider Airtel Money RDC. Telco `Airtel`. Currencies CDF and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Envoi Argent | `phone` "Phone number" | none documented | [Comment ça marche](https://www.airtelmoney.cd/howItWork) | Airtel Uganda's `send_money` |
| `buy_goods` | Buy Goods (Paiement marchands) | `till` "Till number" | none documented | [Paiement marchands](https://www.airtelmoney.cd/paiement-marchands) | Airtel's own steps |

- **Send money:** `*501#`, 1 for USD or 2 for CDF, Envoi Argent, to Airtel Money or to other networks, then "suivre les instructions". No prompts are published, so the field is Airtel Uganda's. The [interoperability page](https://www.airtel.cd/airtelmoney/interopearbilite-avec-orange-money-m-pesa) lists the Orange and M-Pesa prefixes it accepts.
- **Paiement marchands:** Paiements, Paiement factures, Payer Facture, with the shop's "numéro caisse". No format is published, so the number has no rule. A cashier can also start the payment, leaving only a PIN to type.
- **Left out:** `pay_bill` (electricity, Regideso and TV are menu items, with nothing typed shown); `pay_business_phone` and `top_up` (nothing found).

### Not included

- **Afrimoney (Africell):** africell.cd did not answer on two tries, and no DR Congo page of its own was found.
- **Wave:** licensed by the Banque Centrale du Congo in November 2026, per press reports; no service pages yet.
- Tatem Telecom and YTT: no mobile money found.

### Not checked

The Banque Centrale du Congo's register of e-money institutions, which wasn't found online. Press reports name Airtel Money, Orange Money and Vodacash (2012), Afrimobile Money (2015) and Wave (2026).

## Somalia

**Status:** EVC Plus, ZAAD and Sahal approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Somalia's mobile numbers have seven, eight or nine digits after a trunk 0, as Google's phone data gives them. The telco names are Google's: Hormuud (61, 77, 78), Telesom (63, 24, 73), Golis Telecom (90, 60, 70, 72), Somtel (62, 65, 66, 76, 79), Amtel (71, 75), Nationlink, Somali Networks and AirSom.

Most payments are in US dollars. Dollars are not the country's own currency, so a dollar option is `international`, as in South Sudan and DR Congo.

### EVC Plus (`so.evc_plus`)

Provider Hormuud Telecom. Telco `Hormuud`. Currencies USD and SOS.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [EVC Plus](https://hormuud.com/EvcPlus), How to Send Money | Hormuud's own steps |

- **Send money:** `*770#`, PIN, 4, then "Enter the phone number", the amount, and 1 to confirm.
- **Currencies:** the current pages name none. [Hormuud's blog](https://hormuud.medium.com/how-evc-plus-changed-an-entrepreneurs-business-and-life-b8104929de63) (2021) says "EVC Plus runs on the US dollar and accepts the Somali shilling."
- **Left out:** `buy_goods`: the [merchant page](https://hormuud.com/Merchant) says EVC Plus is used in-store but not what a payer types, and no Hormuud service is listed elsewhere to borrow from. `pay_bill`: bills are named, with nothing typed shown. `pay_business_phone` and `top_up`: nothing found.

### ZAAD (`so.zaad`)

Provider Telesom. Telco `Telesom`. Currency USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Dollar to personal accounts | `phone` "Mobile number" | none documented | [ZAAD Services](https://telesom.com/personal/zaad), short codes | Telesom's own short code |
| `buy_goods` | Buy Goods (Send Dollar to Merchant accounts) | `till` "Merchant number" | none documented | [ZAAD Services](https://telesom.com/personal/zaad), short codes | Telesom's own short code |

- **Short codes:** `*880*mobile-number*Amount#` and `*883*merchant-number*Amount#`. The data labels the merchant journey `Buy Goods`, as everywhere.
- **Currencies:** ZAAD also holds Somaliland shillings, which have no ISO 4217 code, so only dollars are listed.
- **Where:** Telesom says ZAAD is "licensed by the central bank of Somaliland". It is listed under Somalia because Google's phone data puts Telesom's numbers there.
- **Left out:** `pay_bill` (e-Billing is a menu service, with nothing typed shown); `pay_business_phone`; `top_up` is airtime only.

### Sahal (`so.sahal`)

Provider Golis Telecom. Telco `Golis Telecom`. Currency USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `buy_goods` | Buy Goods (Buy goods & services) | `till` "Store account number" | none documented | [Sahal](https://golistelecom.com/sahal/) | Golis's own steps |
| `pay_bill` | Paybill | `business` "Business number"; `account` "Account number" | none documented | [Sahal](https://golistelecom.com/sahal/) | Golis's own steps |

- **Buy goods:** `*884*account number*amount#`, "paying directly to the store account number"; the merchant's name is shown before the PIN.
- **Paybill:** `*888#`, Pay Bill, the company's "business number", the bill's "account number", then an amount between US$1 and US$2,000.
- **Currencies:** every amount on the page is in US dollars.
- **Left out:** `send_money`: Golis says Sahal sends "to anyone within Somalia" but not what is typed, and no Golis service is listed elsewhere to borrow from. `pay_business_phone` and `top_up`: nothing found.

### Not included

- **e-Dahab (Somtel):** Somtel's site has a TLS certificate this computer doesn't trust, so it wasn't read.
- Amtel, Nationlink, Somali Networks and AirSom: no mobile money found.

### Not checked

The Central Bank of Somalia's register of mobile money licences, which wasn't found online. Press reports say EVC Plus received the first licence in 2021.

## Ethiopia

**Status:** telebirr and M-PESA approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Ethiopia's mobile numbers have nine digits after a trunk 0, as Google's phone data gives them. The telco names are Google's: Ethio Telecom (09, 08) and Safaricom (07). Currency ETB.

### telebirr (`et.telebirr`)

Provider Ethio Telecom. Telco `Ethio Telecom`. Currency ETB.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | none documented | [Send Money](https://www.ethiotelecom.et/telebirr/send-money-telebirr/) | Ethio Telecom's own steps |
| `pay_bill` | Pay Bills | `business` "Short code"; `account` "Reference number" | none documented | [Ethio Bill Payment](https://www.ethiotelecom.et/telebirr/ethio-bill-payment/) | Ethio Telecom's own steps |
| `buy_goods` | Buy Goods (Pay for merchant) | `till` "Merchant code" | none documented | [Rapid USSD](https://ethiotelecom.et/telebirr/ussd-rapid-menu) | Ethio Telecom's own short code |

- **Send money:** `*127#` or the app, Send Money, "Enter/Select recipient's phone number", the amount, then the PIN.
- **Pay bills:** `*127#`, Pay Bills, "Enter short code of the merchant", then "Enter your reference number/payment account number", the amount and the PIN.
- **Pay for merchant:** `*127*6*MerchantCode*Amount#`. No format is published for any of these, so no field has a rule.
- **Left out:** `pay_business_phone` and `top_up` (airtime only).

### M-PESA (`et.mpesa`)

Provider Safaricom Ethiopia. Telcos `Safaricom` and `Ethio Telecom`. Currency ETB.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone No." | none documented | [FAQs](https://m-pesa.safaricom.et/faqs) | Kenya's M-PESA |
| `pay_bill` | Pay Bill | `business` "Business Number"; `account` "Account Number" | none documented | [FAQs](https://m-pesa.safaricom.et/faqs) | Kenya's M-PESA |
| `buy_goods` | Buy Goods | `till` "Till Number" | none documented | [Business](https://m-pesa.safaricom.et/business) | Kenya's M-PESA |

- **Corridor:** Safaricom Ethiopia's pages show each service but publish no prompts, so the fields are Kenya's M-PESA, under the maintainer's rule.
- **Networks:** the [home page](https://m-pesa.safaricom.et/) says money goes "to anyone on any network", so Ethio Telecom numbers are listed too and get no warning.
- **Label:** Kenya's "Lipa na M-PESA Pay Bill" is Kenyan branding, so the label is "Pay Bill".
- **Left out:** Pochi La Biashara and M-PESA Express, which Ethiopia's pages don't name.

### Not included

- **CBE Birr (Commercial Bank of Ethiopia):** [CBE's page](https://combanketh.et/ways-of-banking/cbe-birr) names transfers and payments but no prompts, and no CBE service is listed elsewhere to borrow from.
- HelloCash, E-Birr, Sahay Pay and GizePay: no official pages found.

### Not checked

The National Bank of Ethiopia's register of payment instrument issuers.

## Zambia

**Status:** MTN MoMo approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Zambia's mobile numbers have nine digits after a trunk 0, as Google's phone data gives them. The telco names are Google's: MTN (096, 076, 056), Airtel (097, 077, 057), ZAMTEL (095, 075, 055) and Beeline Telecoms (098, 078, 058). Currency ZMW.

### MTN MoMo (`zm.mtn_momo`)

Provider MTN Zambia. Telco `MTN`. Currency ZMW.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending" (optional) | none documented | [MoMo](https://www.mtn.zm/momo/) | MTN Uganda |
| `buy_goods` | Buy Goods | `till` "Merchant Code" (digits) | none documented | [MoMo](https://www.mtn.zm/momo/) | MTN Uganda |

- **Corridor:** MTN Zambia's page names "sending and receiving money, bill payment" and making "purchases", with no prompts, so the fields are MTN Uganda's, as in Rwanda and South Sudan. The reason is optional, as nothing in Zambia shows it.
- **Left out:** `pay_bill`: the page names bill payment, but MTN Uganda has no pay bill journey to borrow.

### Not included

- **Airtel Money:** airtel.co.zm shows a blank page behind what looks like a bot check, which wasn't bypassed, so there is no Zambian page to cite.
- **Zamtel Money (Zamtel Kwacha):** [Zamtel's page](https://www.zamtel.zm/zamtel-money) names sending and receiving money, but no prompts, and no Zamtel service is listed elsewhere to borrow from.
- Zoona and Zeepay Zambia: no official pages read.

### Not checked

The Bank of Zambia's register of payment system businesses.

## Mozambique

**Status:** M-Pesa and e-Mola approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Mozambique's mobile numbers have nine digits and no trunk 0: `84 123 4567`. Google's phone data refuses `084 123 4567`, so a payer who adds a 0 out of habit is told the number is invalid. The telco names are Google's: Vodacom (84, 85), Movitel (86, 87, 88) and mcel (82, 83), which is now Tmcel. Currency MZN.

### M-Pesa (`mz.mpesa`)

Provider Vodacom Moçambique. Telco `Vodacom`. Currency MZN.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | none documented | [M-Pesa para individuais](https://www.vm.co.mz/m-pesa/artigo/m-pesa-para-individuais) | Vodacom RDC's M-Pesa |
| `buy_goods` | Buy Goods | `till` "Till number" | none documented | [Paga Fácil - Individual](https://www.vm.co.mz/m-pesa/artigo/paga-facil-individual) | Vodacom RDC's M-Pesa |

- **Corridor:** Vodacom Moçambique's pages show M-Pesa "envia" money and name merchants' "contas Till", with no prompts, so the fields are Vodacom RDC's M-Pesa, the same group's.
- **Left out:** `pay_bill`: water, energy and TV are menu billers, with nothing typed shown. `pay_business_phone` and `top_up`: nothing found.

### e-Mola (`mz.emola`)

Provider Movitel. Telco `Movitel`. Currency MZN.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Sobre e-Mola](https://www.movitel.co.mz/digital-services/1503630144128?tab=sobre-e-mola) | HaloPesa Tanzania |

- **Corridor:** Movitel is Viettel's, so its sister service is HaloPesa in Tanzania, as for Burundi's Lumicash. e-Mola "Transfere dinheiro para amigos familiares e colegas" on `*898#`, with no prompts.
- **Left out:** `buy_goods`: e-Mola pays "contas de mercado e mercearia, txopela ou táxi", but HaloPesa has no Buy Goods journey to borrow. `pay_bill`: menu billers.

### Not included

- **mKesh (Tmcel):** tmcel.mz has no mKesh pages, and no Tmcel service is listed elsewhere to borrow from.

### Not checked

The Banco de Moçambique's register of electronic money institutions.

## Zimbabwe

**Status:** EcoCash and OneMoney approved by the maintainer on 2026-12-19. The send money fields are plain phone fields, chosen by the maintainer. Every source below was read on the provider's site on 2026-12-19.

Zimbabwe's own currency is the ZiG (ZWG), so a dollar option is `international`, as in Somalia, South Sudan and DR Congo, even though dollars are used every day. The telco names are Google's: Econet (077, 078, 079), Net*One (071, 072), Telecel (073) and Dolphin (075).

### EcoCash (`zw.ecocash`)

Provider EcoCash Zimbabwe. Telco `Econet`. Currency USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Send Money](https://ecocash.co.zw/ecocash-send-money/) | the maintainer's plain phone field |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Pay Merchant](https://ecocash.co.zw/pay-merchant/) | EcoCash's own steps |

- **Send money:** the page sends "to a single or multiple mobile wallets", and the [FAQs](https://ecocash.co.zw/faqs/) say "you can send money to someone who isn't an Econet customer", so another telco's number only warns. No prompts are published and no Econet sister service has been done, so the label is not EcoCash's own.
- **Buy Goods:** `*151#`, PIN, Make Payment, Merchant, "Enter Merchant Code", then the amount.
- **Currencies:** the only amounts shown are "$2" and "$2.10", and no page names ZiG, so only dollars are listed.
- **Left out:** `pay_bill`: billers are picked from category menus. Bank transfers.

### OneMoney (`zw.onemoney`)

Provider NetOne. Telco `Net*One`. Currencies USD and ZWG.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [How to fund your OneMoney Wallet](https://www.netone.co.zw/posts/how-to-fund-your-onemoney-wallet-) | the maintainer's plain phone field |

- **Send money:** the sender uses "the Send Money option on their *111# menu" with the recipient's NetOne number. No prompts are published, so the label is not NetOne's own.
- **Currencies:** the [FAQ](https://www.onemoney.co.zw/faq) says "Send and receive money both USD and ZWG".
- **Left out:** `pay_bill`: the [City of Harare guide](https://www.netone.co.zw/posts/settle-your-city-of-harare-bills-from-anywhere-in-zimbabwe-with-onemoney) picks the biller from a list; a typed biller code appears only on an old FAQ page that no longer loads. `buy_goods`: merchant payments are listed with no steps.

### Not included

- Telecel's wallet: not looked at.

### Not checked

The Reserve Bank of Zimbabwe's register. ecocashholdings.co.zw was down (Cloudflare 522), and EcoCash's tariffs page returns 404.

## Madagascar

**Status:** MVola, Orange Money and Airtel Money approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Currency MGA. The telco names are Google's: Orange (032, 037), Airtel (033), Yas (034, 038) and Blueline (039).

### MVola (`mg.mvola`)

Provider Yas (formerly Telma). Telcos `Yas`, `Orange` and `Airtel`. Currency MGA.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Receiver number" | none documented | [Transfert d'argent](https://www.mvola.mg/transfert-dargent/) | Mixx by Yas Tanzania |
| `buy_goods` | Buy Goods | `till` "Merchant number" | none documented | [Paiement commerçant](https://www.mvola.mg/paiement-commercant-qr-code/) | Mixx by Yas Tanzania |

- **Telcos:** the [home page](https://www.mvola.mg/) says that with MVola Fô, customers on 032, 033, 034, 037 or 038 can open an MVola account, so Orange and Airtel numbers do not warn. A Blueline number does.
- **Corridor:** no prompts are published, so the fields are Mixx by Yas's, the same group's service in Tanzania.
- **Left out:** `pay_bill`: the [bills page](https://www.mvola.mg/paiement-facture-et-partenaires/) names billers such as Jirama but shows no steps.

### Orange Money (`mg.orange_money`)

Provider Orange Madagascar. Telco `Orange`. Currency MGA.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [Alefa amin'azy](https://www.orange.mg/fr/alefa-aminazy.html) | Orange RDC |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Paiement marchand](https://www.orange.mg/fr/paiement-marchand.html) | Orange's own steps |

- **Send money:** `#144#1*1#`, also "vers les autres opérateurs", so another telco's number only warns. No prompts are published, so the field is Orange RDC's.
- **Buy Goods:** `#144#`, 3 Paiements partenaires, 2 Paiement marchand, "entrez le code marchand puis le montant".
- **Left out:** `pay_bill`: the [bills page](https://www.orange.mg/fr/paiement-facture.html) gives each biller its own short code, like a menu. Izy Cash, bank transfers and the Visa card.

### Airtel Money (`mg.airtel_money`)

Provider Airtel Money Madagascar. Telco `Airtel`. Currency MGA.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Service Airtel Money](https://airtelmoney.mg/howItWork) | Airtel Uganda |

- **Send money:** `*436*2*1#` to Airtel and `*436*2*3#` to Orange Money. No prompts are published, so the field is Airtel Uganda's.
- **Left out:** "Paiement facture" is listed with no steps, and no merchant payments are mentioned.

### Not included

- Blueline: not looked at.

### Not checked

The Banque Centrale de Madagascar's register.

## Lesotho

**Status:** M-Pesa and EcoCash approved by the maintainer on 2026-12-19. Every source below was read on the provider's site on 2026-12-19.

Currency LSL: Vodacom's fees are in maloti ("M5,001"). The rand also circulates, but no wallet is documented as holding it. Lesotho's numbers have eight digits and no trunk 0, so `05812 3456` is invalid. The telco names are Google's: "Vodacom Lesotho (Pty) Ltd" (5x) and "Econet Ezi-Cel Lesotho" (6x).

### M-Pesa (`ls.mpesa`)

Provider Vodacom Lesotho. Telco `Vodacom Lesotho (Pty) Ltd`. Currency LSL.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | none documented | [About M-Pesa](https://www.vodacom.co.ls/financial-services/getting-started/about-mpesa/) | Vodacom RDC's M-Pesa |
| `buy_goods` | Buy Goods | `till` "Till number" | none documented | [M-Pesa Merchant](https://www.vodacom.co.ls/financial-services/getting-started/mpesa-merchant-information/) | Vodacom RDC's M-Pesa |

- **Corridor:** the pages say M-Pesa sends money "to anyone, anywhere in the country" and makes "direct merchant payments at participating retailers", with no prompts, so the fields are Vodacom RDC's, as for Mozambique.
- **Left out:** `pay_bill`: electricity, water and DSTV are named billers, with no steps shown.

### EcoCash (`ls.ecocash`)

Provider Econet Telecom Lesotho. Telco `Econet Ezi-Cel Lesotho`. Currency LSL.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Wallet Services](https://etl.co.ls/ecocash/wallet-services/) | EcoCash Zimbabwe |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Wallet Services](https://etl.co.ls/ecocash/wallet-services/) | the page and EcoCash Zimbabwe |

- **Menu:** `*199#`: 1 Airtime & Bundles, 2 Send Money, 3 Cash Out, 4 Pay Merchant, 5 Pay Bill.
- **Send money:** "Transfer money instantly to another EcoCash wallet". The field is EcoCash Zimbabwe's, a plain phone field the maintainer chose, so the label is not Econet's wording.
- **Buy Goods:** "Pay businesses using merchant codes or POS", as EcoCash Zimbabwe's "Enter Merchant Code".
- **Left out:** `pay_bill`: named billers (WASCO, DStv, insurance). The National Payment Switch to other wallets, and bank transfers.

### Not checked

The Central Bank of Lesotho's register. etl.co.ls returned 429 (too many requests) on some resources, so only three of its pages were read.

## Eswatini

**Status:** MTN MoMo and e-Mali approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19: MTN's site, and e-Mali's customer brochure, which the maintainer approved downloading.

Currency SZL: MTN's fee tables are in SZL and e-Mali's in emalangeni. The telco names are Google's: Swazi MTN (76, 78), Eswatini Mobile (75, 79) and SPTC (77).

### MTN MoMo (`sz.mtn_momo`)

Provider MTN Eswatini. Telco `Swazi MTN`. Currency SZL.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending" (optional) | none documented | [MoMo Personal](https://www.mtn.co.sz/momo/momo-personal/) | MTN Zambia and Uganda |
| `buy_goods` | Buy Goods | `till` "Retail Code"; `reference` "Reference" (kind `reason`) | none documented | [How To's](https://www.mtn.co.sz/momo/how-tos/) | MTN's own steps |

- **Send money:** the page lists transfer fees but no prompts, so the fields are MTN Zambia's and Uganda's. The reason is optional outside Uganda.
- **Buy Goods:** "How to Receive Retail Payments": the customer dials `*007*3*4#`, inserts "the Retail Code", the amount, "then the reference", then the PIN. Momo has no reference kind, so the reference is free text, like a reason, and required.
- **Left out:** `pay_bill`: named billers (EEC, SEC, DSTV, TV Licence).

### e-Mali (`sz.emali`)

Provider Eswatini Mobile. Telco `Eswatini Mobile`. Currency SZL.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Mobile number" | none documented | [Customer brochure](https://eswatinimobile.co.sz/wp-content/uploads/2025/02/Customer-Brochure-002.pdf) | the brochure's wording |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Customer brochure](https://eswatinimobile.co.sz/wp-content/uploads/2025/02/Customer-Brochure-002.pdf) | the brochure's wording |

- **Send money:** `*232#`; e-Mali sends "to all mobile numbers in Swaziland, whether registered or not on the platform", so other networks' numbers only warn. No prompt is given, so the label comes from that sentence.
- **Buy Goods:** Pay Store: "enter the merchant code as displayed in the shop".
- **Brochure:** linked from [About e-Mali](https://eswatinimobile.co.sz/about-e-mali/). It still holds an editor's note about aligning the fee table, so it may be a draft; its services match the website.
- **Left out:** `pay_bill`: named billers (Eswatini Mobile bill, water, TV licence, insurance).

### Not included

- SPTC: not looked at.

### Not checked

The Central Bank of Eswatini's register.

## Congo (Brazzaville)

**Status:** MTN MoMo and Airtel Money approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

Currency XAF: both sites price in FCFA. The telco names are Google's: MTN (06), Airtel (05), Warid (04), Equateur Telecom (01). Both providers write in French; as for DR Congo, field labels are English, with the French quoted in each source.

### MTN MoMo (`cg.mtn_momo`)

Provider MTN Congo. Telco `MTN`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending" (optional) | none documented | [Transfert d'argent vers un abonné MoMo](https://www.mtn.cg/momo/particuliers/transfert-dargent-vers-un-abonne-momo/) | MTN Zambia and Uganda |
| `buy_goods` | Buy Goods | `till` "Merchant ID" | none documented | [Payer avec MoMo](https://www.mtn.cg/momo/momo-marchand/momopay/) | MTN's own steps |

- **Send money:** `*105#`, "Envoi d'argent", "Abonné Mobile Money"; no prompts are published.
- **Buy Goods:** `*105#`, 6, "Saisir l'identifiant du merchant", the amount, then the reason, which is picked from a menu ("tapez 1") and so is not a field.
- **Left out:** `pay_bill`: named billers (electricity, Startimes, Canal+).

### Airtel Money (`cg.airtel_money`)

Provider Airtel Congo. Telco `Airtel`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Transfert d'argent au Congo](https://www.airtel.cg/transfer-dagent) | Airtel Money RDC |
| `buy_goods` | Buy Goods | `till` "Till number" | none documented | [Comment ça marche](https://www.airtel.cg/airtelmoney/howItWork) | Airtel Money RDC |

- **Send money:** fees are listed for Airtel to Airtel and for "Envoi Airtel money vers les autres opérateurs du Congo", so other networks' numbers only warn.
- **Buy Goods:** `*128#`, "3 - Payer la facture", for supermarkets, fuel stations and pharmacies.
- **Warid:** Google still names 04 numbers Warid. Neither site says Airtel took Warid over, so Warid is not one of Airtel's telcos and an 04 number warns.
- **Left out:** `pay_bill`: named billers (SNE, SNDE, Canal+, Startimes).

### Not included

- Congo Telecom and Equateur Telecom: no wallet looked at.
- GIMAC transfers to other CEMAC countries.

### Not checked

The Bank of Central African States (BEAC) register.

## Botswana

**Status:** Orange Money, MyZaka and Smega approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

Currency BWP: all three providers price in pula. The telco names are Google's: Mascom, Orange and BTC Mobile share 71 to 79, with 74 to 79 split in smaller blocks.

### Orange Money (`bw.orange_money`)

Provider Orange Botswana. Telco `Orange`. Currency BWP.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient Number" | none documented | [Money Transfer To Non Orange & Transfer to Orange Subscriber](https://www.orange.co.bw/en/services/money-transfer-to-non-orange-transfer-to-orange-subscriber.html) | Orange's own steps |
| `buy_goods` | Buy Goods | `till` "Merchant Code" | none documented | [Merchant Payment "DuelaEasy"](https://www.orange.co.bw/en/merchant-payment-duelaeasy.html) | Orange's own steps |

- **Send money:** `*145#`, 2, 3, Orange or Non-Orange transfer, "Enter Recipient Number". Other networks' numbers only warn.
- **Buy Goods:** `*145#`, 5 "DuelaEasy", 1 "Pay-A-Merchant", "Enter Merchant Code".
- **Left out:** `pay_bill`: named billers (Tati Land Board rates, BEC).

### MyZaka (`bw.myzaka`)

Provider Mascom. Telco `Mascom`. Currency BWP.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [MyZaka Mascom Money](https://www.mascom.bw/myzaka-money) | a plain phone field |

- **Send money:** the page lists "Send & Receive Money" and fees for registered and unregistered recipients, but no prompts, and Mascom has no sister service here. As for Zimbabwe, the field is a plain phone field: **the label is not Mascom's wording**.
- **Left out:** `buy_goods`: MyZakaPay merchant terms are linked, but no customer steps. `pay_bill`: named billers (Mascom bill, DStv, electricity).

### Smega (`bw.smega`)

Provider BTC. Telco `BTC Mobile`. Currency BWP.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Mobile Number" | none documented | [Smega How To](https://btc.bw/smega-how-to/) | BTC's own steps |

- **Send money:** the Send Money picture: `*173#`, PIN, 2 "Money Transfer", to a Smega wallet or a non-registered number, "Enter Mobile Number" (spelt "Mobille" there).
- **Left out:** `buy_goods`: no merchant steps. `pay_bill`: named billers (DStv, CEDA, Penrich).

### Not checked

The Bank of Botswana's register.

## Ghana

**Status:** MTN MoMo, Telecel Cash and AT Money approved by the maintainer on 2026-12-19, including the two that rest on search results. The sources below were read on 2026-12-19.

Currency GHS. The telco names are Google's: MTN (24, 25, 53, 54, 55, 59), Telecel (20, 50), at (23, 26, 27, 56, 57), Expresso (28).

**Weaker sources than usual:** telecel.com.gh blocked automated visits (Incapsula), and at.com.gh did not resolve. For those two, the wording below was read from web search results for the cited pages, not from the pages themselves. Recheck them first.

### MTN MoMo (`gh.mtn_momo`)

Provider MTN Ghana. Telco `MTN`. Currency GHS.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Mobile Number"; `reference` "Reference" (kind `reason`, required) | none documented | [How do I send money to another MTN MoMo user?](https://help-center.mtn.com.gh/hc/en-us/articles/5229783406354-How-do-I-send-money-to-another-MTN-MoMo-user) | MTN's own steps |
| `buy_goods` | Buy Goods | `till` "Merchant ID" | none documented | [How do I request for a MoMo merchant/agent sim?](https://help-center.mtn.com.gh/hc/en-us/articles/10592332845202-How-do-I-request-for-a-MoMo-merchant-agent-sim) | MTN Congo |

- **Send money:** `*170#`, 1 "Transfer Money", 1 "Mobile Money User", "Enter 'Mobile Number'", confirm it, amount, "Enter 'Reference'", PIN. The reference is MTN's own step, so it is required.
- **Buy Goods:** MTN Ghana's MoMo Pay pages return 404, so the field is MTN Congo's "identifiant du merchant"; the help article confirms MoMo merchants.
- **Left out:** `pay_bill`: billers picked from menus.

### Telecel Cash (`gh.telecel_cash`)

Provider Telecel Ghana. Telco `Telecel`. Currency GHS.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient phone number"; `reference` "Reference" (kind `reason`, required) | none documented | [Mobile Money Interoperability](https://telecel.com.gh/personal/telecel-cash/free-p2p/) (via search result) | Telecel's own steps |

- **Send money:** `*110#`, "Enter recipient phone number", re-enter it, "Enter Amount", "Enter Reference", "Enter PIN".
- **Left out:** `buy_goods` and `pay_bill`: no steps seen.

### AT Money (`gh.at_money`)

Provider AT Ghana. Telco `at`. Currency GHS.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Terms & Conditions for AT Money](https://www.at.com.gh/learn-more/-terms-&-conditions-for-atmoney) (via search result) | a plain phone field |

- **Send money:** the terms allow sending to registered AT users, unregistered customers and other networks, so other networks' numbers only warn. No prompts are published, so this is a plain phone field: **the label is not AT's wording**.
- **Left out:** `buy_goods`: merchant payments are mentioned, with no steps.

### Not included

Expresso: no wallet looked at.

### Not checked

The Bank of Ghana's register.

## Liberia

**Status:** Orange Money and MTN MoMo approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

Both wallets hold LRD and USD. Liberia's own currency is LRD, so USD options are `international`, as for DR Congo. The telco names are Google's: Orange (76x, 77) and Lonestar Cell (88, 555, 6x).

Neither provider publishes the payer's prompts, so every field is borrowed from the same provider in another country, and each provider's own page is cited for the service.

### Orange Money (`lr.orange_money`)

Provider Orange Liberia. Telco `Orange`. Currencies LRD and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient Number" | none documented | [Introducing Orange Money](https://www.orange.com.lr/en/introducing-orange-money.html) | Orange Botswana |
| `buy_goods` | Buy Goods | `till` "Merchant Code" | none documented | [Introducing Orange Money](https://www.orange.com.lr/en/introducing-orange-money.html) | Orange Botswana |

- **Send money:** `*144#`; "send or receive money ... in both USD and LRD", and "Transfer money to all networks nationwide", so other networks' numbers only warn.
- **Buy Goods:** "payments at supermarkets and all other registered merchants".
- **Left out:** `pay_bill`: named billers (LEC, DStv, LRA).

### MTN MoMo (`lr.mtn_momo`)

Provider Lonestar Cell MTN. Telco `Lonestar Cell`. Currencies LRD and USD.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending" (optional) | none documented | [About MoMo](https://lonestarcell.com/about-momo/) | MTN Zambia and Uganda |
| `buy_goods` | Buy Goods | `till` "Merchant ID" | none documented | [Merchant](https://lonestarcell.com/merchant/) | MTN Congo |

- **Send money:** "Transfer and receive money"; the [MoMo Tariff](https://lonestarcell.com/momo-tariff/) page says wallets are in "USD or LRD".
- **Buy Goods:** "MoMo Pay: Pay for goods and services with MoMo".
- **Left out:** `pay_bill`: named billers (utilities, Canal+).

### Not included

LIBTELCO and Connect: no wallet looked at.

### Not checked

The Central Bank of Liberia's register.

## Sierra Leone

**Status:** Orange Money and Afrimoney approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is SLE, the redenominated leone; the pages say "Leones". The telco names are Google's: Orange (7x except 70 and 77), Africell (30, 33, 70, 77, 8x, 9x) and QCELL (31, 32, 34, 35).

### Orange Money (`sl.orange_money`)

Provider Orange Sierra Leone. Telco `Orange`. Currency SLE.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number of the customer" | none documented | [To Orange subscriber](https://www.orange.sl/en/b2c-orange-money-services-money-transfer/to-orange-subscriber.html) |
| `buy_goods` | Buy Goods | `till` "Merchant Code" | none documented | [Everyday payments](https://www.orange.sl/en/b2c-orange-money-services-payments/everyday-payments.html) |

- **Send money:** `#144#`, 2 for Money transfer, 1 for an Orange Money customer, "Enter phone number of the customer", then the amount in Leones. [To non-Orange subscriber](https://www.orange.sl/en/b2c-orange-money-services-money-transfer/to-non-orange-subscriber.html) uses the same prompt under 3, "Other networks", so other networks' numbers only warn. Both journeys are on each page's Steps tab.
- **Buy Goods:** `#144#`, 4 to Buy goods, "Enter the Merchant Code", then the amount.
- **Left out:** `pay_bill`: named billers (EDSA, DStv, Orange postpaid).

### Afrimoney (`sl.afrimoney`)

Provider Africell Sierra Leone. Telco `Africell`. Currency SLE.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Receiver's number" | none documented | [Afrimoney](https://www.africell.com/afrimoney/); fields from [Afrimoney Gambia](https://www.africell.gm/afribundles/send-money/) |

- **Weak source:** africell.sl did not answer. Africell's group site says Afrimoney is its "mobile money platform" in four countries, and lists Sierra Leone among its [markets](https://www.africell.com/markets/), but names no services or prompts. The field is borrowed from Afrimoney Gambia's own steps ("Enter the receiver's number"), under the corridor rule. Recheck when africell.sl answers.

### Not included

- QCELL's QMoney: qcell.sl did not answer, and no QCELL page was found.
- Onlime and Sierratel: no wallet looked at.

### Not checked

The Bank of Sierra Leone's register.

## The Gambia

**Status:** Afrimoney approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is GMD. Gambian numbers are seven digits with no trunk 0. The telco names are Google's: Africell (2, 7, 40, 41, 45), QCell (3, 50 to 54, 58, 59), Comium (6, 84 to 87) and Gamcel (9, 899).

### Afrimoney (`gm.afrimoney`)

Provider Africell Gambia. Telco `Africell`. Currency GMD.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Receiver's number" | none documented | [Send Money](https://www.africell.gm/afribundles/send-money/) |

- **Send money:** `*777#`, 1 Send Money, 1 Send to mobile user, "Enter the receiver's number", then the amount. The page says sending works "whether the recipient has an Afrimoney account or not" (they withdraw with a secret code), so other networks' numbers only warn.
- **No Buy Goods:** Afrimoney's [Services](https://www.africell.gm/afrimoney/services/) list no merchant payment.
- **Left out:** `pay_bill`: Cash Power is a named biller. Bank transfers are not a mobile money field.

This journey is also the source of Sierra Leone's Afrimoney field.

### Not included

- QCell's QMoney: qcell.gm did not answer.
- Wave: wave.com's English page doesn't mention The Gambia or publish prompts.
- Comium and Gamcel: no wallet looked at.

### Not checked

The Central Bank of The Gambia's register.

## Senegal

**Status:** Orange Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF, the BCEAO's CFA franc. Senegalese numbers are nine digits with no trunk 0. The telco names are Google's: Orange (71, 77, 78), Yas (76, 79), Expresso (70), Promobile (75) and HAYO (72). Field labels are in English, with the French quoted below.

### Orange Money (`sn.orange_money`)

Provider Orange Senegal. Telco `Orange`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [Orange Money](https://www.orange.sn/orange-money) | Orange RDC |
| `buy_goods` | Buy Goods | `till` "Merchant Code" | none documented | [Orange Money](https://www.orange.sn/orange-money) | Orange Sierra Leone |

- **Send money:** « Transférer de l'argent : Envoyez de l'argent à vos proches au Sénégal et à l'international ». The page publishes no prompts, so the field is Orange RDC's (« Saisissez le numéro du bénéficiaire »). Its « Interopérabilité » card (« Transférez et recevez de l'argent entre vos comptes et portefeuilles compatibles ») means other networks' numbers only warn.
- **Buy Goods:** « Payer chez un marchand : Réglez vos achats simplement chez vos commerçants ». The field is Orange Sierra Leone's ("Enter the Merchant Code").
- **Left out:** `pay_bill`: named billers (water, electricity, internet).

### Wave (`sn.wave`)

Provider Wave Digital Finance. No telcos: Wave is an app, not a network, so no number gets the `other_telco` warning, as for AzamPesa. Currency XOF.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Sénégal](https://www.wave.com/fr/terms_wdf_sn/) |

- **Send money:** « Bénéficiaire : fait référence à la personne que vous désignez pour recevoir les fonds provenant du transfert d'argent Wave », and the sender answers for « un numéro de téléphone incorrect ». Wave works in its app and publishes no prompts, and there is no sister service yet, so the label is a plain "Phone number", not Wave's wording.
- **No Buy Goods:** the terms mention a network of « marchands » but no merchant code or field.

### Not included

- Mixx by Yas (formerly Free Money): no Yas or Mixx page found; only app-store listings and press.
- Expresso, Promobile and HAYO: no wallet looked at.

### Not checked

The BCEAO's register of e-money issuers.

## Côte d'Ivoire

**Status:** Moov Money, Orange Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF. Ivorian numbers are ten digits, and the leading 0 stays after +225. The telco names are Google's: Orange (07), MTN (05) and Moov (01). Field labels are in English, with the French quoted below.

### Moov Money (`ci.moov_money`)

Provider Moov Africa Côte d'Ivoire. Telco `Moov`. Currency XOF.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number"; `reference` "Reference" (kind `reason`, optional) | none documented | [Ouvrir un compte Moov Money, FAQ](https://www.moov-africa.ci/moov-money/ouvrir-un-compte-moov-money/) |

- **Send money:** two menus. `*155#`, (1) transfert, « Entrez le numéro de téléphone du destinataire », the amount, « Attribuez une référence à votre transfert », the PIN. Or `*155#`, 2, to any national number, « Entrer le numéro mobile du bénéficiaire », the amount, the PIN, with no reference; a recipient without Moov Money gets a withdrawal code by SMS. So the reference is optional, and other networks' numbers only warn.
- **No Buy Goods:** Moov's merchant pages are about becoming a merchant and Green Pay, with no customer prompt.
- **Left out:** `pay_bill`: named billers (CIE, SODECI, TV).

### Orange Money (`ci.orange_money`)

Provider Orange Côte d'Ivoire. Telco `Orange`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [Orange Money dans Max it](https://www.orange.ci/fr/max-it/orange-money/transferts-depots.html) | Orange RDC |
| `buy_goods` | Buy Goods | `till` "Merchant Code" | none documented | [Les services de paiement Orange Money](https://www.orange.ci/fr/services-de-paiement-om.html) | Orange Sierra Leone |

- **Send money:** « Transfère de l'argent facilement à tes proches disposant d'un compte Orange Money ». No prompts are published, so the field is Orange RDC's. The page names Orange Money accounts as recipients, so other networks' numbers warn.
- **Buy Goods:** « Paiement marchand : … le paiement de vos achats chez nos marchands agréés ». The field is Orange Sierra Leone's. Orange's [merchant page](https://www.orange.ci/fr/max-it/orange-money/qr-code-paiement-marchand.html) shows paying by QR code in Max it, not typing a code; the typed field is borrowed, as the maintainer approved.

### Wave (`ci.wave`)

Provider Wave Côte d'Ivoire; the e-money issuer is UBA Côte d'Ivoire. No telcos. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Côte d'Ivoire](https://www.wave.com/fr/terms_uba_ci/) | Wave Senegal |

The terms define « Bénéficiaire » as in Senegal. The label is Wave Senegal's plain "Phone number", not Wave's wording.

### Not included

MTN MoMo: mtn.ci answered with a Cloudflare 522 (the server timed out). Recheck later.

### Not checked

The BCEAO's register of e-money issuers.

## Mali

**Status:** Orange Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF. Malian numbers are eight digits, with no trunk 0. The telco names are Google's: Orange, Sotelma (Moov Africa Malitel) and Atel (Telecel). Field labels are in English, with the French quoted below.

### Orange Money (`ml.orange_money`)

Provider Orange Mali. Telco `Orange`. Currency XOF.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | none documented | [Transfert national](https://www.orangemali.com/fr/transfert/transfert-national.html) |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Le paiement marchand: Sarali](https://www.orangemali.com/fr/paiement/le-paiement-marchand-sarali.html) |

- **Send money:** « #144#1*1* Numéro de téléphone du bénéficiaire *Montant à transférer *1* Code Secret # ». Orange says you can send « partout au Mali vers les numéros Orange », so other networks' numbers warn.
- **Buy Goods (Sarali):** « Composez le #144# option 8. Entrez ensuite le code marchand que le vendeur vous donnera », then the amount and PIN. In Orange's other mode the seller types the customer's number, so there is no field to fill in.
- **Left out:** `pay_bill`: named billers (ISAGO, water and electricity, TV, Orange bills).

### Wave (`ml.wave`)

Provider Wave Mali; the e-money issuer is UBA Mali. No telcos. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Mali](https://www.wave.com/fr/terms_uba_ml/) | Wave Senegal |

The terms define « Bénéficiaire » and list « Transfert d'argent via un porte-monnaie électronique ». The label is Wave Senegal's plain "Phone number", not Wave's wording.

### Not included

- Moov Money (Moov Africa Malitel): moov-africa.ml didn't answer twice. Recheck later.
- Telecel Mali's wallet: not researched yet.

### Not checked

The BCEAO's register of e-money issuers.

## Burkina Faso

**Status:** Moov Money, Orange Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF. Burkinabè numbers are eight digits, with no trunk 0. The telco names are Google's: Orange, Moov Africa and Telecel Faso. Field labels are in English, with the French quoted below. No provider here documents a merchant prompt, so there is no `buy_goods`.

### Moov Money (`bf.moov_money`)

Provider Moov Africa Burkina. Telco `Moov Africa`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number"; `reference` "Reference" (kind `reason`, optional) | none documented | [Moov Money](https://moov-africa.bf/moov-money2/) | Moov Money Côte d'Ivoire |

Moov lists « Transfert National » and « Paiement Marchands » under `*555#`, with no prompts. The fields are Moov Côte d'Ivoire's. Moov confirms merchant payments, but no Moov country so far publishes a merchant prompt to borrow, so there is no Buy Goods.

### Orange Money (`bf.orange_money`)

Provider Orange Burkina Faso. Telco `Orange`. Currency XOF.

| Journey | Label | Fields | Lookups | Source |
|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [Envoyer de l'argent](https://www.orange.bf/fr/assistance/envoyer-de-argent.html) |

« Comment envoyer de l'argent au Burkina ? »: `*144#`, 2, 1, « saisir numéro du bénéficiaire », the amount, the PIN. The page doesn't say whether domestic transfers reach other networks, so other networks' numbers warn. Orange Burkina's Orange Money help pages say nothing about paying a merchant.

### Wave (`bf.wave`)

Provider Wave Burkina Faso; the e-money issuer is UBA Burkina. No telcos. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Burkina Faso](https://www.wave.com/fr/terms_uba_bf/) | Wave Senegal |

The terms define « Bénéficiaire » and list « Transfert d'argent via un porte-monnaie électronique ». The label is Wave Senegal's plain "Phone number", not Wave's wording.

### Not included

Telecel Faso's wallet: not researched yet.

### Not checked

The BCEAO's register of e-money issuers.

## Guinea

**Status:** Wave approved by the maintainer on 2026-12-19. The source below was read on 2026-12-19.

The currency is GNF. Guinean numbers are nine digits, with no trunk 0. Google's telco names are Orange, Areeba (MTN), Cellcom, Sotelgui and Intercel.

### Wave (`gn.wave`)

Provider Wave Mobile Money (WAVE MOBILE MONEY SA, licensed by the Banque Centrale de la République de Guinée). No telcos. Currency GNF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Guinée](https://www.wave.com/fr/terms_gn/) | Wave Senegal |

The terms cover transfers between e-money accounts and make you responsible for the beneficiary's details (« des numéros de téléphone de Bénéficiaires incorrects »). The label is Wave Senegal's plain "Phone number", not Wave's wording.

### Not included

- Orange Money Guinée: orange-guinee.com didn't answer twice. Recheck later.
- MTN MoMo Guinée: mtn.com.gn's TLS certificate doesn't match its address. Recheck later.

### Not checked

The BCRG's register of e-money issuers.

## Niger

**Status:** Airtel Money, Moov Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF. Nigerien numbers are eight digits, with no trunk 0. The telco names are Google's: Airtel, Orange, Moov and Niger Telecoms. No provider here publishes prompts, so every field is borrowed from a sister service.

### Airtel Money (`ne.airtel_money`)

Provider Airtel Niger. Telco `Airtel`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Transfert et retrait d'argent](https://www.airtel.ne/airtelmoney/transfert-argent) | Airtel Congo |
| `buy_goods` | Buy Goods | `till` "Till number" | none documented | [Paiement marchand](https://www.airtel.ne/paiement-marchand) | Airtel Congo |

- **Send money:** « Transfert d'argent vers un compte Airtel Money » (`*436*1*1*1#`) and « Transfert d'argent vers tous les réseaux » (`*436*1*3*1#`), « puis vous suivez les instructions ». Recipients without Airtel Money (« tous les réseaux au Niger sont éligibles ») get a withdrawal code, so other networks' numbers only warn.
- **Buy Goods:** Airtel lists merchant payments in supermarkets, pharmacies, restaurants and shops. Airtel Congo is the nearest French-speaking Airtel already shipped.

### Moov Money (`ne.moov_money`)

Provider Moov Africa Niger. Telco `Moov`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number"; `reference` "Reference" (kind `reason`, optional) | none documented | [Moov Money](https://www.moov-africa.ne/moov-money/) | Moov Money Côte d'Ivoire |

« Transfert d'argent international et national : `*157*1#` », with no prompts. Moov Niger lists only named bills (SEEN, NIGELEC, Canal+, Telestar, Haské), so there is no Buy Goods and `pay_bill` is left out.

### Wave (`ne.wave`)

Provider Wave Niger; the e-money issuer is Ecobank Niger, with WAVE MOBILE MONEY SA. No telcos. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Niger (Ecobank)](https://www.wave.com/fr/terms_ecobank_ne/) | Wave Senegal |

The terms define « Bénéficiaire » as the person receiving a Wave transfer. The label is Wave Senegal's plain "Phone number", not Wave's wording.

### Not included

The wallets on Google's "Orange" ranges and on Niger Telecoms: not researched yet.

### Not checked

The BCEAO's register of e-money issuers.

## Benin

**Status:** MTN MoMo, Moov Money and Celtiis Cash approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XOF. Beninese numbers are ten digits starting 01; the old eight-digit form is no longer valid. The telco names are Google's: MTN, Moov and Celtiis.

### MTN MoMo (`bj.mtn_momo`)

Provider MTN Bénin. Telco `MTN`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number"; `reference` "Reference" (kind `reason`, required) | none documented | [Envoyer de l'argent](https://www.mtn.bj/momo/particulier/envoyer-de-largent/) | MTN Bénin |
| `buy_goods` | Buy Goods | `till` "Merchant ID" | none documented | [MoMo](https://www.mtn.bj/momo/) | MTN Congo |

- **Send money:** « Composez \*880# et choisissez 1. Entrez le numéro du destinataire et répétez ce numéro. Entrez le montant à transférer et entrez une référence (Par exemple: argent d'anniversaire, frais de scolarité). » Option 2 sends to a non-MTN number, whose holder gets a 12-digit code, so other networks' numbers only warn. The reference is required because MTN's own steps ask for it, as MTN Ghana's do.
- **Buy Goods:** the MoMo page says « Transférez des fonds et effectuez des achats à l'aide de votre téléphone » and links to MoMo Pay. The [MoMo Pay page](https://www.mtn.bj/momo/particulier/momo-pay/) did not finish loading on two tries, so the field is MTN Congo's.

### Moov Money (`bj.moov_money`)

Provider Moov Africa Bénin. Telco `Moov`. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [Transfert d'argent](https://www.moov-africa.bj/transfert-dargent/) | Moov Africa Bénin |
| `buy_goods` | Buy Goods | `merchant` "Merchant number" (kind `phone`); `reference` "Reference" (kind `reason`, required) | none documented | [Paiement marchand](https://www.moov-africa.bj/paiement-marchand/) | Moov Africa Bénin |

- **Send money:** « Pour transférer de l'argent, le client saisit le numéro du destinataire, le montant et le valide avec son code secret » (`*855*1*1*1#`). Sending to another network (`*855*1*2#`) also asks for the recipient's first and family names; Momo has no name field, so that path is left out and other networks' numbers warn.
- **Buy Goods:** « \*855\*4\*choisir principal (1)\* numéro du marchand\* montant\* référence\* code secret# », and « La référence est relative à la nature de l'achat effectué ». Merchants hold a Moov Money « marchand » SIM, so the merchant number is checked as a phone number.

### Celtiis Cash (`bj.celtiis_cash`)

Provider Celtiis Bénin. No telcos: an account opens on any network. Currency XOF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Pourquoi C'cash ?](https://www.celtiis.bj/particuliers/celtiis-cash/pourquoi-ccash/) | none: a plain label |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Paiement C'cash](https://www.celtiis.bj/particuliers/celtiis-cash/paiement-ccash/) | Celtiis Bénin |

- **Send money:** « Envoyez et recevez de l'argent facilement entre utilisateurs C'cash », and « Pas besoin d'une SIM Celtiis… Ouvrez vous-même votre compte quel que soit votre réseau ». No prompts are published and there is no sister service, so "Phone number" is not Celtiis's wording.
- **Buy Goods:** « Scannez le QR code du marchand ou insérez son code puis renseignez le montant à payer. »

### Not included

- Wave: its terms list no Benin issuer.
- Named billers (SBEE, SONEB, SGDS, Canal+): `pay_bill` is left out.

### Not checked

The BCEAO's register of e-money issuers.

## Cameroon

**Status:** MTN MoMo, Orange Money and Wave approved by the maintainer on 2026-12-19. The sources below were read on 2026-12-19.

The currency is XAF, the Central African CFA franc. Cameroonian mobiles are nine digits starting 6, with no trunk 0; the old eight-digit form is no longer valid. The telco names are Google's: MTN Cameroon, Orange, NEXTTEL and Camtel.

### MTN MoMo (`cm.mtn_momo`)

Provider MTN Cameroon. Telco `MTN Cameroon`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's Phone Number"; `reason` "Reason for sending" (optional) | none documented | [MoMo Account Management](https://mtn.cm/helppersonal/momo-account/) | MTN Congo |

"Dial \*126# and enter the MoMo Menu. From there you have the option to either send money…". For a non-MTN number: "Dial \*126# • Choose “1” for “money transfer” • Choose “2” for “to non-MTN number” • Enter the number • Enter the amount • Choose a secret code…", so other networks' numbers only warn. MTN-to-MTN prompts aren't published, so the fields are MTN Congo's.

No Buy Goods: mtn.cm's MoMo Pay link goes to MTN Group's generic momo.mtn.com, which says nothing about Cameroon.

### Orange Money (`cm.orange_money`)

Provider Orange Cameroun. No telcos: an account opens on any network. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's number" | none documented | [FAQ Orange Money](https://orangemoney.orange.cm/fr/assistance/faq-orange-money.html) | Orange Côte d'Ivoire |
| `buy_goods` | Buy Goods | `till` "Merchant code" | none documented | [Paiement marchand](https://orangemoney.orange.cm/fr/om-paiement/flash-pay.html) | Orange Cameroun |

- **Send money:** « Transférer de l'argent sur toute l'étendue du territoire camerounais », with no prompts. « Vous pouvez avoir un compte Orange Money, Peu importe votre réseau », so no number warns.
- **Buy Goods:** « Payer en composant le #150\*47# … et saisir le code du marchand puis insérer votre code secret Orange Money », and « soit grâce à un Code Marchand, soit à partir du QR Code ».

### Wave (`cm.wave`)

Provider Wave Cameroun; the payment service provider is Commercial Bank-Cameroun (C.B.C.), with WAVE TRANSFER S.A. as distributor. No telcos. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Conditions Générales d'Utilisation « Wave », Cameroun (C.B.C.)](https://www.wave.com/fr/terms_cbc_cm/) | Wave Senegal |

The terms list « transfert d'argent domestique d'un portefeuille de Monnaie Électronique à un autre » and define « Bénéficiaire ». The label is Wave Senegal's plain "Phone number", not Wave's wording. The terms also list « paiement marchand », with no prompts, so Buy Goods is left out.

### Not included

- NEXTTEL's and Camtel's wallets: not researched yet.
- Named billers (ENEO, Camwater, Canal+): `pay_bill` is left out.

### Not checked

The BEAC's register of e-money issuers.

## Gabon

**Status:** Airtel Money approved by the maintainer on 2026-12-20. The source below was read on 2026-12-19.

The currency is XAF. Gabonese mobiles keep a trunk 0 (077 12 34 56 is +241 77 12 34 56). The telco names are Google's: Airtel, Moov and Libertis.

### Airtel Money (`ga.airtel_money`)

Provider Airtel Gabon. Telco `Airtel`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Comment ça marche](https://airtelmoney.ga/howItWork) | Airtel Gabon |
| `buy_goods` | Buy Goods | `till` "Merchant code"; `reference` "Reference" (kind `reason`, required) | none documented | [Comment ça marche](https://airtelmoney.ga/howItWork) | Airtel Gabon |

- **Send money** (the "Envoyer de l'argent" tab): « Envoyer de l'argent avec Airtel Money vers tous les réseaux et partout au Gabon. Composer \*150# • Sélectionner l'option 2-Envoyer argent • Entrer numéro de téléphone ou surnom • Entrer montant ». Other networks' numbers only warn. The nickname option is left out, since it can't be checked.
- **Buy Goods** (the "Paiement" tab, « Effectuer un paiement dans un commerce »): « Choisir 10. Autres biens et services • Entrer code commerce • Entrer montant • Entrer référence (Achat) ».

### Not included

- Moov Africa Gabon: moov-africa.ga did not answer on two tries.
- Libertis: no wallet looked at yet.
- Wave: its terms list no Gabon issuer.
- Named billers (SEEG, SATCON, Canal+): `pay_bill` is left out.

### Not checked

The BEAC's register of e-money issuers.

## Chad

**Status:** Airtel Money and Moov Money approved by the maintainer on 2026-12-20. The sources below were read on 2026-12-19 (UTC).

The currency is XAF. Chadian numbers are eight digits, with no trunk 0. The telco names are Google's: Airtel, Moov and Sotel.

### Airtel Money (`td.airtel_money`)

Provider Airtel Tchad. Telco `Airtel`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number"; `reference` "Reference" (kind `reason`, required) | none documented | [Comment utiliser Airtel Money?](https://www.airtel.td/airtelmoney/howItWork) | Airtel Tchad |
| `buy_goods` | Buy Goods | `shop` "Shop code" (kind `phone`); `reference` "Reference" (kind `reason`, required) | none documented | [Comment utiliser Airtel Money?](https://www.airtel.td/airtelmoney/howItWork) | Airtel Tchad |

- **Send money:** « Taper : \*436# … Choisir le sous menu 4 : « Envoyer Argent » Choisir 1 : « National » … Dans le sous menu « Entrer numéro », saisir le numéro de téléphone du bénéficiaire. … Dans le sous menu « Entrer Référence », saisir le motif de la transaction. »
- **Buy Goods:** « Choisir le sous menu 6 « Biens et Services » « Entrer Code Boutique ». Saisir le numéro de téléphone de la boutique. … « Entrer Référence ». Saisir le motif de la transaction. » Since the shop code is the shop's phone number, it is checked as one.

### Moov Money (`td.moov_money`)

Provider Moov Africa Tchad. Telco `Moov`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number"; `reference` "Reference" (kind `reason`, optional) | none documented | [Transfert d'argent national](https://moov-africa.td/moov-money/transfert-dargent-national/) | Moov Money Côte d'Ivoire |
| `buy_goods` | Buy Goods | `merchant` "Merchant number" (kind `phone`); `reference` "Reference" (kind `reason`, optional) | none documented | [Paiement Marchand](https://moov-africa.td/moov-money/paiement-marchand/) | Moov Money Bénin |

- **Send money:** « Envoyez de l'argent à tout moment depuis votre téléphone à un autre utilisateur Moov Money au Tchad », with « Transfert direct entre comptes Moov Money actifs ». No prompts are published.
- **Buy Goods:** « Payez facilement vos achats dans les commerces et services partenaires grâce à votre solde Moov Money ». No prompts are published, so the fields are Moov Bénin's; the reference is optional because Moov Tchad doesn't say it asks for one.

### Not included

- Sotel's wallet: not researched yet.
- Wave: its terms list no Chad issuer.
- Named billers (SNE, Canal+): `pay_bill` is left out.

### Not checked

The BEAC's register of e-money issuers.

## Central African Republic

**Status:** Telecel Money approved by the maintainer on 2026-12-20, and its source read that day.

The currency is XAF. Central African numbers are eight digits, with no trunk 0. The telco names are Google's: Orange, Telecel, Nationlink and A-Cell.

### Telecel Money (`cf.telecel_money`)

Provider Telecel Centrafrique. Telco `Telecel`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient phone number"; `reference` "Reference" (kind `reason`, optional) | none documented | [Telecel Money](https://telecel-rca.com/telecel-money/) | Telecel Ghana |

- **Send money:** the page offers "Send cash to family", "Transfer between Telecel subscribers" and "Transfer to another network". It publishes no prompts or USSD steps, so the fields are Telecel Ghana's, Telecel Centrafrique's sister service. Telecel Ghana's own steps ask for a reference; it is optional here because Telecel Centrafrique doesn't say it asks for one.
- Since Telecel sends to other networks, an Orange, Nationlink or A-Cell number only warns.
- **Buy Goods:** the page lists "Merchant payment", but publishes no prompts, and Telecel Ghana has no Buy Goods journey to borrow, so it is left out.

### Not included

- Orange Money (Orange Centrafrique): orange.cf didn't answer, twice. To recheck.
- Moov Money (Moov Africa Centrafrique): moov-africa.cf didn't answer, twice. To recheck.
- Named billers (ENERCA): `pay_bill` is left out.

### Not checked

The BEAC's register of e-money issuers.

## Equatorial Guinea

**Status:** Muni Dinero approved by the maintainer on 2026-12-20, and its source read that day.

The currency is XAF. Equatoguinean numbers are nine digits, with no trunk 0. The telco names are Google's: GETESA and Muni.

### Muni Dinero (`gq.muni_dinero`)

Provider Muni Dinero S.A. Telco `Muni`. Currency XAF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Muni Dinero on Google Play](https://play.google.com/store/apps/details?id=com.munidinero.subscriber.prod) | none: a plain label |

- **Send money:** Muni Dinero S.A.'s own app listing says the app lets you "send and receive money from Equatorial Guinea, the CEMAC region, and from other countries". It publishes no prompts, and Momo has no sister service to borrow from, so the field is a plain "Phone number". **This is not Muni's own wording.**
- munidinero.com, whose services page is said to give `*423#` then 2 for a national transfer, blocked the browser with a Cloudflare page. To recheck.
- **Buy Goods:** the listing names billers (SEGESA, Canal+) and Muni's own products, not merchant payments, so it is left out.

### Not included

- GETESA: getesa.gq lists only airtime transfers (« \*111\*N° teléfono\*monto\*PIN# Transferencia P2P — Enviar saldo a otro número »), not a money wallet.
- BGFIMobile, BGFIBank's wallet: not researched.
- Named billers (SEGESA, Canal+): `pay_bill` is left out.

### Not checked

The BEAC's register of e-money issuers.

## Comoros

**Status:** MVola approved by the maintainer on 2026-12-20, and its source read that day.

The currency is KMF. Comorian numbers are seven digits, with no trunk 0. The telco names are Google's: Comores Telecom and TELCO.

### MVola (`km.mvola`)

Provider MVola Comores. Telco `TELCO`. Currency KMF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Receiver number" | none documented | [Mvola Comores on the App Store](https://apps.apple.com/us/app/mvola-comores/id6472446298) | MVola Madagascar |
| `buy_goods` | Buy Goods | `till` "Merchant number" (kind `till_number`) | none documented | [Mvola Comores on the App Store](https://apps.apple.com/us/app/mvola-comores/id6472446298) | MVola Madagascar |

- The listing's seller is Telecom Malagasy, MVola Madagascar's operator. It says « Transferez de l’argent a vos proches sans avoir a vous deplacer », « Payez vos achats : factures internet, eau et electricite, television et media, courses » and « Faites-vous payer plus facilement grace a la technologie QR Code ». It publishes no prompts, so the fields are MVola Madagascar's.
- The telco is TELCO only, the network MVola Comores runs on (now branded Yas Comores). MVola Madagascar lists every network because MVola there says it sends to them; MVola Comores doesn't say so. A Comores Telecom number only warns.

### Not included

- Huri Money (Comores Telecom): comorestelecom.km links to its Huri Money app, but the Play listing returns "not found", and the site has no Huri Money page. To recheck.
- Holo (Banque de Développement des Comores): a bank wallet, not researched.
- Named billers: `pay_bill` is left out.

### Not checked

The Banque Centrale des Comores' register of e-money issuers.

## Djibouti

**Status:** D-Money approved by the maintainer on 2026-12-21, and its sources read that day.

The currency is DJF. Djiboutian numbers are eight digits, with no trunk 0. Google lists one mobile range, 77, under the carrier name Evatis. Djibouti Telecom is the only operator.

### D-Money (`dj.d_money`)

Provider Djibouti Telecom. Telco `Evatis`. Currency DJF.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | `name_check`: "Before you confirm, a summary shows the recipient's name and the amount to transfer" | [Money transfer](https://www.d-money.dj/en/services/transfer) | D-Money's own steps |
| `buy_goods` | Buy Goods | `till` "Merchant code" (kind `till_number`) | `name_check`: "You check the merchant's name before paying" | [Merchant payment](https://www.d-money.dj/en/services/merchant-payment) | D-Money's own page |

- **Send money:** in the app, "Enter the amount and the recipient's phone number (e.g. 77…)". On `*111#`, "4. Transfert Domestic", "Transfert Local", the account to debit, the amount, then "Enter the recipient's number". No reference is asked for.
- **Buy Goods:** "You pay with the merchant code displayed at the till". The page's numbered steps are for donations, which use the same "Scan & Pay" and a merchant code "(e.g. 2161)". That is only an example, so the code has no length rule.

### Not included

- International transfers (with IRMAAN): the page was not read.
- WAAFI: its home page doesn't mention Djibouti. Its terms were not read.
- Saba Wallet, DahabPlus Djibouti and MyCAC: bank wallets, not researched.
- Named billers (Djibouti Telecom, ONEAD, EDD, Université de Djibouti, taxes): `pay_bill` is left out.

### Not checked

The Banque Centrale de Djibouti's register of e-money issuers.

## Mauritania

**Status:** Moov Money, Bankily and Masrvi approved by the maintainer on 2026-12-21, and their sources read that day.

The currency is MRU. Mauritanian numbers are eight digits, with no trunk 0. Google lists four carriers: Chinguitel (2x), Mattel (3x), Mauritel (4x) and Rimatel (77). None of the three wallets is tied to one network, so none has a telco and any Mauritanian mobile is accepted without a warning.

### Moov Money (`mr.moov_money`)

Provider Moov Money Mauritel. No telco: the [FAQ](https://www.moov-money.mr/en/faqs/) says accounts can be opened "by anyone with a valid national identification number, regardless of their mobile operator". Currency MRU.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Recipient's phone number" | `name_check`: "The transfer details will appear on your screen: recipient's identity, transfer amount, beneficiary's number" | [Money Transfer](https://www.moov-money.mr/en/customers/core-services/money-transfer/) | Moov Money's own steps |
| `buy_goods` | Buy Goods | `till` "Merchant code" (kind `till_number`) | `name_check`: "A screen will appear showing the merchant's name and MOOV Money code" | [Payment](https://www.moov-money.mr/en/customers/core-services/payment/) | Moov Money's own steps |

- **Send money:** "Enter the recipient's phone number, or select it from your phone's contact list". No reference is asked for.
- **Buy Goods:** "Enter the MOOV Money code displayed at the merchant's location". The FAQ calls it "the merchant code". No length is given.

### Bankily (`mr.bankily`)

Provider Banque Populaire de Mauritanie. No telco: it is a bank's wallet, and its [FAQ](https://www.bankily.mr/faq/) says it sends « à n’importe quel numéro de téléphone en Mauritanie ». Currency MRU.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Bankily l'application](https://www.bankily.mr/bankily-l-application/) | Bankily's own page |
| `buy_goods` | Buy Goods | `till` "Merchant code" (kind `till_number`) | none documented | [Bankily l'application](https://www.bankily.mr/bankily-l-application/) | Bankily's own page |

- **Send money:** « Transférer de l’argent : à un numéro de téléphone ». The English label is a translation.
- **Buy Goods:** « introduire le code du commerçant affiché à la caisse et le montant de la transaction ». The English label is a translation. No length is given.

### Masrvi (`mr.masrvi`)

Provider BMCI. No telco: it is a bank's wallet. Currency MRU.

| Journey | Label | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|
| `send_money` | Send Money | `phone` "Phone number" | none documented | [Send money](https://masrvi.mr/masrvi/envoyer-argent?lang=en) | Masrvi's own page |
| `buy_goods` | Buy Goods | `till` "Merchant identifier" (kind `till_number`) | `name_check`: "Scan the merchant QR, verify its name" | [Merchant payments](https://masrvi.mr/masrvi/paiement-commercants?lang=en) | Masrvi's own page |

- **Send money:** "Transfer instantly to a phone number or beneficiary." The page says to "Check the recipient name and amount before approval", but not that the name is shown, so there is no name check.
- **Buy Goods:** "Pay a partner merchant by scanning a QR code or using its identifier." No length is given.

### Not included

- Sedad (BMI): its page on the bank's site has empty sections, and its Google Play listing only describes the bank.
- MyBIM and other bank apps: not researched. No wallet from Mattel, Chinguitel or Rimatel was looked for.
- Bills (SNDE, SOMELEC, taxes) and bank transfers.

### Not checked

The Banque Centrale de Mauritanie's register of payment institutions.

## Egypt

**Status:** Vodafone Cash, etisalat money, Orange Cash and WE Pay approved by the maintainer on 2026-12-21, including Vodafone Cash, which rests on search results. The sources were read that day.

**Weaker source than usual:** web.vodafone.com.eg blocked the visit ("Request Rejected"), so Vodafone Cash's wording was read from web search results for the cited page, not from the page itself. Recheck it first.

The currency is EGP. Egyptian mobiles are eleven digits with the trunk 0. Google lists four carriers: Vodafone (010), Etisalat (011), Orange (012) and TE (015), which is Telecom Egypt. Each wallet keeps its telco. All four send to other wallets in Egypt, so other networks' numbers only warn.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Vodafone Cash (`eg.vodafone_cash`) | Vodafone Egypt | `Vodafone` | `send_money` | `phone` "Mobile number" | none documented | [Money Transfer](https://web.vodafone.com.eg/en/money-transfer) (via search result) | Vodafone's own steps |
| etisalat money (`eg.etisalat_money`) | e& Egypt | `Etisalat` | `send_money` | `phone` "Mobile number" | none documented | [etisalat money](https://www.etisalat.com.eg/portal/etisalat_money/etisalat_money) | e&'s own steps |
| Orange Cash (`eg.orange_cash`) | Orange Egypt | `Orange` | `send_money` | `phone` "Mobile number" | none documented | [Orange Cash](https://www.orange.eg/en/services/orange-financial-services) | Orange's own steps |
| WE Pay (`eg.we_pay`) | Telecom Egypt | `TE` | `send_money` | `phone` "Receiver's number" | none documented | [WE Pay](https://te.eg/en/web/guest/personal/we-pay) | WE Pay's own steps |

- **Vodafone Cash:** `*9*7#`, money transfer, "Enter the mobile number that you will transfer money to", then the amount.
- **etisalat money:** `*777*1#`, PIN, the amount, "enter the mobile number you want to transfer the money to", then "Re-enter the mobile number again". The FAQ's "How can you Transfer money to anyone?" has the steps.
- **Orange Cash:** `#7115#`, "Select 1: Money transfer", a listed or non-listed recipient, "Enter the mobile number you want to transfer to (Example: 012xxxxxxxx)", then the amount.
- **WE Pay:** "Money Transfer", then "Enter the Receiver's number and the amount to be sent".
- None of the steps asks for a reference or says the recipient's name is shown.

### Not included

- `buy_goods`: etisalat money, Orange Cash and WE Pay describe paying shops by scanning a QR code, with nothing to type. etisalat money's menu lists "Merchant Requests" (`*777*5#`) without steps. No merchant code was found for Vodafone Cash.
- InstaPay and bank wallets: not researched.
- Bills and donations: billers picked from menus.

### Not checked

The Central Bank of Egypt's list of mobile wallets.

## Morocco

**Status:** inwi money, Orange Money, MT Cash, Cash Plus and JIBI approved by the maintainer on 2026-12-21, including JIBI, which rests on search results. The sources were read that day.

**Weaker source than usual:** wafacash.com blocked the visit (Cloudflare), so JIBI's steps were read from web search results for the cited pages, which paraphrase them. Recheck it first.

The currency is MAD. Moroccan mobiles are ten digits with the trunk 0. Google lists four carriers: Orange, Maroc Telecom, Inwi and Al Hourria Telecom. No wallet has a telco, so no network's number warns: the first four say any Moroccan mobile number can open an account, and for JIBI this couldn't be checked.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| inwi money (`ma.inwi_money`) | inwi | none | `send_money` | `phone` "Recipient's mobile number" | none documented | [FAQ](https://inwimoney.ma/fr/faq) | inwi money's own steps |
| inwi money | inwi | none | `buy_goods` | `merchant` "Merchant's phone number" | none documented | [FAQ](https://inwimoney.ma/fr/faq) | inwi money's own steps |
| Orange Money (`ma.orange_money`) | Orange Maroc | none | `send_money` | `phone` "Mobile phone number" | none documented | [Envoyer de l'argent](https://www.orange.ma/orangemoney/Nos-services/Envoyer-de-l-argent-partout-au-Maroc) | Orange's own steps |
| MT Cash (`ma.mt_cash`) | Maroc Telecom | none | `send_money` | `phone` "Recipient's phone number", optional `reference` "Reference" | none documented | [Client](https://www.mtcash.ma/client/) | Moov Money Côte d'Ivoire, from the same group |
| MT Cash | Maroc Telecom | none | `buy_goods` | `merchant` "Merchant's phone number" | none documented | [Services](https://www.mtcash.ma/services-mtcash/) | MT Cash's own steps |
| Cash Plus (`ma.cash_plus`) | Cash Plus | none | `send_money` | `phone` "Phone number", `reason` "Reason for transfer" | none documented | [FAQ](https://www.cashplus.ma/mobile/frfaq) | Cash Plus's own steps |
| JIBI (`ma.jibi`) | Wafacash | none | `send_money` | `phone` "Recipient's phone number" | none documented | [Send money to a mobile](https://www.wafacash.com/index.php/en/node/1925) (via search result) | a plain label, not Wafacash's wording |
| JIBI | Wafacash | none | `buy_goods` | `merchant` "Merchant's phone number" | none documented | [How to pay with JIBI](https://www.wafacash.com/index.php/en/node/1915) (via search result) | Wafacash's steps |

- **inwi money:** open to "Toute personne disposant d'un numéro mobile marocain, quel que soit son opérateur télécom". Sending: « Transfert vers mobile », "Indiquez le numéro mobile du bénéficiaire". Paying: "Scannez le QR code du commerçant : il est également possible d'entrer directement le numéro de téléphone du commerçant".
- **Orange Money:** the [App Store listing](https://apps.apple.com/us/app/orange-money-maroc/id1488773288) says "quel que soit votre opérateur". Sending: "Renseignez le numéro de téléphone mobile à recharger et le montant désiré". The transfer page does say "à recharger" (to top up).
- **MT Cash:** open "quel que soit votre opérateur téléphonique". "Envoyez de l'argent à tout moment depuis votre mobile partout au Maroc" confirms sending, without steps. Paying: "Saisissez le numéro de téléphone de votre marchand ou scanner son QR code".
- **Cash Plus:** open to "Toute personne disposant d'un numéro national de téléphone mobile actif". Sending: "saisissez le numéro téléphone", the amount, then "Saisissez le motif du transfert", so the reason is required.
- **JIBI:** sending takes the recipient's details or a contact, then the amount; paying takes the merchant's phone number, then the amount.

### Not included

- `buy_goods` for Orange Money, which pays shops by QR code only, and for Cash Plus, which confirms merchant payments but publishes no steps.
- Barid Pay, Damane Cash, Chaabi Payment, Lana Cash and Al Filahi Cash: a quick search found no steps, and their own sites were not opened.
- Cash pickup at an agency, bank transfers by RIB and bills.

### Not checked

Bank Al-Maghrib's list of payment institutions.

## Tunisia

**Status:** Flouci, walletii, Kashy, IZI and Enda Tao approved by the maintainer on 2026-12-21. The sources were read that day.

**No steps published:** walletii, Kashy and IZI confirm sending by phone number but don't publish the steps, so their label is the service's own wording, not a prompt from a screen.

The currency is TND. Tunisian numbers are eight digits, with no trunk 0. Google lists four carriers: Ooredoo, Orange, Tunisie Telecom and Watany Ettisalat. No wallet has a telco, because none asks for a particular network's number, so no network's number warns.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Flouci (`tn.flouci`) | Flouci | none | `send_money` | `phone` "Phone number", optional `reason` "Message" | none documented | [Send money](https://flouci.com/en/feature/envoi-argent) | Flouci's own steps |
| walletii (`tn.walletii`) | Ooredoo Fintech Tunisie | none | `send_money` | `phone` "Phone number" | none documented | [Conditions d'utilisation](https://www.walletii.tn/customer-terms) | walletii's terms |
| Kashy (`tn.kashy`) | Tunisie Telecom | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/fr/app/kashy/id6756111686) | Kashy's own listing |
| IZI (`tn.izi`) | Zitouna Paiement | none | `send_money` | `phone` "Phone number" | none documented | [Transfert d'argent national](https://www.zitounapayment.com/nos-services/transfert-dargent/) | Zitouna Paiement's service page |
| Enda Tao (`tn.enda_tao`) | Enda Tao | none | `send_money` | `phone` "Phone number" | none documented | [Transfert d'argent national](https://www.endatao.tn/nos-services/transfert-dargent-national/) | Enda Tao's own steps |
| Enda Tao | Enda Tao | none | `buy_goods` | `merchant` "Merchant's phone number" | none documented | [Paiement marchand](https://www.endatao.tn/nos-services/paiement-marchand/) | Enda Tao's own steps |

- **Flouci:** "enter the phone number linked to their Flouci account or their full name. You can also scan their QR code", then "Enter the transaction amount and don't forget to add a short message with your transaction".
- **walletii:** "vous êtes responsable de l'exactitude du numéro de téléphone, de l'alias ou du code QR utilisé". It sends to walletii or any compatible wallet in Tunisia. The [FAQ](https://www.walletii.tn/faq) asks for "un numéro de mobile tunisien" to open an account.
- **Kashy:** launched by Tunisie Telecom and operated by ViaMobile. "Envoi instantané vers un autre utilisateur Kashy, par numéro de téléphone ou QR code". On the day of reading, kashy.tn said its new site was coming soon.
- **IZI:** "Transfert par numéro de téléphone", "Transfert par QR code". The [App Store listing](https://apps.apple.com/ao/app/izi/id1603653941) asks for "un Numéro national GSM actif".
- **Enda Tao:** sending is "Envoyez de l'argent", then "Ecrivez le numéro de téléphone ou scannez le Qr code". Paying is "Payer", then "Entrez le numéro de téléphone du marchand ou scannez le Qr Code".
- Flouci also takes a full name, walletii an alias, and all five a QR code. Only the phone number is covered.

### Not included

- `buy_goods` for Flouci, walletii, Kashy and IZI: shops are paid by QR code, with no number to type. Flouci also finds a shop by its name.
- D17 (La Poste Tunisienne): d17.tn didn't answer, and the App Store listing doesn't say what is typed to send money.
- Wafacash Tunisie: no Tunisian page with steps was found.
- Bank wallets: not researched.
- Bills, top ups and bank transfers by RIB.

### Not checked

The Central Bank of Tunisia's list of payment institutions.

## Algeria

**Status:** WIMPAY BNA approved by the maintainer on 2026-12-21. The sources were read that day.

**No steps published:** one line in BNA's Google Play listing says that money can be sent to a mobile number. The label is the listing's own wording, not a prompt from a screen.

The currency is DZD. Algerian mobile numbers are ten digits with the trunk 0. Google lists three carriers: Mobilis, Djezzy and Ooredoo. WIMPAY BNA is a bank's app, so it has no telco and no network's number warns.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| WIMPAY BNA (`dz.wimpay_bna`) | Banque Nationale d'Algérie | none | `send_money` | `phone` "Mobile phone number" | none documented | [Google Play listing](https://play.google.com/store/apps/details?id=com.beyn.bna.wimpay.customer) | BNA's own listing |

- **WIMPAY BNA:** "Transférer de l'argent via un numéro de téléphone mobile". BNA's [service page](https://www.bna.dz/fr/particulier-wimpay-bna/) confirms "opérations de virements pour les utilisateurs « WIMPAY-BNA »", but doesn't say what is typed.

### Not included

- `buy_goods`: shops are paid by QR code, with no number to type.
- WIMPAY DZ BNA, BNA's newer interbank app: its [page](https://www.bna.dz/fr/wimpay-bna-interbancaire/) says "Cherchez l'ALIAS (Pseudo) ou le RIB de votre bénéficiaire", not a phone number.
- WIMPAY from BEA, BDL, CPA, CNEP and Al Salam Bank: their listings say "Envoyez de l'argent à vos proches sans saisir leur RIB", but not what is typed instead. bdl.dz didn't answer, and Al Salam Bank's site rejected the request.
- BaridiMob (Algérie Poste): transfers use the recipient's RIP, a postal account number, and Barid Pay uses QR codes (via search result; poste.dz didn't answer).
- Mobilis, Djezzy and Ooredoo: no wallet of their own was found.

### Not checked

The Bank of Algeria's list of payment providers.

## Libya

**Status:** SADAD and Hawelli approved by the maintainer on 2026-12-21. The sources were read that day.

**No steps published:** Hawelli confirms sending by phone number but doesn't publish the steps, so its label is the service's own wording, not a prompt from a screen.

The currency is LYD. Libyan mobile numbers are ten digits with the trunk 0. Google lists three carriers: Al-Madar, Libyana and Libya Telecom & Technology. The labels are translated from Arabic.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| SADAD (`ly.sadad`) | Almadar Aljadid | Al-Madar | `send_money` | `phone` "Recipient's mobile number" | none documented | [Money transfer](https://sadad.almadar.ly/services/moneyTransfer) | SADAD's own steps |
| SADAD | Almadar Aljadid | Al-Madar | `buy_goods` | `till` "Merchant number", optional `reason` "Notes" | none documented | [Paying a merchant](https://sadad.almadar.ly/services/paymentToMerchant) | SADAD's own steps |
| Hawelli (`ly.hawelli`) | Zaho | none | `send_money` | `phone` "Phone number" | none documented | [Google Play listing](https://play.google.com/store/apps/details?id=com.fikratech.hawelli) | Hawelli's own listing |

- **SADAD, sending:** "يتم إدخال رقم نقال المشترك المراد تحويل له المال" (enter the mobile number of the subscriber to send to), then the amount and the PIN. An alias also works; only the phone number is covered.
- **SADAD, paying a shop:** "أطلب رقم التاجر الخاص من البائع" (ask the seller for the merchant number), then the amount, then "يمكن ادخال أي ملاحظات (اختياري)" (any notes, optional). SADAD gives each merchant its number and publishes no format, so there is no rule. A QR code and *666# also work.
- **SADAD, telco:** [signing up through an agent](https://sadad.almadar.ly/subscription) asks for a "رقم مدار" (an Al-Madar number). The pages carry a 2018 copyright; the current [App Store listing](https://apps.apple.com/us/app/id6469495342) still describes both services.
- **Hawelli:** "التحويل باستخدام رقم الهاتف" (transfer using the phone number). [Its page](https://zaho.ly/hawelli) says it is licensed by the Central Bank of Libya. The [Central Bank's list](https://cbl.gov.ly/en/electronic-payment/), which goes by company name, doesn't show Zaho or Hawelli.

### Not included

- `buy_goods` for Hawelli: shops are paid by QR code or NFC, with no number to type.
- ATIB Pay: its [listing](https://apps.apple.com/us/app/atib-wallet/id1510038405) says a shop's phone number can be typed, but the apps haven't been updated since 2024 and the bank's page for it now goes to the home page.
- LYPay, the Central Bank's instant payment service: it uses an IBAN (via search result).
- Libya Guide GPay: it takes a wallet number, with no format given.
- EVO, BCD Wallet, Digital Dinar and PayNow: their listings don't say what is typed.
- MobiCash, Yussor Pay and Masrafi Pay: they pay shops from a bank account, and no payment steps were found.
- OnePay, MIZA, RunPay, Edfali and Barid Pay: no official page with steps was found.

## Sudan

**Status:** Sah, Bede and MyCashi approved by the maintainer on 2026-12-21. The sources were read that day.

**No steps published:** all three confirm sending by phone number, but none has a live page with its steps. The labels are not prompts from a screen.

The currency is SDG. Sudanese mobile numbers are ten digits with the trunk 0. Google lists four carriers: Zain, MTN, Sudatel and Network of The World Ltd.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Sah (`sd.sah`) | Sudani Fintech | none | `send_money` | `phone` "Registered mobile number" | none documented | [Receiving funds](https://www.sah.sd/en/receiving-funds) | Sah's own wording |
| Bede (`sd.bede`) | Zain Fintech | Zain | `send_money` | `phone` "Phone number" | none documented | [FAQs](https://bede.sd/faqs/) | a plain label |
| MyCashi (`sd.mycashi`) | Cashi | none | `send_money` | `phone` "Recipient's phone number" | none documented | [Cashi for individuals](https://getcashi.com/ar/individuals) | Cashi's older blog, via search result |

- **Sah:** "Another Sah account holder can send money to you directly using your registered mobile number or your Sah QR ID." [Its FAQs](https://www.sah.sd/en/support) say *500# is for Sudani subscribers and the app is "for all networks", so it isn't tied to a telco.
- **Bede:** the FAQs list "Wallet to wallet" and answer "What happens if I send money to a non-registered phone no. ?". No page says only Zain numbers can register, but it is Zain's own wallet, so another network's number only warns.
- **MyCashi (weaker source):** the page confirms sending money between MyCashi users. "ادخل رقم هاتف المستلم او رقم حسابه في ماي كاشي" (enter the recipient's phone number or their MyCashi account number) was read via a search result of Cashi's older blog; the old blog pages opened now give a 404, and the live pages read don't repeat it. The account number is left out because its format isn't published.

### Not included

- `buy_goods`: all three confirm paying merchants, but none says what is typed.
- MTN MoMo: [reported as restored](https://techafricanews.com/2026/12/16/mtn-sudan-fintech-restores-momo-mobile-money-service/) on 2026-12-16, but no page about it was found on MTN Sudan's site.
- Gorooshi: [Sudani's page](https://sudani.sd/en/grooshi/) confirms transfers between subscribers but not what is typed. Sudani Fintech now runs Sah; whether Gorooshi is still open wasn't confirmed.
- Bankak: a bank app that uses a CIF or account number.
- Bravo Sudan Pay: its listing shows no transfers by phone number.

### Not checked

Fawry, O-Cash, Rita Pay, MASHREG, AMIN Plus, AlNile Sahil, Soona-Pay, albarakaPay and Hala Plus.

## Angola

**Status:** UNITEL Money, Afrimoney, é-Kwanza and PayPay approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is AOA. Angolan mobile numbers are nine digits with no trunk 0. Google lists three carriers: UNITEL, Africell and Movicel. The labels are translated from Portuguese.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| UNITEL Money (`ao.unitel_money`) | UNITEL | UNITEL | `send_money` | `phone` "Recipient's number", optional `reason` "Note" | `name_check` | [Transferring money](https://unitelmoney.ao/ajuda/como-transferir-dinheiro-no-unitel-money/) | UNITEL Money's own steps |
| UNITEL Money | UNITEL | UNITEL | `buy_goods` | `till` "Merchant code" | none documented | [How it works](https://unitelmoney.ao/como-funciona/) | UNITEL Money's own wording |
| Afrimoney (`ao.afrimoney`) | Africell | Africell | `send_money` | `phone` "Receiver's number" | `name_check` | [Transferring money](https://www.africell.ao/afrimoney_services/Transferir-Dinheiro/) | Afrimoney Gambia |
| Afrimoney | Africell | Africell | `buy_goods` | `till` "Merchant code" | `name_check` | [Services](https://www.africell.ao/en/afrimoney-en/services/) | Afrimoney's own steps |
| é-Kwanza (`ao.e_kwanza`) | Pay4all | none | `send_money` | `phone` "Phone number" | none documented | [é-Kwanza](https://e-kwanza.ao/) | é-Kwanza's own wording |
| é-Kwanza | Pay4all | none | `buy_goods` | `merchant` "Phone number" | none documented | [é-Kwanza](https://e-kwanza.ao/) | é-Kwanza's own wording |
| PayPay (`ao.paypay`) | Conectando | none | `send_money` | `phone` "Phone number" | none documented | [PayPay Angola](https://paypayafrica.com/angola/) | PayPay's older pages, via search result |

- **UNITEL Money, sending:** "Insere o número da pessoa que pretendes enviar dinheiro" (enter the number of the person to send to). *449# also asks for "uma nota (opcional)" (an optional note) and shows "o nome da pessoa que vai receber o dinheiro" (the recipient's name) before the PIN.
- **UNITEL Money, paying a shop:** the page says to pay a merchant in the app or by *449#, and "Confirma o código de agente ou comerciante" (check the agent or merchant code), which identifies the shop. The steps aren't published.
- **Afrimoney, sending:** *777# asks for "os dados do destinatário" (the recipient's details) after a choice of ways to send, so the page doesn't name a phone number. The recipient's name is shown before the PIN.
- **Afrimoney, paying a shop:** *777#, option 5, "The merchant code", then the amount; "the merchant identity" is shown before the PIN.
- **é-Kwanza:** *402*1# sends "Para nº de telefone" (to a phone number). *402*3# has "Paga por telefone" (pay by phone), which takes the phone number to pay. Anyone with an active phone can join, so it isn't tied to a telco.
- **PayPay (weaker source):** the page confirms transfers between PayPay users. That they use the recipient's phone number was read via search results of PayPay's older pages; the one opened gives a 404. PayPay's [KWiK page](https://paypayafrica.com/angola/kwik) lists IBAN, e-mail, address and alias for transfers to other banks and wallets.
- No format is published for merchant codes, so there is no rule.

### Not included

- `buy_goods` for PayPay: shops are paid by QR code, with nothing to type.
- é-Kwanza's "Paga por referência": it pays bills by reference.
- KWiK: the transfer network between wallets and banks, not a wallet.
- Multicaixa Express: it works from bank cards.

### Not checked

BAI Paga, Guita, Xikila Money, SB24, Sol Kumbu, Net Yetu, and whether Movicel has a wallet.

## Namibia

**Status:** MTC Maris, PayPulse, eWallet, EasyWallet and MobiMoney approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is NAD. Namibian mobile numbers are nine digits after a trunk 0. Google lists four carriers: MTC, Telecom Namibia, MTN and TN Mobile.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MTC Maris (`na.maris`) | MTC | MTC | `send_money` | `phone` "Mobile number" | none documented | [How it works](https://www.maris.com.na/how-it-works) | Maris's own merchant steps |
| MTC Maris | MTC | MTC | `buy_goods` | `merchant` "Mobile number" | none documented | [How it works](https://www.maris.com.na/how-it-works) | Maris's own steps |
| PayPulse (`na.paypulse`) | Standard Bank Namibia | none | `send_money` | `phone` "Beneficiary mobile number" | none documented | [Send money via USSD](https://help.paypulse.na/how-to-send-money-via-ussd/) | PayPulse's own steps |
| PayPulse | Standard Bank Namibia | none | `buy_goods` | `till` "Merchant ID" | none documented | [Pay a merchant via USSD](https://help.paypulse.na/how-to-pay-a-merchant-ussd/) | PayPulse's own steps |
| eWallet (`na.ewallet`) | FNB Namibia | none | `send_money` | `phone` "Cellphone number" | none documented | [eWallet](https://www.fnbnamibia.com.na/eWallet/index.html) | FNB's own steps |
| EasyWallet (`na.easywallet`) | Bank Windhoek | none | `send_money` | `phone` "Phone number" | none documented | [Mobile App FAQs](https://www.bankwindhoek.com.na/Pages/FAQ/MobileAppFAQ.aspx) | Bank Windhoek's own wording |
| MobiMoney (`na.mobimoney`) | Nedbank Namibia | none | `send_money` | `phone` "Cellphone number" | none documented | [MobiMoney](https://www.nedbank.com.na/personal/bank/digital-banking/mobimoney.html) | Nedbank's Send Money |

- **MTC Maris:** *140*682#, "Select Pay merchant and enter their identifier (mobile number)". The page lists sending money but gives no steps for it, so its label is the merchant steps' wording.
- **PayPulse:** *140*6626# asks to "Enter Beneficiary mobile number", or to "Enter Merchant ID" under "Pay Merchant". Money can go to "any mobile number in Namibia". No format is published for merchant IDs, so there is no rule.
- **eWallet:** *140*321# asks to "Key in the Cellphone number you want to send to". The sender uses an FNB account; the recipient needs no bank account.
- **EasyWallet:** the app has a "phone number input field". On 2025-11-12 Bank Windhoek said wallet-to-wallet sending was "Currently available to MTC mobile users", with TN Mobile to follow. Whether that has changed wasn't found, so other networks get no warning.
- **MobiMoney:** its page lists "Send or receive money to or from a cellphone number" but no steps. The label is from Nedbank's [Send Money](https://www.nedbank.com.na/personal/bank/digital-banking/send-money.html), which sends from a Nedbank account: "Enter the cellphone number and amount".

### Not included

- PayToday: its site's certificate is for another address, so it wasn't opened. Search results show payers choosing a contact or a listed business, with nothing documented to type.
- BlueVoucher: a cash voucher, not a wallet.
- WiCodes and QR codes: a one-time code or a scan, with no merchant number to type.

### Not checked

MTC's older MTC Money page, Letshego, NamPost, and whether TN Mobile has a wallet.

## Guinea-Bissau

**Status:** Orange Money and TeleTaku approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is XOF. Bissau-Guinean mobile numbers are nine digits with no trunk 0. Google lists three carriers: Orange, Spacetel and Guinetel. Spacetel was MTN's company until Telecel bought it in 2024, so Telecel's numbers are Spacetel's here. The labels are translated from Portuguese.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Orange Money (`gw.orange_money`) | Orange Bissau | Orange | `send_money` | `phone` "Recipient's phone number" | none documented | [Transfers](https://www.orange-bissau.com/pt/transferencia-e-levantamento-via-orange-money.html) | Orange Bissau's own steps |
| Orange Money | Orange Bissau | Orange | `buy_goods` | `till` "Merchant code" | none documented | [Transfers](https://www.orange-bissau.com/pt/transferencia-e-levantamento-via-orange-money.html) | Orange Mali |
| TeleTaku (`gw.teletaku`) | Telecel | Spacetel | `send_money` | `phone` "Recipient phone number", optional `reference` "Reference" | none documented | [TeleTaku](https://telecel.gw/mobile-money) | Telecel Cash Ghana |

- **Orange Money, sending:** the shortcut is `#144#1*1*`, then "Numero de telefone do beneficiário" (the recipient's phone number), "Montante à transferir" (the amount) and the PIN.
- **Orange Money, paying a shop:** the page lists "Fazer compras e pagar por serviços: EAGB, Canal+, Comerciantes" (buy and pay for services, merchants included) but gives no steps. The field is Orange Mali's, which also uses #144#. No format is published, so there is no rule.
- **TeleTaku:** "Envie dinheiro para qualquer número Telecel" (send money to any Telecel number). No prompts are published. The reference is Telecel Cash Ghana's and is optional here, as nothing in Guinea-Bissau asks for it.

### Not included

- `buy_goods` for TeleTaku: the page confirms "Pagamento a Comerciantes" (paying merchants) but gives no steps, and no other Telecel service has them.
- MTN MoMo: MTN sold its company to Telecel, whose site offers TeleTaku.
- Orange Money's transfer with a code: a cash voucher for people without an account.
- Wave: no sign was found that it operates there.

## São Tomé and Príncipe

**Status:** Dobra Digital approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is STN. Sao Tomean mobile numbers are seven digits with no trunk 0. Google lists two carriers: CSTmovel and Unitel. Dobra Digital is Golfintech's, a payment institution licensed by the central bank, and isn't tied to a network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Dobra Digital (`st.dobra_digital`) | Golfintech | none | `send_money` | `account` "Reference", optional `reason` "Message" | `name_check` | [Google Play](https://play.google.com/store/apps/details?id=io.ionic.dobra.digital) | the app's Transfer screenshot |
| Dobra Digital | Golfintech | none | `buy_goods` | `till` "Reference" | none documented | [Dobra Digital](https://golfintech.st/dobra-digital) | Golfintech's own wording |

- **Sending:** the Transfer screenshot shows the recipient as "Ana Costa", "Reference: 1357", then "Amount" and "Message (optional)". The name is on the screen before paying. This is the only send money here without a phone number.
- **Paying a shop:** "Pay merchants, services and individuals by QR Code or reference".
- **Format:** the references in the screenshots have four digits, but no rule is published, so there is none here.

### Not checked

- The step where the recipient is entered: no screenshot shows it. Accounts are registered with a phone number, so the app may accept one there too.

### Not included

- CST and Unitel: web searches, their own sites included, found no wallet from either.
- BISTP Mobile: a bank's app; how its transfers work isn't described.

## Mauritius

**Status:** my.t money, blink, MCB Juice, Pop and SBM Tag approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is MUR. Mauritian mobile numbers are eight digits with no trunk 0; landlines are mostly seven. Google lists three carriers: Cellplus (Mauritius Telecom), Emtel and MTML. None of the five services is tied to a network: my.t money is open to "anyone with a smartphone and a local SIM card", and the others work from a bank account.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| my.t money (`mu.myt_money`) | Mauritius Telecom | none | `send_money` | `phone` "Mobile number", `reason` "Note" | none documented | [my.t money FAQ](https://www.myt.mu/support/mytmoney/1/money) | my.t money's own steps |
| my.t money | Mauritius Telecom | none | `buy_goods` | `merchant` "Mobile number" | none documented | [my.t money FAQ](https://www.myt.mu/support/mytmoney/1/money) | my.t money's own steps |
| blink (`mu.blink`) | Emtel | none | `send_money` | `phone` "Mobile number", `reason` "Remarks" | none documented | [blink support](https://blink.emtel.com/support/) (via search result) | blink's own steps |
| blink | Emtel | none | `buy_goods` | `merchant` "Mobile number" | none documented | [blink support](https://blink.emtel.com/support/) (via search result) | blink's own wording |
| MCB Juice (`mu.mcb_juice`) | MCB | none | `send_money` | `phone` "Mobile number" | none documented | [MCB Juice](https://mcb.mu/juice) | not the provider's prompt |
| Pop (`mu.pop`) | Bank One | none | `send_money` | `phone` "Mobile number", `reason` "Remarks" | none documented | [Send to a phone number](https://www.pop.mu/send-to-a-phone-number/) | Pop's own steps |
| SBM Tag (`mu.sbm_tag`) | SBM Bank (Mauritius) | none | `send_money` | `phone` "Mobile number" | none documented | [SBM Tag](https://banking.sbmgroup.mu/sbm-tag) | not the provider's prompt |

- **my.t money:** "Transfer by mobile number. Select the number from your contact list, add your amount, put down a note for your own reference". The note isn't said to be optional, so it is required here. A shop can be paid "via the mobile number displayed at your merchant QR code counter".
- **blink (via search result):** "enter the mobile number of the beneficiary, enter the amount, enter the Remarks", and "as an alternative, you may pay using the merchant's mobile phone number". The support page refused our browser, so this is a weaker source. Only blink users can receive.
- **MCB Juice:** "Send money to a bank account, card, or mobile number". No prompts are published; "Mobile number" is MCB's wording, not its prompt.
- **Pop:** "enter a mobile number. Enter the amount you wish to send. Enter your remarks." The remarks aren't said to be optional, so they are required here.
- **SBM Tag:** "Pay to mobile and Request money: Transfer funds or request payments from other SBM Tag users". No prompts are published.

### Not included

- `buy_goods` for MCB Juice, Pop and SBM Tag: shops are paid by QR code, so there is no number to type.
- Transfers to bank accounts: these are bank payments, not mobile money.
- Emtel Cash: its page no longer exists.

### Not checked

- Other banks' apps, such as MauBank's and Absa's.

## Seychelles

**Status:** Airtel Money and eboo approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is SCR. Seychellois mobile numbers are seven digits, as long as landlines, with no trunk 0. Google lists three carriers: CWS (Cable & Wireless), Airtel and Intelvision.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Airtel Money (`sc.airtel_money`) | Airtel Seychelles | Airtel | `send_money` | `phone` "Phone number" | none documented | [Customer terms](https://cdn-webportal.airtelstream.net/website/airtel-money/seychelles/assets/pdf/Customer-Subscriber-Terms-and-Conditions.pdf) (via search result) | Airtel Uganda |
| eboo (`sc.eboo`) | Nebula Fintech | none | `send_money` | `phone` "Mobile number" | none documented | [Google Play](https://play.google.com/store/apps/details?id=com.bpc.eboo) | not the provider's prompt |

- **Airtel Money (via search result):** "You may send E-Money to any Participant on the Airtel Money System as well as any mobile telephone user on any network by following the instructions on your phone's Airtel Money menu". The PDF itself wasn't opened, so this is a weaker source. No prompts are published.
- **eboo:** "Send money to other eboo users with their mobile number". New users register with a Seychelles mobile number of any network. No prompts are published; "Mobile number" is eboo's wording, not its prompt.

### Not included

- `buy_goods` for Airtel Money: the customer terms confirm paying shops, but the merchant terms have the cashier enter the customer's number and the customer approve with a PIN. No number for the customer to type is published.
- `buy_goods` for eboo: shops are paid by QR code.
- Cable & Wireless: third parties mention a wallet, under different names, but nothing from the company was found except airtime transfers.
- Intelvision: no wallet was found.

## Eritrea

**Status:** M-Nakfa approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is ERN. Eritrean mobile numbers are seven digits after a trunk 0, as long as landlines. Google lists one carrier, EriTel.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| M-Nakfa (`er.m_nakfa`) | Himbol Community Financial Services | none | `send_money` | `phone` "Mobile phone number" | none documented | [Customers and Partners Guide](https://erihimbol.com/assets/Himbol%20-%20Customers%20and%20Partners%20Guide-CrBqoCzf.pdf) | not the provider's prompt |

- **M-Nakfa:** the guide lists, under "Core Features Currently Active", "Send money instantly to friends or family using their registered mobile phone number." No prompts are published; "Mobile phone number" is Himbol's wording, not its prompt.
- [Himbol's site](https://erihimbol.com/) adds "to any M-Nakfa user across Eritrea", and names no network.

### Not included

- `buy_goods` for M-Nakfa: the guide confirms paying registered cafes, restaurants and shops, but not what the customer types.
- An EriTel wallet: only a third-party guide describes one. EriTel's home page and menu show none.

### Not checked

- M-Nakfa's own site, mnakfa.erihimbol.com, no longer resolves.

## Nigeria

**Status:** all eight approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is NGN. Nigerian mobile numbers are ten digits after a trunk 0, as long as landlines. Google lists MTN, Airtel, Glo, 9mobile and several smaller carriers. Several wallets use the phone number without its first 0 as the account number; a phone field accepts it either way.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MoMo PSB (`ng.momo_psb`) | MoMo Payment Service Bank (MTN) | MTN | `send_money` | `phone` "Recipient's Phone Number", optional `reason` "Reason for sending" | none documented | [MoMo PSB FAQ](https://www.momo.ng/frequently-asked-questions/) | MTN Uganda |
| SmartCash (`ng.smartcash`) | SmartCash Payment Service Bank (Airtel) | Airtel | `send_money` | `phone` "Phone number" | none documented | [Google Play](https://play.google.com/store/apps/details?id=com.africa.smartcash) | Airtel Uganda |
| G-Kala (`ng.g_kala`) | MoneyMaster Payment Service Bank (Glo) | none | `send_money` | `phone` "Mobile number" | none documented | [Send & Receive Money](https://moneymasterpsb.com/personal-banking/send-receive-money/) | not the provider's prompt |
| G-Kala | MoneyMaster Payment Service Bank (Glo) | none | `buy_goods` | `till` "Merchant code", 8 digits | none documented | [Pay Merchant](https://moneymasterpsb.com/personal-banking/pay-merchant/) | G-Kala's own steps |
| 9PSB (`ng.9psb`) | 9 Payment Service Bank | none | `send_money` | `phone` "Phone number" | none documented | [Bank9ja](https://9psb.com.ng/bank9ja/) | not the provider's prompt |
| Hope PSBank (`ng.hope_psbank`) | Hope Payment Service Bank | none | `send_money` | `phone` "Phone number" | none documented | [App Store](https://apps.apple.com/us/app/hope-psbank-app/id1562320804) | not the provider's prompt |
| OPay (`ng.opay`) | OPay Digital Services | none | `send_money` | `phone` "Phone number" | none documented | [App Store](https://apps.apple.com/ng/app/opay-beyond-banking/id1463776084) | not the provider's prompt |
| PalmPay (`ng.palmpay`) | PalmPay | none | `send_money` | `phone` "Phone number" | none documented | [PalmPay on X](https://x.com/palmpay_ng/status/1250036669954306048) (via search result) | not the provider's prompt |
| Paga (`ng.paga`) | Paga | none | `send_money` | `phone` "Recipient's mobile number" | none documented | [my242](https://www.mypaga.com/my242/) | Paga's own steps |

- **MoMo PSB:** the FAQ has a friend "click on “Transfer to Wallet”, or dial *671*1*1*1* your MTN phone number#". It adds "Your MTN Phone number without the first zero is your MoMo account number." It shows no reason, so that field is optional.
- **SmartCash:** "Transfer Money instantly to any mobile number or Bank accounts."
- **G-Kala:** money goes "To any mobile number". To pay a shop: "Dial *995# Enter 8 digits merchant code Enter amount Enter your G-Kala PIN". Its [Google Play page](https://play.google.com/store/apps/details?id=com.moneymasterpsb.app) lets "Non-Glo Customers" open an account, so no network warns.
- **9PSB:** "Send money to any phone number". Its FAQ says "your phone number is also your account number".
- **Hope PSBank:** "Send money to new payees using their bank details or just phone number".
- **OPay:** "Send money using a phone number or bank account to others, including non-OPay users."
- **PalmPay (via search result):** a 2020 post: "Your PalmPay number is now your account number". It is about sending from bank apps, and the post itself wasn't opened, so this is the weakest source here.
- **Paga:** "Dial *242*4# and enter the amount", then "Enter recipients mobile number or 10-digit NUBAN account number".

### Not included

- Sending to a bank account number (NUBAN): a bank transfer, so it belongs in laravel-bank.
- `buy_goods` for MoMo PSB: shops use a QR code, or enter the customer's number themselves.
- `buy_goods` for SmartCash: shops are paid by QR code.
- MoMo PSB's transfers to other African countries: the pages read show no steps.

### Not checked

- Firstmonie, eaZyMoney, PocketMoni, Ecobank Mobile Money, KongaPay, Moniepoint and Kuda.

## South Africa

**Status:** all six approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is ZAR. Google lists Vodacom, MTN, Cell C, Telkom Mobile and Rain, among others. Every wallet here sends to any South African number, so none is tied to a network.

**Lengths:** Google's data allows mobile numbers of 5 to 9 digits after the trunk 0, so it takes `082 345` as a whole number. ICASA, the regulator, says that "numbers are 10 digits long", counting the 0, "with the exception of machine-related numbers, which are 14 digits, and short codes" ([Numbering](https://www.icasa.org.za/pages/numbering)). The package asks for all 10. This is the one phone rule that doesn't come from Google's data; the maintainer approved it on 2026-12-21.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MTN MoMo (`za.mtn_momo`) | MTN South Africa | none | `send_money` | `phone` "Recipient's Phone Number", optional `reason` "Reason for sending" | none documented | [Google Play](https://play.google.com/store/apps/details?id=com.momosa) | MTN Uganda |
| VodaPay (`za.vodapay`) | Vodacom | none | `send_money` | `phone` "Mobile number", optional `note` "Note" | none documented | [VodaPay FAQ](https://vodapay.vodacom.co.za/vodapay/personal/faq) | VodaPay's own steps |
| eWallet (`za.ewallet`) | FNB | none | `send_money` | `phone` "Recipient's cellphone number", `first_name` "Name", `surname` "Surname" | none documented | [eWallet](https://www.fnb.co.za/send-money/eWallet/index.html) | FNB's own steps |
| Instant Money (`za.instant_money`) | Standard Bank | none | `send_money` | `phone` "Recipient's cellphone number" | none documented | [Instant Money](https://www.standardbank.co.za/southafrica/personal/products-and-services/ways-to-bank/innovative-payment-solutions/instant-money) | the wallet's own steps (via search result) |
| ChatWallet (`za.chatwallet`) | Absa | none | `send_money` | `phone` "Cellphone number" | none documented | [ChatWallet FAQs](https://www.absa.co.za/self-service/digital-banking-services/digital-ways-to-pay/chatwallet-faqs/) | not the provider's prompt |
| Money Market Account (`za.money_market`) | Shoprite | none | `send_money` | `phone` "Cellphone number" | none documented | [Help](https://moneymarketaccount.co.za/help) (via search result) | the provider's own steps (via search result) |

- **MTN MoMo:** "It’s available for everyone, on any South African cellphone number." It can "Transfer money to another MoMo wallet or in the form of a cash voucher to any South African cellphone number". It shows no reason, so that field is optional.
- **VodaPay:** "type in the mobile number you wish to send money to", then "add a note if you’d like".
- **eWallet:** on *120*321#, "Key in the recipient's cellphone number, name and surname". On WhatsApp it asks for the same three.
- **Instant Money:** "Send money from your Wallet to another Wallet for free". Sending to someone without the wallet makes a voucher, whose PIN the sender chooses. A PIN is a secret, so it isn't a field.
- **ChatWallet:** "You can send money to a cellphone or bank account number, even if the recipient doesn't have ChatWallet."
- **Money Market Account (via search result):** the help page didn't answer twice, so its steps come from search results. This is the weakest source here.

### Not included

- `buy_goods`: MTN MoMo and VodaPay pay shops by QR code, and eWallet by a one-time PIN given at the till. No shop code was found for the other three.
- MobiMoney (Nedbank): its terms page now leads to "Campaign closed", and the steps found are from 2018.
- Absa CashSend, Capitec Send Cash, GoTyme SendMoney and Nedbank's Send money: cash sent from a bank account, not a wallet.
- PayShap: bank to bank, so it belongs in laravel-bank.

### Not checked

- MobiCash, Telkom Pay and Spot Money.

## Bangladesh

**Status:** all five approved by the maintainer on 2026-12-21. The sources were read that day.

The first country outside Africa. The currency is BDT. Google lists Grameenphone, Banglalink, Robi, Teletalk and Citycell, which has closed. Every wallet here takes any network's numbers, so none is tied to a network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| bKash (`bd.bkash`) | bKash Limited | none | `send_money` | `phone` "Receiver's bKash account number", optional `reference` "Reference" | none documented | [Send Money](https://www.bkash.com/en/products-services/send-money) | the provider's own steps (via search result) |
| bKash | bKash Limited | none | `buy_goods` | `till` "Merchant's bKash account number", optional `reference` "Reference" | none documented | [Personal Retail Account](https://www.bkash.com/en/page/personal-retail-account) (via search result) | the provider's own steps (via search result) |
| Nagad (`bd.nagad`) | Nagad | none | `send_money` | `phone` "Nagad account number", `reference` "Reference" | none documented | [Send Money](https://nagad.com.bd/en/services/?service=send-money) | Nagad's own steps |
| Nagad | Nagad | none | `buy_goods` | `till` "Merchant Account Number", `reference` "Reference" | none documented | [Merchant Pay](https://nagad.com.bd/en/services/?service=merchant-pay) | Nagad's own steps |
| Rocket (`bd.rocket`) | Dutch-Bangla Bank | none | `send_money` | `phone` "Receiver's mobile account number", which may end with a check digit | none documented | [Brochure](https://www.dutchbanglabank.com/rocket/PDF/MobileBankingBrochureEnglish.pdf) (via search result) | the bank's own steps (via search result) |
| upay (`bd.upay`) | UCB Fintech Company Limited | none | `send_money` | `phone` "Receiver's wallet number" | none documented | [Send Money](https://www.upaybd.com/services/details/send-money) | UCB's upay FAQ (via search result) |
| tap (`bd.tap`) | Trust Axiata Digital Limited | none | `send_money` | `phone` "Mobile number" | none documented | [App Store](https://apps.apple.com/us/app/tap-trust-and-pay/id1549622155) | not the provider's prompt |

- **bKash:** money goes "to another, or to any other mobile number". Its site then showed a bot check, so the steps come from search results.
- **Nagad:** "Enter the Nagad account number of the recipient", then "Enter one word as a reference". On *167# a merchant payment also asks for a counter number; the app doesn't, so it isn't a field.
- **Rocket (via search result):** "Your Mobile Account number is your mobile number with an additional check digit." The bank's NexusPay FAQ says "check digit is now optional", so both lengths are valid. How the digit is worked out isn't published. The bank's site didn't answer twice.
- **upay:** "Send money to any upay number".
- **tap:** it "connects to your mobile number" and can "Send money to any tap user". It publishes no prompts. This is the weakest source here.

### Not included

- upay's `buy_goods`: its payment page showed a bot check. Rocket's: the merchant starts the payment, so there is nothing to type.
- mCash (Islami Bank) and Islamic Wallet (Al-Arafah Islami Bank): nothing found says what their account numbers are.
- MYCash, OK Wallet, Meghna Pay, SureCash and TeleCash: not among the seven wallets on Bangladesh Bank's list of connected services of August 2026 (via search result). TeleCash was reported approved in September 2026.

### Not checked

- GPAY and Spot Cash.

## Pakistan

**Status:** all six approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is PKR. Google lists Jazz, Zong, Ufone, Telenor, Special Communications Organization and Instaphone. Every account number here is a mobile number, and numbers move between networks, so no wallet is tied to one.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| easypaisa (`pk.easypaisa`) | easypaisa | none | `send_money` | `phone` "Receiver's mobile account number" | none documented | [FAQs](https://easypaisa.com.pk/faqs/) | the provider's own steps |
| easypaisa | easypaisa | none | `buy_goods` | `till` "Till number", 6 digits | none documented | [FAQs](https://easypaisa.com.pk/faqs/), Till payments | the provider's own steps |
| JazzCash (`pk.jazzcash`) | JazzCash | none | `send_money` | `phone` "Recipient's mobile number" | none documented | [Money Transfer](https://www.jazzcash.com.pk/move-money/money-transfer) | JazzCash's own page |
| UPaisa (`pk.upaisa`) | Ufone and U Bank | none | `send_money` | `phone` "Receiver's UPaisa account number" | none documented | [Mobile Account FAQs](https://www.upaisa.com/mobile-account.php) | Ufone's guide (via search result) |
| Konnect (`pk.konnect`) | HBL | none | `send_money` | `phone` "Konnect account number" | none documented | [Send Money](https://www.hbl.com/personal/konnect/konnect-account/send-money) (via search result) | not the provider's prompt |
| NayaPay (`pk.nayapay`) | NayaPay (Pvt.) Limited | none | `send_money` | `phone` "NayaPay account number" | none documented | [App Store](https://apps.apple.com/pk/app/nayapay/id1621286305) | not the provider's prompt |
| UBL Omni (`pk.ubl_omni`) | United Bank Limited | none | `send_money` | `phone` "Receiver's mobile account number" | none documented | [Funds Transfer from Omni Account](https://www.ubldigital.com/Banking/Omni-Home/UBL-Omni-Account/Funds-Transfer) (via search result) | the provider's own steps (via search result) |

- **easypaisa:** "Enter Receiver’s mobile account number", which is "the same as your mobile number". An account can be opened on any network. "A till is a 6 digit number assigned to the easypaisa merchants", so the length is a rule.
- **JazzCash:** "Instant transfers to any registered JazzCash mobile wallet using the recipient's mobile number". Its site later showed a bot check.
- **UPaisa:** a wallet "opened on your mobile number" by "any network user". Ufone's guide to sending from wallet to wallet asks for the receiver's UPaisa account number (via search result).
- **Konnect (via search result):** "Your mobile number is your Konnect Account number". HBL's site refused the browser.
- **NayaPay:** "Your mobile number serves as your NayaPay account number".
- **UBL Omni (via search result):** the account number is "simply the 11 digit Omni Account Mobile number". UBL's site refused the browser and its pages have no dates, so this is the weakest source here.

### Not included

- `buy_goods` for the other five: no till number or merchant code was found. JazzCash's shops are paid by QR code.
- SadaPay: its [help page](https://help.sadapay.pk/en/articles/8523441-how-can-i-send-money-from-my-sadapay-wallet) doesn't say what is typed to pay another SadaPay user.
- Zindigi (JS Bank): its App Store page doesn't say what identifies a wallet.
- Sending to a CNIC (national ID number): JazzCash offers it for people without an account, so it isn't a payment to a wallet.
- Raast: bank to bank, so it belongs in laravel-bank.

### Not checked

- OPay, Digitt+, OneZapp, Keenu, Finja and SimSim.

## Sri Lanka

**Status:** all three approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is LKR. Google lists Mobitel, Dialog, Airtel, Hutch and Etisalat. Numbers can't move between networks yet (news reports, via search result, expect it before the end of 2027), so eZ Cash and mCash are tied to their networks. Check this again once they can.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| eZ Cash (`lk.ez_cash`) | Dialog Axiata | Dialog, Airtel | `send_money` | `phone` "Recipient's mobile number" | none documented | [Services](https://www.ezcash.lk/services.php) | a 2012 blog's steps (via search result) |
| eZ Cash | Dialog Axiata | Dialog, Airtel | `buy_goods` | `merchant` "Merchant's mobile number" | none documented | [Instructions](https://www.ezcash.lk/instructions.php), Pay Merchant | the provider's own steps |
| eZ Cash | Dialog Axiata | Dialog, Airtel | `pay_bill` | `business` "Institute code", `account` "Account number" | none documented | [Instructions](https://www.ezcash.lk/instructions.php), Institutional Payments | the provider's own steps |
| mCash (`lk.mcash`) | SLT-Mobitel | Mobitel | `send_money` | `phone` "Recipient's mobile number" | none documented | [User manual](https://www.mobitel.lk/sites/default/files/files/mCash_Usermanual.pdf) (via search result) | the provider's own steps (via search result) |
| mCash | SLT-Mobitel | Mobitel | `buy_goods` | `till` "Merchant Code", `reference` "Product Code" | none documented | [User manual](https://www.mobitel.lk/sites/default/files/files/mCash_Usermanual.pdf) (via search result) | the provider's own steps (via search result) |
| FriMi (`lk.frimi`) | Nations Trust Bank | none | `send_money` | `phone` "Mobile number" | none documented | [General FAQs](https://intercom.help/frimi/en/articles/3026279-general-faqs) | not the provider's prompt |

- **eZ Cash:** "Send money to any eZ Cash customer", and it is "Available to all postpaid and prepaid customers of Dialog & Airtel". An undated Dialog announcement says Hutch joined (via search result), but eZ Cash's home page doesn't list it. Another network's number only gets a warning.
- **mCash (via search result):** the recipient must be registered with mCash. The manual is about four years old, and Mobitel's mCash pages now lead to SLTMobitel's home page, so this is the weakest source here. The app's [App Store page](https://apps.apple.com/lk/app/mobitel-mcash/id979143823) still lists sending money, and tells "a Mobitel Customer" how to register.
- **FriMi:** "send money to any other FriMian by using just their mobile number". It needs no account at the bank first, though registering opens a savings account.

### Not included

- iPay: its FAQ refused the browser, and nothing found says what is typed to send money.
- eZ Cash's Purchase Product: a product code alone, with no merchant.
- LANKAQR payments: a QR code, so there is nothing to type.

### Not checked

- Genie and WOW, and the central bank's list of licensed wallets, which is a PDF.

## Nepal

**Status:** all four approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is NPR. Google lists NCell, Nepal Telecom, NDCL, Smart Telecom, UTL, STM Telecom and NSTPL. Nothing found ties any of these wallets to a network. All four are on Nepal Rastra Bank's [list of licensed payment service providers](https://www.nrb.org.np/contents/uploads/2026/07/List-of-PSOPSP-in-Asar-32-2083-eng.pdf) of July 2026.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| eSewa (`np.esewa`) | Esewa | none | `send_money` | `account` "eSewa ID", `purpose` "Purpose" (optional), `remarks` "Remarks" (optional) | none documented | [How to load money in eSewa](https://blog.esewa.com.np/how-to-load-money-in-esewa) | the provider's own steps |
| Khalti by IME (`np.khalti`) | IME Khalti | none | `send_money` | `phone` "Mobile number", `purpose` "Purpose" (optional) | none documented | [Support](https://khalti.com/info/support/load-fund/), Send/Request | the provider's own steps |
| Moru (`np.moru`) | Pay Nep | none | `send_money` | `phone` "Moru ID" | none documented | [App Store page](https://apps.apple.com/np/app/moru-digital-wallet-nepal/id1497676739) | not the provider's prompt |
| Namaste Pay (`np.namaste_pay`) | Nepal Digital Payments Company | none | `send_money` | `phone` "Mobile number" | none documented | [App Store page](https://apps.apple.com/np/app/namaste-pay/id1592488606) | not the provider's prompt |

- **eSewa:** "Enter the eSewa ID you want to transfer funds to", then the amount, purpose of transfer and remarks. Its [terms](https://blog.esewa.com.np/terms-and-conditions) say an eSewa ID is "your Mobile phone number/e-mail address which is used during registration", so the field is a `phone_or_email`. Nothing says the purpose or remarks are required, so both are optional.
- **Khalti:** "Enter the mobile number of your friend registered with Khalti", then the amount and purpose. Nothing says the purpose is required.
- **Moru:** "your mobile number will be your MORU id", and wallets "Receive funds from other Moru users".
- **Namaste Pay:** the weakest source here. Its App Store page says money goes "to other wallets", but not what is typed. That a wallet is under its owner's mobile number is from 2021 news (via search result).

### Not included

- IME Pay: merged into Khalti.
- PrabhuPAY: not on the central bank's list of July 2026.
- CellPay, MyPay, CG Pay and Hamro Pay: licensed, but nothing found says what is typed to send money.
- Paying shops: a QR code, with no shop code found for any wallet.

### Not checked

- The other 11 licensed wallets: QPay, MOCO, Nimbuzz Pay, Dpaisa, YOApp, Yatra Card, DigiPay, iPay, iCash, N-Cash and City Pay.

## Bhutan

**Status:** all four approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is BTN. Google lists two networks: B-Mobile of Bhutan Telecom and TashiCell of Tashi InfoComm.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| eTeeru (`bt.eteeru`) | TashiCell | TashiCell of Tashi InfoComm | `send_money` | `phone` "Mobile number" | none documented | [eTeeru: keep it simple](https://www.tashicell.com/eteeru/eteeru-keep-it-simple), Send Money | the provider's own page |
| MyPay (`bt.mypay`) | Bhutan National Bank | none | `send_money` | `phone` "Mobile number" | none documented | [Registration form](https://bnb.bt/wp-content/uploads/2023/05/MyPay-Application-Form.pdf), terms | the provider's own terms, not the prompt |
| goBoB (`bt.gobob`) | Bank of Bhutan | none | `send_money` | `phone` "Mobile number" | none documented | [goBoB](https://www.bob.bt/personal-banking/digital-banking/gobob/) | not the provider's prompt |
| B-Ngul (`bt.b_ngul`) | Bhutan Telecom | B-Mobile of Bhutan Telecom | `send_money` | `account` "Account number" | none documented | [Registration form](https://bt.bt/wp-content/uploads/2024/11/B-Wallet-B-Ngul-Registration-Form-1.pdf), terms of B-Ngul | the provider's own terms, not the prompt |

- **eTeeru:** "You can either send to a registered eTeeru user or simply send to a mobile number". TashiCell's [FAQ](https://www.tashicell.com/eteeru) says "Users with TashiCell mobile number" can register, so another network's number gets a warning.
- **MyPay:** "The Mobile Number will be assigned to your MyPay wallet", and the customer is responsible for "keying in the correct mobile number or account number for the fund transfer". The account number is a BNB bank account, so it is left out. The wallet needs no bank account.
- **goBoB:** it lists "Pay Money through your Contacts" and "Request and Send Money", and needs a mobile number to register, but doesn't say what is typed. It needs no bank account. Tourists register with a number from their own country, which this field refuses.
- **B-Ngul:** the customer is responsible for "keying in the correct account number for the fund transfer request". Nothing says what an account number looks like. It may be the wallet's mobile number, but that isn't confirmed, so the field accepts anything. This and goBoB are the weakest sources here.

### Not included

- B-Wallet: it pays from a bank account.
- Paying shops: a QR code, with no shop code found for any wallet.

### Not checked

- GerabPay and TBank Wallet: searches found nothing about them.
- The Royal Monetary Authority's list of e-money issuers.

## Maldives

**Status:** all three approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is MVR, and Swipe's wallets hold USD too. Google lists Dhiraagu and Ooredoo. Numbers have moved between them since 2016 (news reports, via search result), and m-Faisaa and DhiraaguPay both work across networks, so no service is tied to one.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| m-Faisaa (`mv.mfaisaa`) | Ooredoo | none | `send_money` | `phone` "m-Faisaa number" | none documented | [m-Faisaa](https://www.ooredoo.mv/m-Faisaa) | the provider's older steps (via search result) |
| DhiraaguPay (`mv.dhiraagu_pay`) | Dhiraagu | none | `send_money` | `phone` "Phone number" | none documented | [DhiraaguPay](https://www.dhiraagu.com.mv/personal/lifestyle/dhiraagupay) | the provider's own page, not the prompt |
| Swipe (`mv.swipe`) | Bank of Maldives | none | `send_money` | `account` "Virtual Payment Address" | none documented | [Terms and Conditions](https://swipe.mv/terms-and-conditions), 5.6.1 | the provider's own terms |
| Swipe | Bank of Maldives | none | `buy_goods` | `till` "Virtual Payment Address" | none documented | [Terms and Conditions](https://swipe.mv/terms-and-conditions), 5.6.2 | the provider's own terms |

- **m-Faisaa:** its page describes transfers to "friends or family members with a m-Faisaa wallet", and a wallet has a "m-Faisaa Mobile Number". The step "Enter m-Faisaa number of the person to send money" is from an Ooredoo page that now leads to this one (via search result). Ooredoo's [pamphlet](https://www.ooredoo.mv/static/ooredoo_maldives1/pdf/mFaisaa_Pamphlet.pdf) says it is "Accessible no matter what service provider you use".
- **DhiraaguPay:** "Transfer money easily using just the recipient's phone number". Its [App Store page](https://apps.apple.com/mv/app/dhiraagupay/id6670740246) adds "even across networks".
- **Swipe:** people without a Bank of Maldives account can register. Each user picks an alphanumeric username, which makes their Virtual Payment Address, and a sender can type it for a person or a shop. The terms don't give the full address's format or length, so the field accepts anything. They say wallets hold MVR and USD, but don't separately confirm sending USD to another user.

### Not included

- FahiPay: a licensed wallet that sends money to another "FahiPay account", but its site, terms and wallet API don't say what is typed.
- BML Pay: part of the Bank of Maldives' banking app.
- Paying shops with m-Faisaa or DhiraaguPay: QR codes and online payments, with no shop code found.

### Not checked

- The Maldives Monetary Authority's list of licensed providers.

## Afghanistan

**Status:** all four approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is AFN. Google lists AWCC (Afghan Wireless), Roshan, Etisalat, ATOMA (formerly MTN) and Afghan Telecom. The regulator has planned number portability, but no launch was found, so the three wallets that belong to a network warn about another network's number.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| ATOMA Pay (`af.atoma_pay`) | ATOMA | ATOMA | `send_money` | `phone` "Recipient's mobile number" | none documented | [ATOMA Pay Help](https://atoma.com.af/atomapay/atomapay-help/) | the provider's own steps |
| ATOMA Pay | ATOMA | ATOMA | `buy_goods` | `merchant` "Merchant's mobile number" | none documented | [ATOMA Pay Help](https://atoma.com.af/atomapay/atomapay-help/) | the provider's own steps |
| e& money (`af.eand_money`) | Etisalat | Etisalat | `send_money` | `phone` "Mobile number" | none documented | [Send (Transfer) money](https://eandmoney.af/index.php/services/send-transfer-money) | the provider's own steps (via search result) |
| e& money | Etisalat | Etisalat | `buy_goods` | `merchant` "Merchant's mobile number" | none documented | [Purchase goods / service](https://eandmoney.af/index.php/services/purchase-goods-service) | the provider's own steps (via search result) |
| My Money (`af.my_money`) | Afghan Wireless | AWCC | `send_money` | `phone` "Phone number" | none documented | [Poolam's App Store page](https://apps.apple.com/ca/app/poolam/id6736728220) | the app's description, not the prompt |
| HesabPay (`af.hesabpay`) | HesabPay | none | `send_money` | `phone` "HesabPay number", optional `memo` "Memo" | none documented | [Terms and Conditions](https://hesab.com/terms) | its older guide (via search result) |

- **ATOMA Pay:** *222#. "Enter the recipient Mobile number", for registered users and others; for a shop, "Enter Merchant MSISDN".
- **e& money:** mHawala's new name. *711#, then "Enter the Mobile number"; for a shop, Merchant Payment and its mobile number. Its pages were read through search results: eand.af and etisalat.af answer with a certificate for another address, and eandmoney.af didn't load.
- **My Money:** run by Afghan Besim Mobile Money Company, an Afghan Wireless subsidiary, and called پولم (Poolam) in Dari. Poolam sends money "using just a phone number, wallet number, or by scanning a QR code". [Its site](https://mymoney.af/) says it is "powered by AWCC's mobile network", which is why it is tied to AWCC. What a wallet number is isn't explained, so only the phone number is taken.
- **HesabPay:** licensed by Da Afghanistan Bank as an electronic money institution. Its older guide, now offline, says "Enter the amount and the receiver's HesabPay number" and has an optional memo (via search result). That this number is a phone number is inferred from accounts being opened with a mobile number. A J-PAL report says it works across all networks (via search result).

### Not included

- M-Paisa (Roshan): Roshan's home page and FAQ don't mention it, its old page is gone, and no steps were found. Whether it has closed isn't confirmed.
- Paying shops with My Money: offered, but its site doesn't say what is typed.
- Paying shops with HesabPay: QR codes, NFC, payment links and in-app checkout.

### Not checked

- Da Afghanistan Bank's list of licensed institutions.
- AurumPay, LasPay and AziPay, seen in the App Store.

## India

**Status:** all three approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is INR. Most payments by phone in India go over UPI, usually straight from a bank account, so they are outside this package, which covers wallets. People keep their number when they change network, and none of the three wallets is tied to one, so none has a telco.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| FinoPay (`in.finopay`) | Fino Payments Bank | none | `send_money` | `phone` "Mobile number" | none documented | [FinoPay](https://www.fino.bank.in/ways-to-bank/finopay) | the provider's own page, not the prompt |
| MobiKwik (`in.mobikwik`) | MobiKwik | none | `send_money` | `phone` "Mobile number" | none documented | [User terms](https://promotions.mobikwik.com/inapp/terms-and-conditions/mobikwik-tnc/users-tnc.html) | other sites' older guides (via search result) |
| Airtel wallet (`in.airtel_wallet`) | Airtel Payments Bank | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://www.airtel.in/bank/bankoffers/apb_faq/questions.html) | the provider's own FAQ (via search result) |

- **FinoPay:** a mobile wallet and mobile banking in one app. "Send money to Fino customer using mobile number to any of her/his Fino accounts/wallet (Full KYC)", and full KYC wallet customers can send to the wallets of friends and family.
- **MobiKwik:** its terms, which aren't dated, have a "Wallet-to-Wallet Transfer" at no charge. Its [App Store page](https://apps.apple.com/in/app/mobikwik-loans-upi-wallet/id600002523) says "Send money to any UPI ID, mobile number, or bank account", under UPI. That a wallet transfer takes a mobile number is from older guides (via search result).
- **Airtel wallet:** Send Money, a contact, their "phone number or name", the amount and the mPIN; the receiver needs a verified account (via search result). Airtel's FAQ answered with an error twice, and airtelpayments.bank.in blocks automated visits.

### Not included

- Paytm: its [support page](https://paytm.com/support/money-transfers/paytm-wallet-transfer-failed-what-to-do-next) says the wallet "is no longer available for new top-ups or direct transfers". The Reserve Bank gave in-principle approval for a new one in November 2026, but it can't start yet (via search result).
- PhonePe's wallet: its [terms](https://www.phonepe.com/terms-conditions/wallet/) describe transfers over UPI or to saved beneficiaries, not what is typed.
- Freecharge: transfers between full KYC wallets (via search result), with nothing found on what is typed. Its support site blocks automated visits.
- NSDL Jiffy and India Post Payments Bank: bank accounts, as far as search results show.
- Eko: only information from 2015 and 2016 was found.
- Ola Money: no current source for sending to a person was found.
- Paying shops: the pages read describe QR codes, with no shop code to type.

### Not checked

- Amazon Pay, whose site couldn't be opened.
- The Reserve Bank of India's list of prepaid payment instrument issuers.

## Iran

**Status:** both approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is IRR. People keep their number when they change network, and neither wallet is tied to one, so neither has a telco.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Iran Wallet (`ir.iran_wallet`) | Shaparak | none | `send_money` | `phone` "Mobile number" | none documented | [Guide](https://iranwallet.ir/guide.html) | the provider's own steps |
| JibJet (`ir.jibjet`) | Irancell | none | `send_money` | `phone` "Mobile number" | none documented | [JibJet](https://irancell.ir/en/p/293286/jibjet-en) | the provider's own steps |

- **Iran Wallet:** run by Shaparak under the Central Bank. Dial `*98#`, choose wallet to wallet, then enter the receiver's mobile number and the amount. Its [FAQ](https://iranwallet.ir/faq.html) gives the same steps. One low-quality site said in August 2026 that `*98#` had been replaced by an app (via search result); the official site still shows `*98#`.
- **JibJet:** Transfer, "Enter the mobile number of the recipient's Jibjet account", the amount and a one-time password. It is open to people on other networks.

### Not included

- Jiring (MCI): its site didn't load twice. Its app page says credit can go to friends' wallets (via search result), but that a mobile number is entered is only in news reports from 2015, and whether it still runs isn't clear.
- AP (Asan Pardakht): its site didn't load. Its own articles about transfers between wallets are years old, and the mobile number is from another site's review (via search result).
- TOP: its [wallet page](https://top.ir/top-wallet) covers shops, bills and withdrawals, not sending to a person.
- Paying shops: Iran Wallet's card terminal payments are marked "soon", and JibJet uses a QR code or a code sent by SMS.

### Not checked

- Most of the other apps that connect to Iran Wallet, such as SnappPay, Tara and Rubika.

## Cambodia

**Status:** all three approved by the maintainer on 2026-12-21. The sources were read that day.

The currencies are KHR and USD, which all three wallets hold. Phone numbers have 8 or 9 digits after the first 0. Google lists no number portability for Cambodia.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| TrueMoney (`kh.truemoney`) | TrueMoney Cambodia | none | `send_money` | `phone` "Phone number" | none documented | [Terms](https://www.truemoney.com.kh/term_condition/customer-terms-and-conditions/) | the provider's own terms, not the prompt |
| Asia Weiluy (`kh.asia_weiluy`) | Asia Cash Express | none | `send_money` | `phone` "Phone number" | none documented | [Money Transfer](https://asiaweiluy.com/en/wallet/money-transfer) | the provider's own steps |
| eMoney (`kh.emoney`) | Metfone | Metfone | `send_money` | `phone` "Phone number" | none documented | [eMoney](https://metfone.com.kh/en/emoney) | the provider's own page, and its steps (via search result) |

- **TrueMoney:** "as simple as entering the recipient phone number" and the amount. The receiver must be registered; anyone else gets an 8-digit code to withdraw at an agent. Its [accounts page](https://www.truemoney.com.kh/wallet/wallet-digital-account/) gives limits in KHR and USD.
- **Asia Weiluy:** Transfer, To Member, then the phone number, currency, amount and transfer purpose. The guide doesn't say whether the purpose is typed or must be given, so it is not a field.
- **eMoney:** "your registered phone number serves as your account ID", and you can send to other eMoney wallets. An older guide, since removed, gave `*868#`, the USD or riel account, the receiver's phone number, the amount, the content and the PIN (via search result). An older FAQ says an active Metfone SIM is needed (via search result), so a number from another network gets a warning, not an error. The newer page doesn't say.

### Not included

- Wing: now a bank, and its [mobile account](https://www.wingbank.com.kh/en/wing-bank-app/financial-services/open-your-wing-account) is a bank account.
- AMK: its app is mobile banking for a bank's customers (via search result).
- Pi Pay: its [site](https://www.pipay.com/the-app), dated 2021, mentions transfers but not what is typed.
- DaraPay: its web address no longer resolves, and no steps naming the field were found.
- Paying shops: the pages read describe QR codes, with no shop code to type.

## Indonesia

**Status:** all seven approved by the maintainer on 2026-12-21. The sources were read that day; i.saku's and AstraPay's through search results only.

The currency is IDR. Mobile numbers have 9 to 12 digits after the first 0. Google lists no number portability for Indonesia. None of the wallets' pages ties it to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| GoPay (`id.gopay`) | PT Dompet Anak Bangsa | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://gopay.co.id/bantuan/transfer/bagaimana-cara-transfer-ke-pengguna-gopay) | the provider's own help page |
| OVO (`id.ovo`) | PT Visionet Internasional | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://helpcenter.ovo.id/article/360025451112) | the provider's own help page |
| DANA (`id.dana`) | PT Espay Debit Indonesia Koe | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://www.dana.id/help-center/article/how-to-send-money-to-dana-users-1) | the provider's own help page |
| LinkAja (`id.linkaja`) | Finarya | none | `send_money` | `phone` "Phone number" | none documented | [Guide](https://company.linkaja.id/news/cara-kirim-uang-pakai-linkaja-praktis-ke-sesama-linkaja-atau-rekening-bank) | the provider's own steps |
| ShopeePay (`id.shopeepay`) | Shopee | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.shopee.co.id/portal/11/article/160410) | the provider's own help page |
| i.saku (`id.isaku`) | PT Inti Dunia Sukses | none | `send_money` | `phone` "Phone number" | none documented | [Guide](https://www.i-saku.com/kirim-uang/) | the provider's own steps (via search result) |
| AstraPay (`id.astrapay`) | AstraPay | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://webview-faq.astrapay.com/webview/faq) | the provider's own steps (via search result) |

- **GoPay:** Transfer dan terima, then a QR code or "Transfer GoPay" by phone number, and the amount. The sender needs GoPay Plus.
- **OVO:** Transfer, Ke Sesama OVO, then the receiver's number and the amount. The last step asks you to check the phone number and the receiver's name. The sender needs OVO Premier.
- **DANA:** Send, Send to a Friend, "Enter the destination number", then the amount. Its [blog](https://www.dana.id/blog/cara-transfer-uang-di-dana/) says it is the phone number (via search result).
- **LinkAja:** Kirim Uang, Ke Pengguna LinkAja, then the receiver's phone number and the amount. The sender needs a Full Service account.
- **ShopeePay:** Transfer, Transfer ke Kontak, then a phone number, a contact's name or a Shopee username. This field takes the phone number only.
- **i.saku:** Transfer, then a contact or the receiver's i.saku number and the amount. Other sites say that is a phone number (via search result). Its own site refused the visit.
- **AstraPay:** Transfer & Top-up, Sesama Member, No Handphone, then the receiver's phone number and the amount. Its site blocks automated visits and the FAQ's address didn't resolve.

### Not included

- DOKU e-Wallet: its help page gave a phone number or a DOKU ID (via search result), but has been removed.
- TrueMoney: its [site](https://www.truemoney.co.id/) describes sending cash with a pickup code, not wallet to wallet.
- BTPN Wow!: a bank account.
- PayTren: only old reports were found, such as a freeze on its top-ups in 2017.
- Nusapay, Saldomu, Virgo and EiduPay: no steps for sending to a person were found.
- Paying shops: done with QR codes; no shop code to type was found.

## Laos

**Status:** all three approved by the maintainer on 2026-12-21. The sources were read that day.

The currency is LAK. After the first 0, mobile numbers are 20 and 8 digits, or 30 and 7 digits. So a number starting 030 with a digit too many is as long as one starting 020: it gets the `unknown_prefix` warning, not an error. One starting 020 with a digit missing isn't finished. Google lists no number portability for Laos. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Umoney (`la.umoney`) | Star Fintech | none | `send_money` | `phone` "Phone number" | none documented | [Google Play](https://play.google.com/store/apps/details?id=com.umoney.enduser) | the provider's own app screenshot |
| M-Money (`la.mmoney`) | Lao Mobile Money | none | `send_money` | `phone` "Phone number" | none documented | [MoneyGram](https://developer.moneygram.com/moneygram-developer/docs/direct-send-options-for-la) | a partner's page (MoneyGram) |
| MSP (`la.msp`) | Messenger Payment Solution | none | `send_money` | `phone` "Phone number" | none documented | [Guide](https://msp.com.la/pdf/booking.pdf) | the provider's own steps |

- **Umoney:** the transfer screen in its Google Play listing offers a phone number, a bank or cash. Its [site](https://umoney.com.la/en/services/?q=chuyen-tien) lists transfers to Umoney users and to people without Umoney.
- **M-Money:** the app is called M moneyX. [Lao Telecom](https://www.laotel.com/la/content-page.php?id=128&parent_id=95&menu_header=1&main=4&menu=2&submenu=3) says the wallet is opened with a phone number, and MoneyGram gives its wallet numbers in the same format as Lao mobile numbers. **Not checked:** the app's own steps, since mmoney.la didn't resolve.
- **MSP:** the recipient's account number or phone number, the amount, a remark, then the PIN. This field takes the phone number only. The guide doesn't say whether the remark is required, so it is left out.

### Not included

- EPS Wallet: its [listing](https://play.google.com/store/apps/details?id=com.elementpay.epswallet) says it sends by phone number, but no licence was found and its site was down.
- EMI Smart Wallet: [live since July 2026](https://emimfi.com/impact-sustainability/innovation-digital/); no steps for sending to a person were found.
- BCEL One: a bank's app.
- LOCA Pay, ETL and T-Plus: nothing was found about a wallet that sends to a person.
- Paying shops: done with the national QR code; no shop code to type was found.

## Malaysia

**Status:** all five approved by the maintainer on 2026-12-22. The sources were read on 2026-12-21; Kiple's through search results only.

The currency is MYR. After the first 0, mobile numbers have 9 digits, or 10 for those starting 011. So a number with a digit too many can be as long as one starting 011: it gets the `unknown_prefix` warning, not an error. Numbers starting 015 are mostly internet phone numbers, not mobile ones. Google lists Malaysia as having number portability, so the network it names is the one that first had the number. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Touch 'n Go eWallet (`my.touch_n_go`) | TNG Digital | none | `send_money` | `phone` "Phone number" | none documented | [Handbook](https://www.touchngo.com.my/assets/pdf/TNG_eWallet_user_guide.pdf) | the provider's own guide |
| GrabPay (`my.grabpay`) | GPay Network | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.grab.com/passenger/en-my/360029791152) | the provider's own help page |
| ShopeePay (`my.shopeepay`) | ShopeePay Malaysia | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.shopee.com.my/portal/4/article/78714) | the provider's own help page |
| BigPay (`my.bigpay`) | BigPay Malaysia | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://bigpaysupport.zendesk.com/hc/en-us/articles/7310443368333) | the provider's own help page |
| Kiple (`my.kiple`) | Kiplepay | none | `send_money` | `phone` "Phone number" | none documented | [Support page](https://kiple.com/support/) | the provider's own steps (via search result) |

- **Touch 'n Go eWallet:** Transfer, then a recipient or their mobile number registered with TNG eWallet, the amount and a purpose, which starts filled in as "Fund Transfer" and is left out here. Only verified users can transfer, its [help page](https://support.tngdigital.com.my/hc/en-my/articles/360045257833) says.
- **GrabPay:** Balance, GrabPay Wallet, Send, then the recipient's name or mobile number and the amount. Both wallets must be upgraded.
- **ShopeePay:** Transfer, then a mobile number registered with Shopee or a Shopee username, the amount and an optional description. This field takes the phone number only. Only identity-verified accounts can transfer.
- **BigPay:** More, BigPay Transfer, then a contact's number or one added manually, the amount and an optional note.
- **Kiple:** a transfer to another Kiple user starts with the recipient's mobile number (via search result); its services page also mentions an email address. Its site blocks automated visits. Its [Google Play listing](https://play.google.com/store/apps/details?id=com.mobi.wallet) says it is licensed by Bank Negara Malaysia.

### Not included

- Boost: its wallet has been suspended since 15 December 2026; its [site](https://myboost.co/product-disclosure) says Boost Wallet services remain unavailable. Its steps took the recipient's number (via search result). Check again before the next release.
- MCash: it has wallet-to-wallet transfers, but its [help page](https://www.mcash.my/need-help) names a mobile number only for DuitNow transfers.
- S Pay Global: it sends by username (via search result); its help page timed out, then was not found.
- Setel: it sends through DuitNow, a bank system.
- Merchantrade Money: it sends from card to card (via search result). Merchantrade bought Valyou in 2020.
- Instapay: it lists transfers to other users, but no steps were found.
- AEON Wallet, WeChat Pay Malaysia, Presto and Fave: nothing was found about sending to a person.
- MAE and the digital banks: bank accounts.
- Paying shops: done with DuitNow QR codes; no shop code to type was found.

## Myanmar

**Status:** all five approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22; OK$'s send money through search results, and MytelPay's from its store listing only.

The currency is MMK. Mobile numbers start 09, followed by 7, 8 or 9 more digits depending on the range. So a number a digit short is often the start of a longer one: it is unfinished, not an error. Numbers can't be moved between networks in Myanmar, so the network Google names is the number's own; it still names Telenor for the network now called ATOM. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| KBZPay (`mm.kbzpay`) | KBZ Bank | none | `send_money` | `phone` "Phone number" | none documented | [FAQs](https://www.kbzpay.com/en/faqs) | the provider's own FAQs |
| WavePay (`mm.wavepay`) | Wave Money | none | `send_money` | `phone` "Phone number" | none documented | [User guide](https://www.wavemoney.com.mm/userguide-type/send-money-wave-app-to-wave-app/) | the provider's own guide |
| AYA Pay (`mm.ayapay`) | AYA Bank | none | `send_money` | `phone` "Phone number" | none documented | [Transfer](https://ayapay.com/features/transfer/) | the provider's own page |
| OK$ (`mm.okdollar`) | Internet Wallet Myanmar | none | `send_money` | `phone` "Phone number" | none documented | [Google Play listing](https://play.google.com/store/apps/details?id=com.jas.digitalkyats) | the provider's store listing; sending to a person via search result |
| OK$ (`mm.okdollar`) | Internet Wallet Myanmar | none | `buy_goods` | `phone` "Merchant's mobile number" | none documented | [Google Play listing](https://play.google.com/store/apps/details?id=com.jas.digitalkyats) | the provider's store listing; sending to a person via search result |
| MytelPay (`mm.mytelpay`) | Mytel Wallet International Myanmar | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/app/mytelpay/id1463482161) | the provider's store listing |

- **KBZPay:** run by KBZ Bank, but anyone can open it with a phone number. Sending to someone without KBZPay needs their ID details at an agent; that is not covered.
- **WavePay:** Send Money, then the mobile number registered for the recipient's Wave account, the amount and a note, which is left out here, then the PIN.
- **AYA Pay:** run by AYA Bank. Transfer, then the recipient's AYA Pay phone number and the amount.
- **OK$:** Make Payment, then a registered OK$ number, the amount and remarks, which are left out here. Sending to a person by phone number and amount comes from search results.
- **MytelPay:** its App Store listing says money is sent "with just a phone number"; no steps were found.
- The Central Bank reportedly ordered foreign access to KBZPay, Wave, AYA Pay and CB Pay blocked from 28 August 2026 (via search result). It doesn't change what is typed.

### Not included

- CB Pay: a bank app, where the phone number is the bank account number. CB Bank's site did not resolve.
- UAB Pay: a bank wallet; no steps were found.
- M-Pitesan: it now runs inside Ooredoo's U9 app (via search result).
- MPT Pay, OnePay, TrueMoney Myanmar, Citizens Pay, ONGO and EasyPay: nothing current was found.
- Paying shops elsewhere: done with MMQR codes; no shop code to type was found.

## Philippines

**Status:** all five approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22; GCash's steps through search results, since its help centre blocks automated visits.

The currency is PHP. Mobile numbers are 0 followed by 10 digits, starting 9 or 8. Google names Globe, Smart and Dito as the networks, and its data doesn't mark the numbers as portable. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| GCash (`ph.gcash`) | G-Xchange | none | `send_money` | `phone` "Phone number" | none documented | [Express Send](https://gcash.com/services/express-send) | the provider's help centre (via search result) |
| Maya (`ph.maya`) | Maya Philippines | none | `send_money` | `phone` "Phone number" | none documented | [Send Money guide](https://www.maya.ph/send-money) | the provider's own guide |
| ShopeePay (`ph.shopeepay`) | ShopeePay Philippines | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.shopee.ph/portal/4/article/81199) | the provider's own help page |
| Coins.ph (`ph.coins`) | DCPay Philippines | none | `send_money` | `phone_or_email` "Mobile number or email" | none documented | [Help page](https://support.coins.ph/hc/en-us/articles/206378082) | the provider's own help page |
| PalawanPay (`ph.palawanpay`) | Palawan Pawnshop | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.palawanpay.com/hc/en-us/articles/4405490396815) | the provider's own help page |

- **GCash:** Send, Express Send, then the recipient's number or a QR code (via search result); its own page says money goes to anyone with a GCash account. Only fully verified accounts can use Express Send.
- **Maya:** Send Money, then the recipient's @username or mobile number and the amount. This field takes the phone number only.
- **ShopeePay:** Send Money, then the recipient's mobile number or Shopee username, the amount, an optional purpose and the PIN. This field takes the phone number only. A number with no ShopeePay account has 24 hours to accept the money.
- **Coins.ph:** Send to Coins Account, then the recipient's registered mobile number or email address and the amount.
- **PalawanPay:** Send to another PalawanPay Wallet, Send Money Via Mobile Number, then the number and the amount. Its app asks for the number without the first 0 (9171234567); this field takes it either way and gives the international form.

### Not included

- GrabPay: its Philippine help page asks for the recipient's "GrabPay account number" and doesn't say it is the phone number.
- toktokwallet: it sends to other toktokwallet accounts, but no steps were found.
- TrueMoney Philippines: it stopped its services in the Philippines on 30 April 2026 (via search result).
- Viber Pay: closed in the Philippines.
- Banana Pay and eMango: nothing current was found.
- InstaPay and PESONet: bank systems.
- Paying shops: done with QR Ph codes; no shop code to type was found.

## Singapore

**Status:** all four approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is SGD. Mobile numbers have 8 digits and start 8 or 9, with no trunk 0. So a number a digit short is unfinished, and one with a digit too many is an error. Numbers can be moved between networks, so the network Google names is the one that first had the number. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| GrabPay (`sg.grabpay`) | GPay Network (S) | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.grab.com/passenger/en-sg/360029791152) | the provider's own help page |
| ShopeePay (`sg.shopeepay`) | ShopeePay Singapore | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.shopee.sg/portal/4/article/76714) | the provider's own help page |
| Dash (`sg.dash`) | Western Union | none | `send_money` | `phone` "Phone number" | none documented | [Transfer Locally](https://dash.com.sg/transfer) | the provider's own page |
| DBS PayLah! (`sg.paylah`) | DBS Bank | none | `send_money` | `phone` "Phone number" | none documented | [Guide](https://www.dbs.com.sg/personal/support/bank-ssb-paylah-transfer-funds.html) | the provider's own guide |

- **GrabPay:** Finance, Transfer, Another GrabPay Wallet, then the recipient's mobile number and the amount. Only verified users with a Grab PIN can transfer.
- **ShopeePay:** Me, ShopeePay, Transfer, then a mobile number or Shopee username, the amount and an optional description. This field takes the phone number only.
- **Dash:** Transfer Locally, then a contact or the recipient's mobile number and the amount. Dash, formerly Singtel's, is now part of the Western Union group.
- **DBS PayLah!:** run by DBS Bank, but open to anyone. Pay, then under Mobile the recipient's number, the amount and an optional message. To a number without PayLah!, the money goes to the PayNow-linked bank account; the number typed is the same.

### Not included

- PayNow: a bank system.
- YouTrip, Atome, FavePay, ShopBack Pay and the NETS app: no transfer to a person by phone number was found.
- Revolut and Wise: app accounts, like Venmo, which are left out.
- Paying shops: done with SGQR and PayNow QR codes; no shop code to type was found.

## Thailand

**Status:** both approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is THB. Mobile numbers are 0 followed by 9 digits. Google names AIS, DTAC, True Move and Penguin SIM as the networks; numbers starting 060 are internet phone numbers. Numbers can be moved between networks, so the network Google names is the one that first had the number. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| TrueMoney Wallet (`th.truemoney`) | True Money | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://support.truemoney.com/en/knowledge-base/transfer-to-truemoney-wallet-account/) | the provider's own help page, in Thai |
| ShopeePay (`th.shopeepay`) | ShopeePay (Thailand) | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://help.shopee.co.th/portal/4/article/80489) | the provider's own help page, in Thai |

- **TrueMoney Wallet:** Transfer, Transfer to TrueMoney account, then the recipient's mobile phone number or a contact, the amount and an optional message. Its English help page calls the field the "destination account number"; the Thai one says the mobile phone number.
- **ShopeePay:** Transfer, then a phone number registered with ShopeePay or a Shopee username, the amount, an optional message and the PIN. This field takes the phone number only. A number with no ShopeePay account has 24 hours to open one.

### Not included

- mPay: AIS ended it on 1 November 2023 (via search result).
- Dolfin: ended in 2023 (via search result).
- LINE Pay: still running in Thailand, but it sends money to LINE friends; no steps using a phone number were found.
- PromptPay: a bank system.
- Paotang and the banks' apps: bank apps.
- Paying shops: done with Thai QR codes; no shop code to type was found.

## Viet Nam

**Status:** all four approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is VND. Mobile numbers are 0 followed by 9 digits. Google names Viettel, Vinaphone, MobiFone, Vietnamobile and G-Mobile as the networks; some mobile ranges, such as 099, have no network named, and ranges such as 052 and 055 are not in use. Numbers can be moved between networks, so the network Google names is the one that first had the number. No page found ties a wallet to one network, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MoMo (`vn.momo`) | M_Service | none | `send_money` | `phone` "Phone number" | none documented | [Help page](https://www.momo.vn/hoi-dap/momo-hien-dang-co-cac-hinh-thuc-chuyen-tien-nao) | the provider's own help page, in Vietnamese |
| Viettel Money (`vn.viettelmoney`) | Viettel Digital Financial Services | none | `send_money` | `phone` "Phone number" | none documented | [Service page](https://viettelmoney.vn/service/chuyen-tien-den-so-dien-thoai/) | the provider's own page, in Vietnamese |
| Zalopay (`vn.zalopay`) | ZION JSC | none | `send_money` | `phone` "Phone number" | none documented | [Service page](https://zalopay.vn/dich-vu/chuyen-tien-vao-vi-zalopay) | the provider's own page, in Vietnamese |
| ShopeePay (`vn.shopeepay`) | ShopeePay JSC | none | `send_money` | `phone` "Phone number" | none documented | [Blog guide](https://shopee.vn/blog/shopeepay-la-gi/) | the provider's own blog, in Vietnamese |

- **MoMo:** its help page lists transferring by phone number, MoMo to MoMo, as the first way to send. Its step-by-step guide is pictures only.
- **Viettel Money:** formerly ViettelPay. Its page says a transfer takes only the phone number of the app's user.
- **Zalopay:** Transfer, Transfer to friends, then a Zalo friend or the recipient's Zalopay phone number, the amount and an optional message.
- **ShopeePay:** Transfer, To ShopeePay wallet, then a phone number, a contact or a Shopee username, the amount and the password. This field takes the phone number only.

### Not included

- VNPT Money: vnptpay.vn rejected the request; search results say its Mobile Money sends only to VinaPhone numbers.
- MobiFone Pay: no page of its own describing transfers was found.
- VietQR and the banks' apps: bank systems.

## Timor-Leste

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is USD. Mobile numbers are 8 digits starting 72 to 78, with no leading 0. Google names Timor Telecom, Telkomcel and Viettel (Telemor brand) as the networks. Numbers can be moved between networks, so the network Google names is the one that first had the number. No page found ties Mosan to Telemor numbers only, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Mosan (`tl.mosan`) | Telemor Fintech | none | `send_money` | `phone` "Phone number" | none documented | [Service page](https://mosan.telemor.tl/services/transfer) | the provider's own page, in English |

- **Mosan:** open the app, TRANSFER, then the receiver's phone number and the amount, then confirm. Accounts are opened through Telemor agents; no bank account is needed.

### Not included

- T·PAY (Telkomcel): any Timor-Leste number can register, and premium accounts can transfer between accounts, but no page of its own shows what identifies the recipient.
- The banks' apps, and the central bank's Ti-FAST and TuQR: bank systems.

## Brunei Darussalam

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is BND. Mobile numbers are 7 digits starting 7 or 8, with no leading 0; some mobile ranges, such as 700 and 850, have no network named. Google names every mobile range UNN (Unified National Networks), the shared national network, and never the retailers (DST, Progresif, imagine). MyDST Wallet is only for DST subscribers, but Google's data cannot tell a DST number from another, so no number gets a warning for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MyDST Wallet (`bn.mydst`) | DST (Datastream Digital) | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://dst.com.bn/mydst/) | the provider's own page, in English |

- **MyDST Wallet:** transfers between MyDST Wallets by QR code or by the recipient's contact number. Only DST Easi and Mobi subscribers with a Brunei identity card can activate it.

### Not included

- tarus: the national instant payment system linking banks and wallets by phone number; a bank system.
- Progresif's Ding!: seen only as a tarus participant.
- BruPay and BNDQR: only the companies' own claims; BruPay is still in the central bank's sandbox.
- The banks' apps: bank systems.

## Iraq

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is IQD. Mobile numbers are 07 followed by 9 digits. Google names Asiacell (077), Zain (078, 079), Korek (075), Omnnea (076), Itisaluna (074) and ITPC (073). Iraqi numbers cannot be moved between networks, so Google's network is the number's network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Zain Cash (`iq.zaincash`) | Iraq Wallet | `Zain` | `send_money` | `phone` "Phone number" | none documented | [Zain Cash service](https://www.iq.zain.com/en/web/iraq/zain-cash-service) | Bede Sudan's `send_money` |

- **Zain Cash:** Zain Iraq's page says it is an electronic wallet on top of the mobile SIM card, available to all Zain Iraq customers, with transfers from wallet to another; wallets are opened at agents, so no bank account is needed. It names no prompts, and the wallet's own help pages sit behind a bot check, so the fields come from Bede's send money in Sudan, Zain's own wallet there (the maintainer's rule of 2026-12-19). Another network's number warns.

### Not included

- AsiaHawala, now AsiaPay (Asiacell): Asiacell's own page covers bill payment only; sending to a number appears only in a 2019 case study by Comviva, the vendor.
- NassWallet: its site failed to load twice, and its App Store listing no longer says how the recipient is chosen.
- Qi Card and the banks: bank systems.

## Jordan

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is JOD. Mobile numbers are 07 followed by 8 digits. Google names Zain JO (079, and ranges such as 072), Umniah (078) and Orange (077), and lists number portability. JoPACC, which runs JoMoPay, the switch joining every Jordanian wallet, says in its [JoMoPay FAQs](https://www.jopacc.com/faqs/jomopay-faqs) that anyone with a Jordanian mobile line can open a wallet and that no bank account is needed, so neither wallet is tied to a network and no number warns for its network.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Orange Money (`jo.orange_money`) | Orange Jordan | none | `send_money` | `phone` "Mobile number" | none documented | [FAQs](https://orange.jo/en/orange-money/faqs) | the provider's own page, in English |
| Zain Cash (`jo.zaincash`) | Zain Jordan | none | `send_money` | `phone` "Phone number" | none documented | [Zain apps page](https://jo.zain.com/english/Pages/ZainLife.aspx) | Zain Cash Iraq's `send_money` |

- **Orange Money:** the FAQ answers "How do I transfer money from my wallet to another mobile wallet?": choose Money transfer and enter the mobile number that you want to transfer money to. The app takes any number; the USSD menu *999# is for Orange lines only.
- **Zain Cash:** Zain Jordan's apps page says Zain Cash lets you pay bills, transfer money and recharge. It names no prompts, so the fields come from Zain Cash's send money in Iraq, Zain's wallet there (the maintainer's rule of 2026-12-19).

### Not included

JoPACC lists eight wallet companies. These six have no page found that says they send to a phone number:

- Dinarak: its FAQ shows transfers between wallets but only says to enter the beneficiary's details; its page sends by phone number or alias only through CliQ, the banks' instant payment system.
- UWallet (Umniah): its site rejected the request; Umniah's 2021 article says transfers go by wallet number, alias or IBAN.
- MEPS National Wallet, MadPay, Alawneh Pay and GatetoPay Wallet: only app-store listings or nothing.

## Qatar

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is QAR. Mobile numbers are 8 digits with no trunk 0, starting 3, 5, 6 or 7. Google names ooredoo (33, 55, 66) and Vodafone (77, 70, 31), and lists number portability.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Ooredoo Money (`qa.ooredoo_money`) | Ooredoo Qatar | none | `send_money` | `phone` "Phone number" | none documented | [Press release](https://www.ooredoo.qa/web/en/press-release/personal-ooredoo-money-facilitate-financial-transactions-this-ramadan/) | Walletii Tunisia's `send_money` |

- **Ooredoo Money:** Ooredoo's press release says customers can send money instantly to friends by transferring to other Ooredoo Money Wallets in Qatar. Its FAQ covers only wallet tiers, and no page names the prompts, so the fields come from Walletii's send money in Tunisia, Ooredoo's wallet there (the maintainer's rule of 2026-12-19). No page says only Ooredoo lines can hold a wallet, and numbers are portable, so no number warns for its network.

### Not included

- iPay (Vodafone Qatar): Vodafone Qatar's news page says it enables users to transfer funds locally, but no page names the field, and Vodafone Qatar has no wallet of the same group in this package to borrow from.

## Turkey

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is TRY. Mobile numbers are 0 then 10 digits starting 5. Google names Turkcell (53x), Vodafone (54x) and Turk Telekom (50x, 55x), and lists number portability.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Paycell (`tr.paycell`) | Turkcell Ödeme ve Elektronik Para Hizmetleri | none | `send_money` | `phone` "Phone number" | none documented | [Para Transferi](https://www.paycell.com.tr/para-transferi) | the provider's own page, in Turkish |

- **Paycell:** Paycell's Para Transferi page says to choose Para Gönder and type the number of the person you are sending to, or pick them from contacts. Its FAQ says you can send to anyone: the recipient need not hold a Paycell card, and has 24 hours to sign up with their phone number before the money returns. No page ties Paycell to Turkcell lines, and numbers are portable, so no number warns for its network.

## United Arab Emirates

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is AED. Mobile numbers are 0 then 9 digits: Google names Etisalat (50, 54, 56), du (52, 55, 58) and Virgin Mobile (53), and lists no number portability.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| etisalat money (`ae.etisalat_money`) | Digital Financial Services | none | `send_money` | `phone` "Mobile number" | none documented | [Send money](https://www.eandmoney.com/en/services/send-money.html) | the provider's own page, in English |
| du Pay (`ae.du_pay`) | du Pay | none | `send_money` | `phone` "Mobile number" | none documented | [Help article](https://dupay.ae/en/help/articles/how-can-i-transfer-money-to-a-friend-s-du-pay-wallet) | the provider's own page, in English |

- **etisalat money:** formerly e& money, and before that eWallet. Its send money page says to choose To mobile number, pick the receiver from contacts or enter the phone number manually, then the amount. It sends to any UAE mobile number; a receiver who is not a user must register within 7 days or the money is refunded. So no number warns for its network.
- **du Pay:** its help article says to select Send to UAE Mobile Number, enter the number of the person you wish to send money to, the amount, then your PIN or Face ID. Another help article says it sends money to any mobile number in the UAE, so no number warns for its network.

### Not included

- NOW Money: its help page covers payroll, card top-ups and transfers abroad, but no transfer to a phone number in the UAE.

## Yemen

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is YER. Mobile numbers are 0 then 9 digits: Google names Yemen Mobile (77, 78), MTN (73), SabaFon (71) and Y (70), and lists no number portability.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| ONE Cash (`ye.one_cash`) | National Electronic Wallet Company | none | `send_money` | `phone` "Phone number" | none documented | [Services guide](https://onecashye.com/services-guide/) | the provider's own services guide and FAQ, in Arabic |

- **ONE Cash:** its services guide says to choose Transfer money, then ONE Cash customer, then enter the recipient's details and the amount. It does not name the detail in one step: the field comes from its FAQ, where you register by entering your phone number, your account is on your phone number, and you are told to check the number sent to before sending. Sign-up takes any phone number and top-ups cover all networks, so no number warns for its network.

## Kazakhstan

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is KZT. Mobile numbers are 8 then 10 digits; Kazakhstan shares the +7 calling code with Russia, so a Russian number is not Kazakh. Google names Kcell/Activ, Beeline and T2, and lists number portability.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Qplus (`kz.qplus`) | QIWI Kazakhstan | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://qiwi.kz/Support/Faq) | the provider's own FAQ, in Russian |

- **Qplus:** the QIWI wallet in Kazakhstan, run by the payment organisation QIWI Kazakhstan (the group renamed itself NanduQ in 2025). Its FAQ says to choose Payments and transfers, then To Qplus (transfers between wallets), then enter the recipient's phone number, pay from Qplus and enter the amount. No page ties it to one network, and numbers are portable, so no number warns for its network.

## Kyrgyzstan

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is KGS. Mobile numbers are 9 digits after a trunk 0. Google names Nur Telecom (O!), ALFA Telecom (MegaCom), Sky mobile (Beeline), Aktel, Katel, Winline, Sotel and Smart Connect.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| O!Dengi (`kg.o_dengi`) | Green Telecom Service | none | `send_money` | `phone` "Phone number" | none documented | [Phone transfers](https://dengi.kg/en/news/-o-dengizapustil-servis-perevodov-po-nomeru-telefona) | the provider's own announcement |

- **O!Dengi:** run by Green Telecom Service, a payment company licensed by the National Bank, with O!Bank issuing its e-money. Its announcement of 29 February 2024 says to open the O!Dengi wallet in the My O! app, choose Money Transfer, then Money Transfer by Phone Number, and enter the recipient's phone number. No page ties it to O!'s lines, so no number warns for its network.
- **Left out:** Elsom, Balance.kg and MegaPay, as their sites didn't answer. Elpay and banks' apps are payments between bank accounts.

## Tajikistan

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is TJS. Mobile numbers are 9 digits with no trunk prefix, so a leading 0 makes a number invalid. Google names Megafon, ZET-MOBILE, Tcell, Babilon-M, O-Mobile and Anor.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MegaFon Life (`tj.megafon_life`) | TT mobile | none | `send_money` | `phone` "Phone number" | none documented | [MegaFon Life](https://life.tj/) | a plain phone field: the provider publishes no prompts |

- **MegaFon Life:** the app of TT mobile, which trades as MegaFon Tajikistan, linked from megafon.tj. Its wallet sends money, and its list of new features includes transfer by phone number. Its FAQ says the app is open to subscribers of every Tajik network, so no number warns for its network. It publishes no prompts, and no MegaFon wallet is listed in another country, so send money is a plain phone field.
- **Left out:** TezSum, Tcell's wallet, as Tcell's page for it is gone and its own site is down; MyBabilon, as no page describes transfers by phone; and banks' and lenders' apps (Alif Mobi, Eskhata Online, Amonat Mobile, Arvand, IMON Online, Humo Online, Dushanbe City).

## Armenia

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is AMD. Mobile numbers are 8 digits after the trunk 0, and numbers can move between networks. Google names Team Telecom Armenia, Ucom and VivaCell-MTS.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Telcell Wallet (`am.telcell_wallet`) | Tel-Cell | none | `send_money` | `phone` "Phone number" | none documented | [Telcell Wallet](https://telcell.am/en/money-transfer) | a plain phone field: the provider publishes no prompts |
| MobiDram (`am.mobidram`) | MobiDram | none | `send_money` | `phone` "Phone number" | none documented | [MobiDram](https://mobidram.viva.am/en/f-a-q/mobile-wallet) | a plain phone field: the provider publishes no prompts |

- **Telcell Wallet:** Tel-Cell's wallet. You sign up with your phone number and an SMS code, with no bank needed, and Telcell's transfer page says money sent to a +374 phone number arrives in the wallet. The recipient's wallet must be verified, as wallets in guest status are turned down. Any +374 line can hold one, so no number warns for its network. Telcell publishes no prompts, and no Telcell wallet is listed in another country, so send money is a plain phone field.
- **MobiDram:** the wallet of MobiDram CJSC, VivaCell-MTS's company. Its FAQ says the phone number or e-mail address you register with becomes your Account ID, and that people who are not VivaCell-MTS subscribers can use every service; Premium clients send money between accounts. It publishes no prompts, so send money is a plain phone field.
- **Left out:** Idram, as its site offers transfers only to another Idram ID, a 9-digit wallet number, and no page says a wallet can be found by phone number; and banks' phone transfers (IDBank, Evocabank, Unibank, VTB Armenia, Ameriabank).

## Azerbaijan

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is AZN. Mobile numbers are 9 digits after the trunk 0, and numbers can move between networks. Google names Azercell, Bakcell, Nar Mobile, Aztelekom, FONEX and Naxtel.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| m10 (`az.m10`) | PashaPay | none | `send_money` | `phone` "Phone number" | none documented | [m10](https://m10.az/en/transfers) | a plain phone field: the provider publishes no prompts |
| MPAY (`az.mpay`) | MPAY | none | `send_money` | `phone` "Phone number" | none documented | [MPAY](https://apps.apple.com/az/app/mpay-e-wallet/id6450408051) | a plain phone field: the provider publishes no prompts |

- **m10:** the wallet of PashaPay LLC, licensed by the Central Bank of Azerbaijan. You register with your phone number only, and its transfers page says all you need is the recipient's phone number; a recipient with no wallet gets an SMS telling them how to claim the money. Both sides must pass KYC. Any line can hold one, so no number warns for its network. It publishes no prompts, and no PashaPay wallet is listed in another country, so send money is a plain phone field.
- **MPAY:** the wallet of MPAY QSC. mpay.az did not answer when checked, so the source is MPAY's own App Store description: you register with your mobile number and send money by entering the recipient's phone number. It publishes no prompts, so send money is a plain phone field. Recheck against mpay.az.
- **Left out:** both wallets' QR payments, which work by QR code rather than phone number; and banks' apps (Birbank, ABB mobile, Leobank).

## Lebanon

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currencies are LBP and USD, which Whish holds both of. Mobile numbers are 7 digits when they start with 3 (written 03) and 8 digits in the 70s and 81 ranges; the trunk prefix is 0. Numbers can't move between networks. Google names Alfa and Touch, and gives 792 to no carrier.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Whish Money (`lb.whish`) | TecFrac | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://www.whish.money/faq) | a plain phone field: the provider publishes no prompts |

- **Whish Money:** the wallet of TecFrac, licensed by Banque du Liban under Resolution 19/21/22. Its FAQ says you send money instantly to any Whish account using only the receiver's mobile number, and that you can convert between LBP and USD in the app. You fill it with cash or a card, with no bank account needed. Whish isn't a telco's wallet, so no number warns for its network. It publishes no prompts, and no Whish wallet is listed in another country, so send money is a plain phone field.
- **Left out:** OMT Pay, as OMT's pages describe wallet-to-wallet transfers but none says the recipient is found by phone number; Whish's and OMT's cash transfers, collected with a reference number, and their QR payments; and banks' apps.

## Syria

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is SYP. Mobile numbers are 9 digits after the trunk 0, and numbers can't move between networks. Google names Syriatel, MTN and Rcell.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Syriatel Cash (`sy.syriatel_cash`) | Syriatel | `Syriatel` | `send_money` | `phone` "Phone number" | none documented | [Syriatel Cash](https://www.syriatel.sy/services/syriatel-cash) | the page says both are by mobile number; it publishes no prompts |
| Syriatel Cash (`sy.syriatel_cash`) | Syriatel | `Syriatel` | `buy_goods` | `phone` "Merchant's mobile number" | none documented | [Syriatel Cash](https://www.syriatel.sy/services/syriatel-cash) | the page says both are by mobile number; it publishes no prompts |

- **Syriatel Cash:** Syriatel's wallet, which its page says is available to all Syriatel customers, so an MTN or Rcell number gets the `other_telco` warning. A customer sends money to another customer's account, and pays a merchant, using the merchant's or customer's mobile number (or a special code), so merchants are paid by their mobile number under `buy_goods`. It publishes no prompts.
- **Coming change:** on 2026-12-20 Syriatel announced that Syriatel Cash becomes Lirtek, a separate e-wallet company with the Central Bank of Syria's preliminary licence No. 1; accounts will move over automatically. Lirtek's site says it will send by mobile number only and take shop payments by QR code, and gives no launch date. The service id, name, provider, telco tie and `buy_goods` may change: recheck before the release.
- **Left out:** MTN Cash, as mtn.com.sy has an expired certificate and no other MTN page describes it; and banks' apps.

## Bahrain

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is BHD. Numbers are 8 digits with no trunk prefix, and they can move between networks. Mobile ranges start with 3 or 66. Google names Batelco, STC and zain BH, and gives some ranges to the Telecommunications Regulatory Authority and the Royal Court.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| stc pay BH (`bh.stc_pay`) | STC Bahrain B.S.C. Closed | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/bh/app/stc-pay-bh/id1336421084) | a plain phone field: the provider publishes no prompts |

- **stc pay BH:** STC Bahrain's wallet. Its own site (web.stcpay.com.bh) refused the request, so the source is its App Store listing, which calls it a mobile wallet and says you send money to any stc pay number instantly. Nothing read ties it to stc lines, so `telcos` is empty and no number warns for its network (a maintainer decision). It publishes no prompts, and no stc pay wallet is listed in another country, so send money is a plain phone field. The listing describes card payments and bills, not paying a merchant by phone, so there is no `buy_goods`.
- **Left out:** BenefitPay, as benefitpay.bh and benefit.bh both refused automated requests and it is the banks' payment app; Fawri and Fawri+, which are bank transfers; and banks' apps.

## Israel

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is ILS. Mobile numbers are 9 digits starting with 5 after the trunk 0, and numbers can move between networks. Google names Pelephone, Cellcom, Hot Mobile, Orange, Home Cellular, Ooredoo and Golan Telecom.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| PayBox (`il.paybox`) | PayBox Ltd | none | `send_money` | `phone` "Phone number" | none documented | [FAQ](https://www.payboxapp.com/faq?section=s-transfer) | a plain phone field: the provider publishes no prompts |

- **PayBox:** the wallet of PayBox Ltd. Its FAQ says you transfer to another user by choosing a contact or typing any phone number; someone without PayBox gets an SMS, and the money goes to their personal balance in PayBox. It is free for customers of all banks and issues its own non-bank card, so it is treated as a wallet, not a bank's app (a maintainer decision). It isn't a telco's wallet, so no number warns for its network. It publishes no prompts, and no PayBox wallet is listed in another country, so send money is a plain phone field.
- **Left out:** Bit, which is Bank Hapoalim's app (its fees are in the bank's tariff and its login is the bank's); and other banks' apps.

## Oman

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is OMR. Mobile numbers are 8 digits with no trunk prefix, and numbers can move between networks. Google names Omantel, Ooredoo and Vodafone Oman.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Thawani Pay (`om.thawani_pay`) | Thawani Technologies LLC | none | `send_money` | `phone` "Phone number" | none documented | [home page](https://thawani.om/) | a plain phone field: the provider publishes no prompts |

- **Thawani Pay:** the wallet of Thawani Technologies LLC, which says it is licensed by the Central Bank of Oman as Oman's first non-bank payment app. Its home page lists mobile payments: sending money by phone number, alias or QR code. It isn't a telco's wallet, so no number warns for its network. It publishes no prompts, and no Thawani Pay wallet is listed in another country, so send money is a plain phone field. Shops are paid by QR code, not phone number, so there is no buy goods journey.
- **Left out:** walletii by Ooredoo, whose listing never says the recipient is found by phone number; bm Wallet (Bank Muscat), BankDhofar's and Ahli Bank's wallets, which are banks' apps.

## Dominican Republic

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is DOP. Numbers use the North American plan (+1 809, 829 and 849), 10 digits, and numbers can move between networks. Most ranges are "fixed line or mobile". Google names Claro, Altice, Tricom, Viva and Orange.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Billet (`do.billet`) | Tu Pana S.A. | none | `send_money` | `phone` "Phone number" | none documented | [home page](https://www.billet.do/) | a plain phone field: the provider publishes no prompts |

- **Billet:** the wallet of Tu Pana S.A., a company of the BHD financial group, opened with only an ID card and a phone. Its home page says real-time transfers go to any number, and that to send money you only need the person's phone number; Ria's Billet page agrees that a Billet wallet is found by its mobile number. It isn't a telco's wallet, so no number warns for its network. It publishes no prompts, and no Billet wallet is listed in another country, so send money is a plain phone field. Shops are paid with a Billet code or QR, not a phone number, so there is no buy goods journey.
- **Left out:** Qik (Banco BHD's digital bank) and e.fectivo Móvil (Claro with Banco Popular), banks' services. Altice's wallets were not found.

## Haiti

**Status:** approved by the maintainer on 2026-12-22. The sources were read on 2026-12-22.

The currency is HTG. Mobile numbers are 8 digits after +509, with no trunk prefix, and numbers can't move between networks. Google names Digicel and Natcom; it names no network for the 45 range.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MonCash (`ht.moncash`) | Digicel Group Limited | `Digicel` | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/us/app/moncash/id1498332907) | a plain phone field: the provider publishes no prompts |
| Natcash (`ht.natcash`) | National Telecom S.A. | `Natcom` | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/us/app/natcash-natcom/id1613464862) | a plain phone field: the provider publishes no prompts |

- **MonCash:** Digicel's wallet. Its App Store listing says you sign up on your Digicel phone and transfer to other MonCash accounts, and its November 2024 release added typing in a merchant code or a phone number. The listing doesn't say outright that the recipient is found by phone number; Ria's MonCash page does, and the maintainer approved it on that evidence. A Natcom number warns. Merchants are paid by their ID number, not a phone number, so there is no buy goods journey.
- **Natcash:** Natcom's wallet. Its App Store listing says you can transfer money to any Natcom customer in Haiti; Western Union's Haiti page says a Natcash transfer needs the wallet's mobile number, and the maintainer approved it on that evidence. A Digicel number warns. Shops are paid by QR, so there is no buy goods journey.
- **Both:** neither publishes prompts, and neither is listed in another country, so send money is a plain phone field.
- **Left out:** Lajancash (Haitipay), which wasn't found; UniMobile (Unibank's app) and Payiti, an app that pays into MonCash and Natcash.

## Belize

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is BZD. Mobile numbers are 7 digits after +501, with no trunk prefix, and numbers can't move between networks. Google names Belize Telemedia Ltd (Digi) and Speednet (Smart); it names no network for 657 to 659.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| DigiWallet (`bz.digiwallet`) | Belize Telemedia Limited | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/bz/app/digiwallet-bz/id1612144453) | a plain phone field: the provider publishes no prompts |

- **DigiWallet:** the wallet of Belize Telemedia Limited (Digi). Its App Store listing says you send money locally to other registered DigiWallet customers, and that you register with an active DigiCell or Smart number, so it takes both networks and no number warns. The listing doesn't say outright that the recipient is found by phone number; the maintainer approved it on this evidence. It publishes no prompts and isn't listed in another country, so send money is a plain phone field. Merchants are paid by QR, so there is no buy goods journey.
- **Left out:** E-Kyash, whose recipient is picked from the phone's address book, because The Belize Bank Limited sells it as its own app; HeritagePay, backed by Heritage Bank Limited.

## Honduras

**Status:** approved by the maintainer on 2026-12-22. The source was read on 2026-12-22.

The currency is HNL. Mobile numbers are 8 digits after +504, with no trunk prefix, and numbers can't move between networks. Google names Sercom (Claro) for numbers starting 3, HONDUTEL for 7, Digicel Honduras for 8 and Celtel (Tigo) for 9.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| TENGO (`hn.tengo`) | Astra Honduras S.A. | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/hn/app/tengo-app/id962381914) | a plain phone field: the provider publishes no prompts |

- **TENGO:** the wallet of Astra Honduras S.A. Its App Store listing says that when you send money you see your phone contacts and which of them already have the TENGO app, so the recipient is picked by phone number; it doesn't name the field, and the maintainer approved it on this evidence. Any network's line can hold it, so no number warns for its network. It publishes no prompts and isn't listed in another country, so send money is a plain phone field.
- **Left out:** Tigo Money Honduras, because none of Tigo's pages say the recipient is found by phone number (its send money page covers bank transfers, and remittances are claimed with a reference code), and its app has left the App Store; Claro Pay Honduras, whose App Store listing is gone.

## Bolivia

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is BOB. Mobile numbers are 8 digits after +591, with the trunk prefix 0, and numbers can't move between networks. Google names Entel, Nuevatel and Tigo among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Tigo Money (`bo.tigomoney`) | Telefónica Celular de Bolivia S.A. | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/us/app/tigo-money/id1004658616) | a plain phone field: the provider publishes no prompts |

- **Tigo Money:** Tigo's wallet (Telefónica Celular de Bolivia S.A.). Its App Store listing says you send money from the wallet, and its first release notes describe transfers to a Tigo Money user saved in the phone's contacts; the maintainer accepted a wallet found through phone contacts (TENGO in Honduras). It has been open to Entel and Viva users since 2016, so it takes every network and no number warns. It publishes no prompts, so send money is a plain phone field. Shops are paid by QR, so there is no buy goods journey.

## Guyana

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is GYD. Mobile numbers are 7 digits after +592, with no trunk prefix, and numbers can't move between networks. Google names Digicel Guyana, GTT, Green Gibraltar and E-Networks among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MMG (`gy.mmg`) | Guyana Telephone & Telegraph Co. Ltd | none | `send_money` | `phone` "Phone number" | none documented | [MMG's how it works page](https://mmg.gy/works/) | a plain phone field: the provider publishes no prompts |

- **MMG (Mobile Money Guyana):** the wallet of GTT (now One Communications). Its how-it-works page gives the steps: tap Pay, Send Money, search the recipient's number, then the amount. Its FAQ says MMG works on any mobile network (One Communications, Digicel or ENet), so no number warns. The steps don't give a field label, so send money is a plain phone field. Merchants are found by name or number, and the number isn't said to be a phone number, so there is no buy goods journey.

## Paraguay

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is PYG. Mobile numbers are 9 digits after +595, with the trunk prefix 0, and numbers can move between networks. Google names VOX, Personal, Tigo and Claro among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Tigo Money (`py.tigomoney`) | Telefónica Celular del Paraguay S.A. | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/py/app/billetera-tigo-money-paraguay/id1589504689) | a plain phone field: the provider publishes no prompts |

- **Tigo Money:** Tigo's wallet (Telefónica Celular del Paraguay S.A.). Its App Store listing says you send and receive money in Paraguay; Última Hora (October 2020) describes *555#, option 8, entering the recipient's mobile number and then picking their operator, and the maintainer's rules accept a telco wallet on that evidence. It sends to Claro, Personal and Zimple too, so no number warns. It publishes no field labels, so send money is a plain phone field. Shops are paid by QR, so there is no buy goods journey.
- **Left out:** Personal Pay, Zimple and Claro Giros, whose pages don't say the recipient is found by phone number.

## Fiji

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is FJD. Mobile numbers are 7 digits after +679, with no trunk prefix, and numbers can't move between networks. Google names Vodafone and Digicel among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MyCash (`fj.mycash`) | Digicel Pacific | `Digicel` | `send_money` | `phone` "Phone number" | none documented | [Digicel Fiji's MyCash page](https://www.digicelpacific.com/mobile/fj/promotions/send-and-receive-money) | a plain phone field: Digicel publishes no prompts |
| M-PAiSA (`fj.mpaisa`) | Vodafone Fiji Limited | none | `send_money` | `phone` "Phone number" | none documented | [M-PAiSA FAQ](https://www.vodafone.com.fj/personal/m-paisa/frequently-asked-questions) | a plain phone field: the provider publishes no prompts |

- **MyCash:** Digicel's wallet. One MyCash app serves Fiji, Samoa, Tonga and Vanuatu, and Digicel Fiji's page says you send to another MyCash user by their Digicel phone number (*888#, Send Money, or the app). This is that page. Under the maintainer's rule, a provider's journey from another listed country applies where its own page publishes none. Numbers outside Digicel warn. Shops are paid by QR, so there is no buy goods journey.
- **M-PAiSA:** Vodafone Fiji's wallet. Its FAQ says you can send to any mobile user, registered or not, including non-Vodafone numbers, so it takes every network and no number warns. It publishes no prompts beyond *181# and the app, so send money is a plain phone field. Shops are paid by QR, so there is no buy goods journey.
- **Left out:** Sole, a wallet seen only on a remittance company's blog.

## Solomon Islands

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is SBD. Mobile numbers are 7 digits after +677, with no trunk prefix, and numbers can't move between networks. Google names Satsol, Solomon Telekom, BMobile and Smile among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| M-SELEN (`sb.mselen`) | Solomon Telekom Company Limited | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/fj/app/m-selen/id6479240477) | a plain phone field: the provider publishes no prompts |

- **M-SELEN:** Our Telekom's wallet (Google names the network Solomon Telekom). Its App Store listing says Send Money goes to any M-Selen wallet or to anyone with a cell phone number, so it takes every network and no number warns. It publishes no prompts, so send money is a plain phone field. How merchants are paid isn't stated, so there is no buy goods journey.

## Vanuatu

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is VUV. Mobile numbers are 7 digits after +678, with no trunk prefix, and numbers can't move between networks. Google names Digicel, Telecom Vanuatu Ltd and Wan Tok among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MyCash (`vu.mycash`) | Digicel Pacific | `Digicel` | `send_money` | `phone` "Phone number" | none documented | [Digicel Fiji's MyCash page](https://www.digicelpacific.com/mobile/fj/promotions/send-and-receive-money) | a plain phone field: Digicel publishes no prompts |
| M-VATU (`vu.mvatu`) | Telecom Vanuatu Limited (Vodafone Vanuatu) | `Telecom Vanuatu Ltd` | `send_money` | `phone` "Receiver mobile number" | none documented | [Vodafone Vanuatu's M-VATU page](https://vodafone.com.vu/pages/m-vatu) | M-VATU's own steps |

- **MyCash:** Digicel's wallet. One MyCash app serves Fiji, Samoa, Tonga and Vanuatu, and Digicel Fiji's page says you send to another MyCash user by their Digicel phone number (*888#, Send Money, or the app). Digicel Vanuatu's own page shows remitters entering the recipient's MyCash mobile number. Under the maintainer's rule, a provider's journey from another listed country applies where its own page publishes none. Numbers outside Digicel warn. Shops are paid by QR, so there is no buy goods journey.
- **M-VATU:** Telecom Vanuatu's wallet, now sold as Vodafone Vanuatu. Its page gives the steps: "Dial *120#", "Select Option 1 (Send money)", "Enter your 4 digit secret Pin", "Enter receiver mobile number", "Enter amount to send". The page doesn't say other networks' numbers can receive, and the wallet is opened on a Telecom Vanuatu SIM, so Digicel and Wan Tok numbers warn. It never blocks. Rechecked and added on 2026-12-23.

## Cook Islands

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is NZD. Mobile numbers are 5 digits after +682, with no trunk prefix, and numbers can't move between networks. Google names Bluesky among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| E-Moni (`ck.emoni`) | Vodafone Cook Islands | `Bluesky` | `send_money` | `phone` "Recipient's mobile number" | none documented | [E-Moni page](https://vodafone.co.ck/e-moni) | the recipient's mobile number, from the published steps |

- **E-Moni:** Vodafone Cook Islands' wallet. Its page gives the steps: open the app and pick Send Money, enter the amount, input the recipient's mobile number beginning with the country code, and confirm with your PIN. Momo's field takes the number with or without +682. Transfers are between Vodafone numbers, and Google still names the network Bluesky (Vodafone's former name), so a number Google names otherwise would warn. Shops are paid by QR, so there is no buy goods journey. Fees are in New Zealand dollars.

## Samoa

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is WST. Mobile numbers are 7 digits after +685, with no trunk prefix, and numbers can't move between networks. Google names Vodafone and Digicel among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MyCash (`ws.mycash`) | Digicel Pacific | `Digicel` | `send_money` | `phone` "Phone number" | none documented | [Digicel Fiji's MyCash page](https://www.digicelpacific.com/mobile/fj/promotions/send-and-receive-money) | a plain phone field: Digicel publishes no prompts |
| M-Tala (`ws.mtala`) | Vodafone Samoa | `Vodafone` | `send_money` | `phone` "Phone number" | none documented | [Vodafone Samoa's help page](https://vodafone.com.ws/help/) | a plain phone field: Vodafone publishes no prompts |

- **MyCash:** Digicel's wallet. One MyCash app serves Fiji, Samoa, Tonga and Vanuatu, and Digicel Fiji's page says you send to another MyCash user by their Digicel phone number (*888#, Send Money, or the app). Xe lists Samoa among Digicel's wallet destinations. Under the maintainer's rule, a provider's journey from another listed country applies where its own page publishes none. Numbers outside Digicel warn. Shops are paid by QR, so there is no buy goods journey.
- **M-Tala:** Vodafone Samoa's wallet. Its help page says you can "Send money to any mobile phone user (registered or not registered for M-Tala on the Vodafone Network)", through `*175#`. So the recipient is found by phone number, on Vodafone's network: Digicel numbers warn. It publishes no prompts, so send money is a plain phone field. Rechecked and added on 2026-12-23.

## Tonga

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is TOP. Mobile numbers are 7 digits after +676, with no trunk prefix, and numbers can't move between networks. Google names Toko Wireless, Digicel and U-Call Tonga among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| MyCash (`to.mycash`) | Digicel Pacific | `Digicel` | `send_money` | `phone` "Phone number" | none documented | [Digicel Fiji's MyCash page](https://www.digicelpacific.com/mobile/fj/promotions/send-and-receive-money) | a plain phone field: Digicel publishes no prompts |

- **MyCash:** Digicel's wallet. One MyCash app serves Fiji, Samoa, Tonga and Vanuatu, and Digicel Fiji's page says you send to another MyCash user by their Digicel phone number (*888#, Send Money, or the app). Digicel Tonga's own transfer page has remitters enter the recipient's MyCash mobile number. Under the maintainer's rule, a provider's journey from another listed country applies where its own page publishes none. Numbers outside Digicel warn. Shops are paid by QR, so there is no buy goods journey.

## Moldova

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is MDL. Mobile numbers are 8 digits after +373, with the trunk prefix 0, and numbers can move between networks. Google names IDC, Orange, Moldtelecom and Moldcell among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| moldcell money (`md.moldcellmoney`) | Moldcell S.A. | none | `send_money` | `phone` "Phone number" | none documented | [launch release](https://prnewswire.com/news-releases/moldcell-launches-first-of-its-kind-digital-wallet---moldcell-money-supported-by-comviva-301774075.html) | a plain phone field: the provider publishes no prompts |

- **moldcell money:** Moldcell's wallet. Moldcell's launch release (March 2023) says it lets subscribers of any mobile network transfer money to any mobile phone number, so it takes every network and no number warns. Its App Store listing says you can send and receive money but publishes no prompts, so send money is a plain phone field.
- **Left out:** MIA instant payments, the National Bank of Moldova's bank rail; Paynet's Leu Transfer, a remittance service.

## Russia

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is RUB. Mobile numbers are 10 digits after +7, with the trunk prefix 8, and numbers can move between networks. Google names Motiv, T2, Antares, MTS, Beeline and MegaFon among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| ЮMoney (`ru.yoomoney`) | NKO YuMani LLC | none | `send_money` | `phone` "Phone number" | none documented | [transfer page](https://yoomoney.ru/document/v-drugoi-koshelek) | a phone field: the recipient may be a wallet number, phone or email, and Momo takes the phone |

- **ЮMoney:** the wallet of NKO YuMani LLC, a non-bank credit organisation in the Sber group. Its transfer page says the recipient can be a wallet number, a phone number or an email, then the amount, then the wallet balance as the source; Momo takes the phone number. Any network's number works, so none warns. Only named or identified wallets can send.
- **Left out:** SBP (the Faster Payments System), a bank rail that ЮMoney also joins.

## Togo

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is XOF. Mobile numbers are 8 digits after +228, with no trunk prefix, and numbers can't move between networks. Google names Togo Telecom and Moov among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Mixx by Yas (`tg.mixx`) | Togocom | `Togo Telecom` | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/us/app/mixx-togo/id6443914936) | a plain phone field: the provider publishes no prompts |
| Flooz (`tg.flooz`) | Moov Africa Togo | `Moov` | `send_money` | `phone` "Subscriber's Moov number" | none documented | [Transfert Flooz](https://moov-africa.tg/moov-money/transfert-flooz/) | Flooz's own steps |

- **Mixx by Yas:** the wallet of Togocom (formerly TMoney). Its App Store listing says you transfer to other Mixx by Yas accounts, banks and e-wallets in Togo, picking saved contacts instead of typing account numbers; Taptap Send's Togo page says the recipient needs their Mixx by Yas registered phone number, and the maintainer approved it on that evidence. Google names Togocom's numbers Togo Telecom, so a Moov number warns. It publishes no prompts, so send money is a plain phone field. Shops are paid by QR, so there is no buy goods journey.
- **Flooz:** Moov Africa Togo's wallet. Its Transfert Flooz page gives `*155#` option 1, or `*155*1*1*Numéro Moov de l'abonné*Montant*Code Secret#`. A number on another network gets a withdrawal code to collect cash instead of a wallet credit, so Togo Telecom numbers warn. It never blocks. Rechecked and added on 2026-12-23.
- **Left out:** Gozem Money, launched in October 2025 with NSIA Banque, whose sending isn't described; Coris Money, Coris Bank's wallet.

## Malawi

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is MWK. Mobile numbers are 9 digits after +265, with the trunk prefix 0, and numbers can't move between networks. Google names Malawi Telecom-munications Ltd (MTL), Zero2, TNM, Globally Advanced Integrated Networks Ltd and Airtel among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Airtel Money (`mw.airtelmoney`) | Airtel Malawi Plc | `Airtel` | `send_money` | `phone` "Phone number" | none documented | [Airtel Malawi's post](https://x.com/AirtelMalawiPlc/status/1532615218177646592) | a plain phone field: the provider publishes no prompts |
| TNM Mpamba (`mw.mpamba`) | Telekom Networks Malawi Limited | `TNM` | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/mw/app/id1286645382) | a plain phone field: the provider publishes no prompts |

- **Airtel Money:** Airtel Malawi's wallet. Airtel Malawi's own post gives the send money steps on *211# with the recipient's phone number, and its how-it-works page (seen through search) gives *211#, Send Money, the network, then the recipient's number. Numbers outside Airtel warn. The prompts aren't quoted word for word, so send money is a plain phone field.
- **TNM Mpamba:** TNM's wallet. The TNM Smart listing covers Mpamba send money; Taptap Send's Malawi page says money goes to the wallet linked to the recipient's mobile number, and the maintainer approved it on that evidence. Numbers outside TNM warn. It publishes no prompts, so send money is a plain phone field.

## China

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is CNY. Mobile numbers are 11 digits after +86, with the trunk prefix 0, and numbers can't move between networks. Google names China Unicom, China Telecom, China Mobile and China Broadnet among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| 和包 (`cn.hebao`) | 中移支付有限公司 (China Mobile) | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/cn/app/%E4%B8%AD%E5%9B%BD%E7%A7%BB%E5%8A%A8%E9%92%B1%E5%8C%85-%E5%92%8C%E5%8C%85/id597795676) | a plain phone field: the provider publishes no prompts |
| 微信支付 (`cn.wechat_pay`) | 腾讯 (Tencent) | none | `send_money` | `phone` "Phone number" | none documented | [WeChat Pay's user manual](https://pay.weixin.qq.com/doc/user/4021838219) | a plain phone field: WeChat Pay publishes no prompt wording |

- **和包 (Hebao):** the wallet of 中移支付有限公司, China Mobile's payment company. Its App Store listing names phone-number transfers (手机号转账) among its features. It doesn't say the recipient must be on China Mobile, so it takes every network and no number warns. It publishes no prompts, so send money is a plain phone field. Shops are paid by QR, so there is no buy goods journey.
- **微信支付 (WeChat Pay):** Tencent's wallet. Its user manual gives 【我】→【服务】→【收付款】→【向银行卡或手机号转账】, where 输入手机号转账至对方微信零钱 (typing a phone number transfers to the other person's WeChat balance), once the recipient has turned on 手机号转账设置. Tencent's [help centre](https://kf.qq.com/touch/faq/190903QFNn6j190903eUJFfa.html) says the same. Any network's number works, so none warns. Rechecked and added on 2026-12-23.
- **Left out:** Alipay. Its help pages couldn't be read on 2026-12-23, and its App Store listing doesn't mention transfers by phone number.

## Japan

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is JPY. Mobile numbers are 10 digits after +81, with the trunk prefix 0, and numbers can move between networks. Google names NTT Docomo, Softbank, KDDI, Okinawa Cellular and Rakuten Communications among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| PayPay (`jp.paypay`) | PayPay Corporation | none | `send_money` | `phone` "Mobile number" | none documented | [PayPay's sending guide](https://paypay.ne.jp/guide/send/) | the recipient's mobile number (携帯電話番号), from the guide; the PayPay ID is left out |

- **PayPay:** PayPay Corporation's wallet. Its sending guide gives the steps: on the home screen pick 送る (Send), pick PayPay ID, phone number or display name, enter the recipient's mobile number (携帯電話番号) or PayPay ID and check the name shown, then enter the amount and send. Momo takes the mobile number; any network's works, so none warns. The money comes from the PayPay balance. Shops are paid by code, so there is no buy goods journey.

## Bahamas

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is BSD. Mobile numbers are 10 digits after +1, with the trunk prefix 1, and numbers can move between networks. Google names BaTelCo among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Cash N Go (`bs.cashngo`) | Cash N Go Ltd | none | `send_money` | `phone` "Phone number" | none documented | [App Store listing](https://apps.apple.com/bs/app/cash-n-go/id1511187205) | a plain phone field: the provider publishes no prompts |

- **Cash N Go:** Cash N Go Ltd's wallet. Its App Store listing says you simply enter the phone number of any Cash N' Go mobile wallet user, then the amount, and send. Any network's number works, so none warns. It publishes no field labels, so send money is a plain phone field. How merchants are paid isn't stated, so there is no buy goods journey.
- **Left out:** Sand Dollar wallets (SunCash, Kanoo), whose pages don't say the recipient is found by phone number.

## Peru

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is PEN. Mobile numbers are 9 digits after +51, with the trunk prefix 0, and numbers can move between networks. Google names Claro, Entel, Americatel, Intermax and Movistar among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| Bim (`pe.bim`) | Pagos Digitales Peruanos S.A. | none | `send_money` | `phone` "Phone number" | none documented | [Expansión article](https://expansion.mx/economia/2026/09/30/mexico-tiene-codi-peru-compartamos-banco-apuesta-bim) | a plain phone field: the provider publishes no prompts |

- **Bim:** the wallet of Pagos Digitales Peruanos S.A., a separate company that Gentera (Compartamos Banco's group) bought in 2020. Its App Store listing says it works without going to a bank or having a bank account. Expansión (September 2026) says money is sent with the recipient's phone number, and RPP's 2016 guide gives the USSD steps (*838#, option 3, the recipient's mobile number, the amount, the PIN); the maintainer's rules accept it on that evidence. It works on every network, so no number warns. The app publishes no prompts, so send money is a plain phone field. Shops are paid mostly by QR, so there is no buy goods journey.
- **Left out:** Yape (Banco de Crédito del Perú's app) and Plin (a bank rail).

## Hong Kong

**Status:** approved by the maintainer on 2026-12-22, as part of the world list. The sources were read on 2026-12-22.

The currency is HKD. Mobile numbers are 8 digits after +852, with no trunk prefix, and numbers can move between networks. Google names China Unicom, China Mobile, China Telecom Global Limited, HKT, Hutchison Telecom and Multibyte among the mobile networks.

| Service | Provider | Telco | Journey | Fields | Lookups | Source | Fields from |
|---|---|---|---|---|---|---|---|
| AlipayHK (`hk.alipayhk`) | Alipay Financial Services (HK) Limited | none | `send_money` | `phone` "Phone number" | none documented | [AlipayHK's transfer FAQ](https://www.alipayhk.com/en/faq-shoppers/transfer-and-remittance/) | the payee's phone number, from the FAQ; the account number is left out |

- **AlipayHK:** the wallet of Alipay Financial Services (HK) Limited, which holds stored value facility licence SVF0004. Its transfer FAQ gives the steps: tap Transfer, select the payee or enter the phone number or AlipayHK account number, pick the transfer method, enter the amount, and confirm with the payment password. Momo takes the phone number for an instant transfer to another AlipayHK user; the FPS method is a bank rail and is left out. Any network's number works, so none warns. Shops are paid by QR, so there is no buy goods journey.
- **Left out:** PayMe (HSBC's product); WeChat Pay HK, whose local transfers run over FPS; Octopus Wallet, whose transfer page couldn't be read.
