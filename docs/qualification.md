# Del001 Core 1.0.0 qualification

## Recorded results (2026-12-02)

Functional candidate: Git tree `4a89a26e1129ce1cfdf804e35be3467b02d74d40`, published as commit `ca8b6e16a242eeb05d10eb3d1aa10569c04bde10` on `develop`. The results below refer to that candidate; this documentation update does not alter executable files or package metadata.

| Magento Open Source | PHP tested | Isolated native runtime | GitHub VCS package installation |
|---|---|---|---|
| 2.4.6 | 8.1.34 | PASS (app/code) | PASS (Composer 2.7.9) |
| 2.4.6 | 8.2.35 | PASS | Not run from GitHub |
| 2.4.7 | 8.3.36 | PASS | Not run from GitHub |
| 2.4.8 | 8.4.27 | PASS | Not run from GitHub |
| 2.4.9 | 8.5.12 | PASS | PASS (Composer 2.9.8) |

### Native runtime scope

The L10/L11 isolated qualification and subsequent Codex Dev pilot cover installation or upgrade, module discovery, database status, dependency injection, static assets and HTTP smoke checks. Local Composer path packages were used in the earlier PHP 8.2–8.5 qualification, and app/code in the PHP 8.1 pilot. Core-only and backup-based rollback scenarios were exercised on Magento 2.4.6 / PHP 8.2. The maintainer reported browser acceptance on 2.4.7–2.4.9; manual browser coverage on 2.4.6 / PHP 8.2 was partial. Later pilot browser checks have narrower scope than the full scenario list below. The restricted-role matrix and multi-consumer isolation are not established exhaustively by these results. The test environments are isolated, with admin 2FA disabled for the lab; this is not a recommendation for production.

### GitHub Composer scope (L12)

On the PHP 8.1 and 8.5 profiles, Composer resolved and downloaded `del001/magento2-core` from GitHub as `dev-develop` pinned to the commit above. The complete locked and installed package inventories matched except for the addition of Core. All 17 tracked files in the downloaded vendor package matched the published Git blobs. Composer platform checks, autoload and Magento module registration passed. The original baseline manifests and installed inventory remained unchanged. No Magento setup/upgrade, DI compilation, browser or ACL test was repeated in these package-only runs. They are not a stable-tag or Packagist consumer-installation test.

These historical lab baselines are not security-clean production recommendations. Composer reported existing ecosystem advisories and abandoned packages (11 advisories affecting 5 packages on the PHP 8.1 run; 3 affecting 2 packages on PHP 8.5). No unrelated package version or reference changed in these tests. Review the advisories on the deployment's actual lock and use maintained, patched dependencies. Neither these checks nor the declared package constraints constitute a production security audit.

## Qualification checklist and remaining coverage

Select Magento-supported PHP combinations for the exact release/patch level. Review the recorded scope above against the full checklist below before approving a stable release. In particular, complete or explicitly review the outstanding real restricted-role and multi-consumer scenarios, the incomplete manual browser coverage, and stable package distribution/consumer installation. Do not infer a PASS for scenarios that were not exercised. The list remains the qualification contract for future releases.

1. Verify package graph, Composer lock, physical vendor copies, module registration and enabled flags, Magento XML schemas. No unrelated package updates.
2. Core only: no empty visible Del001 menu, no business sections, no frontend asset request. Native configuration still opens the normal first allowed section.
3. One consumer: one Del001 menu and one correctly linked child; fixed logo, native submenu interaction, configuration tab after core Magento tabs.
4. Two independent consumers: one parent, distinct children, no cross-dependencies, no duplicate tab/menu declarations. Disable or remove one consumer and verify the other remains. Never remove Core while a consumer depends on it.
5. Real restricted admin roles: all-access; neither grant; menu only; child only; menu + child; menu + child A but not B. Parent is hidden if no actionable authorized child. Direct child URL and POST access remain controlled by the consumer's ACL/CSRF, not by menu visibility. Core grants must not broaden existing access.
6. Verify active consumer functionality, failed save and cache behavior, login, frontend isolation, CSP console, normal and minified admin assets; no altered authentication settings. Preserve configuration data on rollback.
7. Record actual evidence. Unit/fixture PASS must not be substituted for browser or real ACL qualification.
