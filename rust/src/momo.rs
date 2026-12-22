//! Options, checks, countries and the stale report. The same in PHP, Rust and Go: see
//! docs/answers.md.

use crate::answer::{Answer, Characters, Field, Journey, Kind, Lookup, PaymentOption, Reason, Scope, Source, Warning};
use laravel_country_utils::{find, money::decimals_of, phone};
use serde::Deserialize;
use serde_json::Map;
use std::sync::LazyLock;

/// What a phone number may be written with, besides spaces.
const PHONE_SEPARATORS: &str = "-.()/";

/// The country files, copies of the repository's data/. CI fails if the copies drift, and a test
/// fails if a file is missing here.
pub(crate) const FILES: &[&str] = &[
    include_str!("../data/ke.json"),
    include_str!("../data/tz.json"),
    include_str!("../data/ug.json"),
    include_str!("../data/rw.json"),
    include_str!("../data/bi.json"),
    include_str!("../data/cd.json"),
    include_str!("../data/so.json"),
    include_str!("../data/ss.json"),
    include_str!("../data/et.json"),
    include_str!("../data/zm.json"),
    include_str!("../data/mz.json"),
    include_str!("../data/zw.json"),
    include_str!("../data/mg.json"),
    include_str!("../data/ls.json"),
    include_str!("../data/sz.json"),
    include_str!("../data/cg.json"),
    include_str!("../data/bw.json"),
    include_str!("../data/gh.json"),
    include_str!("../data/lr.json"),
    include_str!("../data/sl.json"),
    include_str!("../data/gm.json"),
    include_str!("../data/sn.json"),
    include_str!("../data/ci.json"),
    include_str!("../data/ml.json"),
    include_str!("../data/bf.json"),
    include_str!("../data/gn.json"),
    include_str!("../data/ne.json"),
    include_str!("../data/bj.json"),
    include_str!("../data/cm.json"),
    include_str!("../data/ga.json"),
    include_str!("../data/td.json"),
    include_str!("../data/cf.json"),
    include_str!("../data/gq.json"),
    include_str!("../data/km.json"),
    include_str!("../data/dj.json"),
    include_str!("../data/mr.json"),
    include_str!("../data/eg.json"),
    include_str!("../data/ma.json"),
    include_str!("../data/tn.json"),
    include_str!("../data/dz.json"),
    include_str!("../data/ly.json"),
    include_str!("../data/sd.json"),
    include_str!("../data/ao.json"),
    include_str!("../data/na.json"),
    include_str!("../data/gw.json"),
    include_str!("../data/st.json"),
    include_str!("../data/mu.json"),
    include_str!("../data/sc.json"),
    include_str!("../data/er.json"),
    include_str!("../data/ng.json"),
    include_str!("../data/za.json"),
    include_str!("../data/bd.json"),
    include_str!("../data/pk.json"),
    include_str!("../data/lk.json"),
    include_str!("../data/np.json"),
    include_str!("../data/bt.json"),
    include_str!("../data/mv.json"),
    include_str!("../data/af.json"),
    include_str!("../data/in.json"),
    include_str!("../data/ir.json"),
    include_str!("../data/kh.json"),
    include_str!("../data/id.json"),
    include_str!("../data/la.json"),
    include_str!("../data/my.json"),
    include_str!("../data/mm.json"),
    include_str!("../data/ph.json"),
    include_str!("../data/sg.json"),
    include_str!("../data/th.json"),
    include_str!("../data/vn.json"),
    include_str!("../data/tl.json"),
    include_str!("../data/bn.json"),
    include_str!("../data/iq.json"),
    include_str!("../data/jo.json"),
    include_str!("../data/qa.json"),
    include_str!("../data/tr.json"),
    include_str!("../data/ae.json"),
    include_str!("../data/ye.json"),
    include_str!("../data/kz.json"),
    include_str!("../data/kg.json"),
    include_str!("../data/tj.json"),
    include_str!("../data/am.json"),
    include_str!("../data/az.json"),
    include_str!("../data/lb.json"),
    include_str!("../data/sy.json"),
    include_str!("../data/bh.json"),
    include_str!("../data/il.json"),
    include_str!("../data/om.json"),
    include_str!("../data/do.json"),
    include_str!("../data/ht.json"),
    include_str!("../data/bz.json"),
    include_str!("../data/hn.json"),
    include_str!("../data/bo.json"),
    include_str!("../data/gy.json"),
    include_str!("../data/py.json"),
    include_str!("../data/fj.json"),
    include_str!("../data/sb.json"),
    include_str!("../data/vu.json"),
    include_str!("../data/ck.json"),
    include_str!("../data/ws.json"),
    include_str!("../data/to.json"),
    include_str!("../data/md.json"),
    include_str!("../data/ru.json"),
    include_str!("../data/tg.json"),
    include_str!("../data/mw.json"),
    include_str!("../data/cn.json"),
    include_str!("../data/jp.json"),
    include_str!("../data/bs.json"),
    include_str!("../data/pe.json"),
    include_str!("../data/hk.json"),
];

/// The longest national number in Google's phone data.
const MAX_PHONE_DIGITS: usize = 17;

/// The trunk prefixes that aren't 0, from Google's data: e2e/codes.json has the list. The +1
/// countries' 1 is their calling code too, so they are left out.
const TRUNK_PREFIXES: [(&str, &str); 6] =
    [("BY", "8"), ("HU", "06"), ("KZ", "8"), ("MH", "1"), ("RU", "8"), ("TM", "8")];

/// A programming mistake: an unknown country, currency, journey, service or field, or a day that
/// isn't a date.
#[derive(Clone, Debug, PartialEq, Eq)]
pub struct Error(String);

impl std::fmt::Display for Error {
    fn fmt(&self, f: &mut std::fmt::Formatter<'_>) -> std::fmt::Result {
        f.write_str(&self.0)
    }
}

impl std::error::Error for Error {}

#[derive(Deserialize)]
struct DataField {
    name: String,
    kind: Kind,
    required: bool,
    label: String,
    min_length: Option<usize>,
    max_length: Option<usize>,
    characters: Option<Characters>,
}

impl DataField {
    fn field(&self) -> Field {
        Field {
            name: self.name.clone(),
            kind: self.kind,
            required: self.required,
            label: self.label.clone(),
            min_length: self.min_length,
            max_length: self.max_length,
            characters: self.characters.unwrap_or(Characters::Any),
        }
    }
}

#[derive(Deserialize)]
struct DataSource {
    name: String,
    url: String,
    date: String,
}

impl DataSource {
    fn source(&self) -> Source {
        Source { name: self.name.clone(), url: self.url.clone(), date: self.date.clone() }
    }
}

#[derive(Deserialize)]
struct DataJourney {
    label: String,
    fields: Vec<DataField>,
    lookups: Vec<Lookup>,
    source: DataSource,
}

#[derive(Deserialize)]
struct DataService {
    service: String,
    name: String,
    provider: String,
    telcos: Vec<String>,
    currencies: Vec<String>,
    /// In the order of the file.
    journeys: Map<String, serde_json::Value>,
}

struct Service {
    data: DataService,
    journeys: Vec<(Journey, DataJourney)>,
}

impl Service {
    fn journey(&self, journey: Journey) -> Option<&DataJourney> {
        self.journeys.iter().find(|(name, _)| *name == journey).map(|(_, entry)| entry)
    }
}

#[derive(Deserialize)]
struct DataFile {
    country: String,
    services: Vec<DataService>,
}

struct File {
    country: String,
    services: Vec<Service>,
}

/// Every country's file, in alphabetical order of country.
static DATA: LazyLock<Vec<File>> = LazyLock::new(|| {
    let mut files: Vec<File> = FILES
        .iter()
        .map(|text| {
            let file: DataFile = serde_json::from_str(text).expect("Laravel Momo's data files can be read");
            let services = file
                .services
                .into_iter()
                .map(|mut data| {
                    let journeys = std::mem::take(&mut data.journeys)
                        .into_iter()
                        .map(|(name, value)| {
                            let journey =
                                serde_json::from_value(serde_json::Value::String(name)).expect("a known journey");
                            (journey, serde_json::from_value(value).expect("a journey can be read"))
                        })
                        .collect();
                    Service { data, journeys }
                })
                .collect();
            File { country: file.country, services }
        })
        .collect();
    files.sort_by(|a, b| a.country.cmp(&b.country));
    files
});

fn journey_of(journey: &str) -> Result<Journey, Error> {
    serde_json::from_value(serde_json::Value::String(journey.to_owned()))
        .map_err(|_| Error(format!("There is no journey `{journey}`.")))
}

/// Every option that can receive money in the currency, in the country, for the journey. The
/// country is an alpha-2 or alpha-3 code, the currency an ISO 4217 code.
///
/// # Errors
///
/// An unknown country, currency or journey.
pub fn options(country: &str, currency: &str, journey: &str) -> Result<Vec<PaymentOption>, Error> {
    let found = find(country).ok_or_else(|| Error(format!("There is no country with the code `{country}`.")))?;
    let code = currency.trim().to_ascii_uppercase();
    if decimals_of(&code).is_none() {
        return Err(Error(format!("There is no currency with the code `{currency}`.")));
    }
    let journey = journey_of(journey)?;
    let mut options = Vec::new();
    for file in DATA.iter().filter(|file| file.country == found.iso2) {
        for service in &file.services {
            let Some(entry) = service.journey(journey) else { continue };
            if !service.data.currencies.contains(&code) {
                continue;
            }
            options.push(PaymentOption {
                service: service.data.service.clone(),
                service_name: service.data.name.clone(),
                provider: service.data.provider.clone(),
                country: found.iso2.clone(),
                currency: code.clone(),
                scope: if code == found.currency_code { Scope::Domestic } else { Scope::International },
                journey,
                label: entry.label.clone(),
                fields: entry.fields.iter().map(DataField::field).collect(),
                lookups: entry.lookups.clone(),
                source: entry.source.source(),
            });
        }
    }
    Ok(options)
}

/// The alpha-2 codes of the countries with a service for the journey, in alphabetical order.
///
/// # Errors
///
/// An unknown journey.
pub fn countries(journey: &str) -> Result<Vec<String>, Error> {
    let journey = journey_of(journey)?;
    Ok(DATA
        .iter()
        .filter(|file| file.services.iter().any(|service| service.journey(journey).is_some()))
        .map(|file| file.country.clone())
        .collect())
}

/// A journey whose source was last checked long ago.
#[derive(Clone, Debug, PartialEq, Eq, serde::Serialize)]
pub struct StaleEntry {
    pub service: String,
    pub journey: Journey,
    pub date: String,
}

/// Whether a date is a real day, written YYYY-MM-DD, as (year, month, day).
fn date_parts(date: &str) -> Option<(u32, u32, u32)> {
    let bytes = date.as_bytes();
    if bytes.len() != 10 || bytes[4] != b'-' || bytes[7] != b'-' {
        return None;
    }
    let number = |part: &str| part.bytes().all(|b| b.is_ascii_digit()).then(|| part.parse().ok()).flatten();
    let (year, month, day) = (number(&date[..4])?, number(&date[5..7])?, number(&date[8..])?);
    let leap = (year % 4 == 0 && year % 100 != 0) || year % 400 == 0;
    let days = [31, if leap { 29 } else { 28 }, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    ((1..=12).contains(&month) && (1..=days[month as usize - 1]).contains(&day)).then_some((year, month, day))
}

/// The journeys whose source was last checked more than a year before `today`, a YYYY-MM-DD date,
/// in the order of the data files.
///
/// # Errors
///
/// A `today` that isn't such a date.
pub fn stale(today: &str) -> Result<Vec<StaleEntry>, Error> {
    let (year, month, day) =
        date_parts(today).ok_or_else(|| Error(format!("`{today}` isn't a date written YYYY-MM-DD.")))?;
    // A year before, with 29 February going back to the 28th.
    let day = if month == 2 && day == 29 { 28 } else { day };
    let cutoff = format!("{:04}-{month:02}-{day:02}", year.saturating_sub(1));
    let mut stale = Vec::new();
    for file in DATA.iter() {
        for service in &file.services {
            for (journey, entry) in &service.journeys {
                if entry.source.date < cutoff {
                    stale.push(StaleEntry {
                        service: service.data.service.clone(),
                        journey: *journey,
                        date: entry.source.date.clone(),
                    });
                }
            }
        }
    }
    Ok(stale)
}

/// Checks what was typed into one field of one option.
///
/// # Errors
///
/// An unknown service, a journey it hasn't or a field the journey hasn't.
pub fn check(service: &str, journey: &str, field: &str, value: &str) -> Result<Answer, Error> {
    let (country, entry) = DATA
        .iter()
        .find_map(|file| file.services.iter().find(|s| s.data.service == service).map(|s| (file.country.as_str(), s)))
        .ok_or_else(|| Error(format!("There is no mobile money service `{service}`.")))?;
    let journey = journey_of(journey)?;
    let rules =
        entry.journey(journey).ok_or_else(|| Error(format!("`{service}` has no `{}` journey.", code(journey))))?;
    let found = rules
        .fields
        .iter()
        .find(|f| f.name == field)
        .map(DataField::field)
        .ok_or_else(|| Error(format!("`{service}` {} has no field `{field}`.", code(journey))))?;
    let base = Answer {
        service: service.to_owned(),
        journey,
        field: field.to_owned(),
        valid: false,
        complete: false,
        can_complete: true,
        formatted: String::new(),
        source: rules.source.source(),
        reason: None,
        warnings: Vec::new(),
    };

    let is_phone = matches!(found.kind, Kind::Phone | Kind::PhoneCheckDigit);
    // Words keep one space between them; codes and numbers lose every space.
    let cleaned: String = if matches!(found.kind, Kind::Name | Kind::Reason) {
        value.split_whitespace().collect::<Vec<_>>().join(" ")
    } else {
        value.chars().filter(|c| !c.is_whitespace() && !(is_phone && PHONE_SEPARATORS.contains(*c))).collect()
    };
    if cleaned.is_empty() {
        return Ok(if found.required {
            answer(base, false, false, true, String::new(), Some(Reason::Empty), None)
        } else {
            answer(base, true, true, true, String::new(), None, None)
        });
    }
    Ok(match found.kind {
        Kind::Phone => check_phone(base, country, &entry.data.telcos, cleaned),
        Kind::PhoneCheckDigit => check_phone_check_digit(base, country, &entry.data.telcos, cleaned),
        Kind::PhoneOrEmail => check_phone_or_email(base, country, &entry.data.telcos, cleaned),
        _ => check_other(base, &found, cleaned),
    })
}

fn code(journey: Journey) -> String {
    serde_json::to_value(journey).ok().and_then(|v| v.as_str().map(str::to_owned)).unwrap_or_default()
}

fn answer(
    base: Answer,
    valid: bool,
    complete: bool,
    can_complete: bool,
    formatted: String,
    reason: Option<Reason>,
    warning: Option<Warning>,
) -> Answer {
    Answer { valid, complete, can_complete, formatted, reason, warnings: warning.into_iter().collect(), ..base }
}

/// country-utils' answers; the country comes from the data, so it is always known. Google's data
/// allows short South African numbers, but ICASA, the regulator, gives every number 10 digits,
/// counting the trunk 0: see docs/data-sources.md.
fn has_mobile_length(number: &str, country: &str) -> bool {
    phone::has_mobile_length(number, Some(country)).unwrap_or(false)
        && (country != "ZA" || has_south_african_length(number))
}

/// Whether nine digits follow the trunk 0 or the calling code, if there is one.
fn has_south_african_length(number: &str) -> bool {
    let nine = |digits: &str| digits.len() == 9 && !digits.starts_with('0');
    let after_code =
        |digits: &str| digits.strip_prefix("27").is_some_and(|rest| nine(rest.strip_prefix('0').unwrap_or(rest)));
    match number.strip_prefix('+') {
        Some(digits) => after_code(digits),
        None => nine(number.strip_prefix('0').unwrap_or(number)) || after_code(number),
    }
}

fn check_phone(base: Answer, country: &str, telcos: &[String], cleaned: String) -> Answer {
    if !cleaned.strip_prefix('+').unwrap_or(&cleaned).bytes().all(|b| b.is_ascii_digit()) {
        return answer(base, false, false, false, cleaned, Some(Reason::BadCharacters), None);
    }
    let code = find(country).map(|c| c.calling_code.trim_start_matches('+').to_owned()).unwrap_or_default();
    if let Some(digits) = cleaned.strip_prefix('+') {
        if digits.len() < code.len() {
            return if code.starts_with(digits) {
                answer(base, false, false, true, cleaned, None, None)
            } else {
                answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None)
            };
        }
        if !digits.starts_with(&code) {
            return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
        }
    }

    if !has_mobile_length(&cleaned, country) {
        return if can_grow(&cleaned, country) {
            answer(base, false, false, true, cleaned, None, None)
        } else {
            answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None)
        };
    }
    if phone::is_mobile(&cleaned, Some(country)).unwrap_or(false) {
        let formatted = phone::format(&cleaned, Some(country), phone::Format::E164).ok().flatten().unwrap_or_default();
        let carrier = phone::carrier(&cleaned, Some(country), Some("en")).ok().flatten();
        // A service with no telcos, such as AzamPesa, takes numbers of every network.
        let warning = carrier.filter(|name| !telcos.is_empty() && !telcos.contains(name)).map(|_| Warning::OtherTelco);
        return answer(base, true, true, true, formatted, None, warning);
    }
    if phone::is_valid(&cleaned, Some(country)).unwrap_or(false) {
        let can_complete = can_grow(&cleaned, country);
        return answer(base, false, true, can_complete, cleaned, Some(Reason::InvalidNumber), None);
    }
    let Some(formatted) = e164(&cleaned, &code, country) else {
        return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
    };
    // Some countries have mobile numbers of several lengths, so an unknown number of a shorter one
    // is more likely half-typed than new.
    if can_grow(&formatted, country) {
        return answer(base, false, false, true, cleaned, None, None);
    }
    // Countries can share a calling code, as Kazakhstan and Russia share +7: a number Google gives
    // to the other one is not a new range of this one. A half-typed one stays half-typed.
    if phone::country_of(&formatted).is_some_and(|owner| owner != country) {
        return answer(base, false, false, false, cleaned, Some(Reason::InvalidNumber), None);
    }
    answer(base, true, true, true, formatted, None, Some(Warning::UnknownPrefix))
}

/// A phone number, or one with a check digit after it. Nothing says how the digit is worked out, so
/// any digit is right.
fn check_phone_check_digit(base: Answer, country: &str, telcos: &[String], cleaned: String) -> Answer {
    let mut rest = cleaned.clone();
    let last = rest.pop();
    let whole = check_phone(base.clone(), country, telcos, cleaned);
    let Some(digit) = last.filter(char::is_ascii_digit) else { return whole };
    if whole.valid || rest.is_empty() {
        return whole;
    }
    let mut phone = check_phone(base, country, telcos, rest);
    if !phone.valid {
        return whole;
    }
    phone.formatted.push(digit);
    phone
}

/// A phone number, or an email address. Without an @ it can still be either: what a phone number
/// can't hold is the start of an email address.
fn check_phone_or_email(base: Answer, country: &str, telcos: &[String], cleaned: String) -> Answer {
    let number: String = cleaned.chars().filter(|c| !PHONE_SEPARATORS.contains(*c)).collect();
    let is_email = number.is_empty() || cleaned.contains('@');
    let email = check_email(base.clone(), cleaned);
    if is_email {
        return email;
    }
    let mut phone = check_phone(base, country, telcos, number);
    if phone.reason == Some(Reason::BadCharacters) {
        return email;
    }
    phone.can_complete |= email.can_complete;
    phone
}

/// An email address as people have them: plain letters, digits and a few signs, an @, and a domain
/// with a dot. See docs/answers.md.
fn check_email(base: Answer, cleaned: String) -> Answer {
    let (local, domain) = cleaned.split_once('@').map_or((cleaned.as_str(), None), |(l, d)| (l, Some(d)));
    let mut parts: Vec<&str> = domain.unwrap_or_default().split('.').collect();
    let reason = if !local.chars().all(|c| c.is_ascii_alphanumeric() || ".!#$%&'*+/=?^_`{|}~-".contains(c))
        || !parts.iter().all(|part| part.chars().all(|c| c.is_ascii_alphanumeric() || c == '-'))
    {
        Some(Reason::BadCharacters)
    } else if cleaned.len() > 254 || local.len() > 64 || parts.iter().any(|part| part.len() > 63) {
        Some(Reason::BadLength)
    } else {
        None
    };
    if reason.is_some() {
        return answer(base, false, false, false, cleaned, reason, None);
    }
    let last = parts.pop().unwrap_or_default();
    if local.starts_with('.')
        || local.contains("..")
        || (domain.is_some() && (local.is_empty() || local.ends_with('.')))
        || parts.iter().any(|part| part.is_empty() || part.starts_with('-') || part.ends_with('-'))
        || last.starts_with('-')
    {
        return answer(base, false, false, false, cleaned, Some(Reason::BadFormat), None);
    }
    let done = !parts.is_empty() && last.len() > 1 && !last.ends_with('-') && !last.bytes().all(|b| b.is_ascii_digit());
    answer(base, done, done, true, cleaned, None, None)
}

/// Whether more digits could give the length of the country's mobile numbers. It tries 1s: the
/// Rust port reads a number of 0s differently from PHP's and Go's.
fn can_grow(cleaned: &str, country: &str) -> bool {
    (1..)
        .take_while(|more| cleaned.len() + more <= MAX_PHONE_DIGITS + 4)
        .any(|more| has_mobile_length(&format!("{cleaned}{}", "1".repeat(more)), country))
}

/// A number of mobile length that Google's data doesn't know, in E.164: the national number is
/// what follows the calling code or the trunk 0. In countries such as Côte d'Ivoire the leading 0
/// is part of the number: without it, what is left hasn't the length of a mobile number. None when
/// no way of writing it has that length, as when Google's data read an international prefix such
/// as 00 that this doesn't.
fn e164(cleaned: &str, code: &str, country: &str) -> Option<String> {
    if cleaned.starts_with('+') {
        return Some(cleaned.to_owned());
    }
    let trunk = TRUNK_PREFIXES.iter().find(|(place, _)| *place == country).map_or("0", |(_, prefix)| *prefix);
    if let Some(rest) = cleaned.strip_prefix(trunk)
        && has_mobile_length(&format!("+{code}{rest}"), country)
    {
        return Some(format!("+{code}{rest}"));
    }
    if let Some(rest) = cleaned.strip_prefix(code)
        && !rest.is_empty()
        && has_mobile_length(&format!("+{code}{rest}"), country)
    {
        return Some(format!("+{cleaned}"));
    }
    let whole = format!("+{code}{cleaned}");
    has_mobile_length(&whole, country).then_some(whole)
}

fn check_other(base: Answer, field: &Field, cleaned: String) -> Answer {
    let allowed = cleaned.chars().all(|c| match field.characters {
        Characters::Digits => c.is_ascii_digit(),
        Characters::LettersDigits => c.is_ascii_alphanumeric(),
        Characters::Any => !c.is_control(),
    });
    if !allowed {
        return answer(base, false, false, false, cleaned, Some(Reason::BadCharacters), None);
    }
    let length = cleaned.chars().count();
    if field.max_length.is_some_and(|max| length > max) {
        return answer(base, false, false, false, cleaned, Some(Reason::BadLength), None);
    }
    if field.min_length.is_some_and(|min| length < min) {
        return answer(base, false, false, true, cleaned, None, None);
    }
    answer(base, true, true, true, cleaned, None, None)
}

#[cfg(test)]
mod tests {
    use std::collections::HashMap;

    #[test]
    fn its_trunk_prefixes_are_the_shared_ones() {
        // The published crate has no e2e folder.
        let Ok(text) = std::fs::read_to_string(concat!(env!("CARGO_MANIFEST_DIR"), "/../e2e/codes.json")) else {
            return;
        };
        let codes: HashMap<String, Vec<String>> = serde_json::from_str(&text).expect("codes.json");
        let ours: Vec<String> =
            super::TRUNK_PREFIXES.iter().map(|(place, prefix)| format!("{place} {prefix}")).collect();
        assert_eq!(ours, codes["trunk_prefixes"]);
    }
}
