# Security

Please report security problems privately. Do not open a public issue.

On GitHub, open this repository's **Security** tab and choose **Report a vulnerability**. Include the versions you use and the steps to reproduce the problem.

## What happens next

1. **Within 7 days:** the maintainer confirms the report, and says whether it is a vulnerability.
2. **Within 30 days:** a fix is ready, or the maintainer explains why it takes longer and what to do meanwhile. The fix is prepared in a private GitHub security advisory, with you invited to check it.
3. **On release:** the fix ships in a new patch version for PHP, Rust and Go together. The advisory is published, with a CVE when the problem is serious, and the release notes name it.

You are credited by name in the advisory and the release notes, unless you ask not to be. Please keep the problem private until the fix is released.

## Supported versions

Nothing is released yet. Before 1.0, only the latest release will get fixes.

## What to be careful of

- **Valid is not verified.** `valid` means a value is well formed for the option. It never means the wallet, paybill or till exists, or belongs to the person the user means to pay.
- **Nothing you check leaves the app.** The package works offline and never sends what users type anywhere. It offers no lookups: a provider's name check is listed for information only.
- **Warnings never block.** A number from another telco, or from a range Google's data doesn't know yet, is valid with a warning, so a real payment is never refused because the data is behind.
