//! The cases in e2e/ that PHP and Go must pass too.

use laravel_momo::{Answer, Characters, Field, Journey, Kind, Lookup, PaymentOption, Reason, Scope, Source, Warning};
use serde::Deserialize;
use serde_json::{Value, json};
use std::collections::HashMap;

fn read<T: for<'de> Deserialize<'de>>(name: &str) -> Option<T> {
    let path = format!("{}/../e2e/{name}", env!("CARGO_MANIFEST_DIR"));
    // Only the repository has e2e/; a published crate doesn't.
    let text = std::fs::read_to_string(path).ok()?;
    Some(serde_json::from_str(&text).unwrap())
}

type Codes = HashMap<String, Vec<String>>;

fn codes<T: serde::Serialize>(values: &[T]) -> Vec<String> {
    values.iter().map(|value| serde_json::to_value(value).unwrap().as_str().unwrap().to_owned()).collect()
}

fn keys(value: &Value) -> Vec<String> {
    value.as_object().unwrap().keys().cloned().collect()
}

fn source() -> Source {
    Source { name: "A page".into(), url: "https://example.com".into(), date: "2026-12-18".into() }
}

#[test]
fn it_knows_exactly_the_shared_codes() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    assert_eq!(codes(Journey::ALL), want["journeys"]);
    assert_eq!(codes(Scope::ALL), want["scopes"]);
    assert_eq!(codes(Kind::ALL), want["kinds"]);
    assert_eq!(codes(Characters::ALL), want["characters"]);
    assert_eq!(codes(Lookup::ALL), want["lookups"]);
    assert_eq!(codes(Reason::ALL), want["reasons"]);
    assert_eq!(codes(Warning::ALL), want["warnings"]);
}

#[test]
fn an_option_has_exactly_the_shared_fields() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    let option = PaymentOption {
        service: "ke.mpesa".into(),
        service_name: "M-PESA".into(),
        provider: "Safaricom".into(),
        country: "KE".into(),
        currency: "KES".into(),
        scope: Scope::Domestic,
        journey: Journey::PayBill,
        label: "Lipa na M-PESA Pay Bill".into(),
        fields: vec![Field {
            name: "business".into(),
            kind: Kind::BusinessNumber,
            required: true,
            label: "Business number".into(),
            min_length: Some(5),
            max_length: Some(7),
            characters: Characters::Digits,
        }],
        lookups: vec![Lookup::NameCheck],
        source: source(),
    };
    let value = serde_json::to_value(&option).unwrap();
    assert_eq!(keys(&value), want["option"]);
    assert_eq!(keys(&value["fields"][0]), want["field"]);
    assert_eq!(keys(&value["source"]), want["source"]);
    assert_eq!(value["scope"], "domestic");
    assert_eq!(value["journey"], "pay_bill");
    assert_eq!(value["fields"][0]["kind"], "business_number");
    assert_eq!(value["fields"][0]["characters"], "digits");
    assert_eq!(value["lookups"], json!(["name_check"]));
}

#[test]
fn an_answer_has_exactly_the_shared_fields() {
    let Some(want) = read::<Codes>("codes.json") else { return };
    let answer = Answer {
        service: "ke.mpesa".into(),
        journey: Journey::SendMoney,
        field: "phone".into(),
        valid: true,
        complete: true,
        can_complete: true,
        formatted: "+254712345678".into(),
        source: source(),
        reason: None,
        warnings: vec![Warning::OtherTelco],
    };
    let value = serde_json::to_value(&answer).unwrap();
    assert_eq!(keys(&value), want["answer"]);
    assert_eq!(keys(&value["source"]), want["source"]);
    assert_eq!(value["journey"], "send_money");
    assert_eq!(value["reason"], Value::Null);
    assert_eq!(value["warnings"], json!(["other_telco"]));
}
