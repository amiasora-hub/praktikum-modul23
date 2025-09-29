<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes - CRUD Sederhana tanpa Database
|--------------------------------------------------------------------------
*/

// Halaman Utama
Route::get('/', function () {
    return "
        <h1>Selamat Datang di Aplikasi CRUD Sederhana</h1>
        <ul>
            <li><a href='/laporan'>Lihat Data Laporan</a></li>
            <li><a href='/form'>Form Input Nama</a></li>
        </ul>
    ";
});

/* ===============================
| FORM INPUT & PROSES
================================*/
Route::get('/form', function () {
    return '
        <h1>Form Input Nama</h1>
        <form action="/proses" method="POST">
            ' . csrf_field() . '
            <label>Nama:</label>
            <input type="text" name="nama" required>
            <button type="submit">Kirim</button>
        </form>
        <br>
        <a href="/">Kembali</a>
    ';
});

Route::post('/proses', function (Request $request) {
    $nama = $request->input('nama');
    return "<h1>Halo, $nama!</h1>
            <p>Data berhasil diproses.</p>
            <a href='/'>Kembali ke Home</a>";
});

/* ===============================
| CRUD LAPORAN (DUMMY DATA)
================================*/

// READ
Route::get('/laporan', function () {
    $laporan = [
        ["id" => 1, "lokasi" => "Jalan Asia Afrika", "status" => "Belum diangkat"],
        ["id" => 2, "lokasi" => "Cibiru", "status" => "Sudah diangkat"],
        ["id" => 3, "lokasi" => "Antapani", "status" => "Belum diangkat"]
    ];

    $html = "<h1>Daftar Laporan Sampah</h1>
             <table border='1' cellpadding='8'>
             <tr><th>ID</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr>";
    foreach ($laporan as $data) {
        $html .= "<tr>
                    <td>{$data['id']}</td>
                    <td>{$data['lokasi']}</td>
                    <td>{$data['status']}</td>
                    <td>
                        <a href='/laporan/{$data['id']}/edit'>Edit</a> | 
                        <a href='/laporan/{$data['id']}/delete'>Hapus</a>
                    </td>
                 </tr>";
    }
    $html .= "</table><br>
              <a href='/laporan/create'>Tambah Laporan</a> | 
              <a href='/'>Kembali</a>";

    return $html;
});

// CREATE (form)
Route::get('/laporan/create', function () {
    return '
        <h1>Tambah Laporan</h1>
        <form action="/laporan/store" method="POST">
            ' . csrf_field() . '
            <label>Lokasi:</label>
            <input type="text" name="lokasi" required><br><br>
            <label>Status:</label>
            <select name="status">
                <option>Belum diangkat</option>
                <option>Sudah diangkat</option>
            </select><br><br>
            <button type="submit">Simpan</button>
        </form>
        <br>
        <a href="/laporan">Kembali</a>
    ';
});

// STORE
Route::post('/laporan/store', function (Request $request) {
    return "<p>Data berhasil ditambahkan!</p>
            <p>Lokasi: " . $request->lokasi . " - Status: " . $request->status . "</p>
            <a href='/laporan'>Kembali ke Daftar</a>";
});

// EDIT (form)
Route::get('/laporan/{id}/edit', function ($id) {
    return "
        <h1>Edit Laporan #$id</h1>
        <form action='/laporan/$id/update' method='POST'>
            " . csrf_field() . "
            <label>Lokasi:</label>
            <input type='text' name='lokasi' value='Lokasi Lama'><br><br>
            <label>Status:</label>
            <select name='status'>
                <option>Belum diangkat</option>
                <option>Sudah diangkat</option>
            </select><br><br>
            <button type='submit'>Update</button>
        </form>
        <br>
        <a href='/laporan'>Kembali</a>
    ";
});

// UPDATE
Route::post('/laporan/{id}/update', function (Request $request, $id) {
    return "<p>Laporan #$id berhasil diupdate!</p>
            <p>Lokasi: " . $request->lokasi . " - Status: " . $request->status . "</p>
            <a href='/laporan'>Kembali ke Daftar</a>";
});

// DELETE
Route::get('/laporan/{id}/delete', function ($id) {
    return "<p>Laporan #$id berhasil dihapus!</p>
            <a href='/laporan'>Kembali ke Daftar</a>";
});
