<?php
class MvcPeriodValidationException extends Exception {}
class MvcPeriodService {
    var $pdo;
    var $periods;
    function __construct($pdo, $periods) { $this->pdo = $pdo; $this->periods = $periods; }
    function validateDate($value) {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $value, $parts)) return false;
        return (int)$parts[1] >= 1000 && checkdate((int)$parts[2], (int)$parts[3], (int)$parts[1]);
    }
    function create($data) {
        if (!preg_match('/^.{1,200}$/us', $data['ten_dot'])) throw new MvcPeriodValidationException('Tên đợt phải có từ 1 đến 200 ký tự.');
        if (!ctype_digit($data['ky_thi_id']) || (int)$data['ky_thi_id'] < 1) throw new MvcPeriodValidationException('Chọn kỳ thi hợp lệ.');
        if (!$this->validateDate($data['ngay_mo']) || !$this->validateDate($data['ngay_dong'])) throw new MvcPeriodValidationException('Ngày mở hoặc ngày đóng không hợp lệ.');
        if ($data['ngay_mo'] > $data['ngay_dong']) throw new MvcPeriodValidationException('Ngày đóng phải từ ngày mở trở đi.');
        if (!is_numeric($data['delta']) || $data['delta'] < 0 || $data['delta'] > 10) throw new MvcPeriodValidationException('Delta phải từ 0 đến 10.');
        $this->pdo->beginTransaction();
        try {
            $this->periods->lockExams();
            if (!$this->periods->examExists($data['ky_thi_id'])) throw new MvcPeriodValidationException('Kỳ thi không tồn tại.');
            $id = $this->periods->insert($data);
            $this->pdo->commit();
            return $id;
        } catch (Exception $error) {
            $this->pdo->rollBack();
            throw $error;
        }
    }
}
