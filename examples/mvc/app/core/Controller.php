<?php
class MvcController {
    function render($template, $data) {
        global $config;
        // Template paths come from controller code, never from request input.
        extract($data, EXTR_SKIP);
        $viewFile = MVC_ROOT.'/app/views/'.$template.'.php';
        require MVC_ROOT.'/app/views/layouts/main.php';
    }
    function redirect($route) {
        header('Location: '.mvc_url($route));
        exit;
    }
}
