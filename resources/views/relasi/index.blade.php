<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tiga Relasi Eloquent — Perpustakaan</title>
    <style>
        :root { color-scheme: light; font-family: Inter, ui-sans-serif, system-ui, sans-serif; color: #172554; background: #f8fafc; }
        * { box-sizing: border-box; }
        body { margin: 0; padding: 40px 20px; }
        main { max-width: 960px; margin: auto; }
        header, section { background: white; border: 1px solid #e2e8f0; border-radius: 18px; padding: 24px; margin-bottom: 18px; box-shadow: 0 8px 24px #0f172a0a; }
        h1, h2 { margin: 0 0 10px; }
        p { color: #475569; line-height: 1.65; margin: 8px 0; }
        .tag { display: inline-block; border-radius: 999px; padding: 5px 10px; background: #f3e8ff; color: #7e22ce; font-size: .8rem; font-weight: 700; }
        .book { padding: 14px 0; border-top: 1px solid #e2e8f0; }
        .book:first-of-type { border-top: 0; }
        .muted { color: #64748b; font-size: .93rem; }
        ul { margin: 8px 0 0; padding-left: 22px; color: #334155; }
        a { color: #7e22ce; }
    </style>
</head>
<body>
<main>
    <header>
        <span class="tag">Tugas Relasi Laravel</span>
        <h1>Relasi Eloquent: Perpustakaan</h1>
        <p>Contoh ini memakai tiga jenis relasi: satu ke satu, satu ke banyak, dan banyak ke banyak. Data di bawah diambil dari database melalui Eloquent.</p>
    </header>

    <section>
        <h2>1. One-to-One (satu ke satu)</h2>
        <p>Satu buku memiliki satu baris detail buku yang menyimpan ISBN dan jumlah halaman. Kolom <code>buku_id</code> pada tabel <code>detail_buku</code> dibuat unik agar satu buku tidak memiliki lebih dari satu detail.</p>
        @forelse ($bukus as $buku)
            <div class="book"><strong>{{ $buku->judul }}</strong><div class="muted">ISBN: {{ $buku->detail?->isbn ?? 'Belum diisi' }} · Halaman: {{ $buku->detail?->jumlah_halaman ?? 'Belum diisi' }}</div></div>
        @empty
            <p class="muted">Belum ada buku. Jalankan seeder untuk mengisi contoh data.</p>
        @endforelse
    </section>

    <section>
        <h2>2. One-to-Many (satu ke banyak)</h2>
        <p>Satu kategori dapat memiliki banyak buku. Setiap buku menyimpan <code>kategori_id</code>, sehingga satu buku hanya berada pada satu kategori.</p>
        @forelse ($kategoris as $kategori)
            <div class="book"><strong>{{ $kategori->nama }}</strong>
                @forelse ($kategori->bukus as $buku)
                    <span class="muted">{{ $loop->first ? ' — ' : ', ' }}{{ $buku->judul }}</span>
                @empty
                    <span class="muted"> — Belum ada buku</span>
                @endforelse
            </div>
        @empty
            <p class="muted">Belum ada kategori.</p>
        @endforelse
    </section>

    <section>
        <h2>3. Many-to-Many (banyak ke banyak)</h2>
        <p>Satu buku dapat ditulis beberapa penulis, dan satu penulis dapat menulis beberapa buku. Hubungan disimpan pada tabel pivot <code>buku_penulis</code>.</p>
        @forelse ($bukus as $buku)
            <div class="book"><strong>{{ $buku->judul }}</strong>
                @forelse ($buku->penulis as $penulis)
                    <span class="muted">{{ $loop->first ? ' — ' : ', ' }}{{ $penulis->nama }}</span>
                @empty
                    <span class="muted"> — Belum ada penulis</span>
                @endforelse
            </div>
        @empty
            <p class="muted">Belum ada buku.</p>
        @endforelse
    </section>

    <p><a href="{{ url('/') }}">Kembali ke halaman utama</a></p>
</main>
</body>
</html>