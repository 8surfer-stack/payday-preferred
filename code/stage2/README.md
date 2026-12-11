# Stage 2: Laravel

Start at the [project README](../../README.md). Use `./run.sh` for a local PHP and MySQL install and `./setup.sh` for the Nginx, PHP-FPM, and MySQL Docker setup. For two clean runs, use `../../tests/test-stage2-fresh.sh` twice from this folder. See the [tutorial](../../presentation/stage2-docs/content/_index.md) and [actual results](../../tests/results/stage2.md).

The local run script borrows Laravel's standard Composer, key generation, migration, and development-server steps. It copies the example configuration only if needed and never resets a database. The Docker script waits for the container health check. The separate test script makes a new disposable Compose project instead of clearing regular data.

Sources: [Laravel 12 starter](https://github.com/laravel/laravel/tree/12.x), [Laravel deployment](https://laravel.com/docs/12.x/deployment), [Compose startup order](https://docs.docker.com/compose/how-tos/startup-order/), and the Stage 1 browser page and Python tests. ChatGPT assisted with porting, tests, and arranging documentation.
