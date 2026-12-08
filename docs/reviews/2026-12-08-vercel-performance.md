# Vercel performance optimization

The optimized application retains PHP/PDO, Bootstrap and vanilla JavaScript, the existing Vercel Hobby project in iad1, and the existing Enzonic Free MySQL database. Actual hosted improvements and remaining delays are recorded in [measurement results](../testing/vercel-performance-results.json). The previous production release `046d045c6d72fe15fda1552c30fd20456a45a964` / `dpl_8pzLB8C127YytYqfRN1ocRTSWH9c` remains the rollback point. Optimized runtime source: `0044101421f94dac48e949f739b2617ab98cd54a`.

## Measured causes and changes

Remote database protocol operations dominate execution. The unchanged Preview measured about 90–100 ms for each native prepare and execute, with two connections per authenticated read. Bootstrap usually took 1–3 ms; bcrypt verification took 229 ms in the baseline sample. Representative Chrome JavaScript took 1–5 ms and layout 4–42 ms, so reducing password strength or redesigning rendering would not address the measured cause. MySQL `EXPLAIN ANALYZE` used the existing active-product and primary-key indexes: the representative inventory lookup took about 1.04 ms and the grouped count about 0.05 ms on this demonstration dataset. This is not a large-dataset scaling result.

An isolated optimized `/auth/me` sample spent 1833 ms inside PHP: about 832 ms constructing/configuring PDO, 798 ms in uncontended session lock/read/write/release protocol calls, and 192 ms in the authoritative user lookup. SQL client timings include network time, and do not identify pure server execution or lock-wait time. Login statistics below measure the login POST after CSRF acquisition; complete interactive sign-in also includes token acquisition and destination-page loading. Token prefetch overlaps acquisition with typing while retaining normal verification.

Authenticated GET/HEAD requests now share one request-local session/business PDO. The locked session validation read supplies the initial payload without querying it again. Authentication updates last-seen and persists/releases the session before business reads and read-only snapshots. Writes retain separate PDOs, so a business rollback cannot discard session persistence. Account HTML consumes its one-time notice before releasing the session. No cross-request authentication cache, persistent PDO, pool, expiry throttling or security-check bypass was introduced.

Connector checks still verify encrypted TLS, supported MySQL/MariaDB target, InnoDB, UTC, strict mode, foreign keys and all UTF-8 settings. Constant parameterless metadata uses direct queries only inside a try/finally block; application statements always regain native prepares. Consolidated checks reduce remote operations without omitting their validations. Dashboard unit/daily totals use portable ROLLUP and retain exact decimal arithmetic. Allowed rate-limit consumption avoids an extra SELECT while preserving row locks, peer/account ordering, expiry and fail-closed behavior.

Independent lookup and list requests run concurrently on products, history and reports; dashboard analytics starts alongside dashboard data. Filtered URLs retain their selections. Existing search debounce/cancellation, duplicate-submit guards, loading states, lazy private images and pagination remain. Full-page HTML and subsequent authenticated API requests remain part of the architecture. Only successful, hash-versioned static assets receive immutable public caching. Authenticated HTML/API and private images remain no-store; an asset-shaped missing path stays no-store.

## Request counts

Counts below are isolated protected-Preview profiles before and after the performance implementation. Statements include SQL execution and transaction commands, with native prepares listed separately. They are not exact physical wire-packet counts: native `PDO::query` can itself prepare and execute, and connection handshakes also cost round trips.

| Request | Connections before → after | Statements before → after | Explicit prepares before → after |
| --- | ---: | ---: | ---: |
| Login POST | 2 → 2 | 34 → 28 | 20 → 16 |
| Current account GET | 2 → 1 | 16 → 9 | 6 → 5 |
| Dashboard API | 2 → 1 | 29 → 19 | 12 → 10 |
| Products API | 2 → 1 | 18 → 11 | 8 → 7 |
| Categories API | 2 → 1 | 18 → 11 | 8 → 7 |
| Inventory report API | 2 → 1 | 22 → 15 | 8 → 7 |

The successful-login limiter component decreased from six to four prepared executions. Private duration-only configured-connection samples decreased from the earlier 1224–1371 ms range to 764–921 ms (111 distinct new samples; median 811 ms). The sample sets differ, so this connection-range comparison is diagnostic rather than a controlled latency percentile claim. The constructor portion itself still takes roughly 400–480 ms.

## Validation and boundaries

- Composer strict validation and checks passed: 167 PHP files, 139 foundation assertions, 14 policy assertions and 64 API assertions. JavaScript benchmark syntax checked.
- Real local MariaDB 10.4.32: 19 new session/connection/limiter safety checks; 28 database-persistence checks; dashboard 13 database/16 Chrome checks; authentication 336 assertions/32 Chrome checks/seven axe scans; products 43 database/21 Chrome checks. Existing MySQL 8.4 cloud behavior was checked separately; MariaDB is not its substitute.
- Old/new dashboard aggregates matched exactly inside snapshots on both real engines. Cloud native bound parameters, restoration of native prepares and absence of a private canary in profiles passed.
- Optimized Preview: 83 Chrome assertions, 31 extended inventory/API assertions and 19 final session/security assertions. Included role denials, CSRF, cookie protections, private paths/images, stock corrections, physical counts, stable replay, oversell rollback and concurrent withdrawals with one winner; forced password change, one-time notice consumption, expiry, deactivation revocation and a sixth failed login returning 429/Retry-After.
- Complete 16 MiB CSV: HTTP 200, 16,777,216 bytes, matching SHA-256 `2c965538acb7bfbafcecf9de88def1449e386b9afaf17c11cf024cbbae49fe12`; detailed JSON also passed. This was measured on the performance Preview before the subsequent account-notice-only fix. Existing 2100 zero-stock boundary fixtures were rearchived with history retained.
- Three 45-second idle intervals produced authenticated requests of 2901/2854/3015 ms and following warm requests of 2163/2085/2151 ms. Median first/warm: 2901/2151 ms; maxima: 3015/2163 ms. Apache startup logs confirm three corresponding container restarts. No p95 is claimed for three samples; database sleep remains unconfirmed. No keep-alive requests were generated.
- Original local application: HTTP health 200; all 12 table checksums and the saved administrator hash match the earlier preservation snapshot. Original repair changes remain on dev. Remote main/dev retain `491783fdf4692504e7fabb2d2660cf9c34d4dd74`.

No schema migration, reseed, data reset, public sensitive-data caching, dependency, paid feature, trial, region move, new database, Docker/WSL installation, restart or tunnel was introduced. Vercel team billing was checked as active Hobby with no trial; basic remote Container builds remain configured. Enzonic Free/3 GB remains owner-confirmed; storage quota enforcement was not tested by filling it. The temporary isolated school-demonstration schema-writer exception remains documented. Exact database physical location is unavailable beyond the provider's United States label; moving or provisioning another resource was outside scope.

`APP_PERF_TRACE` and `APP_DB_TIMING` remain Preview-only and default off in production. Profiles contain operation groups, counts and durations, with no SQL text, bound values, credentials, identities or session contents. Container stdout can be broadcast to concurrent requests; route-count comparisons use isolated sequential probes, not concurrent log attribution.

## Measurement method and reproducibility

[The benchmark](../../tests/browser/performance.cjs) requires explicit target/auth/write confirmation and privately supplied environment credentials. It performs three API logins, three Chrome visits to each of thirteen pages, twenty searches and three create/edit/archive cycles using its own zero-opening-stock metadata fixtures. It retains history. Page readiness includes the complete resource waterfall and a 500 ms network-idle observation; HTML-only timing is not presented as full-page readiness. Baseline public production and optimized Preview used the same harness. Final public production is measured separately with diagnostics off and no Vercel bypass header. p95 is reported only for the twenty-search sample; other statistics are median/min/max with n=3.

Actual local checks used `C:/Users/reina/Bizstock/.tools/php/php.exe` with `C:/ProgramData/ComposerSetup/bin/composer.phar validate --strict` and `check`; integration commands were `tests/integration/performance-sessions.php`, `cloud-persistence.php`, `stage6.php`, `stage9.php` and `stage11.php`. Their fixtures create disposable loopback databases, not the installed local application schema. Private cloud helpers used the encrypted handoffs and explicit cloud target; their credentials and output state stay outside Git. Hosted benchmark command: `node tests/browser/performance.cjs` after private environment injection. Preview creation followed Git pushes to `deploy/vercel-school-demo`; promotion used `vercel promote https://bizstock-eeusw36z0-uspf.vercel.app --scope uspf --yes --json` after acceptance passed.

Warm static reload transferred zero bytes for ten cached resources, versus 300-byte conditional responses per asset before optimization. Dynamic API requests retain no-store. CDP CPU samples are illustrative single-document observations, not percentile distributions.

The requested 1–2 second page navigation, 2–3 second login, one-second search and two-second CRUD goals remain unmet. The evidence shows substantial processing/network reductions but not those targets. Remaining costs include verified connection setup, native prepares/executes, mandatory session/authentication operations, transaction/snapshot boundaries, and full-page HTML followed by API/private-image requests. Further work should begin from these measurements; achieving the targets may require a separately reviewed change to data delivery or database placement. No provider uptime or future latency guarantee is implied.

## Public production before and after

Three samples per page/login/CRUD; twenty searches. Values are median seconds. Search p95 is shown separately. Page readiness includes 500 ms network-idle observation.

| Page or operation | Before | After | Improvement |
| --- | ---: | ---: | ---: |
| /dashboard | 16.37 | 7.17 | 56.2% |
| /products | 20.44 | 9.00 | 56% |
| /categories | 9.35 | 5.11 | 45.3% |
| /suppliers | 9.22 | 5.18 | 43.8% |
| /movements | 9.44 | 5.12 | 45.8% |
| /history | 13.81 | 5.82 | 57.9% |
| /stock-counts | 9.55 | 5.59 | 41.5% |
| /reports/inventory | 18.66 | 6.84 | 63.3% |
| /reports/transactions | 14.26 | 6.22 | 56.4% |
| /analytics | 10.15 | 5.95 | 41.4% |
| /users | 9.45 | 5.17 | 45.3% |
| /audit-events | 9.41 | 5.31 | 43.6% |
| /account | 5.14 | 2.67 | 48.1% |
| Login POST | 7.51 | 6.29 | 16.2% |
| Inventory search | 4.41 | 2.51 | 43.1% |
| Product create | 5.84 | 4.73 | 18.9% |
| Product update | 5.06 | 4.19 | 17.2% |
| Product archive | 5.07 | 4.08 | 19.5% |

Search p95: 4.57 -> 2.61 seconds (n=20 each). Final public production smoke passed 33 checks without bypass. A session saved on the public alias before promotion remained valid afterward; its private-image hash and demonstration stock quantities matched. Final reconciliation checked 2120 products with zero discrepancies, 8 matching applied migrations and 4 active demonstration products. Production diagnostic event count was verified separately in the final execution record.

Production deployment: `dpl_sK721zNwCqwW8rEiF9obEin18xZk`, runtime Git source `0044101421f94dac48e949f739b2617ab98cd54a`. Public website: https://bizstock-liart.vercel.app. A subsequent documentation/benchmark-only commit records this audit and does not replace the validated runtime deployment. No manual intervention is required for this completed optimization release. The unmet performance targets and provider/resource/security limitations above remain open.
