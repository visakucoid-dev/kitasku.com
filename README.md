# kitasku.com — Website Jasa Visa, KITAS & KITAP Indonesia

Tema + 3 plugin WordPress, siap pasang di hosting Rumahweb (atau WordPress mana pun) — **tanpa ubah DNS, tanpa pindah hosting**.

```
wp-content/
  themes/kitasku/                    Tema elegan: beranda, katalog, halaman visa, blog, kontak
  plugins/kitasku-core/              CPT layanan, data resmi (snapshot 110 kode), setup otomatis, lead form, updater GitHub
  plugins/kitasku-seo-engine/        Meta/OG, schema, sitemap, IndexNow, llms.txt, auto‑link, 404, performa
  plugins/kitasku-visa-updates/      Sinkron data resmi Imigrasi, deteksi perubahan, artikel pembaruan & digest berita
scripts/                             build_zips.py, build_snapshot.py, make_brand_assets.py, sync.ps1, deploy-local.ps1, test-parser.php
.github/workflows/                   ci.yml, release.yml, refresh-snapshot.yml
docs/                                DEPLOY-RUMAHWEB.md, SEO-PLAYBOOK.md
```

## Mulai cepat

```powershell
python scripts/build_zips.py          # → dist/*.zip (unggah via wp-admin)
```
Panduan lengkap: [docs/DEPLOY-RUMAHWEB.md](docs/DEPLOY-RUMAHWEB.md) · Strategi SEO yang jujur: [docs/SEO-PLAYBOOK.md](docs/SEO-PLAYBOOK.md)

## Kredit foto

Foto hero/section dari Pexels (lisensi Pexels): lihat `wp-content/themes/kitasku/assets/img/photos/CREDITS.txt`.

## Harga/biaya disembunyikan (default)

Semua biaya/harga (PNBP) tersembunyi di situs, SEO, FAQ, tabel, dan artikel. Untuk menampilkannya: *Settings → Kitasku → Tampilkan biaya resmi (PNBP)*. Artikel "Daftar Lengkap Biaya" otomatis jadi draf saat disembunyikan dan terbit lagi saat ditampilkan.

## Prinsip desain

- **Data resmi, bukan karangan.** Biaya PNBP, masa tinggal, penjamin, dan proses tiap visa berasal dari imigrasi.go.id (snapshot + sinkron otomatis), lengkap dengan tanggal cek dan tautan sumber.
- **Tidak ada klaim palsu.** Tidak ada testimoni, penghargaan, jumlah klien, harga, alamat, atau nomor telepon fiktif. Data bisnis diisi di *Settings → Kitasku*.
- **Non‑destruktif.** Setup otomatis tidak menimpa halaman yang sudah ada.
- **Ringan & aman.** Tanpa jQuery/font eksternal; formulir ber‑honeypot + token HMAC + batas laju.

## Pengembangan

```powershell
python scripts/build_snapshot.py      # ambil ulang data resmi (≈2 menit)
python scripts/make_brand_assets.py   # regenerasi favicon/OG dari logo
php scripts/test-parser.php tests/fixtures/E33G.html
```

Lisensi: GPL‑2.0‑or‑later. kitasku.com bukan bagian dari Direktorat Jenderal Imigrasi.
