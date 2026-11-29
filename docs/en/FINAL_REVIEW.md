# Final review

## Fixed
- src/HideMailto.php, src/HideMailtoRole.php: `$this->owner` replaced with `$this->getOwner()` (the `owner` property is removed in SS6).
- tests/HidemailtoTest.php: added missing `use SilverStripe\Dev\SapphireTest;`.

## 🚨 Security issues needing a human
- src/HideMailtoController.php: `user`, `domain` and `subject` come from the URL and go unvalidated into the `Location` header and the mailto output. The default `allowed_domains` is `*`, which makes this an open mailto relay. `RedirectBackURL` is taken from the `Referer` header and rendered in a script/meta redirect.

## ⚠️ Upgrade work still to do
- src/HideMailtoController.php: the controller does its work in `__construct()` and sends output with `echo`/`header()`. This is fragile in SS6, so it should return an HTTPResponse instead. The route in _config/routes.yml uses the bare class name 'HideMailtoController' and should be the FQCN `Sunnysideup\HideMailto\HideMailtoController`.
- src/HideMailto.php: `self::$email_field` and `self::$default_subject` are read directly, so YAML config overrides are ignored. They should use `static::config()->get()`.
- tests/HidemailtoTest.php: has no namespace, and `TestDevBuild` is not a test (it uses shell_exec on `framework/`).
