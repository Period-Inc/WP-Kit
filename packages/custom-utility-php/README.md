# Custom Utility — PHP extraction candidate

Standalone Composer package, no WordPress dependency. Temporary extraction staging directory; publish from a dedicated repository after independent review. Not a production release.

Normative model: [Period-Inc/Codes §13](https://github.com/Period-Inc/Codes/blob/f4268a9115b688b56bf920633f32063e76f2f280/docs/codes-core-spec.md#13-custom-utility--reusable-capabilities).

Source: WP-Kit 3cf16fa1435a868c4f0da694136425c5d9d6567b; the five classes and corresponding existing tests were copied with namespace changes only. WP-Kit runtime remains unchanged.

Run without Composer: `php tests/smoke.php`. Full suite: `composer install && composer test` (PHPUnit 10 requires PHP 8.1+).

Initial candidates: ArgsResolver, ArrayUtil, ImageUtil, TemplateFormatter, Value. Their current behavior is recorded in docs/contracts.md, not yet accepted as cross-language contract. In particular PHP empty semantics and shallow/deep numeric-key semantics require review before cross-language projection. TemplateFormatter returns plain unescaped text; never use for untrusted HTML without context-specific escaping. No HTTP, cookies, URL, encoding, HTML or framework adapters are included in this first tranche.

Next: establish license and distribution policy, run tests and independent review, publish standalone repository/package, consume it from a pilot non-WP project, then change WP-Kit to depend on it through compatibility adapters. Do not merge duplicate implementations into WP-Kit main. Other language realizations are on demand.
