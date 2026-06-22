<?php
// Pendaftaran.php

abstract class Pendaftaran {
    // Properti/Atribut Terenkapsulasi (protected)
    // Nilai properti ini dipetakan dari kolom tabel database pada Tahap 1
    protected $id_pendaftaran;
    protected $nama_calon;
    protected $asal_sekolah;
    protected $nilai_ujian;
    protected $biaya_pendaftaran_dasar;

    // Constructor untuk menginisialisasi properti global/induk
    public function __construct($id_pendaftaran, $nama_calon, $asal_sekolah, $nilai_ujian, $biaya_pendaftaran_dasar) {
        $this->id_pendaftaran = $id_pendaftaran;
        $this->nama_calon = $nama_calon;
        $this->asal_sekolah = $asal_sekolah;
        $this->nilai_ujian = $nilai_ujian;
        $this->biaya_pendaftaran_dasar = $biaya_pendaftaran_dasar;
    }

    // Metode Abstrak (Tanpa Isi/Body)
    // Wajib diimplementasikan (overriding) oleh kelas anak nantinya
    abstract public function hitungTotalBiaya();
    abstract public function tampilkanInfoJalur();
}
?>