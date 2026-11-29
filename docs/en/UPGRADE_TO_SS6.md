# Upgrade to Silverstripe CMS 6

## Requirements

- ⚠️ BREAKING CHANGE: Silverstripe 4 and 5 are no longer supported. Change the constraint on `silverstripe/recipe-cms` from `^4.0 || ^5.0` to `^6.0`.

## Class and API changes

- ⚠️ BREAKING CHANGE: `HideMailto` now extends `SilverStripe\Core\Extension` instead of `SiteTreeExtension`. Any code relying on `SiteTreeExtension` hooks should be reviewed. Apply the extension via config to the target class as before.
- ⚠️ BREAKING CHANGE: `HideMailtoRole` now extends `SilverStripe\Core\Extension` instead of `DataExtension`. It adds no database fields, so no `dev/build` changes are expected, but check any subclass or code that relies on `DataExtension` behaviour.
- ⚠️ BREAKING CHANGE: `SilverStripe\View\ViewableData` is replaced by `SilverStripe\Model\ModelData`. `HideMailto::convert_email()` now builds a `ModelData` object. Update any code that type-hints on or checks the return value for `ViewableData`.
- Replace `$this->owner` with `$this->getOwner()` in extension code (the `owner` property is removed in SS6). Done in `HideMailto` and `HideMailtoRole`; do the same in any of your own subclasses.

## Error handling

- ⚠️ BREAKING CHANGE: `HideMailtoController` no longer calls `user_error(..., E_USER_ERROR)`. It now throws `SilverStripe\Control\HTTPResponse_Exception`:
  - Unknown member ID: HTTP 404 (was a 500 error).
  - Domain not in the allowed list: HTTP 403 (was a 500 error).
- Update any monitoring, tests or error handling that expected the old 500 responses.

## Tests

- `tests/HidemailtoTest.php` now imports `SilverStripe\Dev\SapphireTest`.

## 🚨 Critical review required

**🚨 SECURITY: `HideMailtoController` takes `user`, `domain` and `subject` from the URL and passes them unvalidated into the `Location` header and the mailto output. The default `allowed_domains` is `*`, which makes this an open mailto relay. Validate and escape these values, and set `allowed_domains` explicitly in your project config.**

**🚨 SECURITY: `RedirectBackURL` is taken from the `Referer` header and rendered in a script/meta redirect. Validate it (for example, only allow local URLs) before use.**

**🚨 `HideMailtoController` does its work in `__construct()` and outputs directly with `echo`/`header()`. This is fragile in SS6. Refactor it to return an `HTTPResponse` from an action.**

**🚨 The route in `_config/routes.yml` uses the bare class name `HideMailtoController`. Change it to the FQCN `Sunnysideup\HideMailto\HideMailtoController`.**

**🚨 `HideMailto` reads `self::$email_field` and `self::$default_subject` directly, so YAML config overrides are ignored. Replace with `static::config()->get('email_field')` / `static::config()->get('default_subject')`.**

**🚨 `tests/HidemailtoTest.php` has no namespace, and `TestDevBuild` is not a real test (it uses `shell_exec` on the `framework/` directory, which does not exist in SS6). Rewrite or remove it.**

**🚨 The upgrade left unused imports (`SiteTreeExtension`-era leftovers such as `Email`, `Convert`, `Requirements`, `Member`, `Director`, `ContentController`) and stray blank lines in `src/`. Clean these up.**
