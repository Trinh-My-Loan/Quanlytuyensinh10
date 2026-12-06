"""Run existing PHP regression tests against build_full.py's owned scratch DB.

Original test files are never edited. Temporary copies substitute ONLY the
database-name literal so their safety guards point at the fresh scratch DB.
"""
import argparse
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import uuid

ROOT=Path(__file__).resolve().parent.parent
def main():
    parser=argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--php',default=shutil.which('php') or 'php')
    parser.add_argument('--mysql',default=shutil.which('mysql') or 'C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe')
    parser.add_argument('--cleanup',action='store_true',help='Drop only the uniquely named database owned by this build')
    args=parser.parse_args()
    runtime=ROOT/'tests/runtime/database-full'
    report=json.loads((runtime/'build-report.json').read_text(encoding='utf-8'))
    database=report['test_database']
    assert re.fullmatch(r'ql_tuyensinh10_verify_[0-9a-f]{12}',database)
    assert database in report['created_databases']
    client=[args.mysql,'-h','127.0.0.1','-u','root','--default-character-set=utf8','-N','-B',database]
    current=subprocess.run(client+['-e','SELECT DATABASE();'],capture_output=True,text=True,check=True).stdout.strip()
    assert current==database
    sessions=runtime/'sessions';sessions.mkdir(exist_ok=True)
    env=os.environ.copy();env['QL_DATABASE_NAME']=database
    results=[]
    for source in sorted((ROOT/'tests').glob('*.php')):
        if source.name.startswith('.full-db-'):continue
        text=source.read_text(encoding='utf-8-sig')
        text=text.replace('ql_tuyensinh10_integration',database)
        assert 'ql_tuyensinh10_integration' not in text
        # Bare includes in old tests mean the application root after chdir().
        # Resolve them explicitly so a temporary test copy cannot load its
        # original test (which shares the application module's basename).
        def root_include(match):
            operation, quote, name=match.groups()
            return operation+' '+quote+(ROOT/name).as_posix()+quote if (ROOT/name).is_file() else match.group(0)
        text=re.sub(r'\b((?:require|include)(?:_once)?)\s+([\'"])([A-Za-z0-9_]+\.php)\2',root_include,text)
        temporary=source.with_name('.full-db-'+uuid.uuid4().hex+'.php')
        try:
            temporary.write_text(text,encoding='utf-8')
            result=subprocess.run([args.php,'-d','session.save_path='+str(sessions),str(temporary)],
                                  cwd=ROOT,env=env,capture_output=True,text=True,encoding='utf-8',errors='replace',timeout=90)
            output=(result.stdout+'\n'+result.stderr).strip()
            passed=result.returncode==0 and bool(re.search(r'pass|checks',output,re.I)) and not re.search(r'Fatal error|Warning:|Deprecated:|Use isolated|Use the integration|Use QL_DATABASE_NAME',output,re.I)
            results.append({'test':source.name,'passed':passed,'output':output})
            print(('PASS ' if passed else 'FAIL ')+source.name+': '+output[:350].replace('\n',' / '),flush=True)
        finally:temporary.unlink(missing_ok=True)
    (runtime/'regression-report.json').write_text(json.dumps(results,ensure_ascii=False,indent=2),encoding='utf-8')
    print('TOTAL',len(results),'PASSED',sum(r['passed'] for r in results))
    if args.cleanup:
        subprocess.run(client[:-1]+['-e','DROP DATABASE `%s`;' % database],check=True)
        print('Removed owned scratch database:',database)
    if not all(r['passed'] for r in results):raise SystemExit(1)
if __name__=='__main__':main()
