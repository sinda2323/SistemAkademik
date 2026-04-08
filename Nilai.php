<?php
require_once __DIR__ . '/Mahasiswa.php';

class Nilai extends Mahasiswa {
    protected $daftarNilai = [];

    public function tambahNilai($matkul, $sks, $nilai) {
        $this->daftarNilai[] = [
            'matkul' => $matkul,
            'sks' => $sks,
            'nilai' => $nilai
        ];
    }

    public function getDaftarNilai() {
        return $this->daftarNilai;
    }

    public function hitungIPK() {
        $totalBobot = 0;
        $totalSks = 0;

        foreach ($this->daftarNilai as $data) {
            $bobot = $data['nilai'] / 25;
            $totalBobot += $bobot * $data['sks'];
            $totalSks += $data['sks'];
        }

        return $totalSks > 0 ? round($totalBobot / $totalSks, 2) : 0;
    }
}