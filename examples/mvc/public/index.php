<?php
// Only this entry point and static assets belong in the production DocumentRoot.
try {
    require dirname(__FILE__).'/../bootstrap.php';
    $routes = array(
        'periods.index' => array('GET','index'),
        'periods.create' => array('GET','create'),
        'periods.store' => array('POST','store')
    );
    $route = mvc_input($_GET, 'route', 'periods.index');
    if (!isset($routes[$route])) { header('HTTP/1.1 404 Not Found'); exit('Không tìm thấy trang.'); }
    if ($_SERVER['REQUEST_METHOD'] !== $routes[$route][0]) {
        header('HTTP/1.1 405 Method Not Allowed'); header('Allow: '.$routes[$route][0]); exit('Phương thức không hợp lệ.');
    }
    $users = new MvcUser($pdo);
    $actor = isset($_SESSION['user_id']) ? $users->find($_SESSION['user_id']) : false;
    if (!$actor) { header('Location: '.$config['login_url']); exit; }
    if (!in_array($actor['role'], array('canbo','admin'))) { header('HTTP/1.1 403 Forbidden'); exit('Chức năng dành cho cán bộ hoặc quản trị viên.'); }
    $periods = new MvcPeriod($pdo);
    $service = new MvcPeriodService($pdo, $periods);
    $controller = new MvcPeriodController($periods, $service, $actor);
    $method = $routes[$route][1];
    $controller->$method();
} catch (Exception $error) {
    error_log($error->getMessage());
    header('HTTP/1.1 500 Internal Server Error');
    echo 'Không thể xử lý yêu cầu. Vui lòng kiểm tra nhật ký máy chủ.';
}
