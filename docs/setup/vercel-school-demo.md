# Vercel school demonstration

## Live school demonstration

Public URL: **https://bizstock-liart.vercel.app**. Project `bizstock` uses USPF Hobby, remote Container builds in iad1, PHP 8.5.13 and the existing Enzonic Free MySQL database. No local service or tunnel is part of the hosted request path. Normal production aliases are public; Preview/unique deployment URLs retain Vercel protection. This is a temporary synthetic-data school demonstration under the explicit broad-writer exception, not a normal business-production least-privilege approval.

Current deployed runtime source: `11977cd621e4130755dd17233a3b6e93b297f51b`; deployment `dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj`. The [performance baseline](../performance.md) consolidates both optimization phases, current page/operation and cold/warm measurements, acceptance and remaining limits. [Machine-readable results](../testing/vercel-performance-phase2-results.json) and the [release/rollback record](../operations/2026-12-08-performance-phase2-release.json) retain exact identities. This records the completed release; it is not a fresh provider/account verification.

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

## Runtime

`Dockerfile` uses the maintained PHP 8.5 Apache image, the Composer 2.9 image, locked dependencies and checksum-verified Bootstrap assets. Capture actual image digests and PHP patch versions at build approval; do not deploy an outdated cached image. Apache serves only `public/`, preserves `.htaccess` routing, and logs status/duration without request URLs, cookies or credentials. PHP uses stderr, disables displayed errors, output compression/buffering and exception arguments. Startup creates only temporary runtime/CA files; **no migration, seed or account creation runs during build/startup**.

## Remote builds and validation

Use the existing GitHub repository and deployment worktree on `deploy/vercel-school-demo`. The remote Dockerfile build requires no Docker Desktop or WSL. Preserve main/dev, the local repair changes, all credentials and existing rollback deployments. The owner has authorized cleanup commits/pushes; documentation/test-only changes are skipped by the existing project build-ignore command. Do not promote a documentation cleanup. Runtime/build changes require actual Preview validation before any authorized production promotion. Builds/startup never migrate or seed.

## Preview acceptance runner

`tests/browser/cloud-deployment.cjs` defaults to anonymous checks on an explicit HTTPS vercel.app origin. It never starts a deployment. Authenticated checks additionally require `CLOUD_SMOKE_AUTH=1`, `CLOUD_DEMO_CONFIRMED` equal to that exact origin and private `CLOUD_ADMIN_USERNAME/PASSWORD`, `CLOUD_STAFF_USERNAME/PASSWORD`, `CLOUD_VIEWER_USERNAME/PASSWORD`. Supply passwords through a private terminal/session mechanism; never paste them into logs, Git or command arguments. Vercel platform deployment protection must be satisfied through the approved mechanism before interpreting application status codes; never disable protection or leak bypass credentials to make a test pass.

Inventory acceptance writes also require `CLOUD_SMOKE_WRITE_APPROVED` equal to the origin. The runner creates a uniquely named demo product, checks create/movement replay, metadata edit, role projection, stock IN/OUT, private image upload/read and then archives the zero-stock sample. It retains movement/audit history; it never wipes data. Prepare representative active category/supplier lookups first. Interrupted writes must be inspected before a new test run; do not blindly replay as a new operation.

Set `CLOUD_LARGE_EXPORT_PATH` to an existing report endpoint with an explicitly prepared 16 MiB authorized dataset. The runner verifies all 16,777,216 bytes and optionally `CLOUD_EXPORT_SHA256`. Missing large-export evidence leaves external acceptance blocked; limits are not reduced. This fixture is not automatically generated by the smoke test. Read-only reports alone do not prove stock correctness.

Additional required gates remain: correction history, physical counts/analytics/admin workflows, controlled concurrent writes and session rotation/expiry/revocation, database and image persistence across an authorized redeployment, forged-header rejection and actual cold/warm latency. Do not mark these passed based on a smoke result. Retain session/object references privately across the two deployments and check them afterward. No test-only endpoint or public diagnostics are added to the app.

`php tests/integration/cloud-browser.php` exercises the same runner on a random disposable loopback database with database session/image drivers. Its clearly labeled LOCAL RUNNER VALIDATION is not external/deployment acceptance. Private logs and timing are under var; no screenshots or credentials are published.

## Deployment configuration

Use USPF **Hobby** only; account verification confirmed `plan=hobby`. The release evidence records the free configuration and registry use at verification time. Do not enable Pro, trials, payment methods or paid extras.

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

## Cloud compatibility and documented exception

### Successful cloud database preparation, 2026-12-08

The earlier provisioning error is resolved. External PHP 8.5/PDO through the existing PdoFactory verified Oracle MySQL Community Server 8.4.13, exact schema `main`, InnoDB, strict SQL/UTC/foreign keys and native prepared statements. The empty cloud schema received tracked migrations 001-008; checksummed rerun passed and all 14 resulting tables are InnoDB. No other database was created or connected for these cloud tests. The initial preparation checkpoint reconciled four products; latest totals are in the current release record.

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

## Rollback

Retained rollback: `dpl_sK721zNwCqwW8rEiF9obEin18xZk`, https://bizstock-20u94gblb-uspf.vercel.app. Verify readiness and source before an authorized rollback; promote the verified deployment with `vercel.cmd promote <verified-url> --scope uspf --yes`, then repeat public health, auth/role, persistence and reconciliation checks. Do not roll back database migrations or restore over current data as part of a code rollback. The [release record](../operations/2026-12-08-performance-phase2-release.json) identifies both current and rollback releases.

Earlier provisioning failures and approval checkpoints are preserved in Git baseline `cleanup/before-2026-12-08`, the progress history and machine-readable cloud evidence; they no longer describe open provisioning gates. Schema-writer, provider quota, database sleep, manual acceptance and performance limitations remain open.
