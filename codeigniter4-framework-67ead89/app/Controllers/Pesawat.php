<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pesawat extends BaseController
{
    public function index()
    {
        $db = \Config\Database::connect();

        // Ambil data pesawat beserta akumulasi total pengeluaran masing-masing
        $pesawat = $db->query("
            SELECT 
                p.id_pesawat, 
                p.kode_registrasi, 
                p.tipe_pesawat, 
                COALESCE(SUM(td.subtotal), 0) AS total_pengeluaran,
                COUNT(DISTINCT nh.id_nota) AS total_transaksi
            FROM pesawat p
            LEFT JOIN nota_header nh ON p.id_pesawat = nh.id_pesawat
            LEFT JOIN transaksi_detail td ON nh.id_nota = td.id_nota
            GROUP BY p.id_pesawat, p.kode_registrasi, p.tipe_pesawat
            ORDER BY p.id_pesawat ASC
        ")->getResultArray();

        $data = [
            'pesawat' => $pesawat
        ];

        return view('pesawat_index', $data);
    }

    public function simpan()
    {
        $db = \Config\Database::connect();

        $kode_registrasi = $this->request->getPost('kode_registrasi');
        $tipe_pesawat     = $this->request->getPost('tipe_pesawat');

        if (empty($kode_registrasi) || empty($tipe_pesawat)) {
            return redirect()->to('/pesawat')->with('error', 'Semua field wajib diisi!');
        }

        $db->table('pesawat')->insert([
            'kode_registrasi' => strtoupper($kode_registrasi),
            'tipe_pesawat'    => $tipe_pesawat
        ]);

        return redirect()->to('/pesawat')->with('success', 'Armada pesawat baru berhasil ditambahkan!');
    }

    public function hapus($id_pesawat)
    {
        $db = \Config\Database::connect();

        // Cek apakah ada transaksi terikat
        $cekTransaksi = $db->table('nota_header')->where('id_pesawat', $id_pesawat)->countAllResults();

        if ($cekTransaksi > 0) {
            return redirect()->to('/pesawat')->with('error', 'Pesawat tidak dapat dihapus karena memiliki riwayat transaksi pengeluaran!');
        }

        $db->table('pesawat')->where('id_pesawat', $id_pesawat)->delete();

        return redirect()->to('/pesawat')->with('success', 'Armada pesawat berhasil dihapus!');
    }
}