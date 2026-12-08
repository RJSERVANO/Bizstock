# Performance baseline and comparisons

The Phase 2 section is the current verified baseline for the separate Stitch redesign. Earlier phase results are retained for comparison. Recorded release checks are historical evidence, not a fresh deployment verification.


<a id="phase-2-current-baseline"></a>

## BizStock performance Phase 2 and loading feedback

Published at https://bizstock-liart.vercel.app. Runtime source: `11977cd621e4130755dd17233a3b6e93b297f51b`; production deployment: `dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj`. The commit containing this report may be documentation/test-only; the deployed runtime source is recorded explicitly. [Full sanitized measurements](testing/vercel-performance-phase2-results.json) and [execution record](operations/2026-12-08-performance-phase2-release.json).

## Observed cause and loading changes

The old public login spinner already rotated in installed Chrome under normal motion: three successive computed transform matrices differed during an intercepted 1500ms pending response. A universal missing-keyframe or frozen-main-thread defect was not reproduced. The confirmed problems were inconsistent/missing operation feedback, the unchanged pending Sign in label, and long document/API stages that looked unresponsive. Reduced-motion styling intentionally suppresses animation; the user's particular original static state cannot be attributed to an OS/browser setting without evidence.

The shared API client now drives one lightweight transform-based spinner and operation text for reads, authentication, saves, stock/count actions, dialogs, downloads and uploads. It cleans up in finally, including failures and cancellation, without write retries or fake progress. Native dialog feedback is placed in the dialog's top layer. Login says Signing in...; navigation responds while the old shell remains visible. Button indicators cannot shrink away, rotation has explicit endpoints, and table/card placeholders reserve space. Genuine reduced motion retains readable static status text. Existing dirty-form guards, server confirmation and conflicting-operation guards remain.

## Actual browser verification

Installed Chrome 158.0.8127.108, Edge 158.0.4370.61 and Brave 158.1.100.62 each passed 72 final assertions locally. The final Preview passed the same 72 in Chrome. Tests sampled different transforms while requests were held pending, checked active animation/play state, and exercised 15 operation types with 150ms/limited-bandwidth network emulation. They verified reduced-motion text/static styling, success/failure/cancellation cleanup, enabled unrelated search, native modal visibility, browser Back, same-browser Admin-to-Viewer switching and absent prior price fields. Invalid method/path/body/format/key cases are rejected before initial data reuse. Two-animation-frame navigation feedback was 5–8ms in the recorded final runs, below 100ms. This is actual movement/visibility verification, not a screenshot-only claim. Browser-native Forward/rapid-navigation supplemental results, when recorded, are in the execution record. Manual assistive-technology and physical-device acceptance are not claimed.

## Initial data and navigation

The selected simple alternative includes bounded authorized initial data in HTML. The same controllers, prepared repositories, services, validation and field projections execute with one request-local factory and authentication result. Rendered filter controls supply initial parameters; there is no second business-rule implementation or new public API. Each protected HTTP request still validates the session and authoritative database user. Writes retain separate session/business PDOs, original locks, revisions, transactions, idempotency, rate limiting and password policy. No authentication decision is reused across requests.

Escaped inert template data is consumed once, validated through the normal client guard, and discarded after initialization or a mutation/session change. Empty metadata retains object shape. There is no localStorage/private between-page cache. Private responses remain no-store; only existing versioned static assets remain immutable. Private images retain authenticated WebP/thumbnail retrieval and lazy decoding. The owner's intentional image removal was preserved; persistence uses an existing archived test image instead.

Normal document navigation, direct links, refresh and browser history remain; an asynchronous shell was not introduced. Sidebar/header feedback appears before the next document. Restored private documents stay hidden until fresh server revalidation, preventing prior-account DOM flashes. Existing page handlers have one document lifecycle, avoiding a new listener/disposal framework.

## HTTP, connections and SQL

Counts below cover initial authorized HTML plus data stages, excluding static resources and private-image fetches. One isolated sequential profile per stage; statements include execution/query/transaction commands and prepares are counted separately. They are not physical network-packet counts. All initial data APIs now disappear from the page waterfall; a real later refresh still performs a normal authorized API request.

| Page | Initial HTTP before → after | Connections | Statements | Explicit prepares |
|---|---:|---:|---:|---:|
| /dashboard | 3 → 1 | 3 → 1 | 44 → 26 | 23 → 13 |
| /products | 4 → 1 | 4 → 1 | 42 → 15 | 26 → 11 |
| /categories | 2 → 1 | 2 → 1 | 20 → 11 | 12 → 7 |
| /suppliers | 2 → 1 | 2 → 1 | 20 → 11 | 12 → 7 |
| /movements | 2 → 1 | 2 → 1 | 20 → 12 | 12 → 8 |
| /history | 3 → 1 | 3 → 1 | 31 → 13 | 19 → 9 |
| /stock-counts | 2 → 1 | 2 → 1 | 23 → 14 | 12 → 7 |
| /reports/inventory | 4 → 1 | 4 → 1 | 46 → 19 | 26 → 11 |
| /reports/transactions | 3 → 1 | 3 → 1 | 35 → 17 | 19 → 9 |
| /analytics | 2 → 1 | 2 → 1 | 25 → 16 | 13 → 8 |
| /users | 2 → 1 | 2 → 1 | 20 → 11 | 12 → 7 |
| /audit-events | 2 → 1 | 2 → 1 | 20 → 11 | 12 → 7 |
| /account | 1 → 1 | 1 → 1 | 9 → 9 | 5 → 5 |

Full-resource counts are separate from backend-stage counts. Logical requests include cached resources; transferred requests count positive Resource Timing transferSize. Median n=3:

| Page | Logical resources before → after | Transferred requests | Data API requests |
|---|---:|---:|---:|
| /dashboard | 14 → 12 | 3 → 1 | 2 → 0 |
| /products | 15 → 12 | 4 → 1 | 3 → 0 |
| /categories | 11 → 10 | 2 → 1 | 1 → 0 |
| /suppliers | 11 → 10 | 2 → 1 | 1 → 0 |
| /movements | 13 → 12 | 2 → 1 | 1 → 0 |
| /history | 14 → 12 | 3 → 1 | 2 → 0 |
| /stock-counts | 13 → 12 | 2 → 1 | 1 → 0 |
| /reports/inventory | 15 → 12 | 4 → 1 | 3 → 0 |
| /reports/transactions | 14 → 12 | 3 → 1 | 2 → 0 |
| /analytics | 13 → 12 | 2 → 1 | 1 → 0 |
| /users | 13 → 12 | 2 → 1 | 1 → 0 |
| /audit-events | 13 → 12 | 2 → 1 | 1 → 0 |
| /account | 12 → 12 | 1 → 1 | 0 → 0 |

## Comparable warm page times

Fresh optimized public-production baseline versus final public production; three visits each, median seconds. The comparable baseline was refreshed after the owner intentionally removed the original demo image, so that removal is not counted as a performance fix. HTML response means body responseEnd; it now includes authorized data, so HTML alone can take longer while usable content arrives sooner. Meaningful content requires visible real results or the confirmed empty state, never a skeleton. Controls are enabled primary-page controls after meaningful content. Movements/account use form availability for meaningful content; complete readiness includes initial option/data requests and all requested resources plus 500ms idle. Min/max and raw samples are in JSON; no n3 p95 is claimed.

| Page | HTML before → after | Meaningful content | Usable controls | Complete readiness |
|---|---:|---:|---:|---:|
| /dashboard | 2.12 → 4.89 | 6.61 → 5.04 | 6.61 → 5.04 | 7.11 → 5.54 |
| /products | 2.09 → 3.33 | 5.29 → 3.35 | 5.29 → 3.35 | 6.63 → 3.85 |
| /categories | 2.09 → 2.54 | 4.64 → 2.73 | 4.64 → 2.73 | 5.15 → 3.24 |
| /suppliers | 2.10 → 2.52 | 4.76 → 2.54 | 4.76 → 2.54 | 5.27 → 3.05 |
| /movements | 2.21 → 2.56 | 2.23 → 2.57 | 2.23 → 2.57 | 5.33 → 3.09 |
| /history | 2.18 → 2.98 | 5.39 → 3.14 | 5.39 → 3.14 | 5.98 → 3.64 |
| /stock-counts | 2.13 → 2.87 | 4.92 → 2.89 | 4.92 → 2.89 | 5.43 → 3.40 |
| /reports/inventory | 2.15 → 3.67 | 6.03 → 3.79 | 6.03 → 3.79 | 6.90 → 4.29 |
| /reports/transactions | 2.13 → 3.43 | 5.06 → 3.46 | 5.06 → 3.46 | 5.86 → 3.96 |
| /analytics | 2.53 → 3.25 | 5.80 → 3.57 | 5.80 → 3.57 | 6.31 → 4.08 |
| /users | 2.16 → 2.86 | 4.75 → 3.18 | 4.75 → 3.18 | 5.26 → 3.69 |
| /audit-events | 2.08 → 2.74 | 4.72 → 2.76 | 4.72 → 2.76 | 5.22 → 3.26 |
| /account | 2.23 → 2.14 | 2.25 → 2.15 | 2.25 → 2.15 | 2.76 → 2.96 |

Account was not a demonstrated page-speed win: n3 complete readiness was 2.76 → 2.96s. A follow-up alternated five raw HTML requests to the retained old/new production deployments with the same Viewer session: median 2.32 → 2.25s. The unchanged nine-statement account path showed no reproducible server-side slowdown in that follow-up; the n3 browser variance remains visible rather than being counted as an improvement.

## Login, search, CRUD and stock

Login uses the same immediate-fill Chrome flow with normal CSRF prefetch; click times include any unfinished token acquisition. POST is separate from destination data and resource readiness. Search/CRUD retain the original benchmark methodology: n20 search and n3 metadata create/edit/archive, dedicated fixtures archived with history retained. API operation comparisons were measured on Preview before later HTML/client-only follow-ups; unchanged API handlers and final public smoke provide regression evidence, not a new public-operation percentile claim. Stock uses the explicitly approved two new zero-opening-stock fixtures, three IN1/OUT1 pairs each, then verified-zero archive. Values are median seconds.

| Operation | Before | After | Scope |
|---|---:|---:|---|
| GUI login POST | 5.78 | 5.70 | Public Chrome n3 |
| Click to dashboard primary content | 13.72 | 12.40 | Public Chrome n3 |
| Click to complete interactive login | 14.17 | 12.86 | Public Chrome n3 |
| Inventory search | 2.51 | 2.56 | API n20 |
| Product create | 5.15 | 4.98 | API n3 |
| Product update | 4.54 | 4.11 | API n3 |
| Product archive | 4.08 | 4.17 | API n3 |
| Stock IN | 4.56 | 4.70 | Dedicated-fixture API n3 |
| Stock OUT | 4.66 | 4.77 | Dedicated-fixture API n3 |

Search p95: 2.62 → 2.67 seconds (n20). No direct write/search speed improvement is demonstrated; the main optimization removes initial request stages. No password hashing, TLS, native prepares, locking, rate limits, transaction protection or stock authority was weakened.

## Cold and warm observations

One finite 45-second-idle/following-warm browser pair per page on the measured server-identical Preview. These are n1 observations, not cold distributions or percentiles. Complete includes resources and 500ms idle. Apache restart corroboration distinguishes container starts; database sleep is not established. No requests were generated during idle intervals. Later final changes only validate client request input before reuse; PHP/config/templates are identical to this measured candidate.

| Page | Post-idle HTML | Warm HTML | Post-idle complete | Warm complete | Container restart confirmed |
|---|---:|---:|---:|---:|---|
| /dashboard | 5.74 | 4.68 | 6.36 | 5.21 | Yes |
| /products | 3.90 | 3.26 | 4.49 | 3.78 | Yes |
| /categories | 3.33 | 2.54 | 3.91 | 3.23 | Yes |
| /suppliers | 3.24 | 2.60 | 3.78 | 3.13 | Yes |
| /movements | 3.24 | 2.51 | 3.83 | 3.04 | Yes |
| /history | 3.43 | 2.85 | 4.01 | 3.38 | Yes |
| /stock-counts | 3.63 | 2.83 | 4.22 | 3.35 | Yes |
| /reports/inventory | 4.64 | 4.04 | 5.32 | 4.65 | Yes |
| /reports/transactions | 4.45 | 3.33 | 5.01 | 3.91 | Yes |
| /analytics | 3.86 | 3.24 | 4.86 | 3.87 | Yes |
| /users | 3.28 | 2.46 | 4.21 | 3.08 | Yes |
| /audit-events | 3.24 | 2.52 | 4.15 | 3.10 | Yes |
| /account | 2.89 | 2.05 | 3.56 | 2.60 | Yes |

Three separate authenticated-account idle/warm pairs: first median 3.06s, following warm median 2.19s. Remaining costs are fresh connection/policy setup, session advisory lock/read/write/release, authoritative user validation and remote native prepare/execute round trips. Earlier configured-connection profiling was about 811ms and native calls about 90–100ms; new count reductions address redundant stages rather than claiming that fast server-side SQL became faster. Exact database physical placement and sleep remain unconfirmed.

## Functional, security and consistency evidence

Composer strict validation/check passed: 169 PHP files, 139 foundation, 14 database-policy and 64 API assertions; 54 JavaScript syntax checks. Separate real MySQL 8.4.13 and explicit local-only MariaDB 10.4.32 runs passed authentication (336 plus 32 Chrome/seven axe), stock (49), products (43 plus 21 Chrome), movements (4 plus 28 Chrome), dashboard (13 plus 16 Chrome), reports (43 plus 30 Chrome), images (58 plus 52 Chrome/18 axe), users (37 plus 21 Chrome/seven axe), physical counts (40 plus 17 Chrome), session/connection/limiter safety (19), and new initial-data integration (55). New final browser guards additionally passed 72 each in Chrome/Edge/Brave locally and Chrome on final Preview. SQLite was not substituted. The task-started portable MySQL server was gracefully stopped; original MariaDB and local application were preserved.

Hosted acceptance passed 83 checks on the server-identical candidate, 31 extended inventory/API checks and 19 final session/security checks. Coverage includes Admin/Staff/Viewer field/route permissions, secure cookies, CSRF, hidden files, forced password change and one-time notice, expiry, revocation, sixth-attempt 429/Retry-After, private-image permissions, idempotent replay, corrections, physical-count approval, concurrent OUT with one winner, oversell rollback, reports and analytics.

Actual CSV: HTTP 200, 16777216 bytes, SHA-256 `ba1a38309a5a1e1f702410147196dff507ee0b546439b932dc4346aaae58434e`, 4981ms. Detailed JSON also passed. When fixture version numbers became two digits, an oversized export was correctly rejected; all 2100 fixtures were rearchived. The owner then approved trimming exactly 2100 bytes of synthetic EXPORT-0000 padding. The exact boundary rerun passed without changing the application limit; all rows/history remain and fixtures are archived.

Final public smoke passed 33 checks without Vercel bypass. The old public session, demo balances and an archived private-image hash survived production redeployment. Final reconciliation checked 2136 products with zero discrepancies; 8 applied migration checksums match and 4 active products remain. Original local preservation snapshots match 12 table checksums and 6 protected/repair files; local stock reconciles. Remote main/dev remain 491783fdf4692504e7fabb2d2660cf9c34d4dd74. No installed records, passwords, ledger references or original prices were reset.

## Release, cost and remaining limits

Production: https://bizstock-liart.vercel.app, deployment `dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj`, source `11977cd621e4130755dd17233a3b6e93b297f51b`. Rollback: `dpl_sK721zNwCqwW8rEiF9obEin18xZk` / https://bizstock-20u94gblb-uspf.vercel.app, retained ready with the prior validated source. Promotion rebuilt for the Production environment; see [Vercel's promotion behavior](https://vercel.com/docs/cli/promote). Production diagnostic profile/connection events: 0/0.

Configured hosting remains ₱0.00: active Vercel Hobby, trial null, existing owner-confirmed Enzonic Free. No paid option, trial, resource, new cloud database, region move, dependency, tunnel, Docker Desktop, WSL, restart or keep-alive schedule was introduced. Provider account invoices/quotas are not independently proved through SQL credentials. The previously documented temporary school-demo schema-writer exception and long-term operational/manual acceptance gaps remain open.

The requested 1–2s content, 2–3s login, 1s search and 2s CRUD targets remain unmet. Immediate motion/feedback is verified, but it is not presented as completed data loading. Mandatory remote protocol/session/authentication costs still consume seconds; normal document navigation is retained. This release demonstrates fewer requests/connections and earlier real content, not a guarantee of future provider latency or uptime.

Commands used the selected C:/Users/reina/Bizstock/.tools/php/php.exe with Composer validate --strict/check; real-engine integration scripts were performance-sessions.php, initial-page-data.php, stage6.php, stage8.php, stage9.php, stage10.php, stage11.php, stage12.php, stage13.php, images.php and phase5.php. MySQL used the existing loopback 13319 disposable runner, MariaDB the explicit 13307 local-only target. Hosted commands were node tests/browser/performance.cjs, page-readiness.cjs, interactive-login.cjs, stock-performance.cjs, cold-pages.cjs and initial-page-data.cjs after private environment injection; existing hosted acceptance/security/persistence helpers retained encrypted handoffs outside Git/public. Promotion used vercel promote on the verified Preview with scope uspf and --yes. Exact sanitized results, sampling limits and execution identities are retained in the linked JSON files.

Final public Chrome supplemental navigation passed browser Back, Forward and rapid navigation: two obsolete navigations were cancelled, the final URL was correct, and Viewer price restrictions remained intact, without Vercel bypass.

<a id="phase-1-comparison"></a>

## Vercel performance optimization

The optimized application retains PHP/PDO, Bootstrap and vanilla JavaScript, the existing Vercel Hobby project in iad1, and the existing Enzonic Free MySQL database. Actual hosted improvements and remaining delays are recorded in [measurement results](testing/vercel-performance-results.json). The previous production release `046d045c6d72fe15fda1552c30fd20456a45a964` / `dpl_8pzLB8C127YytYqfRN1ocRTSWH9c` remains the rollback point. Optimized runtime source: `0044101421f94dac48e949f739b2617ab98cd54a`.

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

[The benchmark](../tests/browser/performance.cjs) requires explicit target/auth/write confirmation and privately supplied environment credentials. It performs three API logins, three Chrome visits to each of thirteen pages, twenty searches and three create/edit/archive cycles using its own zero-opening-stock metadata fixtures. It retains history. Page readiness includes the complete resource waterfall and a 500 ms network-idle observation; HTML-only timing is not presented as full-page readiness. Baseline public production and optimized Preview used the same harness. Final public production is measured separately with diagnostics off and no Vercel bypass header. p95 is reported only for the twenty-search sample; other statistics are median/min/max with n=3.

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
