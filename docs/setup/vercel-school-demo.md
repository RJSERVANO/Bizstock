# Vercel school demonstration

## Live school demonstration

Public URL: **https://bizstock-liart.vercel.app**. Project `bizstock` uses USPF Hobby, remote Container builds in iad1, PHP 8.5.13 and the existing Enzonic Free MySQL database. No local service or tunnel is part of the hosted request path. Normal production aliases are public; Preview/unique deployment URLs retain Vercel protection. This is a temporary synthetic-data school demonstration under the explicit broad-writer exception, not a normal business-production least-privilege approval.

Actual hosted tests and limitations: [performance review](../reviews/2026-12-08-vercel-performance.md), [before/after measurements](../testing/vercel-performance-results.json) and [original hosted acceptance](../testing/vercel-hosted-results.json). Optimized runtime release `0044101421f94dac48e949f739b2617ab98cd54a` is live. Across thirteen public production pages, median readiness improved 41–63%; login POST 7.51 -> 6.29 seconds, inventory search 4.41 -> 2.51 seconds (p95 4.57 -> 2.61). Dashboard 16.37 -> 7.17 seconds and products 20.44 -> 9.00 seconds include complete data/image loading and a 500 ms network-idle observation. Targets remain unmet; allow time for sign-in and page transitions. Full 16 MiB export, role/CSRF/session/image/stock/count/concurrency acceptance and post-promotion persistence passed. Three genuine idle/container-restart samples had median first request 2901 ms and following warm 2151 ms; database sleep remains unconfirmed. Configured PDO duration median 811 ms in 111 distinct Preview samples. Production diagnostics are off. These are measured observations, not an uptime or future performance guarantee.

### Secure demo access and presentation

Usernames: `demo.admin`, `demo.staff`, `demo.viewer`. Passwords remain in the original user's DPAPI-encrypted `var/enzonic-demo-accounts.xml` outside public/Git. On the same Windows account/machine, copy one password without printing it:

```powershell
Set-Location 'C:\Users\reina\Bizstock\.tools\worktrees\vercel-school-demo'
$accounts = Import-Clixml -LiteralPath 'var/enzonic-demo-accounts.xml'
$accounts['Admin'].GetNetworkCredential().Password | Set-Clipboard
# Paste into the website's password input, then clear the clipboard:
Set-Clipboard -Value ''
```

Use `Staff` or `Viewer` instead of `Admin` for the other roles. Do not share database/Vercel credentials or include passwords in screenshots. Open the public site and sign in shortly before presenting; manually check dashboard, inventory, one image and a small export. No keep-alive traffic is scheduled. Existing local BizStock remains a separate backup, not the hosted backend. A physical laptop/phone shutdown was not performed by the agent; the remote build/runtime, public HTTPS and cloud database path were verified without stopping existing local services. Test the public URL from the school PC before the session.

### Future updates

Work only on the isolated branch. Review and stage named files, then:

```powershell
git commit -m 'Describe the reviewed change'
git push origin deploy/vercel-school-demo
vercel.cmd ls bizstock --scope uspf --format json
# Test the Ready Preview and verify its Git SHA before promotion:
vercel.cmd promote <tested-preview-url> --scope uspf --yes
```

The project ignore command and source allowlist restrict automatic builds to this branch; main/dev remain unchanged. GitHub push is the primary build trigger. Never use force-push or merge into main/dev for this workflow. Pending schema migrations require separate explicit operator execution against this cloud demonstration schema; builds/startup never migrate. Keep Hobby/basic build capacity and the Free database; accept a free-quota pause rather than enabling a paid service. Retire the demonstration and rotate/remove its credentials under owner authorization when finished.

## Full deployment authorization supersedes earlier gates

On 2026-12-08 the owner explicitly authorized routine fixes, commits/pushes on the isolated deployment branch, exactly one USPF Hobby project, environment configuration, Preview deployments/redeployments and final production after hosted acceptance. Earlier separate approval requirements below are historical and no longer block routine actions. main/dev histories and the local installation remain protected. The temporary schema-wide writer exception is explicitly accepted. Cost, destructive actions, manual authentication and significant security/provider incompatibility still require intervention.

The single project `bizstock` (`prj_GE3KVzhKVA929zD0AFdladU9KjGB`) was created under USPF Hobby with Container preset, basic build capacity, iad1 region and default deployment protection. Secrets are configured server-side for Preview/Production; no environment values belong in Git. Deployment status and actual hosted checks are recorded in progress; project creation alone is not a working site.

The remaining sections retain earlier checkpoints and their superseded approval gates for historical context. The live status and full authorization above take precedence.

## Runtime

`Dockerfile` uses the maintained PHP 8.5 Apache image, the Composer 2.9 image, locked dependencies and checksum-verified Bootstrap assets. Capture actual image digests and PHP patch versions at build approval; do not deploy an outdated cached image. Apache serves only `public/`, preserves `.htaccess` routing, and logs status/duration without request URLs, cookies or credentials. PHP uses stderr, disables displayed errors, output compression/buffering and exception arguments. Startup creates only temporary runtime/CA files; **no migration, seed or account creation runs during build/startup**.

## Remote build and validation (current strategy)

No Docker Desktop, WSL 2, Windows restart or local container daemon is required. Retain the root Dockerfile and Container preset. The official Vercel workflow accepts Git pushes, remotely builds the Dockerfile, stores the resulting image in VCR and runs it as a Function. Only local `vercel dev` requires a local Docker engine; it is not part of this workflow. This is verified documentation, not a completed build.

Approval sequence:

1. Complete non-container regression and source/security review in the isolated worktree. Preserve the previous independently verified MySQL/MariaDB results; repeat affected checks when changes justify it.
2. Provisioning/migration approval was received on 2026-12-08. The owner created the single database; external TLS/capability checks, migrations and demo testing now pass as recorded below. Reuse this resource only. No installed records are uploaded. Additional databases or provider branches remain outside this one-resource approval.
3. Present the reviewed diff and obtain explicit commit, push, single-project creation and **preview deployment** approval. Preview approval does not authorize production deployment.
4. Push only the approved deployment branch to the existing GitHub repository, after inspecting deployment triggers. Create one empty Hobby project with Container preset and preview-only demo secrets, then connect the Git repository. CLI `vercel project create` and `vercel git connect --project` are separate operations; do not use bare `vercel`, `vercel deploy` or dashboard Import/Deploy as a shortcut.
5. Before any operation that can trigger a build, verify the deployment branch will be Preview and production/default branches cannot accidentally deploy. If project creation/linking cannot be configured without an initial Production deployment, stop for specific approval. Do not assume the Import page creates a Preview. Do not change main/dev commits or merge into them.
6. Trigger the authorized Preview through Git integration (an approved branch push or Git-based redeploy of the exact approved commit). Vercel performs the build; no locally built image/prebuilt deployment is required. Inspect source commit, target, build logs, runtime PHP patch/version/extensions, private-source isolation, and VCR usage against Hobby allowances.
7. Run complete deployed acceptance. A failed container build is a failed check, not permission to omit testing. Fix the cause in the isolated branch and obtain authorization for any further deployment-triggering push. Never enable paid build capacity or upgrade the plan.
8. Obtain separate production approval only after all Preview gates pass. Record any production-branch or promotion change explicitly; do not silently deploy production.

Build-time Dockerfile checks now validate Composer, installed platform requirements, all shipped PHP syntax, PHP version and required extensions, and Bootstrap checksums. They require no database or secrets and never run migrations. Actual Apache startup, writable temporary paths, edge headers and streaming must pass on the authorized Preview.

If Vercel remote building proves insufficient, investigate a manually triggered free GitHub-hosted builder in the same repository and its actual free allowance/registry compatibility before proposing it. No workflow, new service or fallback is activated now; local Docker/WSL installation is not a fallback.

## Preview acceptance runner

`tests/browser/cloud-deployment.cjs` defaults to anonymous checks on an explicit HTTPS vercel.app origin. It never starts a deployment. Authenticated checks additionally require `CLOUD_SMOKE_AUTH=1`, `CLOUD_DEMO_CONFIRMED` equal to that exact origin and private `CLOUD_ADMIN_USERNAME/PASSWORD`, `CLOUD_STAFF_USERNAME/PASSWORD`, `CLOUD_VIEWER_USERNAME/PASSWORD`. Supply passwords through a private terminal/session mechanism; never paste them into logs, Git or command arguments. Vercel platform deployment protection must be satisfied through the approved mechanism before interpreting application status codes; never disable protection or leak bypass credentials to make a test pass.

Inventory acceptance writes also require `CLOUD_SMOKE_WRITE_APPROVED` equal to the origin. The runner creates a uniquely named demo product, checks create/movement replay, metadata edit, role projection, stock IN/OUT, private image upload/read and then archives the zero-stock sample. It retains movement/audit history; it never wipes data. Prepare representative active category/supplier lookups first. Interrupted writes must be inspected before a new test run; do not blindly replay as a new operation.

Set `CLOUD_LARGE_EXPORT_PATH` to an existing report endpoint with an explicitly prepared 16 MiB authorized dataset. The runner verifies all 16,777,216 bytes and optionally `CLOUD_EXPORT_SHA256`. Missing large-export evidence leaves external acceptance blocked; limits are not reduced. This fixture is not automatically generated by the smoke test. Read-only reports alone do not prove stock correctness.

Additional required gates remain: correction history, physical counts/analytics/admin workflows, controlled concurrent writes and session rotation/expiry/revocation, database and image persistence across an authorized redeployment, forged-header rejection and actual cold/warm latency. Do not mark these passed based on a smoke result. Retain session/object references privately across the two deployments and check them afterward. No test-only endpoint or public diagnostics are added to the app.

`php tests/integration/cloud-browser.php` exercises the same runner on a random disposable loopback database with database session/image drivers. Its clearly labeled LOCAL RUNNER VALIDATION is not external/deployment acceptance. Private logs and timing are under var; no screenshots or credentials are published.

## Deployment configuration

Use USPF **Hobby** only; account verification confirmed `plan=hobby`. Current published Container runtime is beta on all plans; Vercel pricing includes 10 GB/month Container Registry storage. Do not enable Pro, trials, payment methods or paid extras.

Explicit Vercel deployment settings:

| Setting | Value |
|---|---|
| APP_ENV | production |
| APP_BASE_PATH | empty |
| APP_PROXY_MODE | vercel |
| SESSION_DRIVER / IMAGE_DRIVER | database |
| APP_STREAM_RESPONSES | 1 |
| APP_LOG_PATH | php://stderr |
| DB_TARGET | mysql84 |
| DB_HOST / DB_PORT / DB_NAME | bizstock-996yrv.db.enzonic.com / 3306 / main |
| DB_USER / DB_PASSWORD | private existing read/write account; temporary demo-only exception below |
| DB_TLS_CA | trusted CA path; startup defaults to system CA bundle |
| DB_TLS_CA_PEM | optional provider CA PEM; startup writes it privately under /tmp |

Vercel must supply `VERCEL=1`. Forwarded HTTPS and client IP headers are interpreted only in explicit Vercel production mode; keep this disabled for direct/local origins. Secure/HttpOnly/SameSite cookies, CSRF, session age/version checks and logout remain enforced. Test actual edge header normalization and spoof rejection on Vercel before release.

## Persistence and provider gate

### Successful cloud database preparation, 2026-12-08

The earlier provisioning error is resolved. External PHP 8.5/PDO through the existing PdoFactory verified Oracle MySQL Community Server 8.4.13, exact schema `main`, InnoDB, strict SQL/UTC/foreign keys and native prepared statements. The empty cloud schema received tracked migrations 001-008; checksummed rerun passed and all 14 resulting tables are InnoDB. No other database was created or connected for these cloud tests. The final StockReconciliation reports four products and zero discrepancies.

The standard Mozilla CA bundle is sufficient. Actual TLS is 1.3 with TLS_AES_128_GCM_SHA256; OpenSSL MySQL STARTTLS verifies the certificate for the real hostname (`*.db.enzonic.com`), rejects a deliberately incorrect hostname with error 62, and the application PdoFactory rejects the incorrect test CA. Verification was never disabled. Vercel must independently pass with the container system CA bundle; the Windows path is not a deployment value.

Observed server limits are max_connections=78, max_user_connections=0 and max_allowed_packet=67,108,864 bytes. Zero means no explicit MySQL per-user limit in this variable, not unlimited provider capacity. The 78 connections are a server ceiling, not a verified dedicated account allowance. The advertised 1,000 PostgreSQL pooled connections do not apply to this MySQL test. SQL storage footprint was 638,976 bytes at the initial preparation checkpoint; the owner's 3 GB plan quota and billing configuration are not independently inspectable through these SQL credentials. Do not fill the database or saturate connections merely to discover a quota. Advisory lock acquire/release/exclusion and actual write rollback pass.

Synthetic accounts `demo.admin`, `demo.staff`, `demo.viewer` have independently generated passwords, with no installed local records/credentials uploaded. Three representative products contain 28/4/0 units after service-created opening stock, IN/OUT and idempotent replay. A fourth clearly named concurrency record retains zero stock and both opening/OUT history. A generated product image remains in private cloud storage. No test wipes histories or edits quantities directly. Final source/stock evidence is in [actual cloud results](../testing/enzonic-connection-results.json).

Cloud execution passed 17 preparation/service assertions, 27 HTTP authentication/role/CSRF/rotation/logout assertions, eight HTTP image/restart assertions, a real two-process stock-out race (one success, one INSUFFICIENT_STOCK, final zero), expiry rejection and final reconciliation. The temporary HTTP application ran locally with Enzonic storage; these are not Vercel edge/browser acceptance. An initial private harness logout failure was caused by sending `[]` instead of `{}`; correcting that harness produced the final 27-pass result without changing application behavior.

#### Temporary school-demo credential exception

The supplied login has global USAGE only and ALL PRIVILEGES on `main`, without GRANT OPTION or CREATE USER. The owner confirmed that the console's New user control creates SELECT-only users, with no custom table/operation permissions; it cannot create a suitable restricted writer. The owner requested evaluation of the existing writer as a temporary exception. It is accepted only for the isolated non-commercial school demonstration, with these safeguards:

- Use only this synthetic-data database; keep the local database independent. No real/private business records or reused local credentials.
- Configure the existing credential as a sensitive Preview-only Vercel environment value after deployment approval. No Git, client bundle, response/log output, production environment or public diagnostics. Keep migration execution explicit and outside container build/startup.
- Preserve application authorization, prepared SQL, append-only movement service, CSRF and session policies. A compromised schema-wide credential can still alter/drop tables or history; application checks cannot remove that residual risk.
- Limit demo access, retain Vercel deployment protection, and use separate generated app passwords per role. Do not use the extra owner-created read-only account for application writes; it was not changed by the agent.
- Rotate the cloud writer and app credentials after exposure or before extending the demonstration; retire the demo resource and remove Vercel secrets when the exercise ends, under owner authorization. Normal production least-privilege requirements remain open; this exception does not close them.

Prepared private handoff files are ignored `var/vercel-preview-environment.xml` and `var/enzonic-demo-accounts.xml`, with Windows-DPAPI encrypted passwords. Only the same Windows account/machine can decrypt them. No Vercel values were uploaded. A scan of 977 Git-visible tracked/nonignored files found no actual cloud/app password matches. Docker context excludes `var`, `.env*`, `.tools`, Git and local dependencies.

#### Diff review and remaining Preview gates

Controlled idle test: owner closed the SQL Editor/dashboard and all agent test connections were closed for 315 seconds. Configured PdoFactory connection after idle took 3274.74 ms, first application SELECT 394.14 ms and subsequent SELECTs 392.49/389.58/393.03 ms. The next warm fresh connection took 3312.58 ms, first SELECT 405.45 ms and subsequent SELECTs 407.52/407.55/407.57 ms. Factory connection includes TLS and required version/session-policy queries. Server uptime increased 771 to 1091 to 1096 seconds; no restart was observed. Actual provider sleep is not confirmed, so these are post-idle/warm timings, not proof of a cold start. Suspend/resume cannot be established from uptime alone. Actual sleep/wake-up and Vercel page latency remain unverified. No keep-alive traffic was generated.

Reviewed the complete deployment change set, including tracked changes and new Docker/startup/Apache/PHP configuration, migration 008, persistence adapters/repositories, proxy normalization, response streaming and test runners. No additional application implementation change was needed for this database stage. The original source fingerprint matches the earlier baseline; original health is HTTP200 and its three installed products reconcile without discrepancies. Existing dev repair changes remain intact. Prior Composer/local MySQL/MariaDB evidence remains scoped to its runs; new private probes pass syntax checks.

The root Dockerfile plus Container preset remains the remote build strategy: an explicitly authorized Git deployment builds remotely and pushes the image to VCR. No local Docker/WSL, Windows restart or locally running service is required for the eventual hosted site. Container startup/platform dependencies, real edge header normalization/forgery rejection, HTTPS cookies/private paths, full Admin/Staff/Viewer workflows, detailed JSON/CSV including the entire 16,777,216-byte export, Vercel restart/redeployment persistence and actual deployed page performance remain Preview gates. No current preview URL exists. No commit/push/project/deployment action has occurred. Obtain explicit approval before any such action, verify branch-trigger behavior, and preserve main/dev.

### Existing database connection results, 2026-12-08

The owner reports project `bizstock`, MySQL 8.4, United States, Free, 3 GB and total cost PHP 0.00. Reuse only `bizstock-996yrv.db.enzonic.com:3306/main`; do not provision another database or branch. Credentials are held in Windows-DPAPI encrypted, Git-ignored `var/enzonic-demo-credential.xml`; they were successfully decrypted outside the restricted sandbox without printing values. No API token is required for direct database testing. Earlier account-access blockers below are historical.

Downloaded the standard Mozilla CA bundle from `https://curl.se/ca/cacert.pem` using HTTPS verification into ignored `var/enzonic-trusted-ca.pem`. SHA-256: `E356A5219F234DA64B8589947E3A6F1ED9FC0906358C8D354D804BF3C0FF2F12`. The existing PdoFactory was used with this CA and server-certificate verification enabled. TCP connected in 15 ms, but all three PDO attempts failed with SQLSTATE HY000 / native 2013: `database unavailable: the database is still being created; try again in a moment`. Attempt durations were 670.38, 739.96 and 671.27 ms. These are failed-attempt timings, not cold/warm database latency. Standard-CA sufficiency, hostname verification and credentials are not yet proven by a successful connection; no insecure fallback was attempted.

No usable SQL session was reached. VERSION, InnoDB, grants, locks, transactions, quotas/limits, TLS cipher, migrations, demo data, session/image/authentication/inventory/persistence tests and wake-up measurements remain blocked. No existing local records were uploaded. No cloud schema/data writes or additional provisioning occurred. Required owner action: inspect this existing resource in the Enzonic console; if provisioning is stuck, ask Enzonic support to complete or diagnose it without recreating the resource or upgrading the plan. Retry direct verification once ready. This is a provisioning blocker, not established engine incompatibility.

Prepared non-secret Vercel values are `DB_HOST=bizstock-996yrv.db.enzonic.com`, `DB_PORT=3306`, `DB_NAME=main`, `DB_TARGET=mysql84`, with the deployment settings above. Do not assign the supplied principal as runtime until grants are inspected. Runtime/migration separation and final secret values await SQL access. The Container startup uses `/etc/ssl/certs/ca-certificates.crt` by default; Windows trust-bundle availability does not prove remote-container TLS acceptance. No Vercel configuration was uploaded.

### Authorized provisioning attempt, 2026-12-08

Live official [database](https://databases.enzonic.com/) and [plan](https://enzonic.com/cloud/databases) pages advertise MySQL 8.4 LTS, $0 forever, no card/trial, 3 GB per database/10 GB account total, 0.25 vCPU/512 MB, five-minute idle sleep, US hosting and one-day daily-backup retention. These are published terms; the account entitlement and automatic paid-upgrade behavior are not yet verified. Do not select any trial, paid plan, payment method or paid add-on.

No authenticated Enzonic tool is available; plugin discovery returned no Enzonic integration. The public console is a JavaScript application, not an authenticated connection. Enzonic advertises product-scoped REST tokens and `https://panel.enzonic.com/api/cloud/mcp`. Required owner action: sign in/register and make an authenticated connection available through private client configuration. Never put tokens in chat, documentation, Git or command arguments. Leave database creation to the agent to avoid duplicates. No resource-creation request, schema write or seed occurred. This access blocker does not establish provider incompatibility; no alternative service was provisioned.

Cloud version/InnoDB/TLS certificate and hostname verification, credential separation/grants, locks, connection/packet limits, enforced quota, application tests and cold/warm timings are NOT RUN. Existing local results are not cloud evidence. The deployment-variable table remains a secret-free specification; actual values await provisioning. Complete diff review and push/Preview readiness await successful cloud checks. Preserve the full 16,777,216-byte report export gate.

Enzonic advertises a no-card/no-expiring-trial free MySQL 8.4 tier: 3 GB per database (10 GB account total), 0.25 vCPU/512 MB, US region, five-minute idle sleep and one-day backup retention. Its advertised 1,000 pooled connections must **not** be assumed to apply to MySQL; its documentation specifically describes a PostgreSQL pooler. No Enzonic account/resource was created or inspected.

After provisioning approval, verify actual `VERSION()`, version comment, InnoDB, TLS cipher/CA/hostname verification, DDL/runtime grants, `GET_LOCK`/`RELEASE_LOCK`, `max_connections`, `max_user_connections`, `max_allowed_packet`, schema size/quota and wake-up latency. Database images must fit packet and MEDIUMBLOB limits. Run the existing schema/constraint/concurrency suites against disposable authorized data. Stop on incompatibility rather than widening engine guards or dropping features. No costs or upgrades are authorized.

Apply migration `008_cloud_persistence.sql` explicitly only to the verified cloud demonstration database after approval. It adds `web_sessions` and `private_image_objects`, leaving domain tables and prior migration checksums intact. Installed local databases do not need this migration while file drivers remain selected.

The PHP session handler stores hashed, namespace-scoped IDs and uses connection-owned advisory locks on a dedicated PDO connection, independent of stock transaction boundaries. Strict ID validation, expiry/GC, rotation and logout are retained. Provider advisory-lock support is mandatory. Runtime requires SELECT/INSERT/UPDATE/DELETE on session and image-object tables plus existing business grants, without global privileges or migration rights.

Images remain re-encoded WebP bytes with existing authenticated retrieval and stable owner references. Upload writes precede owner transactions; failed owner writes remove the new object, and successful replacement removes the old object, matching the prior file workflow. File drivers remain defaults and existing local uploads are never moved. Object/DB backup must include both new tables. A killed process may leave an unreferenced image object, as with prior file storage; no automatic deletion task is enabled.

## Git and deployment gates

Worktree: `.tools/worktrees/vercel-school-demo`; branch: `deploy/vercel-school-demo`. Keep the original `dev` checkout and uncommitted repair work intact. No merge into `dev`/`main` is authorized.

After non-container regression and cloud-demo readiness, review the complete diff and obtain commit/push/preview approval. Container validation then occurs on the authorized remote Preview. Push only the approved branch to `RJSERVANO/bizstock`. Create exactly one Vercel project with this branch via the authenticated account, then deploy through GitHub integration. Recheck branch-trigger rules before pushes; previews also require deployment approval. Do not search for an existing project: none has been created.

External acceptance must cover full Admin/Staff/Viewer workflows, denial/CSRF, expiry/rotation/revocation, concurrent stock/session writes, images, CSV/detailed JSON including the complete 16 MiB boundary, persistence after restart/redeployment, private-path isolation, HTTPS cookies, first login after idle and timings for dashboard/inventory. Never lower the export limit to fit the platform. Record cold and warm timings; do not manufacture keep-alive traffic. Warm up manually by opening the login page and signing in shortly before presentation. The final independent-hosting test uses an external browser while local processes are irrelevant; do not disrupt existing local services to demonstrate this.

Sources: [Vercel Container runtime](https://vercel.com/docs/functions/runtimes/container), [Vercel pricing](https://vercel.com/pricing), [Enzonic plans](https://enzonic.com/cloud/databases). Published eligibility is not a verified resource reservation or uptime guarantee.
