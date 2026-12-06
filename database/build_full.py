"""Build one fresh-install SQL from the app's existing schema and migrations.

Only unique, newly created scratch databases are written or dropped. Never reads
or exports live application rows. Standard-library Python and MySQL CLI only.
"""
import argparse
import json
import os
from pathlib import Path
import re
import shutil
import subprocess
import uuid

ROOT = Path(__file__).resolve().parent.parent
DBDIR = ROOT / 'database'

def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument('--mysql', default=shutil.which('mysql') or 'C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe')
    parser.add_argument('--host', default='127.0.0.1')
    parser.add_argument('--user', default='root')
    args = parser.parse_args()
    # Passwords, if required, are supplied through MySQL's option file; never log credentials.
    client = [args.mysql, '-h', args.host, '-u', args.user, '--default-character-set=utf8', '-N', '-B']
    dump = str(Path(args.mysql).with_name('mysqldump.exe' if os.name == 'nt' else 'mysqldump'))
    runtime = ROOT / 'tests/runtime/database-full'
    runtime.mkdir(parents=True, exist_ok=True)
    token = uuid.uuid4().hex[:12]
    build_db = 'ql_tuyensinh10_build_' + token
    verify_db = 'ql_tuyensinh10_verify_' + token
    owned = []
    def execute(sql, database=None):
        result = subprocess.run(client + ([database] if database else []), input=sql, text=True,
                                encoding='utf-8', capture_output=True)
        if result.returncode:
            raise RuntimeError(result.stderr.strip())
        return result.stdout.strip()
    def create(database):
        assert re.fullmatch(r'ql_tuyensinh10_(build|verify)_[0-9a-f]{12}', database)
        execute('CREATE DATABASE `%s` CHARACTER SET utf8 COLLATE utf8_general_ci;' % database)
        owned.append(database)
    def audit(database):
        tables = execute('SHOW TABLES;', database).splitlines()
        engines = execute("SELECT COUNT(*) FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND ENGINE<>'InnoDB';", database)
        assert engines == '0', 'All application tables must use InnoDB'
        fks = execute("SELECT TABLE_NAME,CONSTRAINT_NAME,COLUMN_NAME,REFERENCED_TABLE_NAME,REFERENCED_COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME IS NOT NULL ORDER BY TABLE_NAME,CONSTRAINT_NAME,ORDINAL_POSITION;", database)
        grouped = {}
        for line in fks.splitlines():
            table, name, column, parent, parent_column = line.split('\t')
            grouped.setdefault((table,name,parent), []).append((column,parent_column))
        for (table,name,parent), columns in grouped.items():
            join = ' AND '.join('c.`%s`=p.`%s`' % pair for pair in columns)
            nonnull = ' AND '.join('c.`%s` IS NOT NULL' % c for c,_ in columns)
            sql = 'SELECT COUNT(*) FROM `%s` c LEFT JOIN `%s` p ON %s WHERE %s AND p.`%s` IS NULL;' % (table,parent,join,nonnull,columns[0][1])
            assert execute(sql, database) == '0', 'Orphan rows: '+name
        assert execute("SELECT IS_NULLABLE FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='ho_so' AND COLUMN_NAME='so_bao_danh';", database) == 'YES'
        assert execute("SELECT COUNT(*) FROM information_schema.TABLE_CONSTRAINTS WHERE TABLE_SCHEMA=DATABASE() AND CONSTRAINT_TYPE='PRIMARY KEY';", database) == str(len(tables))
        return tables, grouped
    try:
        create(build_db)
        manifest = json.loads((DBDIR/'full_manifest.json').read_text(encoding='utf-8'))
        for name in [manifest['base']] + manifest['migrations']:
            sql = (DBDIR/name).read_text(encoding='utf-8-sig').replace('ql_tuyensinh10',build_db)
            execute(sql, build_db)
            print('Applied:',name,flush=True)
        tables, fks = audit(build_db)
        # Parent-first order permits importing with FK enforcement enabled throughout.
        pending=set(tables); ordered=[]
        while pending:
            ready=sorted(t for t in pending if all(parent not in pending or parent==t for table,_,parent in fks if table==t))
            assert ready, 'Cyclic FK dependency; explicitly model migration order'
            ordered.extend(ready);pending.difference_update(ready)
        command=[dump,'-h',args.host,'-u',args.user,'--default-character-set=utf8',
                 '--skip-comments','--skip-add-drop-table','--skip-add-locks',
                 '--skip-lock-tables','--skip-disable-keys','--complete-insert',
                 '--order-by-primary','--hex-blob',build_db]+ordered
        result=subprocess.run(command,text=True,encoding='utf-8',capture_output=True)
        if result.returncode:raise RuntimeError(result.stderr)
        body=result.stdout
        # mysqldump disables FKs by default; dependency ordering makes that unnecessary.
        body='\n'.join(line for line in body.splitlines() if 'FOREIGN_KEY_CHECKS' not in line)
        assert build_db not in body
        assert not re.search(r'\b(DROP\s+(TABLE|DATABASE)|TRUNCATE\s+TABLE)\b',body,re.I)
        header='''-- FULL APPLICATION DATABASE: fresh installation, MySQL 5.0+ compatibility.
-- Contains fictional demo data and legacy demo login accounts (password 123456).
-- Do not import into a populated database. No tables or databases are dropped.
-- Existing schema names are retained to match the current PHP application.
-- Generated by database/build_full.py from full_manifest.json.
CREATE DATABASE IF NOT EXISTS ql_tuyensinh10 CHARACTER SET utf8 COLLATE utf8_general_ci;
USE ql_tuyensinh10;
SET NAMES utf8;
SET FOREIGN_KEY_CHECKS=1;
'''
        output=header+body+'\n'
        create(verify_db)
        execute(output.replace('ql_tuyensinh10',verify_db),verify_db)
        restored, restored_fks=audit(verify_db)
        assert restored==tables and len(restored_fks)==len(fks)
        for table in tables:
            assert execute('SELECT COUNT(*) FROM `%s`;' % table,build_db)==execute('SELECT COUNT(*) FROM `%s`;' % table,verify_db),table
        (DBDIR/'ql_tuyensinh10_full.sql').write_text(output,encoding='utf-8',newline='\n')
        report={'tables':tables,'table_count':len(tables),'foreign_key_count':len(fks),
                'restore':'passed with FOREIGN_KEY_CHECKS=1','orphan_rows':0,'build_database':build_db,
                'verification_database':verify_db,'test_database':verify_db,'created_databases':owned.copy()}
        (runtime/'build-report.json').write_text(json.dumps(report,ensure_ascii=False,indent=2),encoding='utf-8')
        # Leave only verification DB for the regression runner; its ownership is recorded.
        execute('DROP DATABASE `%s`;' % build_db);owned.remove(build_db)
        print('BUILT:',len(tables),'tables;',len(fks),'foreign keys; fresh restore and row counts passed.')
        print('TEST_DATABASE:',verify_db)
    except BaseException:
        for database in owned:
            execute('DROP DATABASE `%s`;' % database)
        raise

if __name__=='__main__':main()
