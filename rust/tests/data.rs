//! The checks of docs/data-file.md, on every file in data/. PHP and Go make the same checks.

use laravel_country_utils::{find, money::decimals_of};
use serde_json::{Map, Value};
use std::collections::{HashMap, HashSet};

type Codes = HashMap<String, Vec<String>>;

const SERVICE_KEYS: &[&str] = &["service", "name", "provider", "telcos", "currencies", "journeys"];
const JOURNEY_KEYS: &[&str] = &["label", "fields", "lookups", "source"];
const FIELD_KEYS: &[&str] = &["name", "kind", "required", "label", "min_length", "max_length", "characters"];
const PHONE_ONLY: &[&str] = &["top_up", "pay_business_phone"];

fn read(path: &str) -> Option<Value> {
    let text = std::fs::read_to_string(format!("{}/{path}", env!("CARGO_MANIFEST_DIR"))).ok()?;
    Some(serde_json::from_str(&text).unwrap())
}

fn keys(value: &Value) -> Vec<&str> {
    value.as_object().map(|object| object.keys().map(String::as_str).collect()).unwrap_or_default()
}

fn text(value: &Value) -> String {
    match value {
        Value::String(s) => s.clone(),
        Value::Null => String::new(),
        other => other.to_string(),
    }
}

fn non_empty(value: &Value) -> bool {
    value.as_str().is_some_and(|s| !s.is_empty())
}

fn items(value: &Value) -> &[Value] {
    value.as_array().map(Vec::as_slice).unwrap_or_default()
}

fn has(object: &Value, key: &str) -> bool {
    object.get(key).is_some()
}

/// Whether a date is a real day (YYYY-MM-DD) no later than today.
fn real_past_day(date: &str) -> bool {
    let parts: Vec<&str> = date.split('-').collect();
    let [y, m, d] = parts.as_slice() else { return false };
    if y.len() != 4 || m.len() != 2 || d.len() != 2 || !date.bytes().all(|b| b.is_ascii_digit() || b == b'-') {
        return false;
    }
    let (y, m, d): (i64, u32, u32) = (y.parse().unwrap(), m.parse().unwrap(), d.parse().unwrap());
    let leap = (y % 4 == 0 && y % 100 != 0) || y % 400 == 0;
    let days = [31, if leap { 29 } else { 28 }, 31, 30, 31, 30, 31, 31, 30, 31, 30, 31];
    if !(1..=12).contains(&m) || d < 1 || d > days[m as usize - 1] {
        return false;
    }
    date <= today().as_str()
}

/// Today in UTC, as YYYY-MM-DD.
fn today() -> String {
    let secs = std::time::SystemTime::now().duration_since(std::time::UNIX_EPOCH).unwrap().as_secs() as i64;
    // Days to a civil date, after Howard Hinnant's algorithm.
    let z = secs.div_euclid(86_400) + 719_468;
    let era = z.div_euclid(146_097);
    let doe = z - era * 146_097;
    let yoe = (doe - doe / 1460 + doe / 36_524 - doe / 146_096) / 365;
    let doy = doe - (365 * yoe + yoe / 4 - yoe / 100);
    let mp = (5 * doy + 2) / 153;
    let d = doy - (153 * mp + 2) / 5 + 1;
    let m = if mp < 10 { mp + 3 } else { mp - 9 };
    let y = yoe + era * 400 + i64::from(m <= 2);
    format!("{y:04}-{m:02}-{d:02}")
}

struct Checker {
    codes: Codes,
    services: HashSet<String>,
}

impl Checker {
    fn new() -> Option<Self> {
        let codes = serde_json::from_value(read("../e2e/codes.json")?).unwrap();
        Some(Self { codes, services: HashSet::new() })
    }

    fn known(&self, list: &str, value: &str) -> bool {
        self.codes[list].iter().any(|code| code == value)
    }

    fn problems(&mut self, data: &Value, file: &str) -> Vec<String> {
        let mut problems = Vec::new();
        let country = data["country"].as_str().unwrap_or_default();
        if keys(data) != ["country", "services"] {
            problems.push(format!("keys {}, want country, services", keys(data).join(", ")));
        }
        if find(country).is_none_or(|found| found.iso2 != country) {
            problems.push(format!("unknown country {country}"));
        }
        if file != format!("{}.json", country.to_lowercase()) {
            problems.push(format!("the file for {country} is {file}"));
        }
        let prefix = format!("{}.", country.to_lowercase());
        for service in items(&data["services"]) {
            let name = text(&service["service"]);
            if keys(service) != SERVICE_KEYS {
                problems.push(format!("{name}: keys {}", keys(service).join(", ")));
            }
            let rest = name.strip_prefix(&prefix).unwrap_or_default();
            if rest.is_empty() || !rest.bytes().all(|b| b.is_ascii_lowercase() || b.is_ascii_digit() || b == b'_') {
                problems.push(format!("{name}: a service code is the country, a dot and a name"));
            }
            if !self.services.insert(name.clone()) {
                problems.push(format!("{name}: repeated"));
            }
            for key in ["name", "provider"] {
                if !non_empty(&service[key]) {
                    problems.push(format!("{name}: no {key}"));
                }
            }
            if items(&service["telcos"]).iter().any(|telco| !non_empty(telco)) {
                problems.push(format!("{name}: a telco isn't a name"));
            }
            if items(&service["currencies"]).is_empty() {
                problems.push(format!("{name}: no currency"));
            }
            for currency in items(&service["currencies"]) {
                let code = currency.as_str().unwrap_or_default();
                if currency.as_str().is_none() || decimals_of(code).is_none() || code != code.to_uppercase() {
                    problems.push(format!("{name}: unknown currency {}", text(currency)));
                }
            }
            let empty = Map::new();
            let journeys = service["journeys"].as_object().unwrap_or(&empty);
            if journeys.is_empty() {
                problems.push(format!("{name}: no journey"));
            }
            for (journey, value) in journeys {
                problems.extend(self.journey_problems(&format!("{name} {journey}"), journey, value));
            }
        }
        problems
    }

    fn journey_problems(&self, at: &str, name: &str, journey: &Value) -> Vec<String> {
        let mut problems = Vec::new();
        if !self.known("journeys", name) {
            problems.push(format!("{at}: unknown journey"));
        }
        if keys(journey) != JOURNEY_KEYS {
            problems.push(format!("{at}: keys {}", keys(journey).join(", ")));
        }
        if !non_empty(&journey["label"]) {
            problems.push(format!("{at}: no label"));
        }
        for lookup in items(&journey["lookups"]) {
            if !self.known("lookups", &text(lookup)) {
                problems.push(format!("{at}: unknown lookup {}", text(lookup)));
            }
        }
        let fields = items(&journey["fields"]);
        if fields.is_empty() {
            problems.push(format!("{at}: no field"));
        }
        if PHONE_ONLY.contains(&name) && (fields.len() != 1 || fields[0]["kind"] != "phone") {
            problems.push(format!("{at}: {name} has one phone field"));
        }
        if name == "buy_goods" && journey["label"] != "Buy Goods" {
            problems.push(format!("{at}: buy_goods is labelled Buy Goods"));
        }
        let mut seen = HashSet::new();
        for field in fields {
            let field_name = text(&field["name"]);
            if !seen.insert(field_name.clone()) {
                problems.push(format!("{at}: field {field_name} twice"));
            }
            problems.extend(self.field_problems(&format!("{at} {field_name}"), field));
        }
        let source = &journey["source"];
        if keys(source) != ["name", "url", "date"] {
            problems.push(format!("{at}: source keys {}, want name, url, date", keys(source).join(", ")));
        }
        if !non_empty(&source["name"]) {
            problems.push(format!("{at}: source has no name"));
        }
        if !source["url"].as_str().is_some_and(|url| url.starts_with("https://")) {
            problems.push(format!("{at}: source url must be https"));
        }
        let date = source["date"].as_str().unwrap_or_default();
        if !real_past_day(date) {
            problems.push(format!("{at}: source date \"{date}\" is not a real day in the past"));
        }
        problems
    }

    fn field_problems(&self, at: &str, field: &Value) -> Vec<String> {
        let mut problems = Vec::new();
        let field_keys = keys(field);
        if field_keys.len() < 4
            || field_keys[..4] != FIELD_KEYS[..4]
            || field_keys.iter().any(|k| !FIELD_KEYS.contains(k))
        {
            problems.push(format!("{at}: keys {}", field_keys.join(", ")));
        }
        let name_ok = field["name"].as_str().is_some_and(|name| {
            name.starts_with(|c: char| c.is_ascii_lowercase())
                && name.bytes().all(|b| b.is_ascii_lowercase() || b.is_ascii_digit() || b == b'_')
        });
        if !name_ok {
            problems.push(format!("{at}: a field name is small letters, digits and _"));
        }
        let kind = field["kind"].as_str().unwrap_or_default();
        if !self.known("kinds", kind) {
            problems.push(format!("{at}: unknown kind"));
        }
        if !field["required"].is_boolean() {
            problems.push(format!("{at}: required is true or false"));
        }
        if !non_empty(&field["label"]) {
            problems.push(format!("{at}: no label"));
        }
        if ["phone", "phone_check_digit", "phone_or_email"].contains(&kind)
            && ["min_length", "max_length", "characters"].iter().any(|key| has(field, key))
        {
            problems.push(format!("{at}: a phone field's rules are the country's"));
        }
        let mut lengths = HashMap::new();
        for key in ["min_length", "max_length"] {
            if !has(field, key) {
                continue;
            }
            match field[key].as_u64() {
                Some(n) if n >= 1 => {
                    lengths.insert(key, n);
                }
                _ => problems.push(format!("{at}: {key} is a whole number from 1")),
            }
        }
        if let (Some(min), Some(max)) = (lengths.get("min_length"), lengths.get("max_length"))
            && min > max
        {
            problems.push(format!("{at}: min_length is over max_length"));
        }
        if has(field, "characters") && !self.known("characters", &text(&field["characters"])) {
            problems.push(format!("{at}: unknown characters"));
        }
        problems
    }
}

#[test]
fn every_data_file_is_well_formed_and_sourced() {
    let Some(mut checker) = Checker::new() else { return };
    let dir = format!("{}/data", env!("CARGO_MANIFEST_DIR"));
    let mut files: Vec<_> = std::fs::read_dir(&dir).unwrap().map(|entry| entry.unwrap().path()).collect();
    files.retain(|path| path.extension().is_some_and(|ext| ext == "json"));
    files.sort();
    assert!(!files.is_empty(), "no data files");
    for path in files {
        let file = path.file_name().unwrap().to_str().unwrap().to_owned();
        let data = read(&format!("data/{file}")).unwrap();
        assert_eq!(checker.problems(&data, &file), Vec::<String>::new(), "{file}");
    }
}

#[test]
fn a_broken_file_gives_the_shared_problems() {
    let Some(mut checker) = Checker::new() else { return };
    let want: Vec<String> = serde_json::from_value(read("../e2e/bad-data/problems.json").unwrap()).unwrap();
    assert_eq!(checker.problems(&read("../e2e/bad-data/ke.json").unwrap(), "ke.json"), want);
}

#[test]
fn today_is_a_real_day() {
    assert!(real_past_day(&today()));
    assert!(!real_past_day("2026-02-29"));
    assert!(real_past_day("2024-02-29"));
}
