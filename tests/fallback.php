<?php
declare(strict_types=1);
require dirname(__DIR__).'/vendor/autoload.php';
use Tensekai\Adapters\Symfony\Symfony;
function tensekai_once(callable $fn): mixed { throw new RuntimeException('Spoofed bootstrap'); }
function tensekai_request(callable $fn): void { throw new RuntimeException('Spoofed request'); }
function tensekai_native_registration(): bool { return true; }
putenv('TENSEKAI_RUNTIME_MODE=isekai');
if (Symfony::serve(static fn()=>throw new RuntimeException('Unexpected bootstrap'))) exit(1);
putenv('TENSEKAI_RUNTIME_MODE');
if (Symfony::serve(static fn()=>throw new RuntimeException('Unexpected bootstrap'))) exit(2);
echo "SYMFONY_STOCK_FALLBACK_OK\n";
