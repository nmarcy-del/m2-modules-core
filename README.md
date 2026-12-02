# Del001 Core

Shared administration navigation for Del001 Magento extensions. Version 1.0.0 is an unpublished development candidate.

## Compatibility

Targets Magento Open Source 2.4.6–2.4.9 with the PHP versions supported by each Magento release (package range PHP 8.1–8.5). Runtime qualification on all four Magento versions is required before release. No storefront output, database schema, configuration writes, new controllers, authentication changes, telemetry, or external assets.

## Installation

The package is `del001/magento2-core`. Once published, consuming extensions should require `^1.0` and Composer will install it automatically. For unpublished candidates use local Composer path repositories with a local `1.0.0` version override. Do not combine app/code and Composer copies. Enable `Del001_Core` before/with its consumers and use the standard Magento installation/upgrade and deployment workflow. Keep backups. Do not disable/remove Core while dependent extensions are enabled.

## Stable integration contract

- Parent menu: `Del001_Core::del001`.
- Menu ACL: `Del001_Core::del001`, a separate leaf permission directly beneath `Magento_Backend::admin`. Grant it to restricted roles that need the shared navigation. This permission does not grant any child operation or configuration access. Each child retains its own actual ACL. Existing module ACL identifiers and grants should not be moved or rewritten merely to adopt Core.
- Shared system configuration tab: `del001`, sort order 1000. Consuming modules must not redeclare it.
- Fixed menu identity: `Del001_Core::images/logo.png`. Not sourced from a configurable admin logo. Keep the native text label and keyboard navigation.
- Each consumer declares its Composer dependency and sequence after `Del001_Core`, owns its own menu entry, route, resource and settings. Never declare a second `add` for the parent. No placeholder children for absent extensions.

For example, a consumer's `etc/adminhtml/menu.xml`:

```xml
<config xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"
        xsi:noNamespaceSchemaLocation="urn:magento:module:Magento_Backend:etc/menu.xsd">
    <menu>
        <add id="Del001_Example::settings" title="Example" module="Del001_Example"
             sortOrder="20" parent="Del001_Core::del001"
             action="example/settings/index" resource="Del001_Example::settings"/>
    </menu>
</config>
```

The example is documentation, not a registered module. Native Magento menu checks still apply. An adminhtml-only after-plugin on `Menu\Item::isAllowed()` may turn an allowed **parent** result into false if there is no accessible actionable descendant. It never changes a denial to an allowance or changes other items; the actual controller/configuration ACL remains independent. Core alone has no visible actionable entry. A role with a child grant but no Core menu grant can still use its previously authorized route or classic settings where available; grant the menu permission for discoverability. Do not grant broad access to other resources to make the menu visible.

## Qualification

Run `php Test/Standalone/menu-visibility.php` for isolated logic tests (test doubles, not real Magento ACL). Validate the merged XML, module dependencies, real menu and CSS on Magento 2.4.6, 2.4.7, 2.4.8 and 2.4.9. Test Core alone, one extension, multiple extensions or a temporary test consumer, disabling/removing a consumer, all-access role, neither grant, menu-only grant, child-only grant, menu + permitted child and menu + denied child. Check direct unauthorized URLs as well as menu visibility; no duplicate entries, no frontend assets, no auth/CSP changes. Perform DI compilation, static deployment and rollback in isolated labs. See `docs/qualification.md`.

## Development

Canonical repository: `https://github.com/nmarcy-del/m2-modules-core`. Stable branch `master`, integration branch `develop`, feature branches as needed. No published release until all required qualification passes. The bundled navigation logo is the Del001 icon supplied by the project owner, reused from the verified AdminUiColorSwap source.

License: [GPL-3.0-only](LICENSE).
