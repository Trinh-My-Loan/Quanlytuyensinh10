<?php
return array(
    'host' => getenv('QL_DATABASE_HOST') ? getenv('QL_DATABASE_HOST') : '127.0.0.1',
    'name' => getenv('QL_DATABASE_NAME') ? getenv('QL_DATABASE_NAME') : 'ql_tuyensinh10',
    'user' => getenv('QL_DATABASE_USER') ? getenv('QL_DATABASE_USER') : 'root',
    'password' => getenv('QL_DATABASE_PASSWORD') ? getenv('QL_DATABASE_PASSWORD') : ''
);
