# Stage 2 test evidence

Verified Dec. 9, 2026. This working copy is based on GitHub branch `hw4-part2` at [d326c875b0530380cb846bce2a5db1ff363a4185](https://github.com/8surfer-stack/payday-preferred/commit/d326c875b0530380cb846bce2a5db1ff363a4185). That is the **starting Stage 1 revision**, not a published Stage 2 commit. Stage 2 is tested as the supplied working ZIP. Record its Git commit once it is published.

| Check | Stage 1 PHP/MySQL (historical) | Stage 2 Laravel 12.76.0 / PHP 8.4.28 / SQLite |
|---|---|---|
| Empty history and missing records | Pass | Pass twice |
| Missing rules | Pass | Pass twice |
| Income validation | Pass | Pass twice |
| Rule validation and preview | Pass | Pass twice |
| Rounded split and tie | Pass | Pass twice |
| Token checks, simulated transfer, duplicates, and history | Pass | Pass twice |

Stage 1 column: [the saved Stage 1 record](stage1.md), not a new run or proof that every historical run used the current branch tip. For Stage 2, the unchanged `tests/acceptance.py` ran over HTTP after `run.sh` started the app with a new SQLite file each time.

- [Run 1 actual output](stage2/native-run-1.txt)
- [Run 2 actual output](stage2/native-run-2.txt)
- [Actual HTTP requests and responses](stage2/api-example.txt)
- [Restart and saved history](stage2/restart.txt)

This does not verify the MySQL/Docker/Nginx path, the live GitHub Pages site, or all browser clicks. Do not mark those as passed. For the intended MySQL path, run `./tests/test-stage2-fresh.sh` twice and save both outputs. It creates a separate Compose project for each run and removes only its own volume.
