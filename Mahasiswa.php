<?php
require_once __DIR__ . '/User.php';

class Mahasiswa extends User {
    protected $prodi;

    public function __construct($nama, $nim, $prodi) {
        parent::__construct($nama, $nim);
        $this->prodi = $prodi;
    }

    public function getProdi() {
        return $this->prodi;
    }
}