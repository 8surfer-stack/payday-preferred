# Stage 1 and Stage 2

I kept the same rules in both versions. The app uses whole cents, percentages must add up to 100, and a preview cannot save a transfer. A 50/30/20 split of 10,001 cents gives 5,001, 3,000, and 2,000 cents. I used the same tests to check that the switch to Laravel did not change the result.

Stage 1 uses PHP and SQL through PDO. In Stage 2, Laravel routes show where each request goes, Eloquent models handle the database work, and migrations create the tables. That makes the code easier to follow, but Composer adds a setup step and the framework needs updates.

The test script starts with a fresh database each time. A teammate still has to check the browser flow, review the output, and link the exact version. The Laravel checks passed twice with SQLite. Docker/MySQL and GitHub Pages still need to be verified.

[Stage 1 results](../tests/results/stage1.md) · [Stage 2 results](../tests/results/stage2.md) · [Shared tests](../tests/acceptance.py)
