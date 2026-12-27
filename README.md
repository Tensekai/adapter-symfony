# Symfony Maseki for Tensekai

Official independent Composer adapter connecting Symfony to Tensekai's isolated Isekai runtime. One implementation supports the qualified framework series; Classic remains the ordinary framework lifecycle.

## Compatibility qualification

| Framework series | PHP minors tested in native Tensekai Classic and Isekai |
|---|---|
| Symfony 5.4, 6.4 | 8.1, 8.2, 8.3, 8.4, 8.5, 8.6 |
| Symfony 7.4 | 8.2, 8.3, 8.4, 8.5, 8.6 |
| Symfony 8.1, 8.2 | 8.4, 8.5, 8.6 |

The PHP 8.5 matched comparison resolved framework-bundle 5.4.59, 6.4.53, 7.4.27, 8.1.15 and 8.2.2. Symfony 8.0 could not be qualified because Composer blocked vulnerable dependency versions. We do not bypass advisories.

These are tested series and exact resolved dependency locks, not a claim that every historical patch is safe. PHP security maintenance and framework support windows are separate from technical compatibility. PHP 8.1 is upstream EOL. Do not use an EOL runtime for an internet-facing deployment. Composer's PHP and framework constraints are installation constraints, not a substitute for the tested combinations.

Evidence: [PHP 8.1–8.4 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52128117502), [PHP 8.5 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52120289997), [PHP 8.6 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52124446507), [consolidated core gate](https://github.com/Tensekai/Tensekai/actions/runs/52128318792), [same-runner series comparison](https://github.com/Tensekai/Tensekai/actions/runs/52124669013). See the [qualification report](https://github.com/Tensekai/Tensekai/blob/main/docs/manual/php-qualification-checkpoint.md). Stable package publication remains a separate milestone.

Install `tensekai/adapter-symfony` with Composer using the approved version from this repository. Create case-sensitive `Madosho` in the private application root (not the public directory):

~~~toml
isekai = true
~~~

For a qualified application, register the adapter immediately after Composer autoload and before the normal Symfony front controller's lifecycle:

~~~php
if (\Tensekai\Adapters\Symfony\Symfony::serve(static fn () => new \App\Kernel('prod', false))) return;
~~~

Keep the normal Symfony front controller for Classic. Native registration is admitted by Tensekai's internal API, not HTTP headers. No request is replayed after callback dispatch. The unified registered runtime has separate native session, multipart, shutdown and declared streaming qualification. New middleware, session drivers, native-resource and extension combinations still require application-level validation. Use Classic for otherwise incompatible applications. The optional reset callback runs before the framework service reset, request-stack and neutral registry restoration. The native engine still owns Zend/K128, rollback, cancellation and drain.

The Composer package is the authoritative adapter. The package CI checks identity, cookies, headers and repeatable world reuse. The [unified checkpoint](https://github.com/Tensekai/Tensekai/releases/tag/v0.3.0-rc.1) and its [actual package lifecycle CI](https://github.com/Tensekai/Tensekai/actions/runs/51961190056) separately qualify the real engine. A diagnostic benchmark probe is not a production substitute. MIT attribution retained.

## Optional framework route cache (not a Tensekai default)

Run `APP_ENV=prod APP_DEBUG=0 php bin/console cache:warmup` in the staged
release with an empty cache before qualifying or activating the new generation.
Symfony writes its compiled matcher and generator to the configured build
directory. The adapter uses the application kernel with the same environment
and debug setting, and Symfony loads the compiled routes through its normal
router.

Keep the generated files with the release and warm them again for each new
release or cache configuration. The optional neutral-service prewarm for Isekai
can load the matcher during boot. Deployment cache generation remains the
responsibility of Symfony's console.

## Snapshot entrypoint and explicit neutral initialization

A qualified registered snapshot owner accepts the same Composer entrypoint. The optional third argument to `Symfony::serve($factory, $reset, $neutralWarmup)` is a developer-supplied read-only neutral initializer receiving the booted kernel. It runs before snapshot registration, never for Classic. Do not dispatch arbitrary real user routes or write external state. A failed startup prevents activation. Standard buffered requests retain their real HTTP metadata; the runtime owns mandatory restore and retirement.

## Dynamic streaming

Ordinary Isekai APIs are buffered. Declare exact dynamic streaming paths in private Madosho:

~~~toml
isekai = true
streaming_routes = ["/events"]
~~~

Classic needs no declaration. Static files are served directly by Tensekai. Requests cannot force streaming through a header; no re-execution after dispatch. See the [runtime manual](https://github.com/Tensekai/Tensekai/tree/main/docs/manual).
