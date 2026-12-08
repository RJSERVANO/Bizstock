# UI implementation reviews

Retained implementation decisions and measured checks. See the [current performance baseline](../performance.md) before the separate Stitch redesign.


<a id="dashboard-navigation-review"></a>

## Dashboard, navigation and account editor refinement

Local review: 2026-10-12. Uses the existing PHP/PDO services, role projections, browser API client, UI tokens, shared shell/dialogs and four existing migrations. No schema migration, account reset, installed seed, stock write bypass or deployment.

## Behavior

Dashboard title/description and Refresh/last-successful-update share one heading. Compact quick actions respect the authenticated role. Refresh has an explicit disabled/loading state; failed requests retain the last successful timestamp, hide stale results and expose an accessible error/retry. No simulated success.

Alerts precede activity, alongside recent movements where the available content width permits. Deterministic server order is **quantity ascending, then product_id ascending**: all zero-stock products first, then lowest quantities, with stable ID ties. Archived products are excluded, equality is included. The existing API remains bounded to 100 alerts; the screen initially displays five. View all alerts opens the complete low_stock=true active inventory. Name, SKU, available units, threshold and text status are shown. Admin/Staff Receive stock uses the exact internal product ID and type=IN in the movement URL; the form loads authoritative availability and awaits manual review/confirmation. Viewer receives availability-only projections and no movement actions/activity/history/prices/suppliers.

Cards retain active products, total units, inclusive low-stock count and out-of-stock count. Distinct low/out icons and restrained colors accompany text. Four specific links apply active, inclusive low-stock and zero-stock filters. Total units is explicitly combined quantities across active products, not inventory value.

Activity uses one shared quantity scale with five axis ticks and paired teal IN/blue OUT bars. Zero values paint no bar or full-height track. Date labels include month/day; native focusable day controls expose exact decimal-string quantities and activate an announced daily readout. The daily-data table remains available. The 30-day chart scrolls independently when necessary so each day has at least 24px target width. Both periods use the existing Manila calendar/UTC half-open aggregation: all opening stock, original movements and compensating reversals count in their recorded direction, including historical archived products/inactive actors. No financial or growth figures.

The shared sidebar is fixed to the viewport; the grid reserves its full/rail width. Brand/toggle and account footer remain visible; only navigation scrolls. Tooltips render outside the scrolling region, support keyboard focus and Escape, and retain accessible link names. Mobile keeps the existing overlay, independent navigation scrolling, inert background, body scroll lock, focus trap/restoration and Escape dismissal. The skip link is clipped when unfocused; focusing makes it visible above the shell, and activation focuses main-content.

Users create/edit stays embedded in /users. Back to users and Cancel use the shared form-value baseline/discard dialog, never history.back(). Clean forms return immediately; Keep editing retains values; Discard clears sensitive input and closes the editor. Focus returns to list filters without changing search/sort/page. Create has a required Initial password; edit hides/disables it and uses the separate secure Reset password flow. Validation/API errors retain entered fields and focus the error summary. Successful writes refresh the current list, close the editor and announce success; a matching saved row is highlighted/focused, or Find saved account explicitly adjusts the query. Pending writes block internal cancellation. Switching editors also uses the discard guard. Product forms reuse the same clean/dirty Back/Cancel pattern and establish their baseline after data loading.

## Actual evidence

New checks: `tests/integration/dashboard-refinement.php` and `tests/browser/dashboard-refinement.cjs`, using randomized fixture schemas on separate loopback MariaDB **10.4.32 at 13308** and real HTTP/Chrome. Fixture databases/sessions are cleaned. Installed 13307 data is never a fixture.

| Area | Result | Evidence |
|---|---|---|
| Counts/alerts and archived exclusion | PASS | Independent SQL COUNT/SUM and quantity/ID queries for all three authenticated roles; zero, equality and archived records |
| Activity accuracy | PASS | Independent SQL daily sums for every Manila day in 30-day Admin/Staff responses; zero-filled rows, existing boundary/reversal regressions |
| Dashboard links/Receive | PASS | Four card links plus all-alerts counts; exact product/IN form selection; unchanged movement count before confirmation |
| Refresh/chart/states | PASS | Failure retains timestamp; held real request shows loading/disabled refresh; recovery; 7/30 selection, zero-height checks and exact keyboard/table values; real empty fixture |
| Sidebar, drawer, skip | PASS | Dashboard/History/Users top/middle/bottom in full/rail; 360/768/1440; named keyboard tooltips/Escape, focus wrap/restoration, body lock and main focus |
| Users return/save/failure | PASS | Clean returns, dirty Keep/Discard, cancelled create count unchanged, cancelled edit row unchanged, search/page retained, duplicate failure values/error focus and real save; Stage 13 create/reset/deactivate/reactivate persistence |
| Admin | PASS | Real HTTP authentication, full allowed dashboard/actions/accounts; direct API/page permissions and positive fields in permission regression |
| Staff | PASS | Actual receive/activity permitted; accounts, master-data writes and reversals denied server-side in permission regression |
| Viewer | PASS | Actual availability fields only; no prices/suppliers/activity/movements/reports; direct forbidden API/page/export requests tested |
| Responsive/accessibility | PASS | Chrome renders, no page clipping, editor/state screenshots and clean WCAG axe scans at all three widths; 200% CSS page-zoom rendering on long screens |
| Native browser chrome zoom/manual assistive technology | BLOCKED / NOT VERIFIED | Manual check not performed; headless CSS zoom does not establish browser-menu zoom or manual screen-reader acceptance |
| Installed preservation | PASS | Before/after canonical hashes for all ten current tables, private credential file and all uploaded files; three products reconcile with zero discrepancies |
| Production | BLOCKED / NOT VERIFIED | MySQL 8.4, HTTPS, hosted storage/CI and actual participants remain pending |

New suite final result: **75 DB/harness assertions, 227 primary plus 9 empty-state Chrome assertions, 30 clean axe scans**. Affected-regression totals are recorded in progress.md. Intermediate findings fixed: narrow-content/zoom card overflow, mobile metric/icon overlap, narrow 30-day target size, keyboard tooltips after short-viewport rail scrolling, and test-only request interception races. Failed runs are not treated as completed acceptance. The isolated test server was shut down after checks; the installed recovered server remains active and unchanged.

Commands: selected PHP runtime with isolated private DB environment to run dashboard-refinement, stage9, stage10, stage11, stage13, permissions, usability and stage6 integration scripts; composer validate --strict/check; node tests/api-client.cjs, tests/openapi.cjs, tests/release-docs.cjs. Installed preservation helper and bin/reconcile-stock.php were read-only checks.

## Screenshots

[Before/after gallery](../references/dashboard-refinement/index.html): 12 before captures and 55 after captures including responsive lists/editors, full/rail top/middle/bottom, mobile drawers, errors, loading, real emptiness and discard confirmation. All data and accounts in these captures are isolated test fixtures, never private installed inventory/credentials/uploads.

<a id="ui-refinement"></a>

## BizStock interface refinement

Reviewed 2026-10-11 to 2026-10-12, Asia/Manila. The supplied screenshots represented the existing interface. This work refines the implemented application and does not deploy it or advance Stage 16.

[Open the before/after comparison](../references/refinement/index.html). It compares twelve actual screens at 360, 768 and 1440 pixels, captured using isolated MariaDB inventory and accounts. [Before computed styles](../references/refinement/before/computed-styles.json) and [after computed styles](../references/refinement/after/computed-styles.json) record stylesheet URLs, fonts, colors, sizes and toolbar layout. These are test captures, not invented production metrics.

## Findings and changes

All four shared stylesheets loaded. Missing structural styling was the main issue: lookup search forms lacked a toolbar layout, pagination lacked spacing, product/movement sections lacked interior padding, and unrestricted Account used the standalone password card with duplicated navigation. Large form grids made filters dominate the page. Assets now have content-hash versions so refreshes load current shared styles/scripts.

- Shared slate/navy shell, grouped navigation, stronger wordmark, blue active state and compact native account disclosure with real sign-out and Escape/focus behavior.
- Explicit system typography, prominent headings, readable supporting/table text, white surfaces, restrained shadows and consistent radii. Dashboard icon backgrounds and values use real API metrics.
- Search/common filters remain visible; a keyboard-accessible native disclosure holds every other existing filter and sort. Product names/SKUs and Admin team names resolve to existing IDs through permitted APIs. Staff can choose names present in returned history, with ID filters retained for other records; no forbidden user-list request is made.
- Aligned numeric columns, clearer headers, subtle hover, consistent row controls and spaced pagination; mobile stock summaries and scrollable tables remain intact.
- Padded product sections and movement details, a desktop side-by-side availability panel, stacked mobile layout, explicit review/save placement and unchanged uncertainty/replay safeguards.
- Unrestricted Account shares the application shell and separates identity from password/security. Forced-change sessions retain the focused restricted screen; a successful change transitions to the shell with a server-session confirmation notice. Navigation is absent from the password card.
- Users table is the main focus; Add/Edit opens a dedicated secondary panel, Cancel clears temporary secrets, and existing reset/deactivation/revocation protections remain enforced.
- Plain business descriptions, team/product names, readable audit actions and safe optional record details. Error/success alerts retain accessible roles; support references are expandable rather than dominant.

No API schemas, business permissions, rate-limit thresholds, password rules, stock writer or applied migrations changed. The password confirmation flash is set only after a real successful password change, not from a query parameter. Existing accounts, credentials and inventory are preserved.

## Verification

Run `.tools/php/php.exe tests/integration/ui-refinement.php` for the current review, with locked browser dependencies installed. `UI_PHASE=before` was used before editing to capture the baseline; do not regenerate that baseline with current code. The new suite covers populated pages, expanded filters, sorting, named product filtering, user-panel open/cancel, real empty queries, delayed requests, server errors, diagnostic disclosures and recovery.

The final refinement suite passes **152 assertions and 111 clean axe scans**; its 111 base/state/login screenshots are in the after directory. Empty lists use real MariaDB filters. Loading/error screenshots use explicit browser request delays/503 injection, and are not evidence of a real infrastructure outage. The supplemental review passes **36 assertions and 15 clean axe scans**, with 15 screenshots of real empty dashboard, injected faults, real availability and no-write confirmation; keyboard account-menu dismissal/focus and real sign-out pass. Authentication adds seven invalid-login/forced-change/countdown screenshots, for **133 after captures**, and passes 336 database/security plus 32 Chrome assertions/seven axe scans. The 21-screen Admin/Staff/Viewer system review passes **180 assertions and 63 clean axe scans** at five widths. Manual image inspection includes desktop dashboard/products/users/account and mobile/tablet products/movements and the confirmation dialog.

Affected functional checks include the complete inventory workflow/concurrency/export suite, account administration, authentication, lookup management, OpenAPI/client and Composer checks. Current results are recorded in [test evidence](../testing/test-plan.md) and [progress](../progress.md). Intermediate new checks exposed the forced-change confirmation transition; this was fixed with a session notice and rerun. Test selectors were also corrected for user_id versus audit actor_id, datalist option values and intentionally changed uncertainty wording. Failed runs are not counted as passes.

Automated/developer review does not replace actual participants or comprehensive assistive-technology certification. MySQL 8.4, production HTTPS, actual participants and hosted CI remain pending. No deployment or purchase occurred.

<a id="usability-review"></a>

## BizStock usability and permission review — 2026-10-12

Implemented the pasted request, including the additional account-profile section, and the explicit three-role verification follow-up. No deployment, migration 005, account reset or change to stock rules.

## Changes and root causes

- Login is a responsive split layout using the existing optimized/disclosed local stockroom illustration, with teal fallback, form-first mobile order, Back to home and shared password visibility controls. Admin/Staff/Viewer guidance buttons announce selection and focus username without clearing either credential. Homepage links pass a strictly allowlisted `role` hint. Previously every role link pointed to the same `/login#auth-title`, so it had no selection behavior. Hints are never submitted to login, and the database account/forced-change flag determines access.
- History uses a responsive three/two/one-column grid with common name/category/type/date controls, native dates, retained advanced IDs/sort/order, separate Search/Reset filters/Refresh actions and page-one reset. Previously bottom-aligned flex items with differing hints/labels placed controls on different baselines; a more-specific shared selector also overrode the first grid attempt. Actual computed grid/control-position regressions now guard alignment. Numeric/currency alignment, IN/OUT badges, wrapping product/actor cells and real linked correction details retain immutable history and Admin-only reversal.
- Movement forms use the available content width with padded entry/notes sections and a stock panel. Typing a new search explicitly clears selection and stale availability; loading/failed searches clear obsolete options. Search alone never chooses a product. Availability failures can retry the retained selector; review includes actual product name/SKU/type/quantity/stock. Atomic writers, captured prices, reasons, reversal links and retained idempotency keys are unchanged.
- Dashboard adds active zero-stock count/filter, role-specific quick actions, 7/30-day daily units IN/OUT and exact period totals from the complete database ledger. Opening stock and reversals count as activity; archived products/inactive actors remain in historical activity. Live counts exclude archived products; low stock includes equality and zero. One read snapshot supplies counts/alerts/history/activity. UTC half-open boundaries represent Manila calendar days including today. Existing date index suffices; the tiny-fixture covering-index EXPLAIN is eligibility evidence, not a performance benchmark. Accessible daily data and textual totals accompany decorative bars; no revenue/profit claim. Viewer never queries or receives activity/recent movements.
- Account has separate overview, personal-details, photo and compact security sections. Own display-name PATCH validates a trimmed nonblank maximum 100-character name, locks/rereads the current account and commits safe audit with the update. Username/role/status remain read-only; Member since uses recorded created_at. Name/header/default initials update immediately and persist. Photo preview/cancel retains the old image until the existing secure upload succeeds; failure keeps it intact. Password verification, CSRF, forced change and session revocation remain. Independent API clients now invalidate cached CSRF tokens together after password rotation; regression saves details/uploads again after rotation. No unimplemented sign-out-other-sessions control was added.

Shared fields/components/styles/client/services are used; all page, API, image and artwork paths support APP_BASE_PATH. The CSP retains self-only defaults with an image-only blob allowance for local unsaved previews. Metadata stripping, private file serving, dimensions/content validation and generated filenames remain server-enforced.

## Permission matrix: actual isolated MariaDB and Chrome tests

These verdicts use newly executed HTTP requests and real rendered pages for `test1`/Admin, `test2`/Staff and `test5`/Viewer in disposable databases on MariaDB 10.4.32. They are not inferred from documentation or hidden controls. Login deliberately uses a conflicting role hint to prove the database account remains authoritative. PASS means permitted access succeeds **and** forbidden access is denied.

| Area | Admin | Staff | Viewer | Actual evidence |
|---|---|---|---|---|
| Authenticated role overrides selected guidance | PASS | PASS | PASS | /auth/me, mismatched role-hint browser login |
| Navigation matches account permissions | PASS | PASS | PASS | Exact rendered link sets; direct page requests |
| Four availability cards and active/equality/zero counts | PASS | PASS | PASS | Actual dashboard JSON/DOM; independent SQL and inventory filter parity |
| Chart, totals, recent history and quick actions | PASS | PASS | PASS: activity/recent fields and controls omitted; period query 403 | Response key lists, actual DOM/actions; bounded 7/30-day daily SQL checks |
| Product/table/cards prices and supplier fields | PASS: returned | PASS: returned | PASS: omitted in list/detail/nested alerts/cards/table; sensitive queries 403 | Positive Viewer field allowlist plus actual rendered table/cards |
| Products/categories/suppliers management | PASS | PASS: direct POST/PATCH/DELETE denied 403; no edit/archive/create controls | PASS: denied 403; category availability read only, suppliers denied | Real mutations and direct product create/edit URLs |
| Ordinary stock IN/OUT | PASS | PASS: real 201 writes | PASS: direct write/page denied 403 | Existing stock suite and dedicated HTTP permissions test |
| Reversal | PASS: actual reversal 201 | PASS: direct reversal 403; no Reverse link/mode | PASS: history/movement direct requests denied | Actual ledger reversal and server policy tests |
| History, reports and CSV | PASS | PASS | PASS: pages/APIs/CSV denied 403; no movement/report response data | Direct HTML, JSON and CSV requests |
| User administration and audit | PASS | PASS: pages/APIs/create/edit/deactivate/reset denied 403 | PASS: same denials | Direct URLs and valid-CSRF mutations |
| Own profile/photo/password | PASS | PASS | PASS | All-role profile saves, secure image/auth regressions, forced-change denial |

Machine-readable [API/status matrix](../references/usability/permissions-api.json) and [browser/field/action matrix](../references/usability/permissions-browser.json) contain actual statuses and field names, no passwords/cookies. Dedicated suite: **145 MariaDB/HTTP assertions, 81 Chrome assertions, nine clean WCAG axe scans**. There are no remaining confirmed local permission failures in this suite.

## Installed accounts and current runtime blockers

Confirmed shared [homepage](http://127.0.0.1:8080/) and [login](http://127.0.0.1:8080/login) return HTTP 200. Installed usernames were verified as active: `dev_admin`, `dev_staff`, `dev_viewer`. Initial credentials are stored privately in ignored `var/development-credentials.json`, outside public/. That file records initial passwords, not a changed password; never publish it or autofill it into the public UI.

One actual initial-credential login attempt per installed role was made while the original connection was available:

| Installed account | Initial login | Forced-change/logout evidence | Unrestricted installed screen verification |
|---|---|---|---|
| dev_admin / Admin | BLOCKED: HTTP 401; stored initial password no longer authenticates | BLOCKED; no password guess/reset/retry | BLOCKED: current password needed |
| dev_staff / Staff | PASS: HTTP 200 and role Staff | PASS: required change flag, Account 200, protected dashboard 403, logout 200 and revoked cookie 401 | BLOCKED until the user completes required password change |
| dev_viewer / Viewer | PASS: HTTP 200 and role Viewer | PASS: same required-change/protected/logout checks | BLOCKED until required password change |

[Recorded installed-role results](../references/usability/local-role-evidence.json) contain no credential values. A changed password must be supplied by its owner, or an existing Admin can use Users → Reset password and deliver a temporary credential privately. If every Admin is locked out, a trusted operator can follow [authorized emergency recovery](../architecture/admin-management.md). This task performed no recovery/reset and did not clear forced flags.

The original loopback MariaDB instance at **13307 is currently BLOCKED**: after the runtime interruption, startup reports `Aria engine: log data error`, a checkpoint beyond the journal's last page, failure to initialize Aria and inability to open mysql.plugin. A normal restart also failed outside the sandbox. No original data directory was removed/reinitialized/repaired and no grants were bypassed. Repairing this installed system-table/journal problem requires a separate backed-up recovery operation before private app screens and final installed row/reconciliation checks can run again.

Independent checks were completed on a **fresh isolated 10.4.32 instance at port 13308**, initialized in a new ignored test directory using the same installed XAMPP binary, private random test credentials and loopback binding. Existing `.env`, installed credential file, inventory directory and uploaded files were not repointed to it. Each acceptance fixture creates/drops only its own random database. The temporary port-13308 instance was shut down after verification. This is local MariaDB evidence, not MySQL or installed-account recovery evidence.

## Verification, preservation and screenshots

- New usability acceptance: **90 MariaDB/HTTP assertions, 99 Chrome assertions, 20 clean WCAG axe scans**. Includes name/audit rollback, tamper/other-target/CSRF/forced denial, all-role persistence, previews/cancel/rejection/default avatars, password rotation across clients, actual movement submission, recoverable availability, grid baselines, direct role hints, 30-day responsive chart and authoritative SQL boundary comparisons.
- Actual pages reviewed at 360/768/1440, including expanded/compact desktop navigation, mobile modal drawer/Escape return focus, default/photo/profile states, chart/table alternative and reduced motion. [Before/after gallery](../references/usability/index.html), [computed layout](../references/usability/layout-evidence.json) and [index plan](../references/usability/index-evidence.json). Captures use explicitly disposable test records, not installed accounts or uploaded photos; before/after datasets differ because the acceptance fixture exercises boundary/correction cases. Screenshots are evidence of rendered states, not invented customer statistics.
- Baseline installed reconciliation before testing: three products, zero discrepancies. Isolated usability and permission reconciliation before/after: PASS. Installed final row hash/reconciliation: **BLOCKED by the unavailable original server**, not claimed passed. Private initial-credential file hash and both installed upload file hashes remain unchanged; all four applied migration file checksums match the baseline. Installed login attempts intentionally wrote normal rate-limit counters; they were never cleared or weakened.
- Earlier in this task, complete inventory regression passed: 159 DB/harness and 117 Chrome assertions, including concurrency, rollback, safe retries, reversals, opening stock, reports/CSV and complete creation-to-export flow. Authentication: 336 DB/security and 32 Chrome/seven axe; images: 54 DB/HTTP and 50 Chrome/18 axe; homepage: 28 DB/HTTP and 68 Chrome/18 axe; user management: 37 DB/API and 21 Chrome/seven axe. Shared UI: 152 assertions/111 axe plus 36 supplemental assertions/15 axe on real empty/loading/error/availability states. These were actual successful runs before the installed runtime became unavailable; final affected reruns use the isolated instance.

MySQL 8.4, production HTTPS, hosted image storage/GD/ACL/coordinated restore, actual participant/manual assistive-technology testing and hosted CI remain **pending / NOT VERIFIED**. No deployment or service purchase. Final affected-run totals are recorded in [progress](../progress.md).

<a id="visual-review"></a>

## Stage 3 visual and accessibility review

## Live workspace UI refinement - 2026-11-14

Implemented the screenshot-driven Analytics, Help and Physical Counts refinement first, then inspected the remaining website and applied only confirmed presentation problems. Navy navigation, blue primary actions, shared tokens, existing API/client and business workflows remain. No schema/business-rule/export-contract changes, dependencies, installed login, password changes, business fixtures on the installation, deployment or push.

### Main changes and files

- [Analytics template](../../templates/live/analytics.php) and [browser controller](../../public/assets/js/pages/analytics.js): consistent Movement analytics title, useful subtitle, compact toolbar, synchronized shortcut/custom dates, a native keyboard-accessible calculation disclosure, applied-period/view/snapshot metadata, visible historical-exclusion warnings and view-specific empty states. Tables retain separate captured units and align quantities; no invented mixed-unit chart or total.
- [Help template](../../templates/live/help.php): repaired malformed nested markup and an interrupted sentence. Role-specific topic anchors, bounded reading lines, short procedures, task-relevant notes/disclosures and authorized links replace the nested paragraphs. Viewer sees availability/account guidance; Staff sees operational guidance; Admin additionally sees account administration and corrections/classification instructions.
- [Counts template](../../templates/live/stock-counts.php) and [browser controller](../../public/assets/js/pages/stock-counts.js): primary New count action, accessible inline note form, opening/cancellation/completion focus, preserved create retry key/payload and recoverable inputs, compact status filters, explicit empty/filter/error states, text badges, creator/reviewer IDs, readable scrollable tables, recorded/counted/discrepancy quantities and decision-point approval/recount guidance. No directory query or API extension was added to obtain creator names.
- [Business layout](../../templates/layouts/business.php), [page title controller](../../src/Http/Controllers/BusinessPageController.php), [results component](../../templates/components/live-results.php), [table component](../../templates/components/table.php) and [shared list client](../../public/assets/js/business.js): presentation titles/subtitles, opt-in task state copy, numeric headers and a backwards-compatible loading/applied-request render hook. Existing unrelated page copy and handler contracts are retained.
- [Workspace CSS](../../public/assets/css/usability.css), [public CSS](../../public/assets/css/public.css), [dashboard template](../../templates/live/dashboard.php), [product form](../../templates/live/product-form.php): targeted spacing/column-width refinements described below. Scoped rules preserve public/auth styling and other consumers. The forced-password form also separates its primary password action from Sign out.

### Page review

Responsive means actual Chrome at 360/768/1440 pixels with no horizontal **page** overflow; wide data tables retain a keyboard-focusable horizontal scrolling region. An unchanged decision means inspection found the existing structure usable; it does not assert manual accessibility certification.

| Page / component | Decision | Reason and actual verification |
|---|---|---|
| Movement analytics | Improved | Removed duplicate methodology/gaps, synchronized dates and applied metadata, visible uncertainty, specific states. Five real-data views, shortcuts/custom/reset/refresh, delayed/failing/empty/warning fixtures, keyboard disclosure, responsive screenshots and axe. |
| Help | Improved | Repaired malformed nesting; topic navigation, bounded task guides and role conditions. Admin/Staff/Viewer anchor/permission/axe checks and screenshots. |
| Physical count list/create | Improved | Primary creation panel, focus, state badges, creator/review fields, compact filters and tailored states. Actual isolated creation, uncertain retry, filtered/initial empty fixtures, refresh recovery, 26-count real API pagination (25 + 1), responsive/axe. |
| Count editor/review | Improved | Consistent headings, unit-aware numeric columns and decision-point restrictions. Draft/submitted/approved/cancelled screenshots/axe, failed-save input retention, explicit unsaved discard; existing Phase 5 stale/recount/atomic approval/lost-response regression passes. |
| Dashboard | Improved | Unit overview touched the metric cards; separated panels and compacted per-unit values without aggregation. Responsive/axe screenshots and Stage 11 regression. |
| Products table/cards/details/archive/restore | Unchanged | Existing view switch, composed role-safe details, guarded actions and scrollable long tables retained. Responsive/axe, Stage 9 and Phase 1-2 browser/HTTP regressions. |
| Product create/edit | Improved | Replaced generic subtitle; orphaned unit field moved into Stock and pricing. Responsive/axe screenshots and Stage 9 validation/save regressions. |
| Stock movements/confirmation/reversal | Improved spacing; workflow unchanged | Context controls touched; added shared-token gaps. Responsive/axe and Stage 10 confirmation/retry/correction regression. |
| History/details | Unchanged | Existing filters, captured history, linked corrections and scrolling remain appropriate. Responsive/axe and movement/Phase 1-2 regressions. |
| Categories/Suppliers/editors | Unchanged | Existing shared aligned controls, scoped counts and dirty-editor protection retained. Responsive/axe and Phase 1-2 conflict/dirty-state regressions. |
| Reports/export/print | Improved layout; contracts unchanged | Removed inherited action-row top gap and widened transaction product columns to prevent very tall wrapped rows. Responsive/axe; Stage 12 actual filter/CSV/print/export regression, Phase 4 detailed JSON download. |
| Your account | Unchanged | Existing separate profile/photo/security sections and placeholders remain appropriate. Responsive/axe, real isolated role account/header checks in homepage regression. |
| Users/dialogs | Unchanged | Existing form hierarchy, conflict retention and destructive/reset separation retained. Responsive/axe and Phase 1-2 conflict/return/state regression. |
| Audit/details | Improved filter spacing; details unchanged | Removed inherited action-row gap; retained escaped comparison details. Responsive/axe and Phase 1-2 actor/action/detail regression. |
| Public homepage | Improved | Workflow numbers wrapped onto two lines at tablet width; prevented shrinking/wrapping. Three-width screenshots/axe and separate homepage/navigation/login regression. |
| Login | Unchanged | Existing illustration/form hierarchy and mobile form priority retained. Three-width screenshots/axe and homepage login/navigation regression. |
| Forced password change | Improved action spacing | Primary and Sign out buttons touched; added scoped separation. Isolated forced account, three-width screenshots and axe; no installed login/password mutation. |
| Header/sidebar/mobile navigation/alerts/dialogs/pagination | Structure unchanged | Existing shared branding/focus/rail/drawer controls retained; affected consumers checked. Responsive/axe, homepage rail/drawer/role/header checks, count focus/retry/dirty guard and real pagination tests. |

### Executed checks

Selected PHP **8.5.11** and real explicit **MariaDB 10.4.32 local-only**, with randomized disposable schemas for every mutation fixture. Commands and observed results:

| Command (selected PHP unless stated) | Observed result |
|---|---|
| `C:/ProgramData/ComposerSetup/bin/composer.phar validate --strict` | PASS |
| same Composer `check` | PASS: 154 syntax files, 139 foundation, 14 engine-policy, 64 API assertions |
| `tests/integration/workspace-ui.php` | PASS: 208 Chrome assertions including 33 clean axe scans |
| `tests/integration/phase4.php` | PASS: 24 DB/HTTP/harness + 8 Chrome assertions |
| `tests/integration/phase5.php` | PASS: 40 DB/HTTP/harness + 17 Chrome assertions |
| `tests/integration/stage9.php` | PASS: 43 product DB + 21 Chrome assertions |
| `tests/integration/stage10.php` | PASS: 4 movement DB + 28 Chrome assertions |
| `tests/integration/stage11.php` | PASS: 13 dashboard DB + 16 Chrome assertions |
| `tests/integration/stage12.php` | PASS: 43 report DB/export + 30 Chrome assertions |
| `tests/integration/phase12.php` | PASS: 38 DB/HTTP/harness + 68 Chrome/accessibility assertions |
| `tests/integration/homepage.php` | PASS: 28 HTTP/MariaDB + 68 Chrome assertions, 18 clean axe scans |
| Read-only installed `bin/check-schema.php` / `bin/reconcile-stock.php` | PASS: seven applied, no pending; three products, no discrepancy |
| Private read-only installed before/after preservation | PASS: every installed table hash and protected configuration/credential/upload/migration file hash unchanged |

Early failing checks were not passes: the new Custom dates option initially selected itself/reset to blank; explicit default selection repaired it. An old exact-label check caught the added required-label text; stable labels/native required validation were retained. An old count assertion raced against the new empty-lines row; it now waits for the actual saved captured-unit row. Corrected suites passed without weakening business assertions. Generated historical homepage test artifacts were copied to the new evidence folder and their pre-run bytes restored; unrelated working-tree/application files were preserved.

### Evidence and limits

- [Before/after comparison viewer](../evidence/workspace-ui/index.html), [sanitized verification and screenshot hashes](../evidence/workspace-ui/verification.json), [browser/axe results](../testing/workspace-ui-results.json). Captures use fixture accounts/data, not installed business records. Original captures: 28 before images; refreshed after states and separately retained homepage regression captures accompany them. Priority pages have paired 360/768/1440 captures; wider pages have desktop before and responsive after captures. The unchanged forced-password structure had no original before screenshot; current after captures show its targeted spacing improvement.
- Automated axe does not establish manual screen-reader/participant acceptance. **Native browser zoom was not performed**; viewport resizing and CSS/device scaling are not presented as native zoom evidence. MySQL 8.4, production/hosting and representative-volume performance were not verified here.
- The installed application was left running. All mutations/login/password-reset tests were isolated; no installed records, credentials, uploads, migration history or stock were changed by this task. No new feature or schema work was included.

Earlier Stage 3 and subsequent checkpoints below are retained as history.

Current live refinement evidence (2026-10-12): see [review and changes](ui-review.md#ui-refinement) and [before/after screenshots](../references/refinement/index.html). The new local review passes 152 assertions/111 axe scans and captures all twelve business/account screens at 360/768/1440px, including real empty lists and explicit loading/error injection. Cross-role review covers 21 permitted screens. Earlier sections remain historical checkpoints; participant/manual assistive-technology and production verification stay pending.

Reviewed 2026-10-11 (Asia/Manila), against blueprint section 4. **Stage 3 checkpoint passed** for the implemented development fixture screens, with no material defect found in the final review. This is not a release accessibility certification or a claim that the business application is implemented.

## Evidence and reproduction

Run the PHP 8.5 Composer checks, then install locked browser tools and run the actual browser review:

```powershell
& .tools/php/php.exe C:/ProgramData/ComposerSetup/bin/composer.phar validate --strict
& .tools/php/php.exe C:/ProgramData/ComposerSetup/bin/composer.phar check
npm.cmd ci --prefix tests/browser --cache .tools/npm-cache
node tests/browser/review.cjs
```

Verified environment: PHP 8.5.11, Node 24.15.0, Playwright 1.64.0, axe-core/playwright 4.13.0 and installed Chrome 155.0.8059.40 (headless). PHP test server and browser terminate after tests. Browser dependency download first failed under network sandbox; authorized retry succeeded. The locked test install was also verified offline using `npm.cmd --prefix tests/browser ci --cache .tools/npm-cache --offline --ignore-scripts --no-audit`.

- Composer strict manifest validation passed.
- 33 PHP files passed syntax checks; 118 foundation assertions passed, including fixtures at root and base paths, malformed fixture query rejection, Viewer fixture field stripping and production preview denial.
- Final browser run: **386 assertions passed**, **66 screen/state/viewport axe scans with zero detected WCAG A/AA violations**. Separate drawer and product dialog scans also had zero violations.
- **70 screenshots** captured; [machine-readable results](../references/stage3/results.json) records checks, browser, contrast and the 66 scanned cases. Main dimensions 360×900, 768×1024 and 1440×900; additional clipping checks at 480, 900 and 1024px.
- JavaScript syntax checks passed for components.js, pages/preview.js and tests/browser/review.cjs; no page errors occurred in the browser run.

## Screenshot index

All artifacts are outside public/ in docs/references/stage3. Naming: `{screen}-{width}.png` for populated and `{screen}-{state}-{width}.png` for state fixtures. Screens dashboard/products/login/form have populated/loading/empty/error/restricted at all three widths. Gallery and fixed Viewer product view have populated screenshots at all three widths; drawer, focus, validation and confirmation interactions have extra evidence.

| Screen | 360px | 768px | 1440px |
|---|---|---|---|
| Shell and dashboard | [Mobile](../references/stage3/dashboard-360.png) | [Tablet](../references/stage3/dashboard-768.png) | [Desktop](../references/stage3/dashboard-1440.png) |
| Inventory table | [Mobile](../references/stage3/products-360.png) | [Tablet](../references/stage3/products-768.png) | [Desktop](../references/stage3/products-1440.png) |
| Login | [Mobile](../references/stage3/login-360.png) | [Tablet](../references/stage3/login-768.png) | [Desktop](../references/stage3/login-1440.png) |
| Grouped product form | [Mobile](../references/stage3/form-360.png) | [Tablet](../references/stage3/form-768.png) | [Desktop](../references/stage3/form-1440.png) |
| Shared component gallery | [Mobile](../references/stage3/gallery-360.png) | [Tablet](../references/stage3/gallery-768.png) | [Desktop](../references/stage3/gallery-1440.png) |
| Viewer inventory fixture | [Mobile](../references/stage3/products-restricted-360.png) | [Tablet](../references/stage3/products-restricted-768.png) | [Desktop](../references/stage3/viewer-1440.png) |

Representative state/interaction evidence: [loading](../references/stage3/products-loading-768.png), [empty](../references/stage3/dashboard-empty-1440.png), [error](../references/stage3/products-error-360.png), [restricted](../references/stage3/products-restricted-1440.png), [drawer](../references/stage3/drawer-360.png), [validation](../references/stage3/login-validation-360.png), [product review](../references/stage3/product-review-768.png), [keyboard focus](../references/stage3/gallery-focus-1440.png). Other state images follow the documented naming convention and have scanned results in JSON.

## Findings and repairs

| Review area | Final outcome / evidence |
|---|---|
| Palette and hierarchy | Neutral canvas/white panels, restrained primary action and text+color stock badges; exact blueprint tokens. No gradients, toy imagery, unsupported metrics or oversized action tiles. System type, tabular numbers and shared spacing align headings/toolbars/panels. |
| Desktop/tablet/mobile composition | 240px desktop sidebar, modal mobile drawer, dashboard three useful metrics, attention list and authorized sample movements. Tablet stacks lower panels; mobile stacks metrics/forms/filters. No page-level horizontal overflow in all tested widths. |
| Inventory density and identity | Review identified wrapped SKU identifiers on narrow tables. Fixed SKU/header nowrap, and added mobile quantity/threshold summaries beside product names. Clear keyboard/scroll instruction preserves discoverability of offscreen columns/actions. Final mobile screenshots re-reviewed and browser checks passed. Longer names wrap within product cells. |
| Buttons/fields | Primary/secondary/danger/ghost share styling and 44px controls; hover colors and 3px keyboard focus verified. Disabled/busy semantics and reduced-motion spinner removal checked. Darker #64748B control borders supplement decorative #E2E8F0 so controls remain distinguishable. |
| States | Loading/empty/error/restricted fixtures captured/scanned at all widths; errors have clear copy/retry, loading busy status, restricted inventory hides sensitive columns/actions. Search-no-match state and clear-filters action work. |
| Product form | Two-column desktop/tablet and single-column mobile, grouped legends, required fields and hints. Create opening quantity versus edit readonly current quantity/SKU. Validation summary/inline errors link to inputs; valid fixture review says nothing was saved. Cancel/keep-editing/discard and beforeunload warning implemented. |
| Keyboard/dialog/drawer | Skip link/main target; native labeled modal dialogs; Escape and focus restoration; drawer background inert and forward/reverse focus stays in drawer. Table arrow-key scroll tested. Confirmation focus/axe checks pass. |
| Navigation/fixture honesty | Active nav clear; unavailable features are Planned text, not dead links. Fixture banner/no active session context on all screens. No role switch, fake API success, production fixture route or password submission. Viewer fixture rendering omits price/supplier/history fields server-side. |
| Contrast | Actual token text pairs: primary on white 6.70:1, low 6.37:1, out 6.80:1, in 6.49:1. All exceed 4.5:1; axe also checked rendered screens. |

Manual image inspection covered representative main screens across the three requested widths, the component gallery, drawer, and representative loading/empty/error/restricted states. Automated scans cover every captured main screen/state combination. The screenshot review and targeted keyboard checks found no remaining material Stage 3 defect after the mobile inventory repair; final browser run regenerated evidence.

## Limits and later review

Fixtures use sample data and are development/test-only. Auth/session/CSRF, real data loading, API field policy, database integrity and production wiring are not tested by this UI review. Automated axe does not establish full WCAG conformance; broader assistive-technology, real-workflow and final accessibility checks remain Stage 14 obligations. Final pages must reuse these components and be checked for visual drift. Database verification is **pending**; see [pre-Stage-4 compatibility report](../database-compatibility.md). No migration or database operation ran in Stage 3.

## Stage 14 live-system review (2026-10-11)

Supersedes fixture-only evidence for current live screens. Actual Chrome reviewed 21 permitted role/screen combinations at 360, 540, 768, 1024 and 1440 pixels: 180 assertions, 63 clean axe scans and 105 screenshots. Private artifacts are under var/review-stage14, with results.json. Long product names, responsive page bounds, keyboard drawer/dialog dismissal and focus restoration pass. Admin reset dialog/user management adds seven clean axe scans in its own suite.

Manual inspection of actual desktop product and mobile Viewer product screenshots confirmed spacing and availability summaries. Repaired SKU wrapping in general live tables and padding of shared search/user forms; reran system and affected business suites successfully. This is automated and developer visual evidence, not participant feedback or full WCAG certification. Real participants and broader manual screen-reader/assistive-technology testing remain pending; see [participant scripts](../testing/user-testing.md).
