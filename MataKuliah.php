<?php
class MataKuliah {
    protected $kodeMatkul;
    protected $namaMatkul;
    protected $sks;

    public function __construct($kodeMatkul, $namaMatkul, $sks) {
        $this->kodeMatkul = $kodeMatkul;
        $this->namaMatkul = $namaMatkul;
        $this->sks = $sks;
    }

    public function getKodeMatkul() {
        return $this->kodeMatkul;
    }

    public function getNamaMatkul() {
        return $this->namaMatkul;
    }

    public function getSks() {
        return $this->sks;
    }
}