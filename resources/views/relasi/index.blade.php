<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ERD Peminjaman Alat Laboratorium</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; padding: 32px 20px; color: #172554; background: #f8fafc; font-family: Inter, ui-sans-serif, system-ui, sans-serif; }
        main { max-width: 1080px; margin: auto; }
        header, section { margin-bottom: 20px; padding: 24px; background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; box-shadow: 0 8px 24px #0f172a0a; }
        h1, h2, h3 { margin-top: 0; }
        h1 { margin-bottom: 8px; font-size: clamp(1.5rem, 4vw, 2rem); }
        p { color: #475569; line-height: 1.6; }
        .diagram { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; margin: 24px 0; }
        .entity { overflow: hidden; border: 1px solid #cbd5e1; border-radius: 12px; background: #fff; }
        .entity h3 { margin: 0; padding: 12px 14px; color: #fff; background: #4338ca; }
        .entity ul { margin: 0; padding: 12px 14px 12px 34px; color: #334155; line-height: 1.8; }
        .relation { padding: 14px; border-left: 4px solid #a78bfa; background: #f5f3ff; border-radius: 8px; color: #3730a3; }
        .relation strong { display: block; margin-bottom: 5px; }
        .key { font-size: .9rem; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        code { color: #6d28d9; }
        pre { overflow-x: auto; padding: 16px; color: #e2e8f0; background: #0f172a; border-radius: 10px; }
        pre code { color: inherit; }
        @media (max-width: 760px) { .diagram { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 480px) { body { padding: 18px 12px; } header, section { padding: 18px; } .diagram { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<main>
    <header>
        <h1>ERD Sistem Peminjaman Alat Laboratorium</h1>
        <p>Rancangan basis data untuk mencatat siswa, alat laboratorium, transaksi peminjaman, pengembalian, dan guru pengawas.</p>
        <p class="key">PK = Primary Key | FK = Foreign Key | UNIQUE = nilai tidak boleh berulang</p>
    </header>
    <section>
        <h2>Entitas dan Atribut</h2>
        <div class="diagram">
            <article class="entity"><h3>SISWA</h3><ul><li><code>id_siswa</code> (PK)</li><li><code>nis</code> (UNIQUE)</li><li>nama</li><li>kelas</li><li>jurusan</li><li>no_telepon</li></ul></article>
            <article class="entity"><h3>PEMINJAMAN</h3><ul><li><code>id_peminjaman</code> (PK)</li><li><code>id_siswa</code> (FK)</li><li><code>id_guru</code> (FK)</li><li>tanggal_pinjam</li><li>tanggal_rencana_kembali</li><li>status</li></ul></article>
            <article class="entity"><h3>GURU_PENGAWAS</h3><ul><li><code>id_guru</code> (PK)</li><li><code>NIP</code> (UNIQUE)</li><li>nama</li><li>no_telepon</li></ul></article>
            <article class="entity"><h3>ALAT</h3><ul><li><code>id_alat</code> (PK)</li><li>nama_alat</li><li>kategori</li><li>jumlah_tersedia</li><li>kondisi</li><li>lokasi</li></ul></article>
            <article class="entity"><h3>DETAIL_PEMINJAMAN</h3><ul><li><code>id_detail</code> (PK)</li><li><code>id_peminjaman</code> (FK)</li><li><code>id_alat</code> (FK)</li><li>jumlah</li><li>kondisi_saat_pinjam</li><li>kondisi_saat_kembali</li></ul></article>
            <article class="entity"><h3>PENGEMBALIAN</h3><ul><li><code>id_pengembalian</code> (PK)</li><li><code>id_peminjaman</code> (FK, UNIQUE)</li><li>tanggal_kembali</li><li>catatan</li></ul></article>
        </div>
    </section>
    <section>
        <h2>Diagram Relasi dan Kardinalitas</h2>
        <div class="diagram">
            <div class="relation"><strong>SISWA 1 : N PEMINJAMAN</strong>Satu siswa dapat memiliki banyak transaksi. Setiap transaksi dimiliki tepat satu siswa. FK <code>id_siswa</code> berada di PEMINJAMAN.</div>
            <div class="relation"><strong>GURU_PENGAWAS 1 : N PEMINJAMAN</strong>Satu guru dapat mengawasi banyak transaksi. Setiap transaksi dicatat oleh satu guru. FK <code>id_guru</code> berada di PEMINJAMAN.</div>
            <div class="relation"><strong>PEMINJAMAN 1 : 0..1 PENGEMBALIAN</strong>Satu transaksi memiliki paling banyak satu catatan pengembalian; transaksi yang belum kembali belum memiliki catatan. FK <code>id_peminjaman</code> di PENGEMBALIAN wajib UNIQUE.</div>
            <div class="relation"><strong>PEMINJAMAN 1 : N DETAIL_PEMINJAMAN</strong>Satu transaksi terdiri atas satu atau lebih baris detail. Setiap baris detail terkait ke satu transaksi. FK <code>id_peminjaman</code> berada di DETAIL_PEMINJAMAN.</div>
            <div class="relation"><strong>ALAT 1 : N DETAIL_PEMINJAMAN</strong>Satu jenis alat dapat muncul di banyak baris detail. Setiap baris detail menunjuk satu jenis alat. FK <code>id_alat</code> berada di DETAIL_PEMINJAMAN.</div>
            <div class="relation"><strong>PEMINJAMAN N : M ALAT</strong>Satu transaksi dapat memuat banyak alat dan satu alat dapat dipinjam di banyak transaksi. Relasi ini direalisasikan oleh DETAIL_PEMINJAMAN.</div>
        </div>
        <p><strong>Catatan desain:</strong> Relasi 1:1 Peminjaman-Pengembalian memakai FK UNIQUE. Relasi N:M Peminjaman-Alat dipecah melalui DETAIL_PEMINJAMAN; pasangan <code>id_peminjaman</code> dan <code>id_alat</code> sebaiknya diberi batasan UNIQUE agar alat yang sama tidak tercatat dua kali dalam satu transaksi.</p>
    </section>
    <section>
        <h2>Index pada Kolom Nama Alat</h2>
        <p>Query SQL untuk membuat index biasa pada kolom <code>nama_alat</code>:</p>
        <pre><code>CREATE INDEX idx_alat_nama_alat ON alat (nama_alat);</code></pre>
        <p>Index ini membantu pencarian atau pengurutan berdasarkan nama alat, misalnya saat pengguna mencari alat dengan nama tertentu. Kolom <code>nama_alat</code> cocok karena sering dipakai untuk pencarian dan nilainya dapat berulang, misalnya beberapa unit dengan nama alat yang sama.</p>
        <p>Kolom <code>id_alat</code> biasanya sudah menjadi primary key sehingga database otomatis membuat index untuknya. Index pada <code>nama_alat</code> menambah jalur pencarian yang berguna untuk kebutuhan berbeda. Index biasa tetap mengizinkan nama alat yang sama.</p>
        <p class="key">Catatan: index B-tree paling membantu pencarian exact match dan prefix seperti <code>nama_alat LIKE 'mikroskop%'</code>, bukan pencarian dengan wildcard di depan seperti <code>LIKE '%mikroskop%'</code>.</p>
    </section></main>
</body>
</html>