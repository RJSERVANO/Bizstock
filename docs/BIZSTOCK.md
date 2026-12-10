# BizStock

Current authoritative documentation. Updated 2026-12-10. Deployment worktree.

Username and password fields use the shared text and surface colors during Chromium autofill. The native password input handles masking and the shared Show/Hide button switches its type. Chrome and Brave verification covered login, initial password change and account settings.

## School presentation release, 2026-12-10

Editable workspace forms compare control values against their initialized or confirmed baseline even while controls are disabled during a save. A successful movement clears its note before recording the post-save baseline. Failed requests preserve form values and the existing retry behavior. Chromium autofill uses the shared control colors across credential fields and other inputs. Chrome passed a native saved-login check with a disposable profile. Brave passed forced-autofill appearance and masking checks.

The production cleanup matched fixture identifiers, test recipes, activity dates, relationships and backed-up row hashes. It removed 2,133 products, including 2,100 export-boundary records, 53 movements including three reversals, 73 operation requests, three physical counts and their three lines, six private images, four categories and three suppliers. All previously retained business rows and existing audit events were matched after the change. The demonstration-named merchandise with real activity was retained.

The school catalogue added 50 products with individual original WebP illustrations and 100 ledger movements. The package or item is counted as one piece. Initialization used the existing BizStock Demonstration Admin, deterministic operation keys and explicit school presentation notes. The replay in the isolated database produced zero additional rows. The production catalogue had 54 active products, 12 categories and nine suppliers at verification. Stock reconciliation was clean and all 14 foreign keys remained validated.

**Recovery.** The ACL-protected package in var/backups/pre-presentation-20261210 contains the pre-cleanup PostgreSQL snapshot and exact deleted-row identifiers. The snapshot includes the baseline schema, JSON-encoded SQL rows, image and session bytea data and sequence states. Recovery was rehearsed in a new private schema using PostgreSQL's json_populate_record, followed by a full row comparison and sequence verification. Use the previous PostgreSQL-compatible Vercel deployment for application rollback. For data recovery, restore into an isolated private schema and reconcile only affected records against current production before applying any compensating changes. Preserve transactions and other activity recorded after the snapshot.

## Supabase production release, 2026-12-10

Production serves commit 586e2a1 in Vercel Singapore (sin1) and uses the Supabase Singapore PostgreSQL 17 Session Pooler on port 5432. PHP verifies the hostname and certificate chain against the packaged public CA, then checks upstream SSL, role, schema, UTC and server version. Session-level advisory locks require backend affinity. Preview and production use separate restricted login roles and private schemas. Secrets and backups remain outside the container. Runtime credentials have append-only access to movements and audit events. The existing local MySQL and MariaDB workflows remain available.

The final copy ran after Enzonic was made read-only. All 2,500 records in 14 tables matched, including seven image objects. Inventory discrepancies were zero. The source dump restored successfully. The reverse recovery rehearsal copied all 2,522 rows of the separately exercised Preview database into a fresh local MySQL 8.4 schema with matching row digests and stock totals.

**Recovery after cutover.** Keep Enzonic read-only. Prefer a PostgreSQL-compatible application rollback against the live schema. To return to MySQL after live usage, stop new live-role logins, revoke the writer's access and drain or terminate its database sessions. Keep the PostgreSQL data intact. Run the protected recover-postgres-to-local.php utility against the live schema with the recovery administrator credentials. Verify every table, binary object, sequence and stock total, then make a verified dump of the recovered MySQL schema. Restore to a clean writable MySQL target, bind the retained MySQL-compatible runtime to that target, check roles and inventory, and switch traffic while PostgreSQL is still fenced. The prior deployment points to the original pre-cutover database. Reactivating it directly can omit post-cutover writes. The private recovery package resides under var/backups/pre-supabase-20261210-211219 in this worktree.

The persistent workspace retains the populated current page while a destination is authorized. A bounded in-memory cache can show recent Dashboard metrics and product results once the server confirms the session scope. Writes invalidate snapshots. Three production browser samples per role measured median login to usable Dashboard of 741 ms Admin, 749 ms Staff and 726 ms Viewer. Median fresh Products, repeat Products, inventory report and search timings were 224, 216, 322 and 236 ms. One separately instrumented Viewer repeat showed authorized cached Products at 118 ms and fresh results at 209 ms with zero observed blank frames. The previous Enzonic results below are historical. The consolidated JSON contains samples, checks and remaining measurement limits.

## Previous Enzonic workspace release, 2026-12-10

Dashboard, Products, both reports and Help retain the sidebar, header and dialogs as the destination changes. A selection cancels the superseded page fetch. Revisited pages can immediately show disabled structural controls while fresh server-authorized HTML and data load. Other destinations use native navigation, including stock and account editors with their existing confirmation and retry flows. The public homepage hints the generic sign-in document at low priority. The login form enables submit when its handler is attached and keeps the successful submission pending during navigation.

Login reuses the request-local session connection for the rate-limit and locked account transactions. Both finish before session rotation. Normal inventory writes retain separate session persistence. The limiter reuses its prepared statements for the peer and account buckets. Dashboard metrics and operational activity share one read-only consistent snapshot and database timestamp.

The outgoing Admin production sample took 14.96 seconds from submit to Dashboard. The median of three Preview journeys was 11.76 seconds for Admin, 10.51 for Staff and 10.91 for Viewer. Fresh Products reads took 2.87 to 3.39 seconds by role. Report medians were 4.89 to 4.93 seconds. First and repeat Products pending feedback medians were 5 to 8 ms. A previous iad1 trace measured 1.22 to 1.37 seconds to establish a configured connection, with individual profiled native statement trips around 94 to 99 ms. Recorded inventory and count query plans executed in about 1.04 ms and 0.05 ms on the small hosted dataset. These measurements support reducing database round trips. They do not isolate throttling, cold starts, or the benefit of a provider change.

Runtime commit `6edd821288a9929eaf962665ccd54017f5628ecc` uses the existing Vercel Hobby project in iad1 and Enzonic Free MySQL. The prior Ready deployment `dpl_Ai6Dt78LJjeh3XGWVXcJUedAqRQ5` remains the rollback point. All three public-alias journeys passed after promotion. Login to Dashboard took 10.40 seconds for Admin, 10.32 for Staff and 8.90 for Viewer. The public alias served the existing private image to Admin and denied anonymous access. The workspace_performance entry in docs/evidence/latest-verification.json contains the Preview samples, production smoke timings, tested roles and separate MySQL and MariaDB checks.

## Stitch redesign verification, 2026-12-08

The deployment worktree uses the supplied 13 Stitch HTML screens and design-system document. All application pages share the warm alabaster, terracotta and slate-teal palette. The sidebar groups real destinations by task, gives each report a direct link, and switches to a drawer below 1024 px. Three locally served, OFL-licensed Latin variable fonts supply headings, body text and identifiers. The public hero uses the existing stockroom illustration. Authenticated metrics and charts use the authorized inventory and movement services. Each activity chart compares IN and OUT within one captured unit and preserves the exact signed quantity as text.

Navigation preserves native links, direct URLs, the discard dialog and history restoration. On the streaming runtime, the authorized document head reaches the browser while PHP fetches the page's initial records. Deferred scripts consume those records through the existing API client. The dashboard starts as soon as its deferred script runs. The database connector verifies the engine and settings in the same query. Short lookup and product pages derive exact totals directly when possible. The dashboard's latest ten movements use the historical row projection without computing a report-wide financial aggregate.

Production runs commit eb3f98b3f9d0ed9a45687f460b0e2f19a86dbd5b on Vercel Hobby and the existing Enzonic Free database. The public alias passed 49 read-only checks across Admin, Staff and Viewer, and retained the pre-promotion Viewer session and private image. The school demonstration release is ready with the measured latency below. The previous production deployment is dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj.

Chrome sampled each route three times. Ready means the results or primary form were visible. Complete includes the resource waterfall and 500 ms of network idle. All values are milliseconds. A negative improvement means the observed median was slower. The target column applies to the median.

| Page | Before ready | New ready | New max | Improvement | Median ≤ 2,500 | Complete median |
|---|---:|---:|---:|---:|:---:|---:|
| Homepage | 1977 | 1892 | 2253 | 4.3% | Yes | 2410 |
| Sign in | 318 | 340 | 343 | -6.9% | Yes | 3234 |
| Dashboard | 5004 | 4429 | 4597 | 11.5% | No | 4993 |
| Products | 3368 | 2574 | 2733 | 23.6% | No | 5494 |
| Categories | 2526 | 2272 | 2366 | 10.1% | Yes | 2791 |
| Suppliers | 2635 | 2232 | 2333 | 15.3% | Yes | 2742 |
| Movements | 2541 | 2272 | 2290 | 10.6% | Yes | 2820 |
| History | 2991 | 2765 | 3007 | 7.6% | No | 3248 |
| Physical counts | 2908 | 2667 | 2748 | 8.3% | No | 3163 |
| Inventory report | 4164 | 3162 | 3336 | 24.1% | No | 3671 |
| Transaction report | 3360 | 3233 | 3998 | 3.8% | No | 3730 |
| Analytics | 3329 | 2972 | 3036 | 10.7% | No | 3480 |
| Users | 2576 | 2424 | 2488 | 5.9% | Yes | 2923 |
| Audit log | 2587 | 2543 | 2690 | 1.7% | No | 3045 |
| Account | 2094 | 2241 | 2267 | -7% | Yes | 2767 |
| Help | 3388 | 2120 | 2314 | 37.4% | Yes | 2642 |
| Add product | 3183 | 2567 | 2758 | 19.4% | No | 3090 |
| Edit product | 4155 | 2975 | 3055 | 28.4% | No | 3488 |


Sixteen of 18 page medians improved, and eight stayed within 2,500 ms on every visit. Search fell from 3,274 to 2,229 ms and filtering from 4,649 to 2,335 ms. The sampled login POST fell from 8,646 to 5,987 ms. Dashboard HTML took 4,348 ms against 4,429 ms for usable data. Its disposable MySQL profile fell from 25 to 21 statements on one connection. The public Dashboard completed in 4,979 ms after 45 seconds idle and 4,835 ms on the following request. The provider logs did not establish a cold start.

Chrome, Edge and Brave verified visible loading rotation and reduced motion. The MySQL 8.4.13 and local MariaDB 10.4.32 suites covered image upload, replacement and removal, card view, role projections, corrections, count approval, exports, rollback and reconciliation. The exported 16,777,216 bytes matched each local engine’s expected checksum. The owner accepted the previous exact hosted proof with these fresh engine results. All 2,100 hosted boundary fixtures remained archived. Earlier dated sections below preserve their original test results.

The original development checkout, configuration, uploads, recovery fingerprint and 12 database checksums matched the baseline. The original database reconciled with zero discrepancies. The new Preview resumed a Viewer session from the existing release, reproduced both private image variants and verified four existing products.

The [verification evidence](evidence/latest-verification.json) records per-page response and transfer timings, operations, SQL and connection counts, remaining limits and the release status. Representative views are the [Dashboard](evidence/stitch-dashboard.webp), [Products](evidence/stitch-products.webp) and [mobile stock movement form](evidence/stitch-movement-mobile.webp).


## Application Overview

# Live inventory workflows through Stage 12

Local acceptance uses the verified XAMPP MariaDB 10.4.32 engine on loopback. Production remains aimed at MySQL 8.4; its actual SQL/HTTP/concurrency verification and production HTTPS are **pending**. No deployment occurred. Stages 13–16 remain outside this task.

## Catalogue, opening stock and archive

`/products`, `/products/new` and `/products/{id}/edit` use database-backed `/api/v1/products` operations. Admin manages metadata; Staff reads full product details; Viewer receives only ID, SKU, name, category, quantity, threshold, status and active flag. Supplier filters and price sorting are forbidden to Viewer before SQL. Detail responses use the same positive allowlist. There is no browser role switch or production fixture source.

SKUs are trimmed and uppercase ASCII (`A-Z`, digits, dot, underscore, hyphen; 64 characters), unique including archived records, and immutable after any movement. Names need not be unique. Category/supplier are mandatory existing references. Price is a decimal string with exactly two places (`0.00`–`99999999.99`); threshold/opening quantity are bounded nonnegative integers. Optional location/description are bounded, nullable metadata. Ordinary PATCH rejects quantity/opening quantity. Metadata edits and archive require `expected_version`; movements also increment this version. Stale edits return 409 without overwrite.

Creation locks the current authorized actor, reserves a global actor/key `product.create` operation, inserts at zero, calls the single stock writer for optional opening IN, audits safe metadata and stores the original response, all in one transaction. No nested commits. Same key/normalized body replays the original result; changed body or operation kind returns 409. Opening movement captures the initial price. Audit failures roll back creation, opening balance/history and key reservation together.

Archive locks the same product row as stock writes, requires active/zero stock and preserves product/history/FKs. Both concurrent archive/IN orderings are tested: either archive wins and IN fails, or IN wins and archive fails. Archived products cannot receive movements or reversals. Metadata reassignment remains possible on archived records; they still block deletion of referenced category/supplier. There is no unarchive endpoint in this scope.

## Movement, reversal and history

`/movements` and `/history` are Admin/Staff pages; Viewer is denied server-side. Normal IN/OUT uses positive integer quantities and optional notes. Actor, timestamp and current price come from the server. Admin full reversal requires original ID and reason and derives opposite type, original product/full quantity/original captured price. One reversal per original; no reversal of a reversal, negative result or archived product. Make a fresh ordinary movement for a corrected entry afterward.

The shared UI reviews an operation before submission, blocks double confirmation and retains its key/body in memory after uncertain transport/server failure. Inputs stay frozen for retry. Navigation/closing warns about unsaved operations. A successful replay returns its original commit-time balance; the UI reloads current availability afterward. No automatic client write retry, browser credential storage or simulated success. After definite conflicts the user can review a fresh intent; current availability refreshes. Reloading/closing loses in-memory keys: resolve uncertain operations in the open form before leaving; inspect history rather than blindly repeating them elsewhere.

History is append-only through application APIs. No PATCH/DELETE handler or edit/delete control exists. Original/reversal links and captured price are visible in immutable detail. Product/type/category/actor/date filters, stable sorting and bounded pagination are shared with the history report. Archived products/inactive actors remain joined; category/name/actor labels reflect current metadata, while quantity/type/price/time/correction links are historical. Actor IDs are used as filters until Stage 13's user management exists. See stock integrity for locking, three bounded transient retries and reconciliation.

## Dashboard freshness and scope

`/dashboard` uses `/api/v1/dashboard`: one read-only repeatable-read consistent snapshot for active count, wide decimal total units, inclusive low-stock count (`quantity <= threshold`), up to 100 alert rows and latest 10 movements for Admin/Staff. Viewer has no recent movement field or hidden pricing/supplier fields. Alert rows use availability-only projection for all roles. Counts cover all active products; links lead to matching full catalogue filters. `stock_status=low_stock` means positive low stock; `low_stock=true` includes zero and matches the alert count. Zero and low stock use distinct text/badges.

Every visit/BFCache restoration, manual refresh and in-page stock-change event refreshes data; no polling. Mutations navigate to or reload authoritative data. Snapshot times are UTC in API and Asia/Manila in UI. Errors hide old results. Empty active inventory is an explicit state. Counts/rows remain consistent across a concurrently committed movement.

## Reports, CSV and print

`/reports/inventory` and `/reports/transactions`, and their `/api/v1` counterparts, are Admin/Staff only. Viewer is denied before query parsing or export. ReportService reuses the same ProductRepository/HistoryRepository filters for JSON and CSV inside a read-only consistent snapshot. Inventory is **current active stock**, not historical inventory for a date; non-active scope is rejected. Product/category/supplier/search/status filters apply. Historical movements include archived products/inactive actors and product/category/type/actor/date filters.

Inclusive selected dates are Asia/Manila calendar dates, converted to UTC `>= start` and `< next-day end`; both bounds must be ordered and span at most 366 inclusive days. A single date bound is allowed. Transaction reference value is the wide exact decimal sum of **quantity × captured unit_price across all matching rows**, including originals and reversals. It is gross reference movement value, not net value, profit, revenue or accounting valuation. Product price changes never alter captured historical prices. Quantities are integers and API money/aggregate values are strings.

JSON/screen pages default to 25, maximum 100; page maximum 10,000. CSV exports **all matching pages** in the same stable order, at most **10,000 rows and 16 MiB**. Over-limit returns JSON 422 `EXPORT_TOO_LARGE`, never a truncated download. An export takes a fresh snapshot, so concurrent changes can differ from a previously loaded screen; `X-Snapshot-At` identifies the export time. Apply changed filters before export. Print shows the current paginated page, applied filters, scope, time and reference summary; navigation/forms/actions are hidden.

CSV is UTF-8, comma-delimited with CRLF records, doubled quotes and empty nullable fields. Formula-leading text (including leading whitespace, `=`, `+`, `-`, `@`, tab/CR/LF) is prefixed with an apostrophe. This deliberate neutralization is the only text-value difference from JSON. Exact decimal/numeric columns remain numeric text. No hashes, passwords, operation keys or session data are exported. Headers include attachment with fixed safe filename, no-store, nosniff and request ID.

Inventory columns: product_id, sku, product_name, category_id, category_name, supplier_id, supplier_name, location, description, quantity, minimum_threshold, stock_status, price, is_active, version, created_at, updated_at.

Transaction columns: transaction_id, product_id, sku, product_name, user_id, actor_name, type, quantity, unit_price, transaction_date, correction_of_transaction_id, reversed_by_transaction_id, notes. UTC timestamps preserve exact API values; UI displays Manila time. There is no misleading financial footer or extra summary row in CSV.

## Verification

Run `composer test:business` with the selected PHP runtime. Tests create/drop only their own random migrated databases, run separate PHP workers for real races and Chrome against those disposable databases, and reconcile afterward. Never point these tests at production. `composer test:schema`, `test:auth`, `test:lookups`, `test:database`, `check` and OpenAPI/client checks provide earlier-stage regression evidence. Exact commands/counts and pending targets are recorded in progress; release obligations remain in gaps.

The pre-Stage-13 review checks requirements directly against code and independently rerun tests. Live quantity headers now apply server sorting with announced direction; numeric cells share table alignment. Searching/clearing products or changing reversal selection invalidates delayed responses and obsolete originals before review. Existing data/credentials and the stable API remain preserved. MySQL 8.4 and production HTTPS verification remain pending.

## Technical Architecture

# BizStock architecture

Audit Phases 3–5 (2026-11-14): migrations 005–007 reuse AtomicWrite, StockMovementService and OperationRepository as the single transaction/stock/replay implementation. Optional context keys are hashed only when supplied. StockCountRepository owns prepared count SQL; count services validate saved stock/eligibility revisions and lock products by ID before any append. AnalyticsRepository implements bounded exact signed quantities/captured units and timestamp-local reversal offsets, never inferred category/supplier history. CSV remains unchanged; detailed_json is explicit. Historical actors are a restricted projection, not Staff directory access. Login tracking runs before session issuance and fails closed. Design, actual evidence and compatible rollback floor.

2026-11-14 audit Phases 1–2 reuse existing controllers/services/repositories and browser components. ProductListState validates approved list queries with existing repository/ApiInput rules and permits only the exact base-path Products return destination. The shared list owns applied URL state/page recovery; existing dirty guards now cover lookup editors. Lookup counts are opt-in prepared current-assignment subqueries; Audit retrieves only each paginated event's current actor name, with no eager directory enumeration. Viewer composed details never request History. Help uses the authenticated page controller and server-rendered role conditions. API additions are optional/compatible; there is no migration or new stock writer. Details and evidence.

Dashboard/navigation refinement reuses DashboardService's ReadSnapshot and existing positive Viewer projection; alert order is explicitly quantity ASC/product_id ASC. Initial-five display and role-permitted exact-product Receive links are presentation only. Shared components own form-baseline/discard callbacks, accessible floating navigation tooltips, skip focus and the existing drawer controls. Users remains one embedded editor/list controller; no parallel routes/service, migration or stock writer. Chart quantities come from existing API decimal strings; bars use a common visual scale while accessible daily values/table retain exact strings. Verification.

Current usability extension: ProfileController parses authenticated/CSRF-protected own PATCH /account/profile into ProfileService, using AtomicWrite/AuthRepository/AuditRepository for name-only updates. DashboardRepository aggregates indexed UTC ranges inside the existing ReadSnapshot; Viewer never queries/receives movement activity. Shared password fields, alerts, image previews, reset controls and API-client session generations serve actual login/account/History/movement/dashboard templates. Evidence and boundaries supersede earlier role-link behavior; existing migration 004 and secure image/stock services are retained.

Current public extension: FoundationController renders templates/pages/home.php using Config/Ui. Anonymous home visits do not initiate sessions or DB access; a supplied session is checked through existing AuthService solely to select the CTA, never to inject private identity/inventory/photos. Public HTML is private/no-store. Shared role-cards.php and public.css serve homepage/login; normal login follows the actual forced-change flag to dashboard/account. Shared sidebar heading grid and original outline paths reuse the existing drawer/rail implementation. All URLs use central base-path generation. No new API, image service or migration. See public design and evidence. Earlier foundation entries below are historical.

Stages 1-15 implement the full business/Admin API and shared screens, local system review and operational preparation. Stage 16 deployment, actual MySQL/HTTPS/CI/participant acceptance remain pending. Earlier checkpoints are historical. See test evidence, Admin management and deployment.

## Stage 7 implemented boundaries (historical checkpoint)

Application shares one lazy PdoFactory between auth and lookups. LookupController authorizes/parses HTTP and protected screens. LookupService validates names/email, locks/rereads Admin state, owns parent mutation/audit transactions and maps duplicate/reference failures to safe 409 errors. LookupRepository uses only allowlisted category/supplier identifiers and native prepared values; AuditRepository appends canonical positive metadata with actor/request ID. Existing unique/RESTRICT constraints protect races; no new or changed migrations or stock writers.

Eight lookup operations are live; OpenAPI totals 15 implemented and 17 planned. Lists use literal name search, trusted sorts with ID tie-break and bounded pagination; Viewer gets category ID/name and supplier denial. /categories and /suppliers reuse the authenticated shell, components/table/state/dialog and API client with actual CRUD, confirmation, busy/errors, pagination/reload persistence and read-only role controls. Real MariaDB/API/Chrome acceptance passed; MySQL and production HTTPS verification remain pending. Stage 8 has not started.

## Stage 6 implemented boundaries (historical checkpoint)

Application constructs one lazy PdoFactory for AuthService, SessionManager and AuthController. Controllers translate validated HTTP/pages; AuthService coordinates current-user checks and atomic password/audit transactions. AuthRepository and RateLimitRepository own prepared SQL; LoginRateLimiter owns persistent ordered-bucket transactions. SessionManager owns strict cookie/private-file storage, CSRF, rotation, expiry and destruction. Front controller closes sessions before sending responses, including errors.

Authorization supplies role allowlists and positive field projections. Planned handlers remain absent; gates authenticate, restrict forced-change sessions, check roles/CSRF and sensitive Viewer queries/Staff corrections before returning 404. Auth/health are seven implemented operations; 25 business operations stay planned. Feature stages must reuse policy and verify real returned data/query parity. The login/account layout reuses tokens/components/API client with escaped database identity; auth.js wires forms and session events. Previews remain isolated development fixtures.

Existing ten tables and three immutable migrations suffice. Password hash/version/forced flag and safe audit commit together; rate buckets persist across workers. PHP sessions reread users each protected request. Default idle/absolute limits are 30 minutes/8 hours; password changes retain the absolute deadline. Production HTTPS/Secure cookie enforcement is configured; proxy/TLS hosting and MySQL execution verification remain pending.

## Implemented foundation

Composer PSR-4 autoloading; config/bootstrap.php and Support/Config; one lazy Support/PdoFactory; Http/Application, Response, HttpException and ExceptionHandler; FoundationController; public/index.php and public/.htaccess; templates/pages/foundation.php; bin development/runtime/database scripts; actual HTTP foundation tests. / and GET/HEAD /api/v1/health work at root and configurable base paths. Stage 4 adds tracked schema, CLI AdminBootstrap/DevelopmentSeeder and StockReconciliation through the same factory. Business API endpoints, authentication, stock service and full client remain absent. Local runtime is PHP 8.5.11; MySQL 8.4 LTS is not available. See README for setup and Apache public-root/Alias examples; PHP built-in server is for loopback development only.

## Boundaries and planned layout

Stage 3 adds Support/Ui, PreviewController, templates/layouts/app.php and eight reusable templates/components, five page templates, shared tokens/components/layout CSS and vanilla JS interactions. Preview routes are server-gated to local/test; fixtures are selected/field-filtered in PreviewController, not a second database service. No real API client or production business route is introduced. Browser checks use locked Playwright/axe under tests/browser and write review artifacts outside public/. See design system and visual review.

Use the exact layout in blueprint section 3: public/index.php and public/assets/{css,js,vendor}; src/Http/{Controllers,Middleware}, src/{Services,Repositories,Support}; templates/{layouts,components,pages}; config/; database/{migrations,seeds}; bin/; tests/{unit,integration,e2e}; docs/. Composer files, .env.example, README and AGENTS.md are Stage 2 artifacts. Only public/ is document root; source, tools, docs, secrets, logs and backups remain outside it. Support root deployment and configurable XAMPP base path through central URL generation.

tests/browser/ is the documented adaptation of the planned browser/e2e folder, keeping Node-only test dependencies beside their locked manifest. No frontend build pipeline is required. The requested compatibility interlude adds explicit local-only MariaDB 10.4.32 support through Config/DatabasePlatform/PdoFactory and portable canonical JSON. Actual local capabilities are verified separately; production MySQL 8.4 and domain schema/service acceptance remain pending. See database compatibility for collations, exact role/type checks, portable JSON and engine policy. No domain schema or API changed.

Page routes render templates/app shell. Shared browser api-client.js handles JSON/errors/CSRF/credentials/session expiry. /api/v1 middleware provides request IDs, authentication, current-account checks, authorization, CSRF and bounded input. Controllers translate HTTP; services own business transactions; repositories contain prepared SQL through one PDO factory; serializers enforce role field visibility. Templates escape output and reuse components/tokens. Repositories never commit caller-owned transactions.

Planned services: AuthService, AccountService, UserService, LookupService, ProductService, StockMovementService, AuditService, ReportQueryService and DashboardService. Shared validation, transaction retry and idempotency utilities live in Support. No per-page DB connection, scattered browser fetch, production mock data or quantity-changing trigger.

## Relational model (implemented in Stage 4)

Concrete SQL, storage/index/constraint details and migration safety are in schema.md. Actual MariaDB Stage 4 acceptance passed; MySQL verification is pending. The table outline below originates in Stage 1; schema.md is authoritative for concrete fields, including operation result columns, audit occurred_at and migration status/progress fields. Later server validation and domain services remain required.

| Table | Model outline; concrete fields and integrity are in schema.md |
|---|---|
| users | INT PK user_id; full_name VARCHAR(100), unique canonical username VARCHAR(50), password_hash VARCHAR(255), constrained Admin/Staff/Viewer role, is_active, created_at/updated_at DATETIME(6), positive session_version INT default 1, must_change_password BOOLEAN. |
| categories | INT PK category_id; unique nonempty category_name VARCHAR(100), explicit tested collation. |
| suppliers | INT PK supplier_id; supplier_name VARCHAR(150), nullable contact_email VARCHAR(100), created_at DATETIME(6). |
| products | INT PK product_id; canonical unique sku VARCHAR(64), product_name VARCHAR(150), location VARCHAR(100) nullable, description TEXT nullable, required category_id/supplier_id FKs, price DECIMAL(10,2), quantity INT default 0, minimum_threshold INT default 10, positive version INT default 1, is_active, UTC created_at/updated_at. Price/stock/threshold nonnegative. |
| transactions | INT PK transaction_id; product_id/user_id RESTRICT FKs; constrained IN/OUT type, positive INT quantity, nonnegative unit_price DECIMAL(10,2), transaction_date DATETIME(6), ASCII request_key VARCHAR(128), payload_hash CHAR(64), unique (user_id,request_key), nullable unique correction_of_transaction_id self-FK RESTRICT, nullable notes TEXT. Service enforces reversal relationships. Append-only. |
| operation_requests | BIGINT PK; actor_id FK, operation_kind, ASCII request_key VARCHAR(128), payload_hash CHAR(64), result entity IDs, response status and safe response JSON, created_at UTC; UNIQUE(actor_id,request_key). Insert/result/domain mutations commit together. No secrets in replay body. |
| audit_events | BIGINT PK; actor_id nullable FK for system events, action, entity_type/entity_id, safe before/after JSON, timestamp and request_id; append-only, no credentials/session tokens/raw passwords. |
| schema_migrations | Unique migration identifier, checksum, applied_at; ordered upgrades without reset, refuse changed applied checksums. |
| rate_limits | Unique hashed limiter scope/key, window/reset time, attempt count; atomic cross-request updates and bounded cleanup. No raw credentials; exact policy in Stage 6. |
| security_locks | Singleton fixed primary-key row for account administration/bootstrap/recovery serialization; lock before counting/changing active Admins. |

Foreign keys preserve historic product/actor/correction references. Supporting table types and constraints finalized with engine verification in Stage 4. Baseline indexes: products(category_id,is_active,product_id), products(supplier_id,is_active,product_id); transactions(transaction_date,transaction_id), (product_id,transaction_date,transaction_id), (user_id,transaction_date,transaction_id); audit_events(timestamp,event_id) and (entity_type,entity_id,event_id); unique request/correction/SKU indexes and necessary FK indexes. Actual filters/EXPLAIN in implementation determine further indexes; no performance claim yet.

## Transaction and concurrency design

1. Authenticate and authorize; validate bounded allowlisted fields. Derive actor from current session, never request data. Validate operation key and canonical payload hash.
2. Begin transaction; recheck/lock actor active status and required role for writes. Account management acquires security_locks first, then affected user rows in ID order. Domain writes lock actor before product; consistent ordering and bounded whole-transaction deadlock retries are required.
3. Claim operation_requests under unique actor/key. Concurrent duplicate insert waits for commit/rollback. On committed duplicate, compare kind/hash and return original result; different request conflicts. Replay requires current authentication/authorization, not stale access. A failed transaction leaves no completed operation. Store original stock response on replay; client refreshes current stock separately.
4. Lock product by PK with SELECT ... FOR UPDATE; verify active state, stock, numeric bounds and reversal eligibility. Read the immutable original movement without a write lock; after locking its product, use a current locking read for the unique reversal link. Normal movement snapshots current product price; reversal snapshots original unit_price. No client actor, price, time or stock trusted.
5. Insert immutable movement; update cached quantity/version and timestamp; record required audit event for associated domain change. Commit movement/quantity/idempotency result together. Any failure rolls back everything. No external effects inside retryable transaction.

ProductService owns product-creation transaction: claim creation key, create zero product, call StockMovementService internal method on same PDO/transaction for optional opening IN, insert audit/result, commit once. Opening movement uses the creation key/hash directly; there is one outer product.create reservation, not a second movement reservation. Its actor/key uniqueness and outer replay prevent reentry. StockMovementService public entry owns a transaction for standalone movements; internal method cannot begin/commit nested transactions.

Archive and metadata updates use the same product lock. Check supplied expected version after locking; stale returns 409. Archive requires zero and increments version. SKU changes check absence of movements under lock; price changes serialize with movement snapshots. Only service paths write stock. Unique correction link prevents reversal races; disallow reversing reversal rows. Full retry retries all work only after rollback; limit/deadlock exhaustion is a safe retryable error with same operation key, never partial success.

Implemented Stage 13 UserService and emergency recovery share the singleton security lock so concurrent demotion/deactivation cannot remove the last active Admin. Reset/deactivation/role change increment session_version and audit atomically; middleware rereads account state. Forced-change sessions allow password change/logout only (login supplies needed CSRF state). Never deliver initial/reset passwords through unauthorized messaging.

## Read contracts and operations

Through Stage 12, auth/lookups/products/stock/dashboard/report routes are implemented; six user-management/audit operations remain planned (Stage 13). Stage 2 implements minimal health public liveness only. JSON success/error foundation envelopes exist; full bounded pagination/allowlisted sort, decimal strings and UTC ISO timestamps are to be specified in Stage 5 OpenAPI. No fake-success endpoint. Future readiness is privileged. Supplier/history/report/audit access will be denied to Viewer; positive serializers must also remove hidden fields from nested records and metrics.

ReportService reuses ProductRepository/HistoryRepository normalized filters for JSON/CSV/print; Manila dates convert to UTC half-open ranges. Inventory snapshot is current active stock, historical movements retain archived/inactive references and immutable price. CSV neutralizes formula text and is bounded/streamed. Dashboard queries active data and uses quantity <= threshold, including zero.

Read-only reconciliation runs a consistent database snapshot, includes products with no movements using LEFT JOIN/COALESCE, calculates SUM(IN)-SUM(OUT) with safe aggregate width and exits nonzero on discrepancy. It never changes stock.

Stage 3 verifies shared UI against full section 4 tokens/composition/states at 360/768/1440px; later pages reuse it. Unit tests cover validation/policy; actual MySQL integration tests cover constraints/rollback/two-connection races; browser checks cover role workflows/accessibility. CI, install/upgrade and disposable backup restore precede authorized deployment. Production uses HTTPS, protected session/log storage, least DB privileges and locked dependencies. Back up before migration; code rollback alone cannot undo database migration.

## Stage 5 implemented boundaries (historical checkpoint)

ApiRouter/ApiInput and shared Response/ExceptionHandler provide versioned route/method/parameter matching, typed JSON errors, safe details, bounded request parsing/pagination and trusted sorting. At this historical Stage 5 checkpoint Application registered only health; later sections/progress describe implemented business/security services. public/assets/js/api-client.js is loaded by the shared layout with server-escaped APP_BASE_PATH and allowed by the development asset router. It performs same-origin transport, in-memory CSRF/error/session-expiry handling and explicit operation-key forwarding without automatic write retry. No fixture is converted into a fake authenticated client.

OpenAPI and api-foundation.md now specify the previously planned envelopes/filters/decimal/timestamp/cookie/CSRF/idempotency/CSV contracts with explicit implementation status. Only GET/HEAD health works; the 30 planned operations return 404. Actual browser and HTTP validation/client checks passed, while mock transport tests cover planned response handling only. Stage 6 and later service authorization remain unimplemented. No migrations, database content or API business success changed in Stage 5.

## Implemented Stage 12 architecture checkpoint

AtomicWrite locks/rechecks the actor and owns bounded transaction retries; StockMovementService owns movement/balance writes. Internal caller-owned primitives validate input and require a trusted locked/current actor, without nested commits. ProductService combines zero creation, optional opening, audit and durable replay in that outer transaction. ProductRepository has an explicit metadata-column allowlist; quantity is absent. OperationRepository reservations are global across operation kinds for each actor.

ReadSnapshot owns read-only repeatable-read consistent snapshots for DashboardService and ReportService. DashboardRepository aggregates active availability; ProductRepository and HistoryRepository supply shared prepared filters/order/pagination/export limits. ReportService handles CSV quoting, formula neutralization and byte bounds. BusinessPageController renders one live layout; shared PHP components and business.js list/options/state helpers reuse the one API client, controls and tokens. Local preview routes remain explicitly labeled development tools and are disabled in production; live pages contain no sample data.

All Stage 8–12 acceptance and complete-flow checks pass locally. MySQL 8.4/production HTTPS, Stage 13 administration/recovery/audit browsing and Stages 14–16 release obligations remain pending, not implemented success responses.

## Current Stage 15 architecture

All 32 documented API operations are implemented. Historical planned-route descriptions above describe earlier checkpoints. UserController/UserService/UserRepository and AuditLogRepository reuse authentication, CSRF, validation, pagination, serializers and the shared browser client/components. Sentinel-first account transactions protect last-Admin state and audit atomicity; emergency recovery is trusted stdin CLI only.

DatabaseBackup uses the same verified PDO/configuration boundary and explicit native clients, private temporary defaults files and secret-free process arguments. Backup is a consistent transactional dump; restore requires a separate empty target and trusted SQL. It does not provide an HTTP restore endpoint or mutate the existing database. Deployment uses a public-only document root, separate runtime/operator/backup credentials and private sessions/logs/backups. Actual production topology, MySQL/HTTPS and CI remain pending.

## Authorized sidebar/images extension
The current API has 38 implemented operations. ImageController/ImageService/ImageRepository reuse the existing factory, sessions, positive projections, atomic actor/owner locks and flag-only audit. Private re-encoded files accompany nullable owner references in additive migration 004; no stock-writer changes. Design and recovery.

## Local Development

Use PHP 8.5 with PDO MySQL, mbstring, GD and fileinfo, Composer locked packages and the pinned browser dependencies. Only public/ is served.

From the original checkout, restart with:

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File bin/local-mariadb.ps1 start
& .tools/php/php.exe -d display_errors=0 -S 127.0.0.1:8080 -t public bin/router.php
```

Open http://127.0.0.1:8080/login. Do not start a second database server against the active datadir. Run Composer with the selected PHP runtime: `& .tools/php/php.exe C:/ProgramData/ComposerSetup/bin/composer.phar validate --strict` and `check`. The deployment worktree shares that PHP binary through its parent checkout.

Environment variable names and defaults are in .env.example; keep real values private. Local MariaDB is explicitly DB_TARGET=mariadb104-local; production requires mysql84. Install with composer install from composer.lock and npm ci --prefix tests/browser. Never reseed an existing installation.

## Database Management

# Database compatibility before Stage 4

2026-11-14 audit Phases 3–5: actual MariaDB 10.4.32 fresh/004→005/005→006/006→007 upgrade, rerun/preservation, strict grouping/constraints, edit conflicts, unit/reversal analytics and count race/rollback checks pass. Seven migrations/twelve tables are available after an operator upgrade; installed remains four/ten. New SQL retains shared collations, explicit CHECK/FK clauses and no quantity trigger. Strict GROUP BY/aggregate alias differences were handled with derived queries, without weakening sql_mode. MySQL 8.4 execution remains NOT VERIFIED. Actual results and upgrade.

The compatibility interlude supports XAMPP **MariaDB 10.4.32 for local development only**. Connection/capability probes and subsequent Stage 4 schema/migration/bootstrap/seed/reconciliation tests passed independently. MySQL 8.4 remains the production target; actual MySQL connection and acceptance are **pending**. Stages 6–12 now independently verify local authentication, permissions, atomic stock/opening/reversal/races, snapshots and CSV exports. See schema and Stage 4 results.

| Target | Policy | Actual evidence |
|---|---|---|
| MariaDB 10.4.32 | Explicit DB_TARGET=mariadb104-local, APP_ENV local/test, loopback host only | 40 capability assertions, 112 schema assertions and Stages 6–12 application acceptance passed; capability results, schema results |
| Oracle MySQL 8.4.x | DB_TARGET=mysql84; supported production branch | Detection policy tests only; actual connection, DDL and races pending |
| Other versions/engines | Rejected; require deliberate policy and independent verification | Untested; no support claimed |

MariaDB 10.4 maintenance ended June 2024 ([release documentation](https://mariadb.com/docs/release-notes/community-server/old-releases/release-notes-mariadb-10-4-series/what-is-mariadb-104)). Production configuration rejects this local target before connecting. MariaDB passes never count as MySQL acceptance. PHP 8.5 remains the selected runtime.

## Implemented compatibility rules

- Config validates target/environment/host. PdoFactory fetches actual VERSION() and @@version_comment; DatabasePlatform validates family and version before caching. Target/engine mismatches and wrong versions fail; MariaDB's optional 5.5.5 prefix is recognized. This is explicit support, not removal of the version guard.
- Require InnoDB, native PDO prepares, UTC sessions, strict SQL including ONLY_FULL_GROUP_BY, enabled FK checks and MariaDB CHECK checks. Connection setup restores required settings. Stock transactions remain caller-owned, using primary-key FOR UPDATE and atomic movement/audit/idempotency effects, with no quantity triggers.
- Explicit shared utf8mb4_unicode_ci for human text/category uniqueness; ascii_bin for normalized SKU, operation keys, roles and movement-type tokens; utf8mb4_bin for JSON text. Role/type checks must remain case-sensitive. Category uniqueness has case/accent and trailing-space comparison semantics. Binary VARCHAR still has padding semantics: application validation must normalize/reject identifier whitespace. Avoid MySQL-only utf8mb4_0900_*.
- Portable JSON uses explicit LONGTEXT utf8mb4_bin plus a full named CHECK (payload IS NULL OR JSON_VALID(payload)), generated by DatabasePlatform::jsonColumn. Avoid native JSON equality, JSON defaults and MySQL-only operators. CanonicalJson recursively sorts object keys, preserves list ordering and rejects floats/objects/resources; decimal values are strings. Future validation must enforce structure/bounds and reject duplicate JSON keys before canonical encoding. MariaDB's [JSON alias](https://mariadb.com/docs/server/reference/data-types/string-data-types/json) differs from MySQL's native representation.
- Use full named FOREIGN KEY (...) REFERENCES ... ON DELETE RESTRICT, positive movement quantities, nonnegative balances/prices and exact role/type checks. MariaDB 10.4 ignores column-only REFERENCES shorthand; see [CREATE TABLE](https://mariadb.com/docs/server/reference/sql-statements/data-definition/create-table). UNIQUE permits multiple NULL correction links but rejects duplicate non-NULL links. Actual domain correction self-reference and constraints passed Stage 4; reversal/stock/application behavior passed Stages 8–12 locally.
- DatabasePlatform classifies native duplicate/FK/CHECK/deadlock/lock-timeout/range errors internally. MariaDB CHECK 4025 and MySQL CHECK 3819 map consistently; future service translation retains API contracts and sanitized envelopes. Deadlock classification is code, not an actual deadlock-test pass. No authorization, HTTP routes, role response fields or API contract changed.
- Future migrations require checksummed portable DDL, explicit engines/collations/constraints and engine-aware introspection. DDL commits implicitly; never assume transactional DDL rollback. Fresh/rerun/upgrade, reconciliation, EXPLAIN, backup/restore and full domain races must run independently on each actual target.

## Actual local verification and setup adjustment

Used installed C:/xampp/mysql/bin/mysqld.exe; SELECT VERSION() returned 10.4.32-MariaDB and @@version_comment returned mariadb.org binary distribution. Provisioned separate ignored .tools/mariadb/data, loopback port 13307, private random credentials and empty bizstock_local. Existing XAMPP data/configuration and Windows services were untouched. Development account has DDL rights only on that local database; production needs separate migration/runtime privileges.

The initial native asynchronous-I/O instance hung during repeated CREATE TABLE. InnoDB status showed pending native writes/latch waits. Its forced stop left disposable system-table damage; that directory was preserved as .tools/mariadb/failed-native-aio-data and a new empty workspace instance initialized. Local configuration now uses innodb-use-native-aio=0, a [documented I/O setting](https://mariadb.com/docs/server/server-usage/storage-engines/innodb/innodb-system-variables). This workaround is inferred from the observed hang, not a claim that every XAMPP installation needs it. Durability, InnoDB and constraints remain enabled. Never apply that disposable-instance recovery procedure to an existing business database.

The suite verifies native prepares, UTC/strict modes, InnoDB, Unicode/case/space uniqueness, exact roles/types, JSON/DECIMAL/microsecond round trips, invalid JSON/roles/types/quantities/prices/overflow rejection, FK RESTRICT, actor-scoped uniqueness, NULL/non-NULL correction uniqueness, prepared-value injection resistance, rollback, stale conditional update, independent-process FOR UPDATE blocking and rejection of a competing OUT after committed balance, plus lock timeout/rollback. Probe tables are removed; no domain schema/migrations applied.

Run composer check:database for connection/session policy and composer test:database for disposable capability probes on the configured local/test database. Probes need CREATE/DROP and touch only random compat_<hex>_* tables; never use production. See setup. Actual application oversell/reversal/archive/last-Admin races, authentication/authorization/CSRF, deadlocks, migration upgrade and production MySQL evidence remain pending for their owning stages.

Stages 8–12 add no migration or engine-specific schema change. Actor/product locking, actual deadlock/timeout retries, durable JSON replay, opening stock, reversal/archive races, read-only snapshots, exact decimal totals and CSV/report date behavior now pass on this local MariaDB target. The matching MySQL 8.4 test commands are ready but have not run against MySQL. Do not infer MySQL acceptance, production HTTPS acceptance or production suitability of MariaDB 10.4 from these local passes.

# Stock integrity and safe retries

Stage 8 uses one StockMovementService for business movements and new development seeds. AtomicWrite owns the transaction, locks/rereads the active authorized actor/version/forced flag, and retries entire transactions at most three times for actual deadlock/lock timeout (short jitter; exhausted retries return 503/Retry-After). Actor locking serializes same-actor operation reservations. OperationRepository enforces actor/key uniqueness across operation kinds, canonical normalized payload hashes and durable original response snapshots. A changed payload/kind returns 409. Replays recheck current authorization and never change stock; their returned balance is the original snapshot, so clients must reload live availability.

Normal movements capture current database price/time/actor. Full Admin-only reversals derive original product, opposite type, full quantity and captured price, require a reason, reject reversals of reversals, duplicates, insufficient balance and archived products. Product rows are locked before availability/version checks and append/update; current locking reads plus unique correction links resolve parallel reversals. All errors roll back movement, cached balance/version and reservation together. History queries never write records or expose request hashes/keys. No edit/delete history API and no quantity triggers.

recordInTransaction/appendInTransaction are internal caller-owned primitives: a trusted caller supplies the locked authorized actor and owns the outer transaction. They never start/commit nested work. Stage 9 zero-product creation reserves one product-create key, append optional opening IN through the same writer, audit and complete its durable result in that transaction. Seed accounts become forced-change before their transaction is visible; installed seeds/accounts are never rewritten.

The pre-Stage-13 review independently reruns **49** stock assertions, adding failure after movement INSERT during balance UPDATE, successful reuse of the rolled-back key, concurrent changed-payload conflicts, required reversal reasons, insufficient/archived reversal refusals, original-row immutability and direct Staff reversal/DELETE denial. The original verification count below is historical. All tests use disposable data; installed balances/credentials are preserved.

Stage 8 verification: 33 actual MariaDB assertions include IN/OUT, semantic replay, changed-payload conflict, forbidden overrides/roles, reversal price/link/race, rollback, insufficient/archived/overflow, separate-process competing OUT and duplicate requests, a real InnoDB deadlock/retry, three actual timeout attempts, and both orderings of a shared-lock archive protocol probe. Real transaction/history HTTP and immutable-method/Viewer refusal pass. Read-only reconciliation remains shared and balances all test records. Stage 4's 112 schema/bootstrap/seed/reconciliation assertions pass with the shared writer. Stage 9 subsequently verified both actual product archive/movement race orderings. Stage 10 and final integration verified browser lost-response retries, double confirmation and stale-stock rejection. MySQL 8.4 and production HTTPS remain pending; MariaDB is local only.

## Current Workflow Contracts

# Audit Phases 3–5: implementation and operator upgrade

Implemented and verified on disposable local MariaDB fixtures on 2026-11-14. **Current installed operation: 005-007 applied with verified backup/restore and preservation; application running after the owner confirmed newer sign-in activity and final checks passed.** See the dated execution record for the temporary stop, accepted authentication activity and successful continuation. The implementation checkpoint and procedure below retain historical context; statements that installation remains 004 describe that earlier checkpoint. No production target was used, deployed or pushed.

## Delivered scope and compatibility

### Phase 3

- Users, Categories and Suppliers have dedicated `edit_version` revisions. Updated forms send the loaded `expected_edit_version`; stale writes return 409 `STALE_EDIT`, retain ordinary entered values and offer explicit reload/review. Password fields still clear according to the existing security policy. The security singleton/current actor locks, last-Admin protection and atomic audits remain. Own profile/password/photo writers advance the relevant user edit revision too. Login telemetry does not invalidate a metadata editor.
- Compatibility transition: `/api/v1` still accepts older edits without `expected_edit_version`; these retain legacy last-writer behavior. No cutoff/deprecation date is invented. Removing that compatibility requires a separately approved/versioned contract. All current first-party edit/deactivate/reset forms send revisions. Legacy callers are explicitly less protected against stale editors.
- `/api/v1/history/actors` is bounded/paginated Admin/Staff lookup of movement actors only, including inactive historical actors. It returns only `user_id` and current `full_name`; Staff never gets `/users` access. Suggestions do not enumerate all accounts.
- Ordinary movements accept controlled direction-compatible reasons, optional `reference_number` (100 characters), `party_text` (150), and existing notes. Updated ordinary forms require a reason. IN: purchase receipt/customer return/other receipt. OUT: sale-release/supplier return/damage-write-off/internal use/other release. Damage removes usable stock; no quarantine balance. Returns are ordinary movements, not mistake reversals.
- Legacy ordinary payloads may omit context; absent keys stay absent in canonical fingerprints. Historical reasons remain NULL/“Unspecified.” Creation/opening/reversal semantics and stored response JSON are retained. New system kinds distinguish opening, ordinary, reversal and count adjustment without accepting those kinds from public movement bodies.
- Explicit Admin restore requires product expected version, product lock, reference validation and atomic audit. ID/SKU/image/history are retained; stock archive eligibility is unchanged.
- Nullable successful-login time is written inside the successful authentication transaction, after password/account recheck and before issuing a new authenticated session. Failed credentials do not change it. Tracking-write failure rolls back and fails closed with no authenticated session; it is not silently ignored. Users/Account label Manila time and unknown dates “Not recorded.”
- Every Admin Users edit, including name-only changes, still revokes target sessions. Own-profile name edits still keep sessions. Individual sessions were not implemented.

### Phase 4

- Integer units: Unspecified, pieces, boxes, whole kilograms, whole litres, whole metres, pairs and sets. No fractions/conversions or simultaneous pack/base units. Old products default to Unspecified; old movement unit context remains NULL. Legacy create payloads default to Unspecified without changing their request fingerprint. New creation may specify a unit.
- Admin explicitly classifies an unspecified product via `/products/{id}/unit` with expected version and audit. Established units cannot be changed casually, even at zero. Classification does not relabel old movements. New normal movements capture the locked product's unit; reversals preserve the original movement's captured unit, including unknown.
- `stock_revision` advances with every shared stock append and relevant archive/restore/unit eligibility mutation. Metadata edits unrelated to stock do not masquerade as stock changes.
- Dashboard shows active quantities grouped by unit, including Unspecified. Legacy `total_units` and gross `activity` remain in the API for compatibility, but the old mixed-unit total/gross chart is not presented as meaningful operational activity. The UI uses unit-aware operational summaries with the existing 7/30-day shortcuts and a link to bounded custom-date analytics.
- `/analytics` supplies top outgoing products (net OUT per product), product/current-category summaries, captured-unit totals and no-operational-movement products. Custom dates must both be supplied, inclusive Manila days, maximum 366. Quantities/aggregates use exact integer/DECIMAL arithmetic; no accounting claim.
- Reversals offset the **original direction at the reversal timestamp**: OUT 5 on Nov 1 and its reversal on Nov 8 contribute OUT 5 and OUT −5 to their respective periods, with zero combined OUT. Opening stock, its reversals and physical-count adjustments/their reversals are excluded. No movement means no qualifying event, not merely a zero net sum; products created after period end are excluded. Category is current assignment, never invented movement-time category/supplier attribution.
- Historical classification limit: trusted product-create operation links identify old openings, and original legacy OUT is operational. An old IN without a recorded kind or trusted opening link is ambiguous; notes/request-key wording alone are not used to invent a classification. Such events are excluded and counted as `unclassified_events`, with a warning that results are incomplete. Products with ambiguous period activity are conservatively excluded from “no movement.” Resolving that history requires reliable evidence and separately reviewed classification; no ledger row is backfilled.
- Product/category summaries keep unknown and known captured unit groups separate. Top ranking is per product, never a total across products; if a product's qualifying history mixes known/unknown contexts, its ranking's unit label is Unspecified rather than inventing old units. History retains the individual contexts.
- Existing CSV columns/order, formula protection and 10,000-row/16-MiB limits remain. Explicit `format=detailed_json` downloads `bizstock.report.v2`: the standard API envelope contains machine-readable report, effective filters, snapshot, timezone/timestamp/unit meaning, scope and all matching items. Ignored page/page-size are omitted from filter context. No CSV metadata rows were added. Screen/current-page print shows unit context; all-matching detailed export is separately labeled. Full-report printing remains deferred.

### Phase 5

- `/stock-counts` list/detail/discrepancy entry and review: Staff/Admin can create/enter/submit, explicitly return submitted counts to draft, or cancel draft/submitted counts. Only Admin approves; Viewer is denied at page/API level. Approved/cancelled records cannot be silently edited or reopened.
- At most 100 lines per count. Each retains product ID, SKU/name snapshot, unit, expected quantity/revision, counted quantity, reason and adjustment link; discrepancy is derived from those recorded values. New entries/recounts verify the displayed stock revision under lock. Normal draft line edits retain the existing baseline. Nonzero discrepancy requires a reason.
- Approval rechecks the current actor, locks the count and all products in ascending ID order, and validates every baseline before posting anything. Changed stock, even if it returned to the same quantity, changed unit/eligibility or archive invalidates approval. No approval-time rebasing or partially approved count.
- The shared stock writer appends positive-quantity adjustment movements; zero discrepancies produce none. State, all adjustment links, audit and durable actor-scoped operation replay commit together. A lost response retries the unchanged approval key/payload. Another key/approver cannot approve it twice. History links adjustments back to the count. Cancelling a count never deletes history or reverses posted stock.

## Migrations and access paths

Code entry points: [StockMovementService](../src/Services/StockMovementService.php), [StockCountService](../src/Services/StockCountService.php), [StockCountRepository](../src/Repositories/StockCountRepository.php), [StockCountController](../src/Http/Controllers/StockCountController.php), [AnalyticsService](../src/Services/AnalyticsService.php), [AnalyticsRepository](../src/Repositories/AnalyticsRepository.php), [HistoryActorRepository](../src/Repositories/HistoryActorRepository.php), existing Users/lookup/auth/product services and repositories, shared/page JavaScript/templates, [OpenAPI](openapi.yaml) and the read-only [schema check](../bin/check-schema.php). Focused fixtures: [Phase 3](../tests/integration/phase3.php), [Phase 4](../tests/integration/phase4.php), [Phase 5](../tests/integration/phase5.php).

| Migration | Additions / historical handling |
|---|---|
| [005_edit_and_movement_context.sql](../database/migrations/005_edit_and_movement_context.sql) | Three edit counters default 1; nullable login time/context; binary controlled kind/reason checks; reason/date index. No historical movement rewrite. |
| [006_integer_units.sql](../database/migrations/006_integer_units.sql) | Product unit defaults Unspecified; stock revision defaults 1; transaction unit remains NULL historically; controlled-unit checks and unit/active index. |
| [007_physical_counts.sql](../database/migrations/007_physical_counts.sql) | Empty header/line tables with RESTRICT references, positive revisions, nonnegative quantities, required discrepancy reason, exact state/unit checks, unique adjustment link and supporting indexes. No counts seeded. |

Old migration files/checksums are unchanged. Each boundary is tested against populated disposable prior schemas; final fresh install/rerun is tested too. SQL follows the shared InnoDB/utf8mb4/ascii-bin/CHECK policy. Actual reason/date EXPLAIN demonstrates index eligibility; count-line reads use their deterministic primary path. Actor lookup reuses the existing transaction actor index; exact ID updates need no revision-only index. Tiny-fixture plans are not a volume/performance benchmark. MySQL 8.4 execution remains unverified.

Runtime privileges additionally require schema-scoped SELECT and INSERT/UPDATE on `stock_counts` and `stock_count_lines`, retaining the existing lock-read privilege policy. Do not grant UPDATE/DELETE on transaction history or DELETE on audits. The native disposable backup/restore/grant rehearsal includes populated count records and the least-privilege count workflow.

## Deployment

The existing Vercel project bizstock in USPF uses Hobby, remote PHP/Apache Container builds in iad1, and the existing Enzonic Free MySQL 8.4 database. Only public/ is web accessible. No tunnel or local service is part of the hosted request path. Preserve Dockerfile, .dockerignore, vercel.json and bin/start-vercel.sh. Builds/startup never migrate, seed or create accounts.

Keep APP_ENV, APP_BASE_PATH, APP_PROXY_MODE, SESSION_DRIVER, IMAGE_DRIVER, APP_STREAM_RESPONSES, APP_LOG_PATH, DB_TARGET, DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASSWORD, DB_TLS_CA and optional DB_TLS_CA_PEM configured privately. Use production/mysql84 with database-backed sessions/images, verified TLS and explicit Vercel proxy handling. Preview diagnostics APP_PERF_TRACE and APP_DB_TIMING stay off in production. Actual secret values never belong in source, logs or documentation.

GitHub branch deploy/vercel-school-demo is the authorized deployment branch. The project build-ignore command checks .dockerignore, Dockerfile, vercel.json, composer manifests, bin, config, database, public, src and templates. Docs/tests/agent-only cleanup must skip builds. GitHub main remains the Vercel production branch, and vercel.json only enables deployment from the demonstration branch. Verify actual settings before each push.

Review all unpublished commits for secrets, commit named reviewed files and push without force. Runtime/build changes require a Ready Preview tied to the intended Git SHA, functional/security/TLS/persistence acceptance and explicit promotion. Never promote a documentation cleanup. Use vercel.cmd inspect and project inspect read-only to establish deployment state. For authorized rollback, verify the retained prior deployment then use vercel.cmd promote with its URL and --scope uspf; do not roll back database data or migrations.

The schema-wide cloud writer remains an accepted temporary exception for synthetic school-demo data only; normal business-production least privilege remains unresolved. Protect DPAPI-encrypted handoffs under private var and the same Windows account. Keep existing demo passwords, CA files and environment configuration untouched. Vercel Hobby and existing Enzonic Free must remain at PHP 0.00 with no trials, paid features or new resources.

## Security

# Stage 6 authentication

Implemented: GET /api/v1/auth/csrf, POST /auth/login, POST /auth/logout, GET /auth/me and PATCH /account/password (all under /api/v1). The real /login and /account screens use shared components and the browser API client. Root links to them. Local /preview screens remain explicitly isolated fixtures; they do not authenticate.

Fetch the CSRF bootstrap before login; send X-CSRF-Token on every mutation, including login and logout. CSRF is session-bound, constant-time compared, and rotated with the session ID after login/password changes. Logout permits an empty body or an empty JSON object, destroys the server session and expires its cookie. No public signup, JWT, CORS allowance or browser storage of credentials/tokens. Identity responses use a positive field projection and never contain hashes or session_version. UTC timestamps retain microseconds.

Usernames are ASCII, trimmed/lowercased and bounded to 50 characters. Invalid username/password, missing user and inactive account return the same 401 INVALID_CREDENTIALS. Supplied passwords are never trimmed. New passwords reuse PasswordPolicy: valid UTF-8, 12–72 bytes, no NUL or all-whitespace input; current password required and replacement must differ. PHP PASSWORD_DEFAULT hashes and password_verify implement credential checks. Password change locks/rechecks the user and atomically updates hash, version, forced-change flag and a metadata-only audit. An audit failure rolls back the change. The current session rotates and retains its original absolute deadline; all other sessions fail their next protected request.

Private PHP file sessions live in var/sessions/<environment/database/base-path SHA-256>/ outside public/. Use private filesystem ownership/ACLs; one local filesystem is suitable for this single-node application. Multi-node hosting requires deliberate shared session storage, not uncoordinated node-local files. PHP strict mode, cookie-only IDs, no URL rewriting, HttpOnly, SameSite=Lax and base-scoped session cookies are enforced. Production additionally requires direct HTTPS and Secure; untrusted forwarded-protocol headers are ignored. TLS/proxy/hosting integration remains Stage 15 verification. Only local/test may use HTTP cookies. Every response is no-store; account names and metadata are HTML escaped and scripts use textContent.

SESSION_IDLE_SECONDS defaults to 1800 (30 minutes); SESSION_ABSOLUTE_SECONDS to 28800 (8 hours). Inactivity or absolute deadline expires access at the boundary. Protected requests refresh idle time, never the absolute deadline. Config requires idle 300–86400 seconds in local/production (test minimum 1), absolute >= idle and <=604800. Session file garbage collection is housekeeping, not the security expiry mechanism. Current active status, role and session_version are read from MariaDB on every protected request; do not trust role flags in the browser or session.

Database-backed fixed-window throttles consume every syntactically valid, CSRF-valid login attempt (including successes): 5 per normalized account and 30 per REMOTE_ADDR in 5 minutes. Password changes have independent account/peer buckets with the same bounds. Hash keys contain no plaintext username/IP/password. Bucket insert/lock/reset/increment happens in a transaction with consistent peer-before-account locking; blocked peers cannot create extra account buckets. Limits survive workers/restarts and return 429 with Retry-After. A client cannot evade peer limits through X-Forwarded-For. Invalid CSRF does not consume credential attempts. Account-wide throttling trades availability under deliberate lockout attacks for bounded guessing; production monitoring/recovery is later operational work.

Forced-change accounts can only change their own password or log out; necessary CSRF bootstrap and the protected account page remain available. /auth/me and all business APIs return PASSWORD_CHANGE_REQUIRED until changed. Initial owner/development credentials require this flow. Admin reset/emergency recovery and last-Admin management remain Stage 13, not implemented by this stage.

Reusable authorization gates cover every planned business operation with the requirements matrix. Viewer cannot access suppliers/history/reports/users/audit or any business write; Staff cannot manage metadata/lookups/users or reverse movements. Viewer price sorting and supplier filtering fail with generic 403. Positive product/category serializers exclude hidden fields and nested extras. Stage 7 category/supplier handlers are now real; remaining business handlers are planned, returning 404 for authorized requests and 401/403 for denied requests, never simulated success. Later feature stages must use these policies and test real response/query parity.

Verification: composer test:auth creates a uniquely named disposable database on the configured loopback engine, migrates it, runs actual HTTP/API and installed Chrome checks, then drops only its own database and sessions. Private test administrator credentials are inherited from the isolated MariaDB configuration or TEST_DB_ADMIN_USER/TEST_DB_ADMIN_PASSWORD. Tests do not alter installed users, development credential files or stock. MariaDB 10.4.32 local passed independently; MySQL 8.4 and production TLS/host verification remain pending. See progress.md for counts and commands.

# Sidebar and secure images — 2026-10-12

This owner-authorized extension supersedes the blueprint's image-upload exclusion only for own-account profile photos and one Admin-managed product image. Camera capture remains excluded. No accounts were reset, credentials printed, stock logic changed or application deployed.

Desktop navigation switches between full labels and an icon rail using a keyboard-accessible button. Rail links retain accessible names and show hover/focus tooltips. Only `bizstock.sidebar` (full/compact) is stored locally; no account, credential or inventory state is stored there. Mobile retains full navigation in the existing dismissible focus-trapped drawer, with inert background, Escape/backdrop/close dismissal and focus restoration. Tables scroll within their existing regions as the workspace expands.

Account has an independent photo form; initials remain the default and return after removal. Header and Account use the same authenticated photo endpoint. Admin can manage an image on an existing product's edit page; save a new product first, then edit it. Product details display a larger image. Inventory starts in table view, with optional thumbnails and neutral placeholders. Card view uses the same loaded page, filters, sorting, pagination, quantities and role-filtered price/actions. Switching view does not issue stock writes.

## Server and contracts

Migration `004_private_images.sql` adds nullable, private generated-filename references to users and products. Existing rows default to no image. Ten tables remain; four tracked migrations. Existing migration files are unchanged. New safe projections expose only `has_image`, never filenames, source names, storage paths or image contents.

`ImageController` handles HTTP/authentication/CSRF; `ImageService` validates, processes and coordinates transactions; `ImageRepository` owns prepared SQL. The existing PDO factory, session manager, AtomicWrite and audit repository are reused. Forced-change sessions cannot access photos. `GET/POST/DELETE /api/v1/account/photo` operates only on the current user. `GET /api/v1/products/{id}/image` allows authenticated Admin/Staff/Viewer, including archived product reads; its POST/DELETE require Admin and an active product. There is no endpoint for another user's profile photo. All mutations require CSRF.

Multipart POST accepts one `image` file and no extra fields. Actual Fileinfo MIME, dimensions and GD decoding must agree with a supported JPEG/PNG/WebP image. SVG, non-images, truncated files, PHP/script payloads, upload errors, files above 2 MiB and dimensions above 2048 × 2048 are rejected. Client MIME/filename are not trusted. A fresh GD canvas is re-encoded as WebP (maximum 512 pixels for profile / 1024 for product); source metadata and trailing content are discarded. Animated inputs become a static image; EXIF orientation is not applied. Files use cryptographically generated names and exclusive creation, never a client path.

Private files live under `var/uploads/<SHA256(environment|database)>/`. Controlled GET responses use `image/webp`, `nosniff`, `private, no-store` and server request IDs. There is no public upload directory. Runtime identity needs private filesystem access; use OS ACLs on Windows and restrictive ownership/modes on Linux. Image contents and filenames are absent from audit events: only old/new presence flags, actor, entity and request ID are recorded.

Replacement locks the current actor and owner, updates its reference and audit atomically, commits, then removes the former file. Failed DB/audit writes remove the staged file. Independent concurrent replacements retain exactly the current image. Image changes serialize with product archive/movement locks but do not alter quantity, movement history or metadata version; metadata edits never overwrite the image column. Last image writer wins. There is no durable image-upload idempotency-key guarantee or automatic retry; after a network interruption, reload to inspect the current photo. Product creation/opening-stock retry contracts are unchanged.

## Setup, backup and recovery

Enable PHP GD **with WebP read/write support** and Fileinfo in the selected PHP 8.5 runtime, then restart its web process. Composer requires both extensions; run runtime/platform checks. Keep `upload_max_filesize` at least 2M and `post_max_size` at least 8M. The app still enforces its own lower file bound. Run the usual private backup, `php bin/migrate.php`, then a safe rerun and stock reconciliation. Do not change the public document root or expose `var/`.

A database dump alone now omits photo files. During a maintenance window stop HTTP mutations, capture the transactional DB backup **and the matching private image directory**, record checksums and protect both as user data. Restore them together to a separate empty target and verify controlled image reads before reopening traffic. If environment/database name changes, copy files into the new SHA256 namespace; DB references contain only basenames. Keep a pre-upgrade code/database/files backup. Prefer a forward fix; rolling back application code must retain additive columns and private files. Never delete an image namespace belonging to another database.

A crash between file creation and DB commit can leave an unreferenced file, or a crash after commit can leave the former file. There is no automatic garbage collector. Under maintenance, compare generated basenames against both image columns, retain referenced files, and delete only verified unreferenced regular files in the exact namespace after a 24-hour safety window. Never follow symlinks, delete a directory recursively from an unchecked path or log file contents. Production backup/restore of uploaded files, OS ACLs and hosted decoder capabilities remain release checks until tested there.

## Local login

All roles use [the same login page](http://127.0.0.1:8080/login). Confirmed active local usernames are `dev_admin` (Admin), `dev_staff` (Staff) and `dev_viewer` (Viewer). Initial development credentials are stored privately in `var/development-credentials.json`, outside `public/`, ignored by Git. Open that file privately on this computer; do not share it or add it to documentation/screenshots.

An initial password stops working after a user changes it; the private seed file is an initial record, not a current-password store. Use the password you last chose. If forgotten, ask an existing Admin for the documented secure password-reset process; trusted emergency CLI recovery is reserved for loss of all Admin access. Reset forces a password change and revokes sessions. This task did not reset or rotate any account. The five-minute rate limit remains enforced.

## Evidence and pending targets

Actual local MariaDB/HTTP acceptance and Chrome evidence are recorded in progress/test-plan. Tests use disposable databases, random test passwords and isolated storage namespaces. Screenshots use test identities and inventory: responsive gallery. MySQL 8.4, production HTTPS, deployed storage/backup permissions and actual participant/manual assistive-technology testing remain pending; MariaDB 10.4.32 remains local development only.

The product has_image field is additive and optional in OpenAPI: immutable product-create replies committed before this migration retain their exact original payload. Fresh listing/detail projections include the flag. No stored operation replies are rewritten.

# Admin accounts, resets and audit

Stage 13 implements all six formerly planned operations: GET/POST users, PATCH/DELETE users/{id}, POST users/{id}/password-reset and GET audit-events. Admin only, current session required; all writes require CSRF. No public signup. `/users` and `/audit-events` share the live shell, components, client, pagination, search, errors and dialogs.

Create uses a unique trimmed lowercase ASCII username, bounded full name, exact role and existing 12–72 UTF-8 byte password policy. Passwords are hash-only, never returned or audited. Owner enters a temporary secret and manually delivers it privately; no email is sent. Creation/reset requires next-login password change. Every edit/reset/deactivation increments session_version and revokes earlier sessions, including self-edits; log in again when editing your own account. Reactivation retains the account and history.

UserService acquires security_locks row 1 before actor/target user locks, using AtomicWrite's optional security lock and bounded retries. It rechecks active Admin/session/forced flags under lock. Deactivating/demoting the final active Admin returns 409 LAST_ADMIN. All domain changes and safe audit values commit together. Password-change and stock services retain their existing lock/transaction behavior. No migration changed.

The audit log is append-only, Admin-only, with bounded sorting/pagination and entity/actor/Manila date filters. Details show safe before/after, request ID and UTC stored timestamps displayed in Manila. Historic actors and products are retained. Password/hash/session tokens never appear. Audit insertion failure rolls back account writes.

Emergency recovery is a trusted operator CLI, not an HTTP bypass or initial bootstrap. Recover an **existing** account by ID; it becomes active Admin with a new hash, forced change and revoked sessions. A reason and safe `admin.emergency_recovery` event commit together under the sentinel lock. Use `bin/recover-admin.ps1 -UserId ID -Reason 'Operator recovery reason'` for hidden double password entry, or `php bin/recover-admin.php ID 'Reason' --password-stdin` through a private stdin channel. Never put passwords in arguments/history; restrict CLI/database/secret-file access. Do not use installed development accounts for tests.

Actual local acceptance: **37 DB/API assertions**, **21 Chrome checks**, seven clean axe scans; current authentication regression **334 API/security + 25 Chrome** also passed. Tests cover canonical duplicates/validation, denied roles/pages/CSRF, reset/restricted/change flow, revoked role/deactivation sessions, audit rollback, two independent contenders leaving one active Admin, stdin CLI recovery, safe audits and reload persistence. MariaDB 10.4.32 local only; MySQL 8.4 and production HTTPS pending.

## Current Performance

# Performance baseline and comparisons

The Phase 2 section is the current verified baseline for the separate Stitch redesign. Earlier phase results are retained for comparison. Recorded release checks are historical evidence, not a fresh deployment verification.


<a id="phase-2-current-baseline"></a>

## BizStock performance Phase 2 and loading feedback

Published at https://bizstock-liart.vercel.app. Runtime source: `11977cd621e4130755dd17233a3b6e93b297f51b`; production deployment: `dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj`. The commit containing this report may be documentation/test-only; the deployed runtime source is recorded explicitly. Full sanitized measurements and execution record.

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

## Latest Verified Release

Production runtime 11977cd621e4130755dd17233a3b6e93b297f51b, deployment dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj, public URL https://bizstock-liart.vercel.app. Read-only CLI inspection during cleanup confirmed Ready. Rollback dpl_sK721zNwCqwW8rEiF9obEin18xZk remains the recorded prior release. Historical acceptance is retained in evidence/latest-verification.json; it is not a new cloud write test.

## Recovery

Active local MariaDB storage is .tools/mariadb/recovered-data-20261208 on loopback 13307; server.ini and the running server must agree. Preserve it completely. Preserve the October recovery package and December permissions-repair offline package: corruption recurrence and exact historic grant-row equality remain unresolved. Never delete individual database files. December repair notes and all uncommitted original repair files are protected from consolidation.

Use bin/backup-database.php with the same-engine native mysqldump executable and a private new output path. Keep .env, private credentials, uploads, schema migration metadata and SHA-256 manifests alongside a complete recovery package, outside Git and public/. Restore only into a new empty isolated target using bin/restore-database.php; verify all canonical table rows, account hashes, applied migration checksums, CHECK TABLE and reconciliation before relying on a backup. Freeze writers and authenticate server shutdown before copying engine storage; never replace live files. Deployment rollback changes code only and must not discard newer data. DPAPI handoffs require the original Windows account/machine.

The original checkout docs/operations/2026-12-08-local-database-repair.md records the latest repair and its limits.

## Project Structure

Required directories: .github (manual CI), .tools (private runtimes, active worktree and recovery), bin (maintenance), config, database/migrations, public (web root/assets), src (HTTP/services/repositories), templates, tests (regressions/browser), vendor (locked PHP dependencies), var (private runtime storage).

Retained separate documentation: openapi.yaml is consumed by the contract generator/tests; asset-licenses.md retains attribution. Original uncommitted repair records remain protected. Evidence fixtures required by tests belong under tests; generated test captures belong in ignored var/test-output, not tracked documentation.

## Verification and Known Limitations

Run composer validate --strict, composer check, node tests/openapi.cjs, node tests/api-client.cjs, node tests/release-docs.cjs and bin/assets.php. Meaningful database tests include stage6 (authentication), stage8 (atomic stock/concurrency), stage9-15, phase3-5, images, permissions and the full business flow. Hosted source also has cloud-persistence.php, performance-sessions.php and initial-page-data.php; the last runs actual animation/reduced-motion/browser assertions. Run MySQL 8.4 and local-only MariaDB 10.4.32 separately on real isolated test targets. Never use production for destructive fixtures. Browser performance.cjs requires explicit write authorization and must not be run on cloud for this cleanup.

Manual assistive-technology/participant/device acceptance, provider quota limits, performance targets and normal-production least-privilege requirements remain open. The cloud writer is a temporary synthetic-data school-demo exception; it can alter the schema, so application authorization cannot eliminate its residual risk. Keep Vercel Hobby and existing Enzonic Free at PHP 0.00; no paid features, resources or trials. No new cloud records are authorized by this cleanup. Results under historical in evidence are preserved previous results, never newly executed passes.

| ID | Requirement and measurable acceptance criterion | Owner stages |
|---|---|---|
| REQ-01 | Modular monolith uses PHP/PDO/MySQL/InnoDB, HTML/CSS/vanilla JS/Bootstrap and Composer; clean setup renders with only public/ exposed; actual supported runtime versions and MySQL versus MariaDB are recorded. | 2,15 |
| REQ-02 | Same-origin cookie login/logout/me/CSRF and account password change work; hash/verify passwords, regenerate session ID, enforce inactivity/absolute expiry, persistent rate limits, Secure/HttpOnly/SameSite production cookies, CSRF even on login/logout, output escaping and authenticated no-cache responses. Wrong password, expiry, invalid CSRF and inactive accounts fail safely. No public signup or browser token storage. | 6 |
| REQ-03 | Every matrix cell passes direct API authorization and response-field checks; current active status, role and session_version checked on each protected request; Staff can read all business history, Viewer cannot retrieve prices/suppliers/history even through filters or errors. | 5,6,7,9,11,12,13 |
| REQ-04 | Admin creates/edits/deactivates users with unique usernames and strong passwords; two concurrent changes cannot remove the last active Admin; historic actor references survive. | 4,13 |
| REQ-05 | Admin reset and CLI emergency-owner recovery invalidate prior sessions, force next-login password change and audit safely. Forced-reset sessions permit password change and logout only; initial password delivery is manual, no unauthorized email. | 6,13 |
| REQ-06 | Admin manages categories/suppliers; category names unique, bounded names, nullable valid supplier email. Referenced deletion fails until reassignment, including archived references; no cascading history deletion. | 4,7 |
| REQ-07 | Products have required category/primary supplier, unique normalized SKU, name, optional description/location, nonnegative decimal price/threshold, quantity and active/version fields. Name may repeat; SKU cannot change after any movement. Invalid values/FKs/duplicates fail. | 4,9 |
| REQ-08 | Product creation starts at zero; opening IN and product/audit/idempotency records commit together or all roll back. Replaying creation returns the same result without another product/opening movement. Ordinary PATCH rejects quantity. | 8,9 |
| REQ-09 | Metadata update requires expected version; competing stale edits return 409; successful changes increment version and insert atomic safe audit events. | 9 |
| REQ-10 | Archive is soft deletion at zero only; archive and movement share product locks so either serialization order remains safe. Archived products reject all new movements; historical rows remain readable. | 8,9 |
| REQ-11 | One service atomically records positive integer IN/OUT and updates stock; rejects insufficient stock, inactive actor/product, invalid type and overflow; actor/price/time are server-derived. Two connections cannot oversell; failure rolls back; no second quantity trigger. | 8 |
| REQ-12 | Actor-scoped operation keys, canonical payload fingerprint and durable replay result protect movements and product creation; same key/different payload returns 409; concurrent identical retries change stock once; deadlock retries bounded. | 4,8,9,10 |
| REQ-13 | Admin-only full reversal creates immutable opposite-type/same-product/same-quantity movement at original unit_price with required reason and unique original link. Repeat reversal, insufficient balance and archived product fail; both rows persist. Fresh corrected movement is separate. | 4,8,10 |
| REQ-14 | Append-only movements have no edit/delete route/UI. History supports bounded product/type/actor/date filters, immutable detail, price snapshot and correction links, retaining inactive actors/archived products. | 8,10 |
| REQ-15 | Append-only audit events record actor/action/entity, safe before/after, UTC timestamp and request ID for metadata, archives, account/role changes and resets. Audit failure rolls back domain write; secrets never stored; Admin-only paginated viewing. | 4,7,9,13 |
| REQ-16 | Read-only reconciliation compares every cached product quantity to SUM(IN)-SUM(OUT), including zero-movement/archived products; drift reports discrepancy and nonzero exit; no automatic repair. Seed balances reconcile. | 4,8 |
| REQ-17 | Product list/detail persist across reload, paginate/search/sort/filter category/status/active state; supplier filter available only to permitted roles. UI uses grouped forms, relational selectors, separate quantity/threshold, unsaved-change warning and clear errors. | 9 |
| REQ-18 | Single-product movement screen shows searchable selector, IN/OUT, available quantity, note/reference, confirmation and Admin correction mode. Pending buttons disable; uncertain network retry retains key; authoritative stock refreshes on success/conflict. Double click/reconnect/stale stock checks pass. | 10 |
| REQ-19 | Dashboard active product count, active total units and active low-stock list/count agree with inventory; low means quantity <= threshold including zero, archived excluded. Recent movements role-restricted; refreshed after mutation/revisit/manual refresh with timestamp. | 11 |
| REQ-20 | Admin/Staff inventory report describes current active stock and snapshot time; history includes archived products/inactive users. JSON/screen/CSV share filters; transaction reference values use captured price, never revenue/profit/accounting valuation. Print view works. | 12 |
| REQ-21 | PHP currency, integer quantities and decimal JSON strings consistent; DB timestamps UTC, display/report dates Asia/Manila. Inclusive date selection becomes UTC half-open range; boundary tests pass; decimal arithmetic avoids floats. | 2,5,8,12 |
| REQ-22 | CSV quotes/escapes correctly, neutralizes formula injection in text, respects permission/filter parity and bounds or streams large exports with documented limits. Viewer export denied. | 12 |
| REQ-23 | Versioned /api/v1 routes follow blueprint section 6, success {data,meta}, structured errors with request_id, documented status codes, pagination/sort/filter allowlists, decimal/timestamp schemas and cookie/CSRF/idempotency semantics. CSV has download headers; OpenAPI matches implemented endpoints. | 5 and each feature stage |
| REQ-24 | Prepared SQL, allowlisted fields/order, bounded payloads/pages/numerics, validation and generic internal errors prevent SQL/API abuse; malformed/direct unauthorized requests tested. Minimal health exposes no secrets; readiness is restricted. | 2,5,6,8,15 |
| REQ-25 | InnoDB/utf8mb4, named checks/FKs/uniques, RESTRICT references and access-pattern indexes enforce schema; constraints verified on actual engine. Tracked additive migrations rerun safely and upgrade disposable existing data; applied migrations unchanged; secure CLI Admin bootstrap and development-only consistent seeds. | 4 |
| REQ-26 | Shared tokens/components/client follow blueprint section 4 screen compositions and palette/type/spacing/status/motion values; neutral sidebar, compact dashboard, inventory/form/history/reports/users/lookups/audit/login/account. No dead controls, demo role switch, invented metrics or production fixtures/localStorage persistence. | 3 and feature stages |
| REQ-27 | WCAG 2.2 AA target: keyboard, visible/unobscured focus, dialog/drawer focus, contrast, labels, announced errors/status, targets and reduced motion. Screens at 360/768/1440 and intermediate widths retain actions without whole-page clipping; long tables/names tested. | 3,14 |
| REQ-28 | Every screen covers loading/empty/error/populated/permission-limited states; shared button variants cover normal/hover/focus/disabled/busy. Stage 3 screenshots of shell/login/dashboard/inventory/form reviewed and material defects fixed before expansion; final drift review documented. | 3,14 |
| REQ-29 | Locked dependencies, env documentation and real-database CI support syntax/unit/integration/browser checks. End-to-end Admin setup/opening stock → Staff IN/OUT → Viewer availability → alerts/history/export passes, including concurrency/rollback/retry/price/fresh-install checks. Requirement IDs map to actual evidence. | 2,14,15 |
| REQ-30 | User-testing scripts cover owner/staff/viewer tasks with time/errors/completion and improvement log; actual sessions reported honestly, pending feedback never fabricated. | 14 |
| REQ-31 | Runbook/user guide document selected host or unresolved choice, HTTPS/public document root, env/privileges/session storage/writable paths/protected logs, backups/retention/restore/monitoring/dependency updates and migration-safe rollback. Disposable clean install and backup restore rehearsed. | 15 |
| REQ-32 | Only authorized selected target deployed; release/checks/runtime/backup verified first, secure secrets/owner bootstrap, no demo data. Real role/product/stock/report/denied endpoint/persistence/health/cookie/internal-file checks recorded with URL/commit/migrations and cleanup policy; critical failure uses rollback. | 16 |
| REQ-33 | Audit gap register after every stage and release; all required blockers close with regression evidence. Improvements preserve data and /api/v1 or document version change; migrations/schema/services/validation/contracts/UI/tests updated together. Only requested stage executed. | 1–16 |

## Maintenance

Update this document and evidence/latest-verification.json for future work. Keep only the current implementation, maintained tests, useful benchmark comparisons, mandatory licenses and verified recovery resources. Git preserves superseded source/design history. Do not retain phase-specific reports, obsolete screenshots/viewers, one-time patch scripts or duplicate diagnostics. Use ignored var/test-output for generated captures/results and remove successful task output. Keep meaningful raw performance samples private when appropriate; never publish secrets, session contents, backups, actual environment values or credential handoffs.

Before cleanup, trace actual dependencies; remove obsolete groups together. Preserve unrelated work, migration history, active data, uploads, required tools and the last verified recovery package. Resolve deletion paths inside this checkout and reject links/junctions. Commit only reviewed named changes on deploy/vercel-school-demo; preserve main/dev and never force-push. Inspect every unpublished commit for secrets. Verify the Vercel build-ignore rule before pushing; cleanup must not redeploy production. Runtime/build changes require actual Preview acceptance. Do not begin Stitch redesign or stock-write optimization during cleanup.


Cleanup verification (2026-12-08): current local logical backup restored to an isolated empty schema; all 12 application tables matched and all three products reconciled. The original 12-table/admin-hash snapshot and protected source/configuration/repair file hashes match before cleanup. Separate MySQL 8.4.13 and MariaDB 10.4.32 passed 49 stock, 19 session, 55 initial-data integration and 72 Chrome loading assertions each. Hosted write/export checks were not repeated; historical exact measurements remain in the consolidated evidence.

The deployment checkout local environment selects the system schema on the original local server: connection policy passes but business tables are absent, so its direct reconcile command is not a business-data test. No data was changed to conceal that mismatch. The original configured application reconciles successfully.

Recovery consolidation: two inactive engine-storage directories were removed only after all 119 original-data files and all 125 October-recovered files matched retained offline backup files by SHA-256. Their exact bytes remain under the October and December private offline recovery packages. Active recovered-data-20261208 is unchanged. The duplicate system-only disposable MySQL test instance was removed; the freshly tested final-test-data instance and runtime remain. Abandoned reservation-profile experiment is preserved by a local-only Git blob tag cleanup/abandoned-reservation-profile and removed from active tests.
