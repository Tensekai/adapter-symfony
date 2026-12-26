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
if (Symfony::serve(static fn()=>throw new RuntimeException('Unexpected bootstrap'),null,static fn()=>throw new RuntimeException('Unexpected neutral warmup'))) exit(3);
$method=new ReflectionMethod(Symfony::class,'serve');
if($method->getNumberOfRequiredParameters()!==1||$method->getNumberOfParameters()!==3)throw new RuntimeException('Expected one supported factory and optional reset/neutral warmup');
echo "SYMFONY_STOCK_FALLBACK_OK\n";
