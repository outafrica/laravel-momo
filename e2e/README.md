# Cases all three languages share

The PHP, Go and Rust tests each read these files, so the three give the same answers.

- `codes.json`: the fields of options and answers, in order, and every code, from [docs/answers.md](../docs/answers.md). Each language must know exactly these.
- `options.json`: what `options` lists. Each case gives `country`, `currency` and `journey`, and either `services`, the codes of the options in order, or `error: true` for input that is a programming mistake:

  ```json
  {"country": "KE", "currency": "KES", "journey": "pay_bill", "services": ["ke.mpesa"]}
  ```

  Instead of `services`, a case may give `options`, the whole list as JSON.
- `countries.json`: what `countries` gives for a `journey`: `countries`, or `error: true`.
- `stale.json`: what `stale` gives on a day, `today`: `stale`, or `error: true` for a date that isn't one.

- `checks.json`: what `check` answers. Each case gives `service`, `journey`, `field` and `value`, then the answer's fields that matter for it, or `error: true` for a programming mistake. A field left out isn't compared, except that `reason` and `warnings` are always compared, as `null` and `[]` when left out:

  ```json
  {"service": "ke.mpesa", "journey": "send_money", "field": "phone", "value": "0712 345678",
   "valid": true, "complete": true, "formatted": "+254712345678"}
  ```

- `bad-data/ke.json` and `bad-data/problems.json`: a copy of Kenya's data with mistakes put in, and the problems each language's data check must find in it, in order, word for word.

A case may have a `why`, which no test reads, saying what it shows.

The cases come with the data that makes them true: a change to a data file changes its cases in the same pull request.
