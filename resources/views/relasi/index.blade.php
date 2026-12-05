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
        .diagram { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; align-items: center; margin: 24px 0; }
        .entity { overflow: hidden; border: 1px solid #cbd5e1; border-radius: 12px; background: #fff; }
        .entity h3 { margin: 0; padding: 12px 14px; color: #fff; background: #4338ca; }
        .entity ul { margin: 0; padding: 12px 14px 12px 34px; color: #334155; line-height: 1.8; }
        .relation { grid-column: 1 / -1; padding: 10px 14px; border-left: 4px solid #a78bfa; background: #f5f3ff; border-radius: 8px; color: #3730a3; }
        .key { font-size: .85rem; color: #64748b; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        code { color: #6d28d9; }
        @media (max-width: 760px) { .diagram { grid-template-columns: 1fr 1fr; } }
        @media (max-width: 480px) { body { padding: 18px 12px; } header, section { padding: 18px; } .diagram { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
<main>
    <header>
        <h1>ERD Sistem Peminjaman Alat Laboratorium</h1>
        <p>Rancangan basis data untuk mencatat siswa, alat laboratorium, transaksi peminjaman, dan guru yang mengawasi.</p>
        <p class="key">PK = Primary Key · FK = Foreign Key</p>
    </header>
    <section>
        <h2>Diagram Entitas dan Relasi</h2>
        <div class="diagram">
            <article class="entity"><h3>SISWA</h3><ul><li><code>id_siswa</code> (PK)</li><li>nis (unik)</li><li>nama</li><li>kelas</li><li>jurusan</li><li>no_telepon</li></ul></article>
            <article class="entity"><h3>PEMINJAMAN</h3><ul><li><code>id_peminjaman</code> (PK)</li><li><code>id_siswa</code> (FK)</li><li><code>id_guru</code> (FK)</li><li>tanggal_pinjam</li><li>tanggal_rencana_kembali</li><li>tanggal_kembali (boleh kosong)</li><li>status</li></ul></article>
            <article class="entity"><h3>ALAT</h3><ul><li><code>id_alat</code> (PK)</li><li>nama_alat</li><li>kategori</li><li>jumlah_tersedia</li><li>kondisi</li><li>lokasi</li></ul></article>
            <article class="entity"><h3>GURU_PENGAWAS</h3><ul><li><code>id_guru</code> (PK)</li><li>NIP (unik)</li><li>nama</li><li>no_telepon</li></ul></article>
            <div class="relation"><strong>SISWA 1 — N PEMINJAMAN</strong>: satu siswa dapat membuat banyak transaksi; satu transaksi dimiliki satu siswa.</div>
            <div class="relation"><strong>GURU_PENGAWAS 1 — N PEMINJAMAN</strong>: satu guru mengawasi banyak transaksi; tiap transaksi dicatat oleh satu guru.</div>
            <div class="relation"><strong>PEMINJAMAN N — M ALAT</strong>: satu transaksi dapat memuat banyak alat dan satu alat dapat muncul pada banyak transaksi. Relasi ini memakai tabel detail.</div>
            <article class="entity"><h3>DETAIL_PEMINJAMAN</h3><ul><li><code>id_detail</code> (PK)</li><li><code>id_peminjaman</code> (FK)</li><li><code>id_alat</code> (FK)</li><li>jumlah</li><li>kondisi_saat_pinjam</li><li>kondisi_saat_kembali</li></ul></article>
        </div>
        <p><strong>Catatan:</strong> Relasi banyak-ke-banyak antara PEMINJAMAN dan ALAT dipecah melalui DETAIL_PEMINJAMAN. Pasangan <code>id_peminjaman</code> dan <code>id_alat</code> sebaiknya diberi batasan unik agar alat yang sama tidak tercatat dua kali dalam satu transaksi.</p>
    </section>
    <section>
        <h2>Ringkasan Kardinalitas</h2>
        <table><thead><tr><th>Relasi</th><th>Kardinalitas</th><th>Aturan</th></tr></thead><tbody>
            <tr><td>SISWA — PEMINJAMAN</td><td>1 : N</td><td>FK <code>id_siswa</code> disimpan di PEMINJAMAN.</td></tr>
            <tr><td>GURU_PENGAWAS — PEMINJAMAN</td><td>1 : N</td><td>FK <code>id_guru</code> disimpan di PEMINJAMAN.</td></tr>
            <tr><td>PEMINJAMAN — ALAT</td><td>N : M</td><td>Direalisasikan oleh DETAIL_PEMINJAMAN dengan FK ke kedua tabel.</td></tr>
        </tbody></table>
    </section>
</main>
</body>
</html>
