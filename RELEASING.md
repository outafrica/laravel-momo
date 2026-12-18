# Releasing

PHP, Rust and Go always get the same version number. The data ships inside each release: updating it means a new version.

## Set up once

1. **GitHub:** the environment `release` exists in Settings → Environments, with a required reviewer and only the `main` branch allowed.
2. **Packagist:** submit the repository's address at [packagist.org/packages/submit](https://packagist.org/packages/submit). Let Packagist's GitHub app update it.
3. **crates.io:** the first version must be published by hand (see below). Sign in with `cargo login` first.
4. **crates.io again:** in the crate's Settings → Trusted Publishing, add this repository, the workflow `release.yml` and the environment `release`. You can then delete the token from step 3.

Go needs no account.

## Each release

1. Check the data: `php artisan momo:report` (or `vendor/bin/testbench momo:report` here) lists every entry not checked against its source for over a year. Check those against [docs/data-sources.md](docs/data-sources.md) first.
2. Set the version in `rust/Cargo.toml`, and run `cargo check` there to update `Cargo.lock`.
3. Rename "Unreleased" in `CHANGELOG.md` to the version, such as `## 0.1.0`.
4. Merge to `main`.
5. In the Actions tab, run **Release** with that version. Approve it twice when asked: once for crates.io, then once for the tags.
6. Merge nothing into `main` until the release has finished. If `main` changes a workflow file meanwhile, GitHub refuses the tags. Then push `v<version>` and `go/v<version>` to the released commit yourself, and re-run the failed job.

The workflow first runs every test, with each fuzz target for an hour. It then publishes to crates.io, creates the tags that Packagist and Go read and signs them with gitsign, signs the crate and a source archive with Sigstore, and waits until Packagist lists the version.

### The first release

crates.io must have the crate before the workflow may publish it, so the first run stops at **Publish to crates.io**. Publish it by hand from the commit the run released from, then re-run the failed jobs. The workflow sees the version on crates.io and goes on:

```bash
git checkout --detach <the commit the run released from>
cd rust && cargo publish
```

A published version can't be changed or reused. If something is wrong, release a new one.
