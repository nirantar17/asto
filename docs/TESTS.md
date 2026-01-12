# Running tests

Prerequisites: `php` and `composer` installed locally.

Run tests locally:

```bash
composer install --no-interaction --prefer-dist
composer test
```

CI: GitHub Actions runs the same steps on PRs.
