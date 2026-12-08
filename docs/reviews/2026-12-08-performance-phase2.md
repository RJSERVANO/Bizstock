# Performance Phase 2 and loading feedback

Implementation and verification are in progress. Production remains the previous validated release until Preview acceptance and comparison pass.

## Observed cause and repair

The current production login was tested in installed Google Chrome with normal motion preferences and an intercepted 1500 ms pending response. Existing spin keyframes were active and three computed rotation matrices differed. A universally broken deployed spinner was not reproduced. The pending button retained “Sign in”; multiple operations lacked consistent visible pending feedback. Reduced-motion settings intentionally disable animations; a browser/settings-specific static state remains unconfirmed.

Shared request feedback now covers reads, mutations, dialogs, downloads and uploads through the existing API client, with operation text, transform rotation and finally cleanup. Login says “Signing in...”. Navigation supplies feedback while the current document remains visible. Explicit rotation endpoints and nonshrinking button indicators retain the theme. Genuine reduced-motion settings remain honored with readable static status text.

## Data delivery

The selected simple alternative includes initial authorized page data in HTML. Existing controllers, validation, field allowlists, services, snapshots and prepared repositories run with the same request-local factory and authentication. Bounded requests derive from the rendered filter controls, retaining pagination and authorized inventory URL state. No public API contract or write protection changes. Escaped inert template data is consumed once and cleared on mutation/session changes. Protected responses remain no-store. Unavailable preload data falls back to normal API errors/retry.

Normal document navigation, direct URLs, browser history and script lifecycles remain. An asynchronous application shell and between-page private caches are not introduced. Private images remain authenticated, lazy and no-store. Existing hash-versioned CSS/JS asset URLs update automatically.

## Verification checkpoint

- Composer strict validation/check passed before final additions; final rerun pending.
- Separate real MySQL 8.4.13 and local-only MariaDB 10.4.32 each passed 55 integration and 28 Chrome initial-data/loading assertions. Eleven pages made zero follow-up initial data API requests. Viewer field restrictions and forbidden supplier access passed.
- Actual spinner matrices changed during a held read. Unrelated search stayed usable. Success, reduced motion/static readable text and failed-read recovery passed.
- Existing MySQL session/connection/rate-limit safety: 19 assertions passed. Broader regressions pending.
- Fresh public baseline completed using the existing three-sample page/login/CRUD and twenty-search benchmark. Preview comparison and promotion pending.

Verified live rollback point: `dpl_sK721zNwCqwW8rEiF9obEin18xZk`, https://bizstock-20u94gblb-uspf.vercel.app.

No migration, reset, paid resource, provider move, new database, dependency, framework rewrite or relaxed TLS/session/stock protection.
