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

Evidence: [PHP 8.1–8.4 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52128117502), [PHP 8.5 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52120289997), [PHP 8.6 PGO](https://github.com/Tensekai/Tensekai/actions/runs/52124446507), [consolidated core gate](https://github.com/Tensekai/Tensekai/actions/runs/52128318792), [same-runner series comparison](https://github.com/Tensekai/Tensekai/actions/runs/52124669013). See the [qualification report](https://github.com/Tensekai/Tensekai/blob/main/docs/manual/php-qualification-checkpoint.md). Version v0.3.0 is available on [Packagist](https://packagist.org/packages/tensekai/adapter-symfony).

In a new staged release directory, install the public stable package with `composer require tensekai/adapter-symfony:^0.3 --no-scripts`. For subsequent installs, `composer install --no-scripts` avoids warming the production cache before all routes and configuration are staged. Create case-sensitive `Madosho` in the private application root (not the public directory):

~~~toml
isekai = true
~~~

### Complete standard Symfony front controller

Fresh standard Symfony skeletons using the public v0.3.0 adapter and the signed PHP 8.5.14 runtime passed 65 synthetic identity requests per mode (Classic and Isekai) for all five qualified series: 5.4, 6.4, 7.4, 8.1 and 8.2. [Clean staged-project matrix](https://github.com/Tensekai/Tensekai/actions/runs/52328190779). This is the exact CLI and native admission recipe tested, not a guarantee for arbitrary custom applications or all historical patches.

For a standard skeleton using Symfony Dotenv, back up and replace the application's `public/index.php` (the private root contains `composer.json`, `vendor/`, `src/` and `.env`). Do not require `vendor/autoload_runtime.php` again after using this explicit kernel lifecycle:

~~~php
<?php
declare(strict_types=1);
require_once dirname(__DIR__).'/vendor/autoload.php';

$factory = static function () {
    (new \Symfony\Component\Dotenv\Dotenv())->bootEnv(dirname(__DIR__).'/.env');
    $environment = $_SERVER['APP_ENV'] ?? $_ENV['APP_ENV'] ?? 'prod';
    $debug = filter_var($_SERVER['APP_DEBUG'] ?? $_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOL);
    return new \App\Kernel($environment, $debug);
};

if (\Tensekai\Adapters\Symfony\Symfony::serve($factory)) return;

$kernel = $factory();
$request = \Symfony\Component\HttpFoundation\Request::createFromGlobals();
$response = $kernel->handle($request);
$response->send();
$kernel->terminate($request, $response);
~~~

Prepare the production cache in a fresh staged private application directory using the matching PHP CLI and your qualified extensions. Do not copy or share an earlier release's generated `var/cache/prod` directory. Composer auto-scripts can warm an empty router before routes have been defined, and a same-second cache clear can retain that matcher. The verified fresh-project procedure starts with no prior production cache; never delete a live/shared cache. Complete route definitions and configuration before warming. For the standard APT installation, the bundled CLI is `/usr/lib/tensekai/php-cli`. Replace the example path with an actual ordinary GET route in your application:

~~~sh
PHP_CLI=/usr/lib/tensekai/php-cli
APP_ENV=prod APP_DEBUG=0 "$PHP_CLI" bin/console cache:clear --no-warmup
APP_ENV=prod APP_DEBUG=0 "$PHP_CLI" bin/console cache:warmup
APP_ENV=prod APP_DEBUG=0 "$PHP_CLI" bin/console router:match /your-route --method=GET
~~~

For all five tested series, the verified clean-staging fixture additionally used the actual container router before HTTP startup, because `router:match` can use a tracing matcher. Use a temporary private `warm-router.php` next to `composer.json`, not in `public/`. This runs route matching only, not a controller.

~~~php
<?php
require __DIR__.'/vendor/autoload.php';
(new \Symfony\Component\Dotenv\Dotenv())->bootEnv(__DIR__.'/.env');
$kernel = new \App\Kernel('prod', false);
$kernel->boot();
$router = $kernel->getContainer()->get('router');
$request = \Symfony\Component\HttpFoundation\Request::create('http://localhost'.$argv[1], 'GET');
$router->getContext()->fromRequest($request);
$match = $router->matchRequest($request);
echo $match['_route'], PHP_EOL;
$kernel->shutdown();
~~~

~~~sh
APP_ENV=prod APP_DEBUG=0 "$PHP_CLI" warm-router.php /your-route
~~~

Use the actual route authority/scheme if your app has host-specific requirements. Confirm a match, remove the temporary script, and retain the generated cache with that deployment. Activate Isekai only after verifying real application lifecycle and the `TENSEKAI_CORE_DEFAULT_ACTIVE source=registered-snapshot` marker; otherwise leave `isekai = false`.

The explicit fallback above retains Symfony's normal Classic kernel handle/send/terminate lifecycle; verify environment, debug settings and boot behavior. An HTTP 200 alone is not evidence of Isekai activation. Native registration is admitted by Tensekai's internal API, not HTTP headers. No request is replayed after callback dispatch. The unified registered runtime has separate native session, multipart, shutdown and declared streaming qualification. New middleware, session drivers, native-resource and extension combinations still require application-level validation. Use Classic for otherwise incompatible applications. The optional reset callback runs before the framework service reset, request-stack and neutral registry restoration. The native engine still owns Zend/K128, rollback, cancellation and drain.

The Composer package is the authoritative adapter. The package CI checks identity, cookies, headers and repeatable Isekai reuse. The [unified checkpoint](https://github.com/Tensekai/Tensekai/releases/tag/v0.3.0-rc.1) and its [actual package lifecycle CI](https://github.com/Tensekai/Tensekai/actions/runs/51961190056) separately qualify the real engine. A diagnostic benchmark probe is not a production substitute. MIT attribution retained.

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

## Exact Classic vs Isekai benchmark

On frozen Tensekai core `94bfb2e3c7aabfb1c1f5734f1cc2419aa1bdbd44`, this exact adapter source `d5afea309e3e4d7c264597b12f523e22c8e990bc` was measured on GitHub Actions using PHP 8.5.14, two dedicated server CPUs, separate loader/database CPUs, C64 and four repetitions on each matched runner. Every response was checked; zero errors across these adapter measurements. SQL rows use +5 ms added database latency. Classic uses the ordinary request lifecycle; Isekai uses the eligible registered adapter. NoSQL = no database access. Compare within each row, not across runner instances. [Exact CI](https://github.com/Tensekai/Tensekai/actions/runs/52237442682) · [Full metrics and methodology](https://github.com/Tensekai/Tensekai/blob/main/docs/benchmark-evidence/2026-12-28/FINAL-MATCHED.md). Numeric RPS are validated successful responses, PSS in MiB.

| Workload | Classic RPS | Isekai RPS | Isekai / Classic | Classic PSS | Isekai PSS | Classic p99 (ms) | Isekai p99 (ms) |
|---|---:|---:|---:|---:|---:|---:|---:|
| mysql Read +5 ms | 349 | 🟢 2,725 | 7.81× | 60.0 | 342.6 | 188.25 | 30.23 |
| mysql Search +5 ms | 342 | 🟢 2,521 | 7.37× | 60.2 | 345.3 | 191.90 | 33.53 |
| mysql CRUD +5 ms | 74 | 🟢 1,018 | 13.85× | 60.5 | 346.9 | 888.48 | 80.67 |
| No SQL | 1,531 | 🟢 9,788 | 6.39× | 58.0 | 329.1 | 46.85 | 9.31 |
| postgres Read +5 ms | 363 | 🟢 3,094 | 8.52× | 60.4 | 341.6 | 180.22 | 23.24 |
| postgres Search +5 ms | 359 | 🟢 2,975 | 8.28× | 60.8 | 343.6 | 182.97 | 29.27 |
| postgres CRUD +5 ms | 109 | 🟢 1,708 | 15.65× | 60.9 | 344.2 | 597.83 | 44.82 |

This is an exact candidate measurement, not a throughput guarantee or universal security certification. The adapter is published on Packagist; this benchmark does not claim universal application compatibility.

## Matched comparisons with other servers

These are the exact published successful requests per second from the final matched matrix, not estimates or results from the paired Classic/Isekai table above. PHP 8.5.14, C64, four counterbalanced repetitions, two server CPUs, separate load and database CPUs. Compare each row only within its actual job. Additional database latency is imposed by the fixture. Green = highest of the listed arms; red = lower; ⚠ = comparator errors reported in the artifact; dash = not measured.

### Classic

| Framework | Workload | DB delay | Tensekai | Nginx/FPM | Apache/FPM | FrankenPHP Classic |
|---|---|---|---:|---:|---:|---:|
| Symfony | No SQL | — | 🟢 3,028 | 2,629 | 2,286 | 2,713 |
| Symfony | mysql Read | 5 ms | 🟢 343 | 146 | 145 | 144 |
| Symfony | mysql Search | 5 ms | 🟢 336 | 145 | 143 | 142 |
| Symfony | mysql CRUD | 5 ms | 🟢 74 | 57 | 57 ⚠ | 57 |
| Symfony | postgres Read | 5 ms | 🟢 339 | 113 | 114 | 112 |
| Symfony | postgres Search | 5 ms | 🟢 333 | 112 | 113 | 112 |
| Symfony | postgres CRUD | 5 ms | 🟢 104 | 65 | 64 | 63 |

### Isekai

| Framework | Workload | DB delay | Tensekai | FrankenPHP Worker | RoadRunner |
|---|---|---|---:|---:|---:|
| Symfony | No SQL | — | 🟢 26,966 | 10,601 | — |
| Symfony | mysql Read | 0.5 ms | 🟢 4,142 | 1,240 | — |
| Symfony | mysql Search | 0.5 ms | 🟢 3,711 | 1,177 | — |
| Symfony | mysql CRUD | 0.5 ms | 🟢 1,880 | 488 | — |
| Symfony | mysql Read | 1 ms | 🟢 2,703 | 695 | — |
| Symfony | mysql Search | 1 ms | 🟢 2,536 | 680 | — |
| Symfony | mysql CRUD | 1 ms | 🟢 1,139 | 199 | — |
| Symfony | mysql Read | 2 ms | 🟢 4,211 | 374 | — |
| Symfony | mysql Search | 2 ms | 🟢 3,694 | 370 | — |
| Symfony | mysql CRUD | 2 ms | 🟢 1,773 | 145 | — |
| Symfony | mysql Read | 5 ms | 🟢 3,166 | 154 | — |
| Symfony | mysql Search | 5 ms | 🟢 2,899 | 151 | — |
| Symfony | mysql CRUD | 5 ms | 🟢 1,069 | 59 | — |
| Symfony | postgres Read | 0.5 ms | 🟢 2,524 | 175 | — |
| Symfony | postgres Search | 0.5 ms | 🟢 2,364 | 157 | — |
| Symfony | postgres CRUD | 0.5 ms | 🟢 1,477 | 145 | — |
| Symfony | postgres Read | 1 ms | 🟢 2,588 | 194 | — |
| Symfony | postgres Search | 1 ms | 🟢 2,475 | 175 | — |
| Symfony | postgres CRUD | 1 ms | 🟢 1,682 | 153 | — |
| Symfony | postgres Read | 2 ms | 🟢 4,591 | 210 | — |
| Symfony | postgres Search | 2 ms | 🟢 4,311 | 197 | — |
| Symfony | postgres CRUD | 2 ms | 🟢 2,980 | 129 | — |
| Symfony | postgres Read | 5 ms | 🟢 3,031 | 113 | — |
| Symfony | postgres Search | 5 ms | 🟢 2,887 | 113 | — |
| Symfony | postgres CRUD | 5 ms | 🟢 1,606 | 64 | — |

[Primary matched CI](https://github.com/Tensekai/Tensekai/actions/runs/52237442682) · [Exact raw evidence and methodology](https://github.com/Tensekai/Tensekai/blob/main/docs/benchmark-evidence/2026-12-28/FINAL-MATCHED.md).

