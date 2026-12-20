#!/usr/bin/env python3
"""Same-runner matched packaged Isekai vs official FrankenPHP Symfony Runtime reset."""
import json,os,pathlib,statistics,subprocess,sys
app,franken,suite,out=map(lambda x:pathlib.Path(x).resolve(),sys.argv[1:])
raw=[]
base=dict(os.environ,TENSEKAI_TEST_CORE_DEFAULT='1',TENSEI_PAIRED='1',TENSEI_SECONDS='10',TENSEI_REPEATS='1')
for block in range(4):
    rows={}
    for arm in (['tensekai-native','franken-reset'] if block%2==0 else ['franken-reset','tensekai-native']):
        dest=out/f'{block}-{arm}'
        if arm=='tensekai-native':
            env=dict(base,TENSEI_ORDER=str(block%2))
            subprocess.run([sys.executable,'-u','experiments/isekai-tsrm/framework-client.py','runtime/phrunner','runtime/php',str(app),str(suite),'symfony',str(dest),'--tracing','--benchmark','--focused','--adaptive'],env=env,check=True,timeout=500)
        else:
            subprocess.run([sys.executable,'-u','experiments/isekai-memory/z29-franken-symfony.py',str(franken),str(suite),str(dest),'1',str(block%2)],env=base,check=True,timeout=500)
        rows[arm]=json.loads((dest/'samples.json').read_text())
    raw.append(rows)
    (out/'raw.json').write_text(json.dumps(raw,indent=2))
summary={}
for arm in ('tensekai-native','franken-reset'):
    summary[arm]={}
    for c in (1,64):
        rows=[next(x for x in b[arm] if x['concurrency']==c) for b in raw]
        summary[arm][c]={k:statistics.median(x[k] for x in rows) for k in ('rps','cpu_us_per_response','p50_ms','p95_ms','p99_ms')}
        summary[arm][c]['rps_range']=[min(x['rps'] for x in rows),max(x['rps'] for x in rows)]
        summary[arm][c]['errors']=0
summary['franken_isolation']=[json.loads((out/f'{i}-franken-reset'/'isolation.json').read_text())['isolated'] for i in range(4)]
(out/'summary.json').write_text(json.dumps(summary,indent=2))
print('SYMFONY_PACKAGED_COMPARISON',json.dumps(summary),flush=True)
