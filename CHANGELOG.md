# Changelog

Every release is listed here, newest first.

## 0.5.0 (2026-12-24)

- Samoa: Vodafone Samoa's M-Tala send money, a plain phone field. Numbers outside Vodafone warn.
- Vanuatu: M-VATU's send money (Telecom Vanuatu, now Vodafone Vanuatu), with its own prompt "Receiver mobile number". Other networks' numbers warn.
- Togo: Moov Africa's Flooz send money, with its own prompt ("Numéro Moov de l'abonné"). Numbers outside Moov warn.
- China: 微信支付 (WeChat Pay) send money by phone number, a plain phone field for any network. The recipient must have turned on transfers by phone number.

## 0.4.0 (2026-12-22)

- Needs laravel-country-utils 0.5.1 in PHP, Go and Rust, so all three answer from Google's phone data 9.0.46, and Rust reads a number typed with its country's calling code but no `+` as PHP and Go do.
- Fixed: in PHP and Go, a number written with the international prefix 00 that Google's data finds a mobile number's length in, but that has none in any E.164 form, such as `00880000000000000` in Bangladesh, is `invalid_number`, as in Rust. It was valid with `unknown_prefix` and an E.164 number longer than any phone number.
- Fixed: a number of another country that shares the calling code, such as a Russian number for a Kazakh service (both +7), is `invalid_number`. It was valid, with the warning `unknown_prefix`.
- Fixed: a number with the warning `unknown_prefix` drops a trunk prefix other than 0 in E.164, such as Kazakhstan's 8.
- Fixed: a half-typed phone number is no longer valid with the warning `unknown_prefix` in countries whose mobile numbers have several lengths, such as DR Congo, Gabon, Liberia and Somalia. It isn't complete yet instead.
- Fixed: a number with the warning `unknown_prefix` keeps its first 0 in E.164 where that 0 is part of the number, as in Benin and Côte d'Ivoire.
- Rwanda: MTN MoMo and Airtel Money, send money and Buy Goods. Neither provider publishes the prompts for sending money in Rwanda, so those fields are the same provider's in Uganda; each journey's source is the Rwandan page that shows the service works.
- MTN Rwanda's reason for sending is the first optional field.
- Burundi: Lumicash's send money. Its fields come from HaloPesa in Tanzania, another Viettel service. EcoCash and Lumicash's merchant payments wait for published steps.
- South Sudan: MTN MoMo and m-GURUSH, send money and Buy Goods. MTN's fields come from MTN Uganda; m-GURUSH publishes its own. m-GURUSH holds pounds and US dollars, the first wallet with a foreign currency, so its dollar options are `international`.
- DR Congo: M-Pesa, Orange Money and Airtel Money, each in francs and dollars. Send money for all three; Buy Goods for M-Pesa and Airtel Money, as Orange publishes only a QR code. Airtel's send money fields come from Airtel Uganda.
- Somalia: EVC Plus (send money, in dollars or shillings), ZAAD (send money and Buy Goods, in dollars) and Sahal (Buy Goods and pay bill, in dollars).
- Kenya: Equitel's send money and Buy Goods, from Equitel's and Equity's own pages.
- Ethiopia: telebirr and M-PESA, send money, pay bill and Buy Goods. telebirr publishes its own steps; M-PESA's fields come from Kenya's M-PESA, and it sends to any network.
- Zambia: MTN MoMo's send money and Buy Goods. MTN Zambia publishes no prompts, so the fields come from MTN Uganda. Airtel's site couldn't be read, and Zamtel publishes no steps.
- Mozambique: M-Pesa's send money and Buy Goods, with Vodacom RDC's fields, and e-Mola's send money, with HaloPesa's, another Viettel service. Mozambican numbers have no trunk 0.
- Zimbabwe: EcoCash's send money and Buy Goods, in dollars, and OneMoney's send money, in dollars and ZiG. Send money is a plain phone field, as neither publishes its prompts.
- Madagascar: MVola's send money and Buy Goods, with Mixx by Yas's fields; Orange Money's send money, with Orange RDC's field, and Buy Goods, from its own steps; and Airtel Money's send money, with Airtel Uganda's field. MVola takes customers on every network but Blueline.
- Lesotho: M-Pesa's send money and Buy Goods, with Vodacom RDC's fields, and EcoCash's, with EcoCash Zimbabwe's. Lesotho's numbers have no trunk 0.
- Eswatini: MTN MoMo's send money, with MTN Zambia's fields, and Buy Goods, with MTN's retail code and a required reference; and e-Mali's send money and Buy Goods, from its customer brochure.
- Congo (Brazzaville): MTN MoMo's send money, with MTN Zambia's fields, and Buy Goods, with MTN's merchant ID; and Airtel Money's send money and Buy Goods, with Airtel Money RDC's fields.
- Botswana: Orange Money's send money and Buy Goods, from Orange's own steps; MyZaka's send money, with a plain phone field; and Smega's send money, from BTC's own steps.
- Ghana: MTN MoMo's send money, with MTN's required reference, and Buy Goods, with MTN Congo's field; Telecel Cash's send money, with its required reference; and AT Money's send money, with a plain phone field. Telecel's and AT's wording comes from search results, as their sites could not be read.
- Liberia: Orange Money's send money and Buy Goods, with Orange Botswana's fields, and MTN MoMo's send money and Buy Goods, with MTN Zambia's and MTN Congo's fields, in LRD and USD.
- Sierra Leone: Orange Money's send money and Buy Goods, from Orange's own steps, and Afrimoney's send money with Afrimoney Gambia's field, in SLE.
- The Gambia: Afrimoney's send money, from Africell's own steps, in GMD.
- Senegal: Orange Money's send money and Buy Goods, with Orange RDC's and Orange Sierra Leone's fields, and Wave's send money with a plain phone field, in XOF.
- Côte d'Ivoire: Moov Money's send money, from Moov's own steps, Orange Money's send money and Buy Goods with Orange's fields from other countries, and Wave's send money with Wave Senegal's field, in XOF.
- Mali: Orange Money's send money and Buy Goods (Sarali), from Orange's own steps, and Wave's send money with Wave Senegal's field, in XOF.
- Burkina Faso: Orange Money's send money, from Orange's own steps, Moov Money's send money with Moov Côte d'Ivoire's fields, and Wave's send money with Wave Senegal's field, in XOF.
- Guinea: Wave's send money with Wave Senegal's field, in GNF.
- Niger: Airtel Money's send money and Buy Goods with Airtel Congo's fields, Moov Money's send money with Moov Côte d'Ivoire's fields, and Wave's send money with Wave Senegal's field, in XOF.
- Benin: MTN MoMo's send money and Buy Goods (Buy Goods with MTN Congo's field), Moov Money's send money and Buy Goods, and Celtiis Cash's send money and Buy Goods, in XOF.
- Cameroon: MTN MoMo's send money with MTN Congo's fields, Orange Money's send money with Orange Côte d'Ivoire's field and its Buy Goods, and Wave's send money with Wave Senegal's field, in XAF.
- Gabon: Airtel Money's send money and Buy Goods, in XAF.
- Chad: Airtel Money's send money and Buy Goods, and Moov Money's send money with Moov Côte d'Ivoire's fields and Buy Goods with Moov Bénin's, in XAF.
- Central African Republic: Telecel Money's send money with Telecel Ghana's fields, in XAF.
- Equatorial Guinea: Muni Dinero's send money, in XAF.
- Comoros: MVola's send money and Buy Goods with MVola Madagascar's fields, in KMF.
- Djibouti: D-Money's send money and Buy Goods, each with a name check, in DJF.
- Mauritania: Moov Money, Bankily and Masrvi, each with send money and Buy Goods, in MRU.
- Egypt: Vodafone Cash, etisalat money, Orange Cash and WE Pay's send money, in EGP.
- Morocco: inwi money, MT Cash and JIBI's send money and Buy Goods, and Orange Money and Cash Plus's send money, in MAD.
- Tunisia: Enda Tao's send money and Buy Goods, and Flouci, walletii, Kashy and IZI's send money, in TND.
- Algeria: WIMPAY BNA's send money, in DZD.
- Libya: SADAD's send money and Buy Goods, and Hawelli's send money, in LYD.
- Sudan: Sah's, Bede's and MyCashi's send money, in SDG.
- Angola: UNITEL Money's, Afrimoney's and é-Kwanza's send money and Buy Goods, and PayPay's send money, in AOA.
- Namibia: MTC Maris's and PayPulse's send money and Buy Goods, and eWallet's, EasyWallet's and MobiMoney's send money, in NAD.
- Guinea-Bissau: Orange Money's send money and Buy Goods, and TeleTaku's send money, in XOF.
- São Tomé and Príncipe: Dobra Digital's send money and Buy Goods, in STN. It is the first send money by a reference instead of a phone number.
- Mauritius: my.t money's and blink's send money and Buy Goods, and MCB Juice's, Pop's and SBM Tag's send money, in MUR.
- Seychelles: Airtel Money's and eboo's send money, in SCR.
- Eritrea: M-Nakfa's send money, in ERN.
- Nigeria: G-Kala's send money and Buy Goods, and MoMo PSB's, SmartCash's, 9PSB's, Hope PSBank's, OPay's, PalmPay's and Paga's send money, in NGN.
- South Africa: MTN MoMo's, VodaPay's, eWallet's, Instant Money's, ChatWallet's and the Money Market Account's send money, in ZAR. A South African number needs all 10 digits, counting its first 0, though Google's data allows fewer.
- Bangladesh, the first country outside Africa: bKash's and Nagad's send money and Buy Goods, and Rocket's, upay's and tap's send money, in BDT.
- A new field kind, `phone_check_digit`, for Rocket: a mobile number that may end with one more digit, the account's check digit. Apps that handle each kind by name need to add it.
- Pakistan: easypaisa's send money and Buy Goods, and JazzCash's, UPaisa's, Konnect's, NayaPay's and UBL Omni's send money, in PKR.
- Sri Lanka: eZ Cash's send money, Buy Goods and pay bill, mCash's send money and Buy Goods, and FriMi's send money, in LKR.
- Nepal: eSewa's, Khalti's, Moru's and Namaste Pay's send money, in NPR.
- A new field kind, `phone_or_email`, for eSewa, whose accounts are under a mobile number or an email address. Apps that handle each kind by name need to add it.
- Bhutan: eTeeru's, MyPay's, goBoB's and B-Ngul's send money, in BTN.
- Maldives: m-Faisaa's and DhiraaguPay's send money, in MVR, and Swipe's send money and Buy Goods, in MVR and USD.
- Afghanistan: ATOMA Pay's and e& money's send money and Buy Goods, and My Money's and HesabPay's send money, in AFN.
- India: FinoPay's, MobiKwik's and the Airtel wallet's send money, in INR.
- Iran: Iran Wallet's and JibJet's send money, in IRR.
- Cambodia: TrueMoney's, Asia Weiluy's and eMoney's send money, in KHR and USD.
- Indonesia: GoPay's, OVO's, DANA's, LinkAja's, ShopeePay's, i.saku's and AstraPay's send money.
- Laos: Umoney's, M-Money's and MSP's send money.
- Malaysia: Touch 'n Go eWallet's, GrabPay's, ShopeePay's, BigPay's and Kiple's send money.
- Myanmar: KBZPay's, WavePay's, AYA Pay's, OK$'s and MytelPay's send money, and OK$'s Buy Goods.
- Philippines: GCash's, Maya's, ShopeePay's, Coins.ph's and PalawanPay's send money.
- Singapore: GrabPay's, ShopeePay's, Dash's and DBS PayLah!'s send money.
- Thailand: TrueMoney Wallet's and ShopeePay's send money.
- Viet Nam: MoMo's, Viettel Money's, Zalopay's and ShopeePay's send money.
- Timor-Leste: Mosan's send money.
- Brunei Darussalam: MyDST Wallet's send money.
- Iraq: Zain Cash's send money, on Zain.
- Jordan: Orange Money's and Zain Cash's send money.
- Qatar: Ooredoo Money's send money.
- Turkey: Paycell's send money.
- United Arab Emirates: etisalat money's and du Pay's send money.
- Yemen: ONE Cash's send money.
- Kazakhstan: Qplus's send money.
- Kyrgyzstan: O!Dengi's send money.
- Tajikistan: MegaFon Life's send money, a plain phone field, as MegaFon publishes no prompts.
- Armenia: Telcell Wallet's and MobiDram's send money, plain phone fields, as neither publishes prompts.
- Azerbaijan: m10's and MPAY's send money, plain phone fields, as neither publishes prompts.
- Lebanon: Whish Money's send money, in LBP and USD, a plain phone field, as Whish publishes no prompts.
- Syria: Syriatel Cash's send money and buy goods, by phone number, for Syriatel lines only. Syriatel Cash is becoming Lirtek; recheck before the release.
- Bahrain: stc pay BH's send money, a plain phone field open to every network, as stc pay publishes no prompts.
- Israel: PayBox's send money, a plain phone field open to every network, as PayBox publishes no prompts.
- Oman: Thawani Pay's send money, a plain phone field open to every network, as Thawani publishes no prompts.
- Dominican Republic: Billet's send money, a plain phone field open to every network, as Billet publishes no prompts.
- Haiti: MonCash (Digicel) and Natcash (Natcom) send money, plain phone fields that warn for the other network's numbers, as neither publishes prompts.
- Belize: DigiWallet's send money, a plain phone field open to DigiCell and Smart numbers, as Digi publishes no prompts.
- Honduras: TENGO's send money, a plain phone field open to every network, as TENGO publishes no prompts.

## 0.3.0 (2026-12-19)

- Uganda: MTN MoMo and Airtel Money, each journey with the provider's own source.
- A new field kind, `reason`, for what a payment is for, which MTN MoMo's send money and Airtel Money's pay bill in Uganda require.
- Names and reasons keep one space between words; before, every space was removed, as from a number.
- Every `buy_goods` journey's label is now "Buy Goods", whatever the provider calls it, so the same journey reads the same in every country.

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
- Bolivia: Tigo Money's send money, a plain phone field open to every network, as Tigo publishes no prompts.
- Guyana: MMG's send money, a plain phone field open to every network, from MMG's steps.
- Paraguay: Tigo Money's send money, a plain phone field open to every network, as Tigo publishes no prompts.
- Fiji: MyCash (Digicel) and M-PAiSA (Vodafone) send money, plain phone fields; MyCash warns for other networks' numbers, while M-PAiSA sends to any network.
- Solomon Islands: M-SELEN's send money, a plain phone field open to every network, as Our Telekom publishes no prompts.
- Vanuatu: MyCash's send money, a plain phone field that warns for other networks' numbers, on Digicel Fiji's journey.
- Cook Islands: E-Moni's send money, a phone field labelled from Vodafone's steps that warns for other networks' numbers.
- Samoa: MyCash's send money, a plain phone field that warns for other networks' numbers, on Digicel Fiji's journey.
- Tonga: MyCash's send money, a plain phone field that warns for other networks' numbers, on Digicel Fiji's journey.
- Moldova: moldcell money's send money, a plain phone field open to every network, as Moldcell publishes no prompts.
- Russia: ЮMoney's send money to another wallet, a phone field (the recipient may also be a wallet number or email, which Momo leaves out).
- Togo: Mixx by Yas's send money, a plain phone field that warns for Moov numbers, as Togocom publishes no prompts.
- Malawi: Airtel Money and TNM Mpamba send money, plain phone fields that warn for other networks' numbers.
- China: 和包 (Hebao)'s send money, a plain phone field open to every network, as China Mobile's payment company publishes no prompts.
- Japan: PayPay's send money, a mobile number field open to every network, from PayPay's guide (Momo leaves out the PayPay ID).
- Bahamas: Cash N Go's send money, a plain phone field open to every network, from its App Store listing.
- Peru: Bim's send money, a plain phone field open to every network, as Bim publishes no prompts in its app.
- Hong Kong: AlipayHK's send money, a phone field open to every network, from AlipayHK's transfer FAQ (Momo leaves out the account number and FPS).
- The same answers in PHP, Rust and Go, held to shared cases and fuzz tested in all three.
