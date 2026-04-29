<?php

class Mahasiswa {
    public $nama;
    public $nim;
    public $uts;
    public $uas;

    public function __construct($nama, $nim, $uts, $uas) {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->uts = $uts;
        $this->uas = $uas;
    }

    public function hitungNA() {
        return ($this->uts * 0.4) + ($this->uas * 0.6);
    }

    public function tentukanGrade() {
        $na = $this->hitungNA();
        if ($na >= 80) {
            return 'A';
        } elseif ($na >= 70) {
            return 'B';
        } elseif ($na >= 60) {
            return 'C';
        } elseif ($na >= 50) {
            return 'D';
        } else {
            return 'E';
        }
    }
}

$data_mahasiswa = [
    new Mahasiswa("Qomari Auliyah", "F1D026001", 90, 95),
    new Mahasiswa("Lee Sunbin", "F1D026002", 78, 85),
    new Mahasiswa("Kim Junmyeon ", "F1D026003", 88, 92),
    new Mahasiswa("Byun Baekhyun", "F1D026004", 85, 80),
    new Mahasiswa("Park Chanyeol", "F1D026005", 82, 88),
    new Mahasiswa("Do Kyungsoo", "F1D026006", 95, 90),
    new Mahasiswa("Kim Jongin", "F1D026007", 50, 55), 
    new Mahasiswa("Oh Sehun", "F1D026008", 45, 50),     
    new Mahasiswa("Kim Minseok", "F1D026009", 82, 85),
    new Mahasiswa("Zhang Yixing", "F1D026010", 80, 82),
    new Mahasiswa("Kim Jongdae", "F1D026011", 90, 85),
    new Mahasiswa("Huang Zitao", "F1D026012", 55, 60), 
    new Mahasiswa("Lu Han", "F1D026013", 75, 78),
    new Mahasiswa("Wu Yifan", "F1D026014", 70, 75),
    new Mahasiswa("Kim Mingyu", "F1D026015", 85, 88),
    new Mahasiswa("Hong Mingi", "F1D026016", 80, 85)
];

$total_na_kelas = 0;
foreach ($data_mahasiswa as $mhs) {
    $total_na_kelas += $mhs->hitungNA();
}

$jumlah_mhs = count($data_mahasiswa);
$rata_rata_kelas = ($jumlah_mhs > 0) ? ($total_na_kelas / $jumlah_mhs) : 0;

?>