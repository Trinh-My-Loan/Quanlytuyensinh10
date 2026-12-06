<?php
return array(
    'base_url' => getenv('QL_MVC_BASE_URL') ? rtrim(getenv('QL_MVC_BASE_URL'), '/') : '/tuyensinh10/Quanlytuyensinh10/examples/mvc/public',
    'login_url' => getenv('QL_MVC_LOGIN_URL') ? getenv('QL_MVC_LOGIN_URL') : '/tuyensinh10/Quanlytuyensinh10/HTML/dangnhap.php',
    'timezone' => 'Asia/Ho_Chi_Minh'
);
