<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Pengeluaran extends BaseController
{
    /**
     * Daftar pengeluaran + filter.
     * Parameter GET: q, pesawat (kode_registrasi), kategori, dari, sampai
     */
    public function index()
    {
        $db = \Config\Database::connect();

        $q        = trim((string) $this->request->getGet('q'));
        $pesawat  = trim((string) $this->request->getGet('pesawat'));
        $kategori = trim((string) $this->request->getGet('kategori'));
        $dari     = $this->tanggalValid($this->request->getGet('dari'));
        $sampai   = $this->tanggalValid($this->request->getGet('sampai'));

        $select = 'nh.id_nota, nh.no_nota, nh.tanggal_nota, p.kode_registrasi, p.tipe_pesawat, '
                . 'ip.nama_item, ip.kategori, td.jumlah, td.harga_satuan, td.subtotal';

        // Primary key tabel transaksi_detail (dipakai agar hapus bisa per baris)
        $pk = $this->detailPk($db);
        if ($pk) {
            $select .= ", td.{$pk} AS id_detail";
        }

        $builder = $db->table('transaksi_detail td')
            ->select($select)
            ->join('nota_header nh', 'td.id_nota = nh.id_nota')
            ->join('pesawat p', 'nh.id_pesawat = p.id_pesawat')
            ->join('item_pengeluaran ip', 'td.id_item = ip.id_item')
            ->orderBy('nh.tanggal_nota', 'DESC')
            ->orderBy('nh.id_nota', 'DESC');

        if ($q !== '') {
            $builder->groupStart()
                ->like('nh.no_nota', $q)
                ->orLike('ip.nama_item', $q)
                ->orLike('ip.kategori', $q)
                ->groupEnd();
        }
        if ($pesawat !== '') {
            $builder->where('p.kode_registrasi', $pesawat);
        }
        if ($kategori !== '') {
            $builder->where('ip.kategori', $kategori);
        }
        if ($dari !== '') {
            $builder->where('nh.tanggal_nota >=', $dari);
        }
        if ($sampai !== '') {
            $builder->where('nh.tanggal_nota <=', $sampai);
        }

        $transaksi   = $builder->get()->getResultArray();
        $pesawatList = $db->table('pesawat')->orderBy('kode_registrasi')->get()->getResultArray();

        // Saran autocomplete di modal input + pilihan filter kategori
        $itemList = $db->table('item_pengeluaran')
            ->select('nama_item, kategori')->distinct()
            ->orderBy('nama_item')->orderBy('kategori')
            ->get()->getResultArray();

        $kategoriList = $db->table('item_pengeluaran')
            ->select('kategori')->distinct()
            ->where('kategori IS NOT NULL')
            ->where('kategori !=', '')
            ->orderBy('kategori')
            ->get()->getResultArray();

        return view('pengeluaran_index', [
            'transaksi'      => $transaksi,
            'pesawatList'    => $pesawatList,
            'itemList'       => $itemList,
            'kategoriList'   => $kategoriList,
            'q'              => $q,
            'pesawatFilter'  => $pesawat,
            'kategoriFilter' => $kategori,
            'dari'           => $dari,
            'sampai'         => $sampai,
        ]);
    }

    /**
     * Simpan satu baris pengeluaran (POST dari modal).
     * Nota dengan nomor yang sama (pesawat & tanggal sama) akan diisi item tambahan.
     */
    public function simpan()
    {
        $db = \Config\Database::connect();

        $noNota    = trim((string) $this->request->getPost('no_nota'));
        $tanggal   = $this->tanggalValid($this->request->getPost('tanggal_nota'));
        $idPesawat = trim((string) $this->request->getPost('id_pesawat'));
        $namaItem  = trim((string) $this->request->getPost('nama_item'));
        $kategori  = trim((string) $this->request->getPost('kategori'));
        $jumlah    = (float) $this->request->getPost('jumlah');
        $harga     = (float) $this->request->getPost('harga_satuan');

        // ---- Validasi ----
        $err = [];
        if ($noNota === '')   $err[] = 'No. Nota wajib diisi.';
        if ($tanggal === '')  $err[] = 'Tanggal nota tidak valid.';
        if ($namaItem === '') $err[] = 'Nama item wajib diisi.';
        if ($kategori === '') $err[] = 'Kategori wajib diisi.';
        if ($jumlah <= 0)     $err[] = 'Jumlah harus lebih dari 0.';
        if ($harga < 0)       $err[] = 'Harga satuan tidak boleh negatif.';

        if ($idPesawat === '' || !$db->table('pesawat')->where('id_pesawat', $idPesawat)->countAllResults()) {
            $err[] = 'Pilih unit armada dari daftar.';
        }

        // No. nota yang sama tidak boleh dipakai untuk pesawat / tanggal lain
        $header = $db->table('nota_header')->where('no_nota', $noNota)->get()->getRowArray();
        if ($header && !$err) {
            $samaPesawat = (string) $header['id_pesawat'] === $idPesawat;
            $samaTanggal = substr((string) $header['tanggal_nota'], 0, 10) === $tanggal;
            if (!$samaPesawat || !$samaTanggal) {
                $err[] = "No. Nota {$noNota} sudah dipakai untuk pesawat atau tanggal yang berbeda.";
            }
        }

        if ($err) {
            return redirect()->back()->withInput()->with('error', implode(' ', $err));
        }

        // ---- Simpan ----
        $db->transStart();

        if ($header) {
            $idNota = $header['id_nota'];
        } else {
            $db->table('nota_header')->insert([
                'no_nota'      => $noNota,
                'tanggal_nota' => $tanggal,
                'id_pesawat'   => $idPesawat,
            ]);
            $idNota = $db->insertID();
        }

        // Item dicocokkan berdasarkan nama + kategori
        $item = $db->table('item_pengeluaran')
            ->where('nama_item', $namaItem)
            ->where('kategori', $kategori)
            ->get()->getRowArray();

        if ($item) {
            $idItem = $item['id_item'];
        } else {
            $db->table('item_pengeluaran')->insert([
                'nama_item' => $namaItem,
                'kategori'  => $kategori,
            ]);
            $idItem = $db->insertID();
        }

        $db->table('transaksi_detail')->insert([
            'id_nota'      => $idNota,
            'id_item'      => $idItem,
            'jumlah'       => $jumlah,
            'harga_satuan' => $harga,
            'subtotal'     => $jumlah * $harga, // hapus baris ini jika kolom subtotal adalah generated column
        ]);

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data. Coba lagi.');
        }

        return redirect()->to(base_url('pengeluaran'))->with('success', "Pengeluaran {$namaItem} pada nota {$noNota} berhasil disimpan.");
    }

    /**
     * Hapus satu baris (id_detail). Jika nota jadi kosong, header ikut dihapus.
     * Jika PK tabel transaksi_detail tidak terdeteksi, seluruh nota yang dipilih dihapus.
     */
    public function hapus()
    {
        $db = \Config\Database::connect();

        $idDetail = trim((string) $this->request->getPost('id_detail'));
        $idNota   = trim((string) $this->request->getPost('id_nota'));
        $pk       = $this->detailPk($db);

        if ($idDetail === '' && $idNota === '') {
            return redirect()->back()->with('error', 'Data yang akan dihapus tidak ditemukan.');
        }

        $db->transStart();

        if ($pk && $idDetail !== '') {
            $row = $db->table('transaksi_detail')->where($pk, $idDetail)->get()->getRowArray();
            if ($row) {
                $idNota = (string) $row['id_nota'];
                $db->table('transaksi_detail')->where($pk, $idDetail)->delete();
            }
        } elseif ($idNota !== '') {
            $db->table('transaksi_detail')->where('id_nota', $idNota)->delete();
        }

        if ($idNota !== '') {
            $sisa = $db->table('transaksi_detail')->where('id_nota', $idNota)->countAllResults();
            if ($sisa === 0) {
                $db->table('nota_header')->where('id_nota', $idNota)->delete();
            }
        }

        $db->transComplete();

        if (!$db->transStatus()) {
            return redirect()->back()->with('error', 'Gagal menghapus data.');
        }

        return redirect()->back()->with('success', 'Catatan pengeluaran berhasil dihapus.');
    }

    // ---------------------------------------------------------------- helper

    private function tanggalValid($v): string
    {
        $v = trim((string) $v);
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m) && checkdate((int) $m[2], (int) $m[3], (int) $m[1])) {
            return $v;
        }
        return '';
    }

    private function detailPk($db): ?string
    {
        foreach ($db->getFieldData('transaksi_detail') as $f) {
            if (!empty($f->primary_key)) {
                return $f->name;
            }
        }
        return null;
    }
}