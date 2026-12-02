# Del001 Core 1.0.0 qualification

All real Magento results are pending. Select a Magento-supported PHP combination for each row; the candidate's declared platform range is not proof of compatibility.

| Magento | PHP target for lab | Composer/install/DI | Menus/ACL/assets | Uninstall/rollback |
|---|---|---|---|---|
| 2.4.6 | 8.2 | Pending | Pending | Pending |
| 2.4.7 | 8.3 | Pending | Pending | Pending |
| 2.4.8 | 8.4 | Pending | Pending | Pending |
| 2.4.9 | 8.5 | Pending | Pending | Pending |

Test PHP 8.1 as well where supported by the Magento release; verify supported versions per patch level. Record exact Magento and PHP versions and test evidence.

1. Verify package graph, Composer lock, physical vendor copies, module registration and enabled flags, Magento XML schemas. No unrelated package updates.
2. Core only: no empty visible Del001 menu, no business sections, no frontend asset request. Native configuration still opens the normal first allowed section.
3. One consumer: one Del001 menu and one correctly linked child; fixed logo, native submenu interaction, configuration tab after core Magento tabs.
4. Two independent consumers: one parent, distinct children, no cross-dependencies, no duplicate tab/menu declarations. Disable or remove one consumer and verify the other remains. Never remove Core while a consumer depends on it.
5. Real restricted admin roles: all-access; neither grant; menu only; child only; menu + child; menu + child A but not B. Parent is hidden if no actionable authorized child. Direct child URL and POST access remain controlled by the consumer's ACL/CSRF, not by menu visibility. Core grants must not broaden existing access.
6. Verify active consumer functionality, failed save and cache behavior, login, frontend isolation, CSP console, normal and minified admin assets; no altered authentication settings. Preserve configuration data on rollback.
7. Record actual evidence. Unit/fixture PASS must not be substituted for browser or real ACL qualification.
