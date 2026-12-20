#!/usr/bin/env python3
"""Same-runner comparison of the standalone canonical artifact and upstream Symfony Runtime."""
import json,os,pathlib,statistics,subprocess,sys
canonical,app,franken,suite,out=map(lambda p:pathlib.Path(p).resolve(),sys.argv[1:])
here=pathlib.Path('experiments/isekai-memory').resolve()
flags=json.loads((canonical/'flags.json').read_text())
base={k:v for k,v in os.environ.items() if not k.startswith('TENSEI_')}
def isolated(dest,extra):
    env=dict(base,**{k:str(v) for k,v in dict(flags,TENSEI_Z27_HOLDOUT=0,TENSEI_Z25_ADAPTIVE=0,TENSEI_OWNERS=4,TENSEI_SECONDS=10,TENSEI_REPEATS=1,**extra).items()})
    subprocess.run([sys.executable,'-u',str(here/'z25-mixed-client.py'),str(canonical/'tensei-http-probe'),str(canonical/'php'),str(app),str(suite),str(dest)],env=env,check=True,timeout=400)
def gate(k,o):
    extra=dict(TENSEI_GATE_ONLY=1,TENSEI_Z2_LONG_GATE=1,TENSEI_RESET_MODE='tracked-verified',TENSEI_TRACKED_EPOCH=k,TENSEI_OWNERS=o)
    # Override canonical owner count without duplicate keyword arguments.
    env=dict(base,**{k:str(v) for k,v in (flags|extra|{'TENSEI_Z25_ADAPTIVE':0,'TENSEI_Z27_HOLDOUT':0}).items()})
    subprocess.run([sys.executable,'-u',str(here/'z25-mixed-client.py'),str(canonical/'tensei-http-probe'),str(canonical/'php'),str(app),str(suite),str(out/f'gate-{k}-{o}')],env=env,check=True,timeout=400)
for k in (1,128):
    for o in (1,4):gate(k,o)
raw=[]
for block in range(4):
    rows={}
    arms=['probe','franken-reset'] if block%2==0 else ['franken-reset','probe']
    for arm in arms:
        dest=out/f'{block}-{arm}'
        if arm=='probe':
            isolated(dest,dict(TENSEI_ORDER=block%2))
        else:
            subprocess.run([sys.executable,'-u',str(here/'z29-franken-symfony.py'),str(franken),str(suite),str(dest),'1',str(block%2)],env=base,check=True,timeout=400)
        rows[arm]=json.loads((dest/'samples.json').read_text())
    raw.append(rows)
    (out/'raw.json').write_text(json.dumps(raw,indent=2))
summary={}
for arm in ('probe','franken-reset'):
    summary[arm]={}
    for c in (1,64):
        rows=[next(x for x in b[arm] if x['concurrency']==c) for b in raw]
        summary[arm][c]={metric:statistics.median(x[metric] for x in rows) for metric in ('rps','cpu_us_per_response','p50_ms','p95_ms','p99_ms')}
        summary[arm][c]['rps_range']=[min(x['rps'] for x in rows),max(x['rps'] for x in rows)]
summary['franken_isolation']=[json.loads((out/f'{i}-franken-reset'/'isolation.json').read_text())['isolated'] for i in range(4)]
(out/'summary.json').write_text(json.dumps(summary,indent=2))
print('SYMFONY_CANONICAL_BASELINE',json.dumps(summary),flush=True)
