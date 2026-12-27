<?php
declare(strict_types=1);

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\Console\Input\ArrayInput;
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Kernel;
use Symfony\Component\Routing\Loader\Configurator\RoutingConfigurator;
use Symfony\Component\Routing\Matcher\CompiledUrlMatcher;
use Tensekai\Adapters\Symfony\SnapshotDispatcher;

require dirname(__DIR__).'/vendor/autoload.php';

final class RouteCacheKernel extends Kernel
{
    use MicroKernelTrait;

    public function __construct(private readonly string $root)
    {
        parent::__construct('prod', false);
    }

    public function getProjectDir(): string
    {
        return $this->root;
    }

    private function configureContainer(ContainerConfigurator $container): void
    {
        $container->extension('framework', ['secret' => 'fixture-only']);
    }

    private function configureRoutes(RoutingConfigurator $routes): void
    {
        $routes->add('probe', '/probe/{value}')->controller([$this, 'probe'])->methods(['GET']);
    }

    public function probe(string $value): Response
    {
        return new Response($value);
    }
}

[, $mode, $root] = $argv;
$kernel = new RouteCacheKernel($root);
if ($mode === 'compile') {
    // Older MicroKernelTrait requires the standard skeleton's explicit bundle list.
    if (!is_dir($root.'/config')) mkdir($root.'/config', 0777, true);
    file_put_contents($root.'/config/bundles.php', '<?php return [\\Symfony\\Bundle\\FrameworkBundle\\FrameworkBundle::class => ["all" => true]];');
    $console = new Application($kernel);
    $console->setAutoExit(false);
    $input = new ArrayInput(['command' => 'cache:warmup']);
    $input->setInteractive(false);
    exit($console->run($input));
}

$kernel->boot();
$router = $kernel->getContainer()->get('router');
$path = realpath($router->getOption('cache_dir').'/url_matching_routes.php');
if ($path === false || !is_file($path)) throw new RuntimeException('Missing deploy-time route cache');
$hash = hash_file('sha256', $path);
if ($hash === false) throw new RuntimeException('Cannot read deploy-time route cache');
[$status, , $body] = SnapshotDispatcher::dispatch($kernel, 'GET', '/probe/cache', '', []);
if ($status !== 200 || $body !== 'cache' || !($router->getMatcher() instanceof CompiledUrlMatcher)
    || !in_array($path, get_included_files(), true) || hash_file('sha256', $path) !== $hash) {
    throw new RuntimeException('The packaged adapter did not dispatch the cached route');
}
echo "SYMFONY_DEPLOY_ROUTE_CACHE_OK $hash\n";
