# Assurance case

This page argues why Laravel Momo meets its security requirements. It covers what the package must guarantee, what it trusts, how the design meets each requirement, and which common weaknesses it counters, with the evidence for each claim.

## Claim

Whatever an app passes in, the package answers as [docs/answers.md](answers.md) says, or refuses a programming mistake, in each of the three languages alike. It never runs code, reads or writes a file named by its input, uses unbounded time or memory, sends anything over the network, or crashes the app because of that input, and it never blocks a payment because its own data is behind.

## Security requirements

1. **Untrusted input can't harm the app.** What visitors type never runs code, reads files, uses unbounded time or memory, or crashes the app with an unexpected error.
2. **Nothing leaves the app.** The package makes no network call, so what users type stays where the app keeps it.
3. **Answers never claim more than was checked.** `valid` means well formed for the option, never that the wallet, paybill or till exists or belongs to anyone.
4. **Our data never blocks a real payment.** A number from another telco, or from a range the phone data doesn't know yet, is valid with a warning. A field whose provider publishes no rule has none.
5. **The same answer everywhere.** PHP, Rust and Go agree, so a value one app accepts isn't refused by another.
6. **The package can be trusted as shipped.** Every entry of the data has an approved source, releases are signed, and the dependencies are checked.

## Trust boundaries

| Trusted | Not trusted |
| --- | --- |
| The app's code and its config | Everything a visitor types into a field |
| The package's code and its shipped files (`data/`) | Codes an app passes on from a request: countries, currencies, journeys, services, fields |
| laravel-country-utils and Google's phone data it ships | |

## How the design meets each requirement

**1. Untrusted input can't harm the app**

- The package never runs, includes or opens anything named by its input. Its data files are read from a fixed folder (PHP) or built into the library (Go's `embed`, Rust's `include_str!`), and a service, journey or field is looked up in that data in memory.
- An unknown code is refused as a programming mistake: `InvalidArgumentException` in PHP, an error in Go and Rust. A date with a null byte or any other shape than `YYYY-MM-DD` is refused before it reaches a date parser.
- Input that isn't UTF-8 is refused with `bad_characters` (Rust's text is always UTF-8). Spaces are removed once; every check then works on that text with anchored patterns that end at `\z`, or with plain character checks. No pattern has nested repetition, and Go and Rust use no regular expressions.
- A phone number is read only by Google's libphonenumber, through laravel-country-utils, which refuses text over 250 characters. Working out whether a half-typed number can still complete tries at most 21 lengths.
- Fuzz tests in all three languages feed `check` damaged versions of every shared case, and every function damaged codes. Each answer must keep the contract's promises: a valid answer is complete with no reason, an answer that can't complete gives a reason, warnings come only on valid phone numbers, and a valid phone number is in E.164. They run for a minute on each change and an hour before each release.

**2. Nothing leaves the app**

- No language's library makes a network call. Lookups such as a name check are listed for information only; the app does them through its own gateway.

**3. Answers never claim more than was checked**

- `valid` is only about format, as [docs/answers.md](answers.md) and [SECURITY.md](../SECURITY.md) say. The carrier behind `other_telco` is called a hint, since people keep their number when they change network.

**4. Our data never blocks a real payment**

- Phone numbers are invalid only when they can't be a mobile number of the country. Shared cases hold every row of the design's table, including Safaricom's 0180 to 0184 and numbers in ranges Google's data doesn't have.
- Where a provider documents no rule, a field gets none, and the data says so in its source.
- The Laravel rule fails only when `valid` is false.

**5. The same answer everywhere**

- The three libraries share one set of data files, and CI fails if the copies drift.
- Every language passes the same shared cases in [`e2e/`](../e2e/README.md), written by hand from the design before the code, and the same checks on every data file.

**6. The package can be trusted as shipped**

- Every journey in the data names its source and the day it was checked, and the maintainer approved each country's sources in [docs/data-sources.md](data-sources.md). Tests in all three languages fail on an entry without them, and `momo:report` lists entries not checked for a year.
- Releases come only from the release workflow, after every test has passed and each fuzz target has run for an hour, through the `release` environment that needs the maintainer's approval.
- Each release is signed with Sigstore, and its tags with gitsign, as [SECURITY.md](../SECURITY.md) says how to check. crates.io publishing uses trusted publishing, with no stored token.
- Dependencies are few: Laravel's own packages and laravel-country-utils in PHP; laravel-country-utils in Go; laravel-country-utils, `serde` and `serde_json` in Rust. CI checks them with `composer audit`, `govulncheck` and `cargo audit` on every change and every week.
- CI scans the code with CodeQL for Go, Rust and the workflows, and Semgrep for PHP, on every change and every week. OpenSSF Scorecard checks how the repository is kept.
- Every workflow action is pinned to a commit, and workflows get read-only permissions unless a job needs more.

## Common weaknesses countered

| Weakness | How it is countered |
| --- | --- |
| [CWE-20](https://cwe.mitre.org/data/definitions/20.html) Improper input validation | Every field refuses what its rules don't allow; every code is checked against the data |
| [CWE-22](https://cwe.mitre.org/data/definitions/22.html) Path traversal | Input never names a file |
| [CWE-400](https://cwe.mitre.org/data/definitions/400.html) Uncontrolled resource consumption | Bounded phone parsing and completion; linear-time checks |
| [CWE-1333](https://cwe.mitre.org/data/definitions/1333.html) Inefficient regular expressions | No nested repetition; Go and Rust use none |
| [CWE-1357](https://cwe.mitre.org/data/definitions/1357.html) Reliance on insufficiently trustworthy component | Few dependencies, audited on every change and every week |

## Evidence

- The tests in [`tests/`](../tests), [`go/`](../go) and [`rust/`](../rust), including the fuzz tests, and the shared cases in [`e2e/`](../e2e/README.md)
- The CI workflows in [`.github/workflows`](../.github/workflows), and their results on each commit
- PHPStan at level 8, `go vet` and Clippy with warnings as errors
