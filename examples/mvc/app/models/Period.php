<?php
class MvcPeriod {
    var $pdo;
    function __construct($pdo) { $this->pdo = $pdo; }
    function search($keyword) {
        $sql = 'SELECT dt.*,kt.ten_ky_thi,kt.nam_hoc FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id';
        $params = array();
        if ($keyword !== '') {
            $sql .= ' WHERE dt.ten_dot LIKE ? OR kt.ten_ky_thi LIKE ?';
            $params = array('%'.$keyword.'%', '%'.$keyword.'%');
        }
        $stmt = $this->pdo->prepare($sql.' ORDER BY dt.id DESC');
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    function exams() {
        return $this->pdo->query('SELECT id,ten_ky_thi FROM ky_thi ORDER BY id DESC')->fetchAll(PDO::FETCH_ASSOC);
    }
    function examExists($id) {
        $stmt = $this->pdo->prepare('SELECT id FROM ky_thi WHERE id=?');
        $stmt->execute(array($id));
        return (bool)$stmt->fetchColumn();
    }
    function lockExams() {
        // Preserve the lock used by periods.php/app.php for legacy manual IDs.
        $this->pdo->query('SELECT id FROM ky_thi ORDER BY id FOR UPDATE')->fetchAll(PDO::FETCH_ASSOC);
    }
    function insert($data) {
        $id = (int)$this->pdo->query('SELECT COALESCE(MAX(id),0)+1 FROM dot_tuyen_sinh')->fetchColumn();
        $stmt = $this->pdo->prepare('INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,?,?)');
        $stmt->execute(array($id,$data['ky_thi_id'],$data['ten_dot'],$data['ngay_mo'],$data['ngay_dong'],$data['delta'],'khoa'));
        return $id;
    }
}
