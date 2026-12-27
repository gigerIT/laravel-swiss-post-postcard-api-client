# Laravel Swiss Post Postcard API Client

Public Composer package: write code, commits and PRs for outside readers.

## Commands

No lock file is committed, so install with `composer update`.

| Task | Command |
|---|---|
| One test file | `vendor/bin/pest tests/Unit/PostcardMessageTest.php` |
| All tests | `composer test` |
| Check code style | `vendor/bin/pint --test` |
| Fix code style | `composer format` |
| Static analysis | `composer analyse` |

- `composer analyse` already fails on `main` and CI does not run it. Compare its errors with those on `main` and add none.
- CI commits Pint fixes to the PR branch. Pull before you push again.

## Tests

The suite runs offline with placeholder credentials. Requests leave through two clients, so fake both: Saloon's `MockClient` covers the API calls, `Http::fake()` covers the OAuth token request in `OAuth2Service`.

CI also runs Laravel 10 with Pest 2, which skips the hooks of an outer `describe` block for nested ones. Register shared hooks at file level.

## Live API

The default URLs in `config/` are production, where an approved postcard gets printed and mailed. `demo-app/` sends real requests to whatever its `.env` configures. For manual checks use the integration URLs (`apiint.post.ch`) from `USAGE_EXAMPLES.md`.

`api-docs.json` is the OpenAPI document published by Swiss Post, on a single line: query it with `jq`, and replace it only with a newer published version.

## Releases

Release Please opens the release PR from the commits on `main` and writes `CHANGELOG.md` and the version in `composer.json`. `chore:` triggers a release here, just like `fix:` and `feat:`. Use `docs:`, `ci:`, `test:` or `build:` for work that should not release, in the PR title too, because it ends up in the merge commit.
