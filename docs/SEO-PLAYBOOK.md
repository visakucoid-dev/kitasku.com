# Playbook SEO kitasku.com — apa yang otomatis, apa yang harus Anda kerjakan

> Jujur dulu: **tidak ada pihak yang dapat menjamin posisi #1 di semua mesin pencari**, dan taktik “brutal” (PBN, link spam, cloaking, konten sampah massal) justru berujung penalti/deindeks.
> Yang bisa dibangun: fondasi teknis terbaik + konten yang paling lengkap & paling segar + sinyal kepercayaan nyata. Itu yang ada di sini.

## 1. Sudah OTOMATIS (plugin Kitasku SEO Engine + Visa Updates)

| Area | Implementasi |
|---|---|
| **Cakupan konten** | 122 halaman layanan (semua 110 kode visa resmi Imigrasi + layanan KITAP/EPO/RPTKA/PT PMA, dst.), tiap halaman dengan biaya/masa tinggal/penjamin/syarat/proses resmi, FAQ, English summary |
| **Kesegaran data** | Data resmi disinkronkan dari imigrasi.go.id ≤ 3 hari sekali; tanggal cek & tautan sumber tampil (sinyal E‑E‑A‑T) |
| **Konten baru otomatis** | Perubahan biaya/syarat resmi → artikel “Pembaruan” (sebelum → sesudah); ringkasan kabar imigrasi mingguan dengan tautan sumber |
| **Judul auto‑segar** | Judul memuat tahun berjalan → otomatis naik tahun tiap Januari |
| **Meta & sosial** | Title/description otomatis berbasis data, canonical, robots (`max-image-preview:large`), Open Graph, Twitter Card |
| **Schema JSON‑LD** | Organization/ProfessionalService, WebSite+SearchAction, WebPage/CollectionPage, BreadcrumbList, Service, Article, ItemList, **FAQPage** |
| **Sitemap** | `/sitemap.xml` (index + pages/layanan/posts/kategori, lastmod, gambar) |
| **IndexNow** | Bing, Yandex, Seznam, Naver, Yep diberi tahu otomatis tiap konten baru/berubah |
| **GEO (AI search)** | `/llms.txt`, crawler AI diizinkan di robots.txt (GPTBot, ClaudeBot, PerplexityBot, Google‑Extended, dll.), struktur FAQ/definisi ringkas yang mudah dikutip |
| **Internal link** | Auto‑link frasa kunci → halaman layanan; “Layanan terkait”; breadcrumb; hub kategori |
| **Teknis** | Tanpa jQuery, tanpa font eksternal, CSS/JS ringan, lazy‑load gambar, alt otomatis, kompresi & cache browser (`.htaccess`), 404 monitor + redirect cerdas |

## 2. Perlu Anda (sekali / berkala) — tidak bisa diotomatisasi

1. **Verifikasi Search Console & Bing Webmaster**, kirim sitemap (lihat DEPLOY §C).
2. **Isi data bisnis nyata** (alamat, WA, email). Alamat/NAP konsisten = sinyal lokal.
3. **Google Business Profile** (Jakarta/Bali, sesuai kantor nyata). Minta ulasan **asli** dari klien yang puas — jangan membeli ulasan.
4. **Bukti keahlian (E‑E‑A‑T)**: halaman “Tim” dengan nama & kredensial asli, studi kasus (dengan izin klien), testimoni nyata. *Situs ini sengaja tidak memuat testimoni/penghargaan/angka klien fiktif.*
5. **Backlink yang sah**: direktori bisnis & expat (InterNations, forum expat Bali/Jakarta), kemitraan dengan notaris/agen properti/coworking, liputan media, guest post berkualitas. 10 tautan relevan > 1.000 tautan sampah.
6. **Konten orisinal bernilai**: 2–4 artikel/bulan hasil pengalaman nyata tim (mis. “Timeline E33G kami dari submit hingga terbit”). Konten otomatis hanya mengisi ritme & kesegaran; keunggulan sesungguhnya datang dari pengalaman manusia.
7. **Halaman lokal** (kota/kabupaten: Bali, Jakarta, Surabaya…) hanya bila Anda benar‑benar melayani di sana.
8. Versi **English** penuh bila target ekspat besar (kata kunci “KITAS Indonesia”, “digital nomad visa Bali” sangat kompetitif dalam bahasa Inggris).

## 3. Cara mengukur (bulanan)

- GSC: impresi, klik, posisi rata‑rata per halaman; cakupan indeks; Core Web Vitals.
- Pantau kata kunci target: `visa digital nomad indonesia`, `kitas investor`, `kitas pasangan wni`, `golden visa indonesia`, `second home visa`, `perpanjangan kitas`, `visa on arrival indonesia`.
- Perbaiki halaman dengan banyak impresi tapi CTR rendah (ubah judul/deskripsi di metabox Kitasku SEO).

## 4. Yang SENGAJA tidak dilakukan (agar domain aman)

PBN/jaringan blog palsu, pembelian tautan massal, cloaking, spin konten, review/rating palsu, halaman doorway massal, scraping dan menyalin artikel pihak lain.
