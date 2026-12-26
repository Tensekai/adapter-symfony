# Tensekai Symfony adapter

Composer integration for PHP 8.5 and Symfony 8.2. The current qualification targets Symfony 8.2.1. This is a release candidate, not a published stable package.

For a qualified stateless application, register the adapter immediately after Composer autoload and before the normal Symfony front controller's lifecycle:

~~~php
if (\Tensekai\Adapters\Symfony\Symfony::serve(static fn () => new \App\Kernel('prod', false))) return;
~~~

Keep the normal Symfony front controller for Classic. Native registration is admitted by Tensekai's internal API, not HTTP headers. No request is replayed after callback dispatch. Use Classic for stateful sessions, multipart uploads and streamed/binary responses. The optional reset callback runs before the framework service reset, request-stack and neutral registry restoration. The native engine still owns Zend/K128, rollback, cancellation and drain.

The lifecycle derives from the verified bundled Symfony callback in the Tensekai core (MIT). The package CI checks real HTTP identity, cookies, headers, and repeatable world reuse; the standalone canonical probe is a separately labeled benchmark reference rather than a production server substitute.

## Compile routes at deploy time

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
