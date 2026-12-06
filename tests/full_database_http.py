"""Smoke-test page SQL and demo logins using the full build's isolated DB."""
import http.cookiejar
import json
import os
from pathlib import Path
import re
import shutil
import socket
import subprocess
import time
import urllib.parse
import urllib.request

ROOT=Path(__file__).resolve().parent.parent
def main():
    runtime=ROOT/'tests/runtime/database-full'
    report=json.loads((runtime/'build-report.json').read_text(encoding='utf-8'))
    database=report['test_database']
    assert re.fullmatch(r'ql_tuyensinh10_verify_[0-9a-f]{12}',database)
    assert database in report['created_databases']
    with socket.socket() as s:s.bind(('127.0.0.1',0));port=s.getsockname()[1]
    env=os.environ.copy();env['QL_DATABASE_NAME']=database
    sessions=runtime/'sessions';sessions.mkdir(exist_ok=True)
    log=(runtime/'http-server.log').open('w',encoding='utf-8')
    command=[shutil.which('php') or 'php','-d','session.save_path='+str(sessions),'-S','127.0.0.1:'+str(port),'-t',str(ROOT)]
    server=subprocess.Popen(command,cwd=ROOT,env=env,stdout=log,stderr=log,
                            creationflags=subprocess.CREATE_NO_WINDOW if os.name=='nt' else 0)
    base='http://127.0.0.1:'+str(port)+'/HTML/'
    results=[]
    try:
        for attempt in range(60):
            try:
                with socket.create_connection(('127.0.0.1',port),timeout=.3):break
            except OSError:time.sleep(.1)
        for username, pages in [
            ('ngocluong',['index.php','trangchucanbo.php','trangchucanbo.php?dot_id=1&panel=hoso',
             'trangchucanbo.php?dot_id=1&panel=chitieu&quota_view=advanced',
             'trangchucanbo.php?dot_id=1&panel=truong','trangchucanbo.php?dot_id=1&panel=sbd',
             'trangchucanbo.php?dot_id=1&panel=thoigian',
             'demo_quan_ly_phach.php','nhapdiem.php',
             'xt.php?dot_id=1&tab=0&summary_open=1','xt.php?dot_id=1&tab=2&run_open=1',
             'xt.php?dot_id=1&tab=3','congboketqua.php?dot_id=1']),
            ('thuytrang',['index.php','dangkynguyenvong.php']),
            ('hieunghia',['trangchuthuky.php','nhapdiem.php','demo_quan_ly_phach.php'])]:
            opener=urllib.request.build_opener(urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
            login=urllib.parse.urlencode({'username':username,'password':'123456'}).encode()
            with opener.open(base+'dangnhap.php',login,timeout=15) as response:
                assert 'dangnhap.php' not in response.url,'Login did not redirect: '+username
            for page in pages:
                with opener.open(base+page,timeout=15) as response:
                    body=response.read().decode('utf-8',errors='replace')
                    assert response.status==200,(username,page,response.status)
                    assert 'dangnhap.php' not in response.url,('Unexpected login redirect',page)
                    assert not re.search(r'Fatal error|SQLSTATE\[|Uncaught PDOException|<b>Warning</b>|<b>Deprecated</b>',body,re.I),(username,page)
                results.append({'user':username,'page':page,'status':200})
                print('PASS HTTP',username,page,flush=True)
        (runtime/'http-report.json').write_text(json.dumps(results,indent=2),encoding='utf-8')
        print('PASS',len(results),'authenticated page requests across three roles')
    finally:
        server.terminate();server.wait(timeout=10);log.close()
if __name__=='__main__':main()
