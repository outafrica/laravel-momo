//! Damages inputs at random: what users type, and the codes an app passes, as
//! tests/RandomInputTest.php does in PHP. Whatever comes in, nothing panics, answers keep the
//! promises of docs/answers.md, and a code is either answered or refused as a programming mistake.
//!
//! Set `FUZZ_SECONDS` to run for longer (each test runs that long), and `FUZZ_SEED` to repeat a run.

use laravel_momo::{Answer, Kind, Reason, check, countries, options, stale};
use serde_json::Value;
use std::panic::{AssertUnwindSafe, catch_unwind};
use std::time::{Duration, Instant, SystemTime, UNIX_EPOCH};

/// SplitMix64: enough to pick inputs, and the same seed always gives the same run.
struct Random {
    seed: u64,
    state: u64,
}

impl Random {
    /// Seeded from `FUZZ_SEED`, or else the clock.
    fn new() -> Random {
        let seed = std::env::var("FUZZ_SEED").ok().map(|s| s.parse::<u64>().expect("FUZZ_SEED is a whole number"));
        let clock = || u64::try_from(SystemTime::now().duration_since(UNIX_EPOCH).unwrap().as_micros()).unwrap();
        let seed = seed.unwrap_or_else(clock);
        Random { seed, state: seed }
    }

    fn next(&mut self) -> u64 {
        self.state = self.state.wrapping_add(0x9E37_79B9_7F4A_7C15);
        let mut mixed = self.state;
        mixed = (mixed ^ (mixed >> 30)).wrapping_mul(0xBF58_476D_1CE4_E5B9);
        mixed = (mixed ^ (mixed >> 27)).wrapping_mul(0x94D0_49BB_1331_11EB);
        mixed ^ (mixed >> 31)
    }

    /// A number from 0 to `end - 1`.
    fn below(&mut self, end: usize) -> usize {
        usize::try_from(self.next() % end as u64).unwrap()
    }

    fn pick<'a, T: ?Sized>(&mut self, choices: &[&'a T]) -> &'a T {
        choices[self.below(choices.len())]
    }

    /// Text a user might type: a few characters changed, added or taken out. Rust text is always
    /// UTF-8, so a random character stands in for PHP's and Go's random bytes.
    fn damage(&mut self, text: &str) -> String {
        const PIECES: &[&str] = &[
            " ",
            "-",
            "+",
            "(",
            ")",
            ".",
            "/",
            "\u{a0}",
            "\u{2028}",
            "\t",
            "\n",
            "\r\n",
            "0",
            "9",
            "254",
            "+254",
            "255",
            "+255",
            "256",
            "+256",
            "07",
            "A",
            "z",
            "é",
            "ß",
            "İ",
            "€",
            "\u{ff10}",
            "٣",
            "\0",
            "\u{7}",
            "\u{200b}",
            "\"",
            "'",
            "<",
            "%",
            "  ",
            "9999999999",
        ];
        let mut chars: Vec<char> = text.chars().collect();
        for _ in 0..self.below(5) {
            let at = self.below(chars.len() + 1);
            let piece: Vec<char> = self.pick(PIECES).chars().collect();
            match self.below(6) {
                0 => chars.truncate(at),
                1 => drop(chars.splice(at..at, piece)),
                2 => drop(chars.splice(at..(at + 1).min(chars.len()), piece)),
                3 => drop(chars.drain(at..(at + 1 + self.below(6)).min(chars.len()))),
                4 => {
                    let c = char::from_u32(u32::try_from(self.below(0x11_0000)).unwrap()).unwrap_or('\u{fffd}');
                    drop(chars.splice(at..(at + 1).min(chars.len()), [c]));
                }
                _ => {
                    drop(chars.splice(
                        at..(at + 1).min(chars.len()),
                        [char::from(b'0' + u8::try_from(self.below(10)).unwrap())],
                    ))
                }
            }
        }
        chars.into_iter().collect()
    }
}

/// Runs `test` on what `make` gives, for `FUZZ_SECONDS` (1 by default), and counts the true
/// answers. A failure prints the input and the seed that repeats the run.
fn repeat<T: std::fmt::Debug>(name: &str, mut make: impl FnMut(&mut Random) -> T, test: impl Fn(&T) -> bool) -> usize {
    let mut random = Random::new();
    let seconds = std::env::var("FUZZ_SECONDS").ok().and_then(|s| s.parse().ok()).unwrap_or(1.0);
    let end = Instant::now() + Duration::from_secs_f64(seconds);
    let (mut runs, mut good) = (0usize, 0usize);
    while Instant::now() < end {
        let input = make(&mut random);
        match catch_unwind(AssertUnwindSafe(|| test(&input))) {
            Ok(ok) => good += usize::from(ok),
            Err(_) => panic!("FUZZ_SEED={}, input {runs}: {input:?}", random.seed),
        }
        runs += 1;
    }
    if std::env::var("FUZZ_SECONDS").is_ok() {
        eprintln!("{name}: {runs} inputs, {good} good, FUZZ_SEED={}", random.seed);
    }
    good
}

/// The promises of docs/answers.md that every answer keeps.
fn assert_promises(kind: Kind, answer: &Answer) {
    let f = &answer.formatted;
    if matches!(kind, Kind::Name | Kind::Reason) {
        // Words keep single spaces between them, and none at either end.
        assert_eq!(*f, f.split_whitespace().collect::<Vec<_>>().join(" "), "words have single spaces: {answer:?}");
    } else {
        assert!(!f.chars().any(char::is_whitespace), "formatted has no spaces: {answer:?}");
    }
    if answer.valid {
        assert!(answer.complete && answer.can_complete && answer.reason.is_none(), "valid is complete: {answer:?}");
    } else if answer.reason.is_none() {
        assert!(answer.can_complete && !answer.complete, "no reason only while it can complete: {answer:?}");
    }
    if !answer.can_complete {
        assert!(answer.reason.is_some(), "what can't complete says why: {answer:?}");
    }
    if answer.reason == Some(Reason::Empty) {
        assert!(f.is_empty(), "empty formats as nothing: {answer:?}");
    }
    assert!(answer.warnings.len() <= 1, "one warning at most: {answer:?}");
    let is_phone =
        matches!(kind, Kind::Phone | Kind::PhoneCheckDigit) || (kind == Kind::PhoneOrEmail && !f.contains('@'));
    if !answer.warnings.is_empty() {
        assert!(answer.valid && is_phone, "warnings only on valid phone numbers: {answer:?}");
    }
    if answer.valid && is_phone {
        let digits = f.strip_prefix('+').unwrap_or_default();
        assert!(
            (7..=20).contains(&digits.len()) && !digits.starts_with('0') && digits.bytes().all(|b| b.is_ascii_digit()),
            "E.164: {answer:?}"
        );
    }
}

/// Every non-error case of e2e/checks.json: its service, journey, field, the field's kind and value.
fn samples() -> Vec<(String, String, String, Kind, String)> {
    let path = format!("{}/../e2e/checks.json", env!("CARGO_MANIFEST_DIR"));
    let Ok(text) = std::fs::read_to_string(path) else { return Vec::new() };
    let cases: Vec<Value> = serde_json::from_str(&text).unwrap();
    cases
        .iter()
        .filter(|case| case["error"] != Value::Bool(true))
        .map(|case| {
            let text = |key: &str| case[key].as_str().unwrap().to_owned();
            // The service's code starts with its country; its data file names the currency.
            let country = text("service").split('.').next().unwrap().to_owned();
            let file = format!("{}/data/{country}.json", env!("CARGO_MANIFEST_DIR"));
            let data: Value = serde_json::from_str(&std::fs::read_to_string(file).unwrap()).unwrap();
            let currency = data["services"][0]["currencies"][0].as_str().unwrap().to_owned();
            let kind = options(&country.to_uppercase(), &currency, &text("journey"))
                .unwrap()
                .into_iter()
                .filter(|option| option.service == text("service"))
                .flat_map(|option| option.fields)
                .find(|field| field.name == text("field"))
                .unwrap()
                .kind;
            (text("service"), text("journey"), text("field"), kind, text("value"))
        })
        .collect()
}

#[test]
fn random_typed_input() {
    let samples = samples();
    if samples.is_empty() {
        return;
    }
    let valid = repeat(
        "random_typed_input",
        |random| {
            let (service, journey, field, kind, value) = &samples[random.below(samples.len())];
            (service.clone(), journey.clone(), field.clone(), *kind, random.damage(value))
        },
        |(service, journey, field, kind, value)| {
            let answer = check(service, journey, field, value).unwrap();
            assert_promises(*kind, &answer);
            answer.valid
        },
    );
    assert!(valid > 0, "some damaged input is still valid");
}

#[test]
fn random_codes() {
    const CODES: &[&str] = &[
        "KE",
        "KEN",
        "ke",
        " KE ",
        "TZ",
        "XX",
        "KES",
        "USD",
        "kes",
        "send_money",
        "pay_bill",
        "top_up",
        "ke.mpesa",
        "ke.tkash",
        "phone",
        "business",
        "account",
        "till",
        "2027-12-19",
        "2028-02-29",
        "",
    ];
    let runs = repeat(
        "random_codes",
        |random| {
            [(); 4].map(|()| {
                let code = random.pick(CODES);
                random.damage(code)
            })
        },
        |[a, b, c, d]| {
            // Each either answers or returns an error; none may panic.
            let _ = options(a, b, c);
            let _ = countries(a);
            let _ = check(a, b, c, d);
            let _ = stale(a);
            true
        },
    );
    assert!(runs > 0);
}
