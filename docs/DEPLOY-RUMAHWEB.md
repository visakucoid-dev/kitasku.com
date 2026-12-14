# Deploy ke kitasku.com di Rumahweb (tanpa ubah DNS, tanpa pindah hosting)

Semua berjalan **di dalam WordPress yang sudah ada** di Rumahweb. Tidak ada perubahan DNS/nameserver.

## A. Pasang (±5 menit)

1. Unduh `dist/kitasku-bundle.zip` (dibuat oleh `python scripts/build_zips.py`) dan ekstrak → 4 ZIP.
2. **wp-admin → Plugins → Add New → Upload Plugin**, unggah & **aktifkan berurutan**:
   1. `kitasku-core.zip` ← wajib pertama
   2. `kitasku-seo-engine.zip`
   3. `kitasku-visa-updates.zip`
3. **Appearance → Themes → Add New → Upload Theme** → `kitasku.zip` → **Activate**.
4. Selesai. Setup otomatis berjalan di latar belakang (±1–3 menit): membuat halaman inti, 13 kategori, **122 halaman layanan** (110 kode visa resmi + 12 layanan non-visa), menu, dan mengatur halaman depan.
   *Non‑destruktif*: halaman/slug yang sudah ada tidak ditimpa; halaman depan hanya diubah bila masih “latest posts”.

> Jika sudah ada **Yoast / Rank Math / AIOSEO**: Kitasku SEO otomatis menonaktifkan modul meta/schema/sitemapnya agar tidak ganda. Untuk SEO penuh Kitasku, nonaktifkan plugin SEO lama (data judul/deskripsi lama tidak hilang).

## B. Isi sekali (±3 menit) — data nyata bisnis

**Settings → Kitasku**: WhatsApp (format `62812…`), email, telepon, alamat, jam layanan, URL sosial media.
Kosong = tidak tampil (tidak ada data palsu). Kotak **“Tampilkan biaya resmi (PNBP)”** default mati: semua harga/biaya disembunyikan; centang bila ingin menampilkannya. Data ini otomatis masuk header, footer, tombol WhatsApp, dan schema SEO.

## C. Satu langkah yang tidak bisa diotomatisasi siapa pun

Mendaftarkan sitemap ke mesin pencari memerlukan **kepemilikan Anda**:

| Mesin | Langkah | Kode verifikasi |
|---|---|---|
| Google | [Search Console](https://search.google.com/search-console) → tambah properti → kirim `https://kitasku.com/sitemap.xml` | Settings → Kitasku SEO → “Kode verifikasi Google” |
| Bing + DuckDuckGo + Yahoo | [Bing Webmaster](https://www.bing.com/webmasters) (bisa impor dari GSC) | “Kode verifikasi Bing” |
| Yandex | [Yandex Webmaster](https://webmaster.yandex.com) | “Kode verifikasi Yandex” |
| Baidu | opsional | “Kode verifikasi Baidu” |

DuckDuckGo memakai indeks Bing; Yahoo memakai Bing; Ecosia memakai Bing. Jadi **Bing + Google + Yandex** mencakup hampir semuanya. IndexNow (otomatis) langsung memberi tahu Bing/Yandex/Seznam/Naver setiap ada konten baru/berubah.

## D. Cron (disarankan, 1 menit di cPanel Rumahweb)

WP‑Cron berjalan saat ada kunjungan. Agar sinkronisasi data resmi tepat waktu walau sepi:

cPanel → **Cron Jobs** → tiap 15 menit:
```
*/15 * * * * curl -s https://kitasku.com/wp-cron.php?doing_wp_cron >/dev/null 2>&1
```
(opsional) di `wp-config.php`: `define('DISABLE_WP_CRON', true);` agar cron tidak membebani pengunjung.

## E. Auto-update plugin/tema dari GitHub

1. Push repo ini ke GitHub, buat rilis dengan men-tag: `git tag v1.0.1 && git push --tags` (CI membangun ZIP & membuat Release).
2. Di `wp-config.php` situs Rumahweb:
   ```php
   define( 'KITASKU_GH_REPO', 'pemilik/nama-repo' );
   // hanya jika repo PRIVAT (token read-only, scope: contents):
   // define( 'KITASKU_GH_TOKEN', 'ghp_xxx' );
   ```
3. WordPress mengecek rilis terbaru (cache 6 jam) dan **memasang pembaruan otomatis** untuk keempat paket.
4. Workflow `refresh-snapshot.yml` tiap Senin mengambil ulang data resmi Imigrasi; bila ada perubahan → commit → rilis baru → semua situs ter-update.

## F. Uji cepat setelah pasang

- `https://kitasku.com/sitemap.xml` → daftar sitemap
- `https://kitasku.com/robots.txt` & `/llms.txt`
- Buka satu halaman visa → cek “Ringkasan resmi” (biaya, masa tinggal) & tanggal sinkron
- **Settings → Kitasku SEO** → semua status hijau
- Uji schema: [Rich Results Test](https://search.google.com/test/rich-results)

## G. Catatan keamanan

- Formulir lead memakai honeypot + token HMAC + batas laju; tidak ada pihak ketiga.
- XML‑RPC dimatikan, enumerasi user via REST/`?author=` dicegah, header keamanan ditambahkan via `.htaccess` (jika server Apache/LiteSpeed).
- Jangan menaruh token GitHub di repo. Gunakan `wp-config.php` (tidak di‑commit).
