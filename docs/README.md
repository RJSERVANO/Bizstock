# BizStock documentation

Start with [architecture](architecture.md), [requirements](requirements.md), [decisions](decisions.md), [current progress](progress.md) and [open gaps](gaps.md). The [build blueprint](BizStock-Codex-Build-Blueprint.md) retains the authorized scope.

| Topic | Maintained entry points |
|---|---|
| Application and API | [Workflows](architecture/business-workflows.md), [schema](architecture/schema.md), [OpenAPI](openapi.yaml), [API foundation](architecture/api-foundation.md), [lookups](architecture/lookups.md), [administration](architecture/admin-management.md) |
| Local development | [Root setup and commands](../README.md), [database compatibility](database-compatibility.md), [test plan](testing/test-plan.md) |
| Hosting and recovery | [Current Vercel/Enzonic setup and rollback](setup/vercel-school-demo.md), [general deployment](deployment.md), [database recovery](operations/database-recovery.md), [installed upgrade record](operations/2026-11-14-installed-phase345-upgrade.md), [upgrade procedure](operations/phase345-upgrade.md) |
| Security and integrity | [Authentication](architecture/authentication.md), [append-only stock](architecture/stock-integrity.md), [private images](architecture/private-images.md), [remaining exceptions](gaps.md) |
| Performance | [Consolidated current baseline and earlier comparison](performance.md), [Phase 2 raw measurements](testing/vercel-performance-phase2-results.json), [release identities and rollback](operations/2026-12-08-performance-phase2-release.json) |
| User guidance | [User guide](guides/user-guide.md), [participant test script](testing/user-testing.md) |
| UI and redesign baseline | [Consolidated UI reviews](reviews/ui-review.md), [design system](architecture/design-system.md), [asset provenance](architecture/asset-licenses.md), [latest before/after viewer](evidence/workspace-ui/index.html), [browser results](testing/workspace-ui-results.json) |

The recorded deployed runtime is `11977cd621e4130755dd17233a3b6e93b297f51b` / `dpl_AMA4E3gmrGkYKNBjKNjVMSvvAUVj` at https://bizstock-liart.vercel.app. Cleanup documentation commits do not replace that runtime. The current baseline preserves normal document navigation and embedded authorized initial data; the Stitch redesign is separate and has not begun.

Unique historical UI captures remain in `references/`; current sanitized evidence remains in `evidence/`. The comparison viewers are [refinement](references/refinement/index.html), [dashboard](references/dashboard-refinement/index.html), [homepage](references/homepage/index.html), [images](references/images/index.html), [login](references/login-design/index.html) and [usability](references/usability/index.html). These are isolated-fixture references, never runtime assets. Exact duplicate static evidence was removed; dynamically assembled viewer paths remain available.

`testing/` retains machine-readable cloud, hosted, performance, schema, accessibility and upgrade evidence needed for reproducibility and comparisons. `operations/` retains execution identities and rollback records for all releases. Earlier unique feature decisions and reviews remain in `history/`: [Phases 1?2](history/phase12-improvements.md), [Stages 8?12](history/stages-8-12-review.md), [login design](history/login-design.md) and [homepage](history/public-homepage.md). Earlier failed provisioning and approval checkpoints remain recoverable through Git baseline `cleanup/before-2026-12-08` and the progress history.

Secrets, DPAPI handoffs, backups, runtime logs/data and installed tools remain private and outside documentation/public. Executable tools and tests keep their functional locations. Original dev checkout, repair work, database and external Stitch export are preserved. See [repository instructions](../AGENTS.md).
