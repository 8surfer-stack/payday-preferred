# Payday Preferred

Payday Preferred splits a paycheck using percentages I set. It records simulated transfers. No money moves.

| Version | Run guide | Evidence |
|---|---|---|
| Stage 1: PHP/MySQL | [Stage 1 tutorial](presentation/stage1-tutorial.md) ([PDF](presentation/stage1-tutorial.pdf)) | [Stage 1 results](tests/results/stage1.md) |
| Stage 2: Laravel | [Stage 2 tutorial](https://8surfer-stack.github.io/payday-preferred/) ([source](presentation/stage2-docs/content/_index.md)) | [Stage 2 results](tests/results/stage2.md) |

**HW4 Part 3 reviewers:** Start with Stage 2 below. Stage 1 is kept for comparison.

## Run Stage 1

Open Docker Desktop. From this folder:

```sh
docker compose up --build -d
curl -f http://localhost:8080/health
```

Open `http://localhost:8080/test.html` to try the API. Run `docker compose down` to stop it and keep the data. Use the Stage 1 tutorial for the full API steps.

## Run Stage 2

With Docker Desktop open, run:

```sh
./code/stage2/setup.sh
curl -f http://localhost:8081/health
```

Open `http://localhost:8081/test.html`. To run without Docker, follow the [local setup steps](code/stage2/README.md). Docker/MySQL is not verified yet.

## Repeat the tests

Run `./tests/test-stage2-fresh.sh` twice. Each run starts with a new test database and leaves normal data alone. Save the output and the exact revision from `git rev-parse HEAD`. I ran the same six checks twice locally with SQLite, and all passed.

[Shared rules](acceptance.md) · [Stage 2 plan](plan/HW4_plan_stage2.md) · [Comparison](presentation/comparison.md)

I used the CSC 640 instructions and Stage 1 project as references. ChatGPT helped with the port, tests, and arranging documentation.
