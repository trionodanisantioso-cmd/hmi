<?php
class Database
{
    private $db = null;
    private $servername = "localhost";
    private $username = "root";
    private $password = "";
    private $dbname = "hmi";
    private $port = "3306";

    public function __construct()
    {
        try {
            $this->db = new PDO(
                "mysql:host=$this->servername;port=$this->port;dbname=$this->dbname;charset=utf8mb4",
                $this->username,
                $this->password
            );
            $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $this->db->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (Exception $e) {
            $this->db = null;
            error_log('Koneksi database gagal: ' . $e->getMessage());
        }
    }

    /* Nama tabel/kolom tidak boleh bebas (identifier tidak bisa di-bind) */
    private function aman($nama)
    {
        return preg_match('/^[A-Za-z0-9_]+$/', $nama) ? $nama : '';
    }

    private function klausa($where)
    {
        $kolom = [];
        $nilai = [];
        foreach ($where as $key => $value) {
            $key = $this->aman((string)$key);
            if ($key === '') continue;
            $kolom[] = $key . ' = ?';
            $nilai[] = $value;
        }
        return [implode(' AND ', $kolom), $nilai];
    }

    public function show($tabel)
    {
        $tabel = $this->aman($tabel);
        if ($tabel === '' || !$this->db) return [];
        try {
            $q = $this->db->prepare("SELECT * FROM $tabel");
            $q->execute();
            return $q->fetchAll();
        } catch (Exception $e) {
            error_log('show gagal: ' . $e->getMessage());
            return [];
        }
    }

    public function getWhere($tabel, $where)
    {
        $tabel = $this->aman($tabel);
        list($klausa, $nilai) = $this->klausa($where);
        if ($tabel === '' || $klausa === '' || !$this->db) return [];
        try {
            $q = $this->db->prepare("SELECT * FROM $tabel WHERE $klausa");
            $q->execute($nilai);
            return $q->fetchAll();
        } catch (Exception $e) {
            error_log('getWhere gagal: ' . $e->getMessage());
            return [];
        }
    }

    public function get($tabel, $where)
    {
        $tabel = $this->aman($tabel);
        list($klausa, $nilai) = $this->klausa($where);
        if ($tabel === '' || $klausa === '' || !$this->db) return false;
        try {
            $q = $this->db->prepare("SELECT * FROM $tabel WHERE $klausa LIMIT 1");
            $q->execute($nilai);
            return $q->fetch();
        } catch (Exception $e) {
            error_log('get gagal: ' . $e->getMessage());
            return false;
        }
    }

    public function countWhere($tabel, $where)
    {
        $tabel = $this->aman($tabel);
        list($klausa, $nilai) = $this->klausa($where);
        if ($tabel === '' || !$this->db) return 0;
        $sql = "SELECT COUNT(*) FROM $tabel" . ($klausa !== '' ? " WHERE $klausa" : '');
        try {
            $q = $this->db->prepare($sql);
            $q->execute($nilai);
            return (int)$q->fetchColumn();
        } catch (Exception $e) {
            error_log('countWhere gagal: ' . $e->getMessage());
            return 0;
        }
    }

    public function del($tabel, $where)
    {
        $tabel = $this->aman($tabel);
        list($klausa, $nilai) = $this->klausa($where);
        if ($tabel === '' || $klausa === '' || !$this->db) return 0;
        try {
            $q = $this->db->prepare("DELETE FROM $tabel WHERE $klausa");
            $q->execute($nilai);
            return $q->rowCount();
        } catch (Exception $e) {
            error_log('del gagal: ' . $e->getMessage());
            return 0;
        }
    }

    public function insert($table, $data = [])
    {
        $table = $this->aman($table);
        if ($table === '' || empty($data) || !$this->db) return 0;
        $kolom = [];
        foreach (array_keys($data) as $k) {
            $k = $this->aman((string)$k);
            if ($k !== '') $kolom[] = $k;
        }
        if (count($kolom) !== count($data)) return 0;
        $placeholder = implode(',', array_fill(0, count($kolom), '?'));
        $sql = "INSERT INTO $table (" . implode(',', $kolom) . ") VALUES ($placeholder)";
        try {
            $q = $this->db->prepare($sql);
            $q->execute(array_values($data));
            return 1;
        } catch (Exception $e) {
            error_log('insert gagal: ' . $e->getMessage());
            return 0;
        }
    }

    public function save($tabel, $setvals = [], $condition = [])
    {
        $tabel = $this->aman($tabel);
        if ($tabel === '' || empty($setvals) || empty($condition) || !$this->db) return 0;

        $set = [];
        $nilai = [];
        foreach ($setvals as $key => $value) {
            $key = $this->aman((string)$key);
            if ($key === '') continue;
            $set[] = $key . ' = ?';
            $nilai[] = $value;
        }
        list($klausa, $nilaiWhere) = $this->klausa($condition);
        if (empty($set) || $klausa === '') return 0;

        $sql = "UPDATE $tabel SET " . implode(', ', $set) . " WHERE $klausa";
        try {
            $q = $this->db->prepare($sql);
            $q->execute(array_merge($nilai, $nilaiWhere));
            return 1;
        } catch (Exception $e) {
            error_log('save gagal: ' . $e->getMessage());
            return 0;
        }
    }

    /* Parameter opsional: pemanggilan lama $db->sql($sql) tetap berfungsi */
    public function sql($sql, $params = [])
    {
        if (!$this->db) return [];
        try {
            $q = $this->db->prepare($sql);
            $q->execute($params);
            return $q->fetchAll();
        } catch (Exception $e) {
            error_log('sql gagal: ' . $e->getMessage());
            return [];
        }
    }
}
?>
