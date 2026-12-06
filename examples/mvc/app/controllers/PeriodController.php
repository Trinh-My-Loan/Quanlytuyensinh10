<?php
class MvcPeriodController extends MvcController {
    var $periods;
    var $service;
    var $actor;
    function __construct($periods, $service, $actor) {
        $this->periods = $periods; $this->service = $service; $this->actor = $actor;
    }
    function index() {
        $keyword = mvc_input($_GET, 'q');
        $notice = isset($_SESSION['mvc_notice']) ? $_SESSION['mvc_notice'] : '';
        unset($_SESSION['mvc_notice']);
        $this->render('periods/index', array('actor'=>$this->actor,'keyword'=>$keyword,'periods'=>$this->periods->search($keyword),'notice'=>$notice));
    }
    function create() {
        $this->showForm(array('ten_dot'=>'','ky_thi_id'=>'','ngay_mo'=>'','ngay_dong'=>'','delta'=>'1.00'), '');
    }
    function showForm($old, $error) {
        $this->render('periods/create', array('actor'=>$this->actor,'exams'=>$this->periods->exams(),'old'=>$old,'error'=>$error));
    }
    function store() {
        if (!mvc_csrf_valid(mvc_input($_POST, 'csrf'))) {
            header('HTTP/1.1 403 Forbidden'); echo 'Phiên thao tác không hợp lệ. Hãy tải lại trang.'; return;
        }
        $data = array();
        foreach (array('ten_dot','ky_thi_id','ngay_mo','ngay_dong','delta') as $key) $data[$key] = mvc_input($_POST, $key);
        try {
            $id = $this->service->create($data);
            $_SESSION['mvc_notice'] = 'Đã tạo đợt #'.$id.' ở trạng thái khóa. Cấu hình đầy đủ trước khi mở đăng ký.';
            $this->redirect('periods.index');
        } catch (MvcPeriodValidationException $error) {
            header('HTTP/1.1 422 Unprocessable Entity');
            $this->showForm($data, $error->getMessage());
        }
    }
}
