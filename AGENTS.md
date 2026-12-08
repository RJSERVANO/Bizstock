# BizStock repository instructions

- Use the chosen PHP/PDO/MySQL/InnoDB modular monolith, HTML/CSS/vanilla JavaScript and Bootstrap. Only public/ is web-accessible. Keep secrets, tools, logs, backups and source outside it.
- Controllers translate HTTP, services own business rules/transactions, repositories own prepared SQL, templates own escaped presentation. Reuse one PDO factory, shared configuration, validation, UI tokens/components and browser API client. Do not add parallel implementations.
- Enforce role permissions and returned fields on the server. No public signup, production mock data, localStorage persistence or secrets in logs/response bodies.
- Stock writes must use one atomic append-only movement service; no negative stock, duplicate effects, quantity edit bypass or quantity trigger. Preserve historical references, original prices and correction links.
- Prefer additive tracked migrations; never alter applied migrations silently or reset existing installations. Update schema/validation/services/contracts/UI/tests together when changing behavior. Keep /api/v1 stable or explicitly version changes.
- Preserve unrelated work. Do not publish, use production credentials, send messages or purchase services without the required user authorization. Do not update Codex memories unless explicitly requested.
- `.env`, `vendor/`, `.tools/`, downloaded pinned assets and var/ runtime contents are untracked. Install from composer.lock, verify asset checksums and do not weaken runtime/security checks to fit an outdated local stack.
- Keep conventional root files (including this root `AGENTS.md`, README and dependency manifests) and functional source/configuration/migrations/fixtures/tool inputs in their required locations; documentation rules do not relocate executable or tool-consumed files merely because of their extension. Secrets, private backups, runtime data and temporary output stay outside the documentation structure and outside `public/`. Only sanitized retained evidence belongs in `docs/evidence/`.

- Read docs/BIZSTOCK.md before editing; update it and docs/evidence/latest-verification.json with actual results and blockers. Never claim unrun checks passed.
- Use maintained regression suites. Put temporary logs, captures and results in ignored var/test-output; remove them after successful verification. Do not retain phase reports, obsolete screenshots/viewers, completed patch scripts or duplicate utilities.
- Preserve active databases, private credentials, uploads, unrelated repair work and verified recovery packages. Retain meaningful benchmark samples and mandatory licensing. Inspect unpublished history before authorized publication; preserve main/dev and the zero-cost hosting configuration.

- Run composer validate --strict and composer check with the selected PHP runtime plus affected regression suites. Test MySQL 8.4 and local-only MariaDB separately; never substitute SQLite or mark unrun checks passed.
