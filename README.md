# Tensekai Symfony adapter

Composer integration for PHP 8.5 and Symfony 8.2. The current qualification targets Symfony 8.2.1. This is a release candidate, not a published stable package.

For a qualified stateless application, register the adapter immediately after Composer autoload and before the normal Symfony front controller's lifecycle:

~~~php
if (\Tensekai\Adapters\Symfony\Symfony::serve(static fn () => new \App\Kernel('prod', false))) return;
~~~

Keep the normal Symfony front controller for Classic. Native registration is admitted by Tensekai's internal API, not HTTP headers. No request is replayed after callback dispatch. Use Classic for stateful sessions, multipart uploads and streamed/binary responses. The optional reset callback runs before the framework service reset, request-stack and neutral registry restoration. The native engine still owns Zend/K128, rollback, cancellation and drain.

The lifecycle derives from the verified bundled Symfony callback in the Tensekai core (MIT). The package CI checks real HTTP identity, cookies, headers, and repeatable world reuse; the standalone canonical probe is a separately labeled benchmark reference rather than a production server substitute.
