# <Your app name>

![CI](https://github.com/farisomanovicburch/web-lab13-currency/actions/workflows/ci.yml/badge.svg)

**Live:** https://web-lab13-currency-production.up.railway.app/   <!-- or https://<your-app>.onrender.com -->

One or two sentences: what the app shows and which public API it uses.

## Run it locally

```bash
composer install
php -S localhost:8000 -t public      # open http://localhost:8000
vendor/bin/phpunit                   # the unit tests
```

## How it is deployed

- GitHub Actions (`.github/workflows/ci.yml`) runs the tests on every push to `main` and on every pull request.
- <Railway | Render> builds the `Dockerfile` and deploys `main` only after the CI checks are green
  (Railway: *Wait for CI* · Render: *Auto-Deploy: After CI Checks Pass*).
- `/api/health.php` shows which commit is live.


## Red run (not deployed).

- https://github.com/farisomanovicburch/web-lab13-currency/actions/runs/52772538661