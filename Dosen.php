<?php
require_once __DIR__ . '/User.php';

class Dosen extends User {
    protected $nidn;
    protected $mataKuliah;

    public function __construct($nama, $nidn, $mataKuliah) {
        parent::__construct($nama, $nidn);
        $this->nidn = $nidn;
        $this->mataKuliah = $mataKuliah;
    }

    public function getMataKuliah() {
        return $this->mataKuliah;
    }
}