---
title: "Payday Preferred: Stage 2 Tutorial"
---

Payday Preferred splits a paycheck using percentages you set. It only **simulates** transfers. It does not move money.

## Start Stage 2

From the project folder, with Docker Desktop open:

```sh
./code/stage2/setup.sh
curl -i http://127.0.0.1:8081/health
```

Look for HTTP 200 and `database_connected: true`. Stage 2 uses port 8081; Stage 1 uses 8080. If startup fails, run `docker compose -f code/stage2/compose.yaml logs db app nginx`. Stop with `./code/stage2/setup.sh down` to keep your data.

To run without Docker, install PHP 8.3 or newer with the Laravel extensions and PDO MySQL, Composer 2, and MySQL. Make an empty database and give your local app user permissions on it. Copy `code/stage2/.env.example` to `code/stage2/.env`, fill in the local database settings, then run `./code/stage2/run.sh`. Do not commit that private file.

## Try the API in your browser

Open `http://127.0.0.1:8081/test.html`. Start with fake data. Follow the buttons in order: record income, save rules, preview the split, simulate the transfer, list history, and open the batch. Before you simulate, list history to see that a preview does not save any transfers. The token on the local test page is for the course demo only.

## Try the same checks from a clean copy

```sh
./tests/test-stage2-fresh.sh
./tests/test-stage2-fresh.sh
```

Each run starts with an empty test database and cleans up after itself. Do not run the suite on your usual data.

## Example: keep every cent

Save a 50/30/20 split and enter 10,001 cents. Preview returns 5,001 cents to checking, 3,000 to savings, and 2,000 to investments. The total is still 10,001 cents. List history before and after preview to see that it has not changed.

| Request | Expected status |
|---|---|
| POST /api/incomes | 201 |
| PUT /api/allocation-rules | 200 |
| POST /api/distributions/preview | 200 |
| POST /api/transfers/simulate with the local test token | 201 |
| GET /api/transactions | 200 |
| GET /api/transactions/{id} | 200 |

Simulation rejects a missing or wrong token (401). Simulating the same income twice returns 409. Rule sets that do not add up to 100 return 422 and leave the old rules in place.

## What has actually been tested

The Laravel app passed the shared suite twice with separate SQLite files. The MySQL/Nginx Docker results and the published site are not verified yet. The [prior PHP/MySQL results](https://github.com/8surfer-stack/payday-preferred/blob/hw4-part2/tests/results/stage1.md) are a separate historical record. In the working project, see `tests/results/stage2.md` for the new logs and raw JSON.

I reused the Stage 1 browser test page and shared API tests from Payday Preferred. The Laravel files follow the [Laravel 12 routing guide](https://laravel.com/docs/12.x/routing), [Eloquent guide](https://laravel.com/docs/12.x/eloquent), and [migration guide](https://laravel.com/docs/12.x/migrations). I used ChatGPT to help adapt the app, scripts, documentation, and tests.
