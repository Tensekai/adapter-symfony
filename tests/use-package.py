"""Replace only the test fixture's bundled callback with the installed package."""
import pathlib,sys
app=pathlib.Path(sys.argv[1])
p=app/'public/index.php'
s=p.read_text()
start=s.index("    require_once dirname(__DIR__).'/saker-callback/Http.php';")
end=s.index("\n}",start)
s=s[:start]+r"""    $id=bin2hex(random_bytes(8));
    if (\Tensekai\Adapters\Symfony\Symfony::serve(static fn()=>new FixtureKernel($id))) return;
    throw new \RuntimeException('Packaged Symfony native registration was not admitted');"""+s[end:]
p.write_text(s)
