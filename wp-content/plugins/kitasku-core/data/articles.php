<?php
/**
 * Artikel panduan evergreen (orisinal). Angka biaya/masa tinggal memakai shortcode data hidup
 * agar selalu mengikuti data resmi Imigrasi. Dibuat otomatis sekali oleh seeder (create-if-missing).
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$cta = '<aside class="k-callout k-callout--cta"><strong>Butuh pendampingan?</strong><span>Tim Kitasku mengecek kelayakan Anda dan menyiapkan dokumen — konsultasi gratis.</span><a class="k-btn k-btn--primary" href="/kontak/">Konsultasi gratis</a></aside>';

return array(

array(
	'slug'    => 'daftar-lengkap-biaya-visa-kitas-indonesia',
	'title'   => 'Daftar Lengkap Biaya Visa & KITAS Indonesia 2026 (Data Resmi Imigrasi)',
	'cat'     => 'Panduan Visa',
	'kw'      => 'biaya visa indonesia',
	'excerpt' => 'Tabel biaya PNBP, masa tinggal, dan kebutuhan penjamin untuk seluruh jenis visa dan izin tinggal Indonesia — bersumber langsung dari imigrasi.go.id dan diperbarui otomatis.',
	'content' => <<<'HTML'
<p>Berapa sebenarnya biaya resmi mengurus visa atau KITAS di Indonesia? Tabel di bawah menghimpun <strong>biaya PNBP (tarif negara)</strong>, masa tinggal, dan apakah visa membutuhkan penjamin untuk setiap kode visa. Datanya diambil dari halaman resmi Direktorat Jenderal Imigrasi dan <strong>disinkronkan otomatis</strong>, jadi angkanya mengikuti perubahan aturan terbaru.</p>
<h2>Cara membaca tabel</h2>
<ul>
<li><strong>Biaya resmi (PNBP)</strong> adalah tarif yang dibayarkan ke negara. Ini <em>belum</em> termasuk biaya jasa pendampingan (bila memakai jasa konsultan) dan biaya pendukung seperti legalisasi atau penerjemahan.</li>
<li><strong>Masa tinggal</strong> adalah lama tinggal yang dapat diperoleh; masa berlaku visa berbeda dengan masa tinggal.</li>
<li><strong>Penjamin</strong>: “Ya” artinya perlu sponsor (perusahaan, lembaga, atau keluarga); “Tidak” artinya dapat diajukan tanpa penjamin.</li>
</ul>
[kitasku_fee_table]
<h2>Hal yang sering terlewat saat menghitung anggaran</h2>
<ol>
<li>Biaya <strong>perpanjangan</strong> dan <strong>izin masuk kembali</strong> bila Anda sering bepergian.</li>
<li>Biaya <strong>legalisasi dan terjemahan tersumpah</strong> untuk dokumen dari luar negeri.</li>
<li>Kewajiban perusahaan sponsor pada visa kerja (mis. RPTKA dan DKP-TKA).</li>
<li>Biaya hidup minimum yang harus dibuktikan lewat rekening koran pada sejumlah visa.</li>
</ol>
[kitasku_cite]
<p>Bingung memilih visa yang paling hemat dan sesuai aturan untuk tujuan Anda? Baca juga <a href="/blog/visa-mana-yang-cocok-e33g-e28a-e31a-e33f/">perbandingan visa jangka panjang</a>.</p>
HTML
),

array(
	'slug'    => 'kode-visa-indonesia-arti-a1-b1-c1-d1-e23-e28a-e31a-e33g',
	'title'   => 'Kode Visa Indonesia Lengkap: Arti A, B, C, D, dan E (E23, E28A, E31A, E33G)',
	'cat'     => 'Panduan Visa',
	'kw'      => 'kode visa indonesia',
	'excerpt' => 'Kamus kode visa Indonesia: apa arti huruf A, B, C, D, E dan angka di belakangnya, lengkap dengan tautan ke rincian resmi setiap visa.',
	'content' => <<<'HTML'
<p>Visa Indonesia memakai kode huruf dan angka, misalnya <strong>C1</strong>, <strong>D2</strong>, <strong>E23</strong>, atau <strong>E33G</strong>. Memahami kodenya membantu Anda memilih visa yang tepat sejak awal — karena aktivitas yang diizinkan berbeda untuk setiap kode.</p>
<h2>Arti huruf</h2>
<ul>
<li><strong>A</strong> — <em>Bebas visa kunjungan</em> untuk tujuan tertentu (mis. A1 wisata).</li>
<li><strong>B / F</strong> — <em>Visa kunjungan saat kedatangan</em> (Visa on Arrival), mis. B1 wisata.</li>
<li><strong>C</strong> — <em>Visa kunjungan satu kali perjalanan</em>: wisata (C1), bisnis (C2), media (C5), konten kreator (C5A), film (C14), pra-investasi (C12), dan banyak lagi.</li>
<li><strong>D</strong> — <em>Visa kunjungan beberapa kali perjalanan</em> (multiple entry), mis. D1 wisata, D2 bisnis.</li>
<li><strong>E</strong> — <em>Visa tinggal terbatas</em> (diikuti izin tinggal/KITAS): kerja (E23–E29), investor (E28), pendidikan (E30), keluarga (E31), repatriasi (E32), rumah kedua & digital nomad (E33), perawatan kesehatan (E34), working holiday (E35).</li>
</ul>
<h2>Kode populer</h2>
<ul>
<li>[kitasku_link code="B1"] — Visa on Arrival untuk wisata singkat.</li>
<li>[kitasku_link code="C1"] dan [kitasku_link code="D1"] — visa wisata single dan multiple entry.</li>
<li>[kitasku_link code="E23"] — visa/KITAS kerja.</li>
<li>[kitasku_link code="E28A"] — KITAS investor.</li>
<li>[kitasku_link code="E31A"] — KITAS pasangan WNI.</li>
<li>[kitasku_link code="E33G"] — visa pekerja jarak jauh (digital nomad).</li>
</ul>
<h2>Seluruh kategori resmi</h2>
<p>Daftar lengkap seluruh kode mengikuti klasifikasi Direktorat Jenderal Imigrasi dan dapat ditelusuri di <a href="/layanan/">katalog layanan Kitasku</a>, dikelompokkan per kategori.</p>
[kitasku_cite]
HTML
),

array(
	'slug'    => 'perbedaan-visa-kitas-kitap',
	'title'   => 'Perbedaan Visa, KITAS, dan KITAP: Panduan Sederhana untuk Ekspatriat',
	'cat'     => 'Panduan Visa',
	'kw'      => 'perbedaan visa kitas kitap',
	'excerpt' => 'Visa, KITAS (ITAS), dan KITAP (ITAP) sering tertukar. Berikut perbedaan, fungsi, dan kapan Anda membutuhkan masing-masing.',
	'content' => <<<'HTML'
<p>Banyak ekspatriat menyebut “KITAS” untuk semua hal. Padahal ada tiga konsep berbeda: <strong>visa</strong>, <strong>izin tinggal terbatas (KITAS/ITAS)</strong>, dan <strong>izin tinggal tetap (KITAP/ITAP)</strong>.</p>
<h2>1. Visa — izin untuk masuk</h2>
<p>Visa adalah persetujuan untuk datang ke Indonesia. Ada <em>visa kunjungan</em> (kode A–D, untuk tinggal singkat) dan <em>visa tinggal terbatas</em> (kode E, untuk tinggal lebih lama).</p>
<h2>2. KITAS/ITAS — izin untuk tinggal sementara</h2>
<p>Pada visa tinggal terbatas (kode E), izin tinggal terbatas dan izin masuk kembali biasanya terbit saat Anda tiba dan diizinkan masuk oleh petugas imigrasi. Izin ini dapat diperpanjang sesuai ketentuan. Contoh: [kitasku_link code="E23" text="KITAS kerja E23"], [kitasku_link code="E28A" text="KITAS investor E28A"], [kitasku_link code="E33G" text="visa digital nomad E33G"].</p>
<h2>3. KITAP/ITAP — izin tinggal tetap</h2>
<p>Izin tinggal jangka panjang yang diberikan jika memenuhi kategori dan masa tinggal tertentu, misalnya pasangan WNI atau investor tertentu. Baca <a href="/layanan/kitap-izin-tinggal-tetap/">panduan KITAP dan alih status</a>.</p>
<h2>Tabel ringkas</h2>
<div class="k-tablewrap"><table class="k-table"><thead><tr><th></th><th>Visa</th><th>KITAS (ITAS)</th><th>KITAP (ITAP)</th></tr></thead><tbody>
<tr><th scope="row">Fungsi</th><td>Masuk ke Indonesia</td><td>Tinggal sementara</td><td>Tinggal tetap</td></tr>
<tr><th scope="row">Jangka waktu</th><td>Hari – bulan (kunjungan) / terbit bersama ITAS</td><td>Umumnya 1–2 tahun, dapat diperpanjang</td><td>Jangka panjang</td></tr>
<tr><th scope="row">Bekerja</th><td>Tidak (kunjungan)</td><td>Sesuai jenis izin</td><td>Sesuai ketentuan</td></tr>
</tbody></table></div>
<p>Selalu verifikasi detail terkini pada halaman resmi setiap kode — lihat <a href="/blog/daftar-lengkap-biaya-visa-kitas-indonesia/">tabel biaya & masa tinggal terbaru</a>.</p>
HTML
),

array(
	'slug'    => 'panduan-visa-digital-nomad-e33g-indonesia',
	'title'   => 'Panduan Visa Digital Nomad Indonesia (E33G): Syarat, Biaya, dan Proses',
	'cat'     => 'Panduan Visa',
	'kw'      => 'visa digital nomad indonesia',
	'excerpt' => 'Semua yang perlu Anda tahu tentang visa digital nomad E33G: siapa yang memenuhi syarat, penghasilan minimum, biaya resmi, dokumen, dan kesalahan yang harus dihindari.',
	'content' => <<<'HTML'
<p>[kitasku_link code="E33G" text="Visa Rumah Kedua Pekerja Jarak Jauh (E33G)"] adalah visa digital nomad resmi Indonesia. Anda dapat tinggal hingga <strong>[kitasku_stay code="E33G"]</strong> sambil bekerja untuk perusahaan di luar Indonesia — tanpa penjamin.</p>
<h2>Siapa yang cocok?</h2>
<ul>
<li>Karyawan remote dengan kontrak dari perusahaan di luar Indonesia.</li>
<li>Freelancer dan konsultan dengan penghasilan dari luar negeri yang terdokumentasi.</li>
<li>Founder yang digajikan oleh perusahaan yang berbadan hukum di luar Indonesia.</li>
</ul>
<h2>Biaya resmi</h2>
<p>Total biaya PNBP menurut halaman resmi saat ini: <strong>[kitasku_fee code="E33G"]</strong> untuk masa tinggal 1 tahun. Rincian komponen:</p>
[kitasku_fact code="E33G" field="biaya"]
<h2>Syarat khusus (resmi)</h2>
[kitasku_fact code="E33G" field="syarat_khusus"]
<h2>Dokumen pengajuan</h2>
[kitasku_fact code="E33G" field="pengajuan"]
<h2>Yang tidak boleh dilakukan</h2>
<p>E33G <em>bukan</em> visa kerja untuk pasar lokal. Ketentuan resmi melarang menjual barang atau jasa di Indonesia kecuali diperlukan dalam pekerjaan Anda. Bila ingin melayani klien di Indonesia, Anda memerlukan visa dan izin yang sesuai — misalnya melalui <a href="/layanan/pendirian-pt-pma/">PT PMA</a> dan KITAS investor.</p>
<h2>Kesalahan umum</h2>
<ol>
<li>Rekening koran tidak konsisten dengan kontrak kerja.</li>
<li>Paspor kurang dari 6 bulan masa berlaku.</li>
<li>Mengajukan dengan kontrak dari entitas yang tidak berada di luar Indonesia.</li>
</ol>
<p>Perpanjangan dapat dilakukan online sesuai data resmi. Lihat juga <a href="/layanan/perpanjangan-kitas-itas/">panduan perpanjangan KITAS</a>. [kitasku_cite]</p>
HTML
),

array(
	'slug'    => 'visa-mana-yang-cocok-e33g-e28a-e31a-e33f',
	'title'   => 'Visa Jangka Panjang Mana yang Cocok? Perbandingan E33G, E28A, E31A, dan E33F',
	'cat'     => 'Panduan Visa',
	'kw'      => 'perbandingan visa jangka panjang indonesia',
	'excerpt' => 'Digital nomad, investor, pasangan WNI, atau pensiunan? Bandingkan masa tinggal, biaya, dan penjamin keempat visa jangka panjang paling populer.',
	'content' => <<<'HTML'
<p>Empat jalur paling populer untuk tinggal lebih dari beberapa bulan di Indonesia: [kitasku_link code="E33G" text="E33G (digital nomad)"], [kitasku_link code="E28A" text="E28A (investor)"], [kitasku_link code="E31A" text="E31A (pasangan WNI)"], dan [kitasku_link code="E33F" text="E33F (lansia/retirement)"]. Berikut perbandingan berdampingan berdasarkan data resmi terbaru.</p>
[kitasku_compare codes="E33G,E28A,E31A,E33F"]
<h2>Pilih berdasarkan situasi Anda</h2>
<ul>
<li><strong>Bekerja untuk perusahaan luar negeri</strong> → E33G. Tanpa sponsor, tetapi tidak boleh menjual jasa di Indonesia.</li>
<li><strong>Punya/akan membuka usaha di Indonesia</strong> → E28A melalui PT PMA. Baca <a href="/layanan/pendirian-pt-pma/">pendirian PT PMA</a>.</li>
<li><strong>Menikah dengan WNI</strong> → E31A; berpotensi lanjut ke KITAP sesuai ketentuan.</li>
<li><strong>Pensiun</strong> → E33F (1 tahun) atau varian 5 tahun E33E.</li>
</ul>
<h2>Bagaimana jika memenuhi lebih dari satu?</h2>
<p>Pertimbangkan fleksibilitas, biaya total, kewajiban pajak, dan rencana jangka panjang (apakah ingin menuju izin tinggal tetap). Kami membantu menilainya dalam konsultasi gratis.</p>
HTML
),

array(
	'slug'    => 'cara-perpanjang-kitas-online-evisa',
	'title'   => 'Cara Perpanjang KITAS Online Lewat e-Visa Imigrasi: Langkah demi Langkah',
	'cat'     => 'Panduan Visa',
	'kw'      => 'cara perpanjang kitas',
	'excerpt' => 'Panduan perpanjangan KITAS/ITAS secara online: kapan mulai mengurus, dokumen yang disiapkan, alur pembayaran PNBP, dan tips agar tidak terlambat.',
	'content' => <<<'HTML'
<p>Perpanjangan izin tinggal terbatas (ITAS/KITAS) umumnya diajukan secara online melalui <strong>evisa.imigrasi.go.id</strong>. Berikut urutan praktisnya.</p>
<h2>1. Hitung tenggat dengan benar</h2>
<p>Mulailah <strong>1–2 bulan</strong> sebelum izin berakhir. Terlambat berarti berisiko overstay (lihat <a href="/blog/denda-overstay-indonesia-yang-perlu-diketahui/">denda overstay</a>).</p>
<h2>2. Siapkan dokumen</h2>
<ul>
<li>Paspor yang masih berlaku cukup lama dan ITAS saat ini.</li>
<li>Pas foto sesuai standar Imigrasi.</li>
<li>Dokumen pendukung sesuai jenis izin: surat/kontrak sponsor (kerja/investor), akta nikah dan identitas WNI (keluarga), bukti penghasilan (E33G), dan lainnya.</li>
</ul>
<h2>3. Ajukan di akun e-Visa</h2>
<p>Unggah berkas PDF/JPEG, periksa data, lalu kirim. Pada banyak jenis visa, perpanjangan dilakukan oleh sponsor atau pemegang izin lewat akun e-Visa.</p>
<h2>4. Bayar PNBP resmi</h2>
<p>Biaya mengikuti tarif resmi; periksa nilai terbarunya di halaman visa Anda, misalnya [kitasku_link code="E33G"] atau [kitasku_link code="E31A"].</p>
<h2>5. Pantau dan ikuti permintaan tambahan</h2>
<p>Petugas dapat meminta dokumen tambahan atau wawancara. Respons cepat menjaga proses tetap lancar.</p>
<p>Ingin proses yang dipantau profesional? Lihat <a href="/layanan/perpanjangan-kitas-itas/">layanan perpanjangan KITAS</a>.</p>
HTML
),

array(
	'slug'    => 'denda-overstay-indonesia-yang-perlu-diketahui',
	'title'   => 'Overstay di Indonesia: Risiko, Denda, dan Langkah yang Aman',
	'cat'     => 'Panduan Visa',
	'kw'      => 'denda overstay indonesia',
	'excerpt' => 'Melewati masa izin tinggal berakibat denda dan sanksi keimigrasian. Pahami risikonya dan apa yang sebaiknya dilakukan jika sudah terlanjur.',
	'content' => <<<'HTML'
<p>Overstay terjadi ketika Anda berada di Indonesia melewati masa izin tinggal. Konsekuensinya bisa serius, dan makin lama dibiarkan makin berat.</p>
<h2>Konsekuensi yang umum</h2>
<ul>
<li><strong>Denda administratif per hari</strong> keterlambatan sesuai ketentuan peraturan keimigrasian (periksa nominal terbaru di sumber resmi).</li>
<li><strong>Tindakan administratif keimigrasian</strong> seperti deportasi dan penangkalan (larangan masuk) pada pelanggaran tertentu atau yang berkepanjangan.</li>
<li>Kesulitan mengajukan visa di kemudian hari.</li>
</ul>
<h2>Jika sudah overstay</h2>
<ol>
<li>Jangan menghindar atau menunda — segera urus.</li>
<li>Siapkan paspor, bukti izin sebelumnya, dan tiket keberangkatan bila akan pulang.</li>
<li>Hubungi kantor imigrasi setempat atau konsultan tepercaya untuk panduan sesuai kasus Anda.</li>
</ol>
<h2>Cara mencegah</h2>
<ul>
<li>Pasang pengingat 90, 60, dan 30 hari sebelum izin berakhir.</li>
<li>Ajukan perpanjangan lebih awal — baca <a href="/blog/cara-perpanjang-kitas-online-evisa/">panduan perpanjangan online</a>.</li>
<li>Jika sudah tidak berencana tinggal, urus keluar dengan benar — lihat <a href="/layanan/exit-permit-only-epo/">Exit Permit Only</a>.</li>
</ul>
<p>Butuh bantuan kasus overstay? Lihat <a href="/layanan/bantuan-overstay/">bantuan penyelesaian overstay</a>.</p>
HTML
),

array(
	'slug'    => 'panduan-visa-on-arrival-voa-indonesia',
	'title'   => 'Visa on Arrival (VOA) Indonesia: Panduan Lengkap untuk Wisatawan',
	'cat'     => 'Panduan Visa',
	'kw'      => 'visa on arrival indonesia',
	'excerpt' => 'Apa itu VOA, siapa yang bisa memakainya, berapa lama bisa tinggal, dan apa yang tidak boleh dilakukan dengan VOA.',
	'content' => <<<'HTML'
<p><strong>Visa on Arrival (VOA)</strong> adalah visa kunjungan wisata yang diurus saat tiba di tempat pemeriksaan imigrasi tertentu atau dibayar lebih dulu secara elektronik. Rincian resmi untuk [kitasku_link code="B1" text="VOA B1"] ditampilkan di halaman layanan, termasuk biaya terbaru: <strong>[kitasku_fee code="B1"]</strong> dan masa tinggal <strong>[kitasku_stay code="B1"]</strong>.</p>
<h2>Siapa yang cocok memakai VOA?</h2>
<ul>
<li>Wisatawan dengan liburan singkat.</li>
<li>Calon ekspat yang ingin survei sebelum memilih visa jangka panjang.</li>
</ul>
<h2>Yang perlu diperhatikan</h2>
<ul>
<li>Paspor harus berlaku cukup lama dan memiliki halaman kosong.</li>
<li>Siapkan bukti perjalanan lanjut/pulang bila diminta.</li>
<li>VOA <strong>tidak</strong> mengizinkan bekerja atau menerima penghasilan dari Indonesia.</li>
</ul>
<h2>Ingin tinggal lebih lama?</h2>
<p>Pertimbangkan visa wisata [kitasku_link code="C1"], [kitasku_link code="D1" text="multiple entry D1"], atau visa tinggal terbatas seperti [kitasku_link code="E33G"] dan [kitasku_link code="E33F"]. Bandingkan di <a href="/blog/visa-mana-yang-cocok-e33g-e28a-e31a-e33f/">panduan perbandingan visa</a>.</p>
HTML
),

array(
	'slug'    => 'kitas-pasangan-wni-e31a-menikah-dengan-wni',
	'title'   => 'Menikah dengan WNI: Panduan KITAS Pasangan (E31A) dan Jalan Menuju KITAP',
	'cat'     => 'Panduan Visa',
	'kw'      => 'kitas pasangan wni',
	'excerpt' => 'Panduan WNA yang menikah dengan WNI: dokumen pernikahan, penjamin, biaya resmi E31A, dan gambaran menuju izin tinggal tetap.',
	'content' => <<<'HTML'
<p>WNA yang menikah sah dengan Warga Negara Indonesia dapat mengajukan [kitasku_link code="E31A" text="visa keluarga E31A"]. Masa tinggal menurut data resmi: <strong>[kitasku_stay code="E31A"]</strong>; biaya resmi: <strong>[kitasku_fee code="E31A"]</strong>.</p>
<h2>Dokumen kunci</h2>
<ul>
<li>Akta/buku nikah yang sah dan tercatat. Bila menikah di luar negeri: <strong>legalisasi</strong> dan <strong>terjemahan tersumpah</strong> (lihat <a href="/layanan/legalisasi-dokumen-penerjemah-tersumpah/">layanan legalisasi</a>).</li>
<li>Identitas WNI pasangan (KTP, KK) karena pasangan bertindak sebagai penjamin.</li>
<li>Paspor, pas foto, dan dokumen lain sesuai daftar resmi.</li>
</ul>
<h2>Penjamin</h2>
[kitasku_fact code="E31A" field="penjamin"]
<h2>Menuju izin tinggal tetap</h2>
<p>Setelah memenuhi ketentuan masa tinggal, pemegang izin dapat menjajaki <a href="/layanan/kitap-izin-tinggal-tetap/">alih status ke KITAP</a>. Kami membantu mengecek kelayakan dan menyiapkan berkas.</p>
<p>Anak hasil perkawinan WNA–WNI memiliki jalur sendiri: [kitasku_link code="E31C"].</p>
HTML
),

array(
	'slug'    => 'golden-visa-indonesia-jenis-dan-kode',
	'title'   => 'Golden Visa Indonesia: Jenis, Kode, dan Siapa yang Berhak',
	'cat'     => 'Panduan Visa',
	'kw'      => 'golden visa indonesia',
	'excerpt' => 'Golden Visa Indonesia mencakup banyak kode: investor, second home, repatriasi, dan lansia. Berikut daftar lengkap resmi dan cara memilihnya.',
	'content' => <<<'HTML'
<p>“Golden Visa” bukan satu kode, melainkan <strong>sekelompok visa</strong> dengan masa tinggal panjang (mis. 5 atau 10 tahun) untuk kategori tertentu. Berikut seluruh kode yang berlabel Golden Visa pada daftar resmi Imigrasi:</p>
[kitasku_list match="Golden Visa"]
<h2>Ringkasan per kelompok</h2>
<ul>
<li><strong>Investor</strong> (E28B, E28C, E28D, E28F, E28G): pendirian perusahaan, pasar modal, cabang/anak perusahaan, IKN, perwakilan perusahaan induk.</li>
<li><strong>Rumah kedua</strong> (E33, E33A, E33B, E33C, E33E): Second Home, tenaga ahli, tokoh dunia, lansia 5 tahun.</li>
<li><strong>Repatriasi & keturunan</strong> (E32A, E32B): mantan WNI dan keturunannya.</li>
</ul>
<h2>Cek biaya dan syarat terbaru</h2>
[kitasku_fee_table match="Golden Visa"]
<p>Persyaratan nilai investasi dan penempatan dana ditetapkan pemerintah dan dapat berubah; rujuk data resmi di tiap halaman. Mulai dari <a href="/kategori/investor/">kategori investor</a> atau <a href="/kategori/rumah-kedua/">rumah kedua</a>.</p>
HTML
),

array(
	'slug'    => 'visa-konten-kreator-c5a-dan-produksi-film-c14',
	'title'   => 'Visa untuk Konten Kreator dan Produksi Film di Indonesia (C5A & C14)',
	'cat'     => 'Panduan Visa',
	'kw'      => 'visa konten kreator indonesia',
	'excerpt' => 'Kreator dan kru film asing perlu visa yang tepat. Bedakan C5A (konten kreator) dengan C14 (produksi film) dan hindari pelanggaran.',
	'content' => <<<'HTML'
<p>Membuat konten di Indonesia — dari vlog hingga produksi komersial — punya konsekuensi keimigrasian. Salah memilih visa dapat berujung sanksi.</p>
<h2>[kitasku_link code="C5A" text="C5A — Konten Kreator"]</h2>
<p>Untuk kreator, influencer, dan videografer yang membuat konten dalam jangka terbatas. Siapkan portofolio, tautan kanal, dan rencana konten.</p>
<h2>[kitasku_link code="C14" text="C14 — Pembuatan & Produksi Film"]</h2>
<p>Untuk kru dan talenta asing pada produksi film. Produksi berskala besar biasanya memerlukan izin tambahan dari instansi terkait.</p>
<h2>Mana yang saya pilih?</h2>
<ul>
<li>Konten pribadi/kolaborasi ringan → C5A.</li>
<li>Produksi film/serial/iklan dengan kru → C14 (+ izin produksi).</li>
<li>Tinggal lama sambil bekerja jarak jauh → pertimbangkan [kitasku_link code="E33G"].</li>
</ul>
<p>Detail biaya dan masa tinggal terbaru ada di halaman masing-masing.</p>
HTML
),

array(
	'slug'    => 'pindah-ke-bali-pilihan-visa-tinggal-jangka-panjang',
	'title'   => 'Pindah ke Bali: Pilihan Visa untuk Tinggal Jangka Panjang',
	'cat'     => 'Panduan Visa',
	'kw'      => 'visa tinggal di bali',
	'excerpt' => 'Ingin menetap di Bali? Bandingkan jalur visa yang realistis: digital nomad, investor, pasangan WNI, lansia, dan kunjungan berulang.',
	'content' => <<<'HTML'
<p>Bali populer bagi ekspatriat, tetapi izin tinggal yang tepat tergantung tujuan Anda. Lima jalur utama:</p>
<ol>
<li><strong>Bekerja remote</strong> → [kitasku_link code="E33G"] (tanpa sponsor, sesuai syarat penghasilan).</li>
<li><strong>Membuka usaha</strong> → <a href="/layanan/pendirian-pt-pma/">PT PMA</a> + [kitasku_link code="E28A"].</li>
<li><strong>Menikah dengan WNI</strong> → [kitasku_link code="E31A"].</li>
<li><strong>Pensiun</strong> → [kitasku_link code="E33F"] / [kitasku_link code="E33E"].</li>
<li><strong>Kunjungan berulang</strong> → [kitasku_link code="D1"] atau [kitasku_link code="D2"] bila untuk bisnis.</li>
</ol>
<h2>Yang perlu diwaspadai</h2>
<ul>
<li>Bekerja atau berjualan dengan visa wisata melanggar aturan.</li>
<li>Menyewa/membeli properti tidak otomatis memberi izin tinggal.</li>
<li>Pantau tenggat perpanjangan — lihat <a href="/blog/cara-perpanjang-kitas-online-evisa/">panduan perpanjangan</a>.</li>
</ul>
<p>Bandingkan biaya dan masa tinggal di <a href="/blog/visa-mana-yang-cocok-e33g-e28a-e31a-e33f/">tabel perbandingan</a>.</p>
HTML
),

array(
	'slug'    => 'langkah-mendirikan-pt-pma-dan-kitas-investor',
	'title'   => 'Mendirikan PT PMA dan Mengurus KITAS Investor: Gambaran Langkah',
	'cat'     => 'Panduan Visa',
	'kw'      => 'mendirikan pt pma',
	'excerpt' => 'Urutan umum pendirian PT PMA hingga KITAS investor: KBLI, struktur modal, akta, NIB, dan visa investor.',
	'content' => <<<'HTML'
<p>Investor asing biasanya mendirikan <strong>PT PMA</strong>, lalu pemegang saham yang memenuhi syarat dapat mengajukan [kitasku_link code="E28A" text="KITAS investor"] (atau varian Golden Visa untuk komitmen investasi lebih besar).</p>
<h2>Urutan umum</h2>
<ol>
<li><strong>Tentukan KBLI</strong> sesuai aktivitas riil — memengaruhi perizinan dan batas kepemilikan asing.</li>
<li><strong>Rancang struktur modal & saham</strong> sesuai ketentuan.</li>
<li><strong>Akta pendirian & pengesahan</strong> badan hukum.</li>
<li><strong>NPWP dan NIB</strong> melalui OSS, serta perizinan sektor — lihat <a href="/layanan/nib-oss-perizinan-berusaha/">NIB & OSS</a>.</li>
<li><strong>Rekening bank dan setoran modal</strong>.</li>
<li><strong>Ajukan visa investor</strong> melalui perusahaan sebagai penjamin.</li>
</ol>
<p>Jika perusahaan akan mempekerjakan WNA lain, siapkan juga <a href="/layanan/rptka-notifikasi-tka/">RPTKA</a>.</p>
<h2>Tips</h2>
<ul><li>Pilih KBLI yang tepat sejak awal; mengubahnya kemudian menambah proses.</li><li>Jaga kepatuhan pelaporan agar perpanjangan KITAS lancar.</li></ul>
<p>Detail pendirian: <a href="/layanan/pendirian-pt-pma/">layanan pendirian PT PMA</a>.</p>
HTML
),

array(
	'slug'    => 'checklist-dokumen-visa-indonesia-untuk-ekspatriat',
	'title'   => 'Checklist Dokumen Visa Indonesia untuk Ekspatriat (dan Kesalahan yang Sering Terjadi)',
	'cat'     => 'Panduan Visa',
	'kw'      => 'dokumen persyaratan visa indonesia',
	'excerpt' => 'Daftar dokumen umum untuk pengajuan visa/KITAS dan kesalahan yang sering menyebabkan pengajuan tertunda atau ditolak.',
	'content' => <<<'HTML'
<p>Setiap kode visa punya persyaratan sendiri, tetapi sebagian besar meminta dokumen dasar yang sama. Gunakan daftar ini sebagai pemeriksaan awal.</p>
<h2>Dokumen dasar</h2>
<ul class="k-list--check">
<li>Paspor berlaku — umumnya minimal 6 bulan sebelum masa berlaku habis.</li>
<li>Pas foto berwarna terbaru dengan latar sesuai standar Imigrasi.</li>
<li>Bukti kemampuan finansial (rekening koran) bila dipersyaratkan.</li>
<li>CV/riwayat hidup dan itinerary bila diminta.</li>
<li>Akun e-Visa di evisa.imigrasi.go.id.</li>
</ul>
<h2>Dokumen khusus per jenis</h2>
<ul>
<li><strong>Kerja:</strong> sponsor perusahaan, RPTKA, ijazah/pengalaman — [kitasku_link code="E23"].</li>
<li><strong>Keluarga:</strong> akta nikah/lahir legal dan terjemah — [kitasku_link code="E31A"].</li>
<li><strong>Digital nomad:</strong> kontrak dan bukti penghasilan — [kitasku_link code="E33G"].</li>
<li><strong>Pendidikan:</strong> surat penerimaan sekolah/universitas — [kitasku_link code="E30B"].</li>
</ul>
<h2>Kesalahan yang paling sering</h2>
<ol>
<li>Nama berbeda antar-dokumen (ejaan paspor vs akta).</li>
<li>Dokumen asing belum dilegalisasi/diterjemahkan tersumpah.</li>
<li>Foto tidak sesuai standar.</li>
<li>Memilih kode visa yang tidak cocok dengan aktivitas.</li>
<li>Terlambat mengajukan perpanjangan.</li>
</ol>
<p>Kami memverifikasi berkas sebelum diajukan — <a href="/kontak/">konsultasi gratis</a>.</p>
HTML
),

array(
	'slug'    => 'bolehkah-bekerja-dengan-visa-wisata-atau-voa',
	'title'   => 'Bolehkah Bekerja Remote dengan Visa Wisata atau VOA di Indonesia?',
	'cat'     => 'Panduan Visa',
	'kw'      => 'bekerja dengan visa wisata indonesia',
	'excerpt' => 'Banyak nomad bekerja dari laptop dengan visa wisata. Apa risikonya, dan visa apa yang benar-benar mengizinkannya?',
	'content' => <<<'HTML'
<p>Jawaban singkat: <strong>visa wisata dan VOA tidak dirancang untuk bekerja</strong>. Aktivitas seperti menerima penghasilan atau melayani klien di Indonesia dapat dianggap melanggar izin tinggal.</p>
<h2>Apa yang diperbolehkan?</h2>
<ul>
<li>Berwisata, mengunjungi keluarga/teman, survei.</li>
<li>Untuk bekerja jarak jauh bagi perusahaan di luar Indonesia secara legal: [kitasku_link code="E33G"].</li>
<li>Rapat bisnis singkat (tanpa upah dari Indonesia): [kitasku_link code="C2"] / [kitasku_link code="D2"].</li>
</ul>
<h2>Risiko melanggar</h2>
<p>Pelanggaran dapat berujung sanksi administratif keimigrasian seperti deportasi dan penangkalan. Lebih aman memakai visa yang sesuai dari awal.</p>
<h2>Rekomendasi</h2>
<p>Jika Anda bekerja remote untuk perusahaan luar negeri, pelajari <a href="/blog/panduan-visa-digital-nomad-e33g-indonesia/">panduan E33G</a>. Jika ingin melayani pasar Indonesia, pertimbangkan <a href="/blog/langkah-mendirikan-pt-pma-dan-kitas-investor/">PT PMA dan KITAS investor</a>.</p>
HTML
),

array(
	'slug'    => 'indonesia-digital-nomad-visa-e33g-guide',
	'title'   => 'Indonesia Digital Nomad Visa (E33G): Requirements, Fees and How to Apply',
	'cat'     => 'English',
	'lang'    => 'en',
	'kw'      => 'indonesia digital nomad visa',
	'excerpt' => 'A practical English guide to the Indonesian remote worker visa E33G: who qualifies, official fees and stay, documents, and common mistakes.',
	'content' => <<<'HTML'
<p>The <strong>Second Home Remote Worker Visa (E33G)</strong> is Indonesia's official digital nomad visa. It lets you live in Indonesia for up to <strong>[kitasku_stay code="E33G"]</strong> while working for a company outside Indonesia. No sponsor is required. The current official total fee is <strong>[kitasku_fee code="E33G"]</strong> (see the breakdown below, synced automatically from the Immigration Directorate General).</p>
<h2>Who qualifies?</h2>
<ul>
<li>Employees with a contract from a company incorporated outside Indonesia.</li>
<li>Freelancers/consultants with documented foreign income.</li>
<li>Founders paid by an entity located outside Indonesia.</li>
</ul>
<h2>Official requirements (synced)</h2>
[kitasku_fact code="E33G" field="syarat_khusus"]
<h2>Official fees</h2>
[kitasku_fact code="E33G" field="biaya"]
<h2>Important limits</h2>
<p>E33G is <em>not</em> a local work permit. Selling goods or services to the Indonesian market is prohibited unless required in your role. To serve Indonesian clients you need an appropriate company and permit (see <a href="/layanan/pendirian-pt-pma/">PT PMA</a>).</p>
<h2>Common mistakes</h2>
<ol><li>Bank statements that do not match the employment contract.</li><li>Passport with less than 6 months validity.</li><li>Contract issued by an Indonesian entity.</li></ol>
<p>Need help? <a href="/kontak/">Contact us for a free consultation</a> — we assist in English and Bahasa Indonesia. Full Indonesian page: [kitasku_link code="E33G" text="Visa Digital Nomad E33G"].</p>
HTML
),

array(
	'slug'    => 'indonesia-visa-types-explained-for-expats',
	'title'   => 'Indonesia Visa Types Explained for Expats: B1, C1, D1, E23, E28A, E31A, E33G',
	'cat'     => 'English',
	'lang'    => 'en',
	'kw'      => 'indonesia visa types',
	'excerpt' => 'A clear English overview of Indonesian visa categories and codes — visit visas, work visas, investor, family, retirement and digital nomad — with official fees.',
	'content' => <<<'HTML'
<p>Indonesian visas use letter-and-number codes. This guide explains the main categories so you can pick the right one before you apply.</p>
<h2>Short-stay (visit) visas</h2>
<ul>
<li>[kitasku_link code="B1" text="B1 — Visa on Arrival"]: tourist visit, fee [kitasku_fee code="B1"].</li>
<li>[kitasku_link code="C1" text="C1 — Tourist visit visa (single entry)"]: fee [kitasku_fee code="C1"], stay [kitasku_stay code="C1"].</li>
<li>[kitasku_link code="D1" text="D1 — Tourist (multiple entry)"] and [kitasku_link code="D2" text="D2 — Business (multiple entry)"].</li>
</ul>
<h2>Long-stay visas and stay permits (KITAS)</h2>
<ul>
<li>[kitasku_link code="E23" text="E23 — Work visa"]: requires a sponsoring company.</li>
<li>[kitasku_link code="E28A" text="E28A — Investor"]: for foreign shareholders of PT PMA.</li>
<li>[kitasku_link code="E31A" text="E31A — Spouse of an Indonesian citizen"].</li>
<li>[kitasku_link code="E33G" text="E33G — Remote worker (digital nomad)"].</li>
<li>[kitasku_link code="E33F" text="E33F — Retirement (1 year)"].</li>
</ul>
<h2>Compare the popular long-stay options</h2>
[kitasku_compare codes="E33G,E28A,E31A"]
<h2>Do you need a visa or a KITAS?</h2>
<p>A visa lets you enter. A KITAS (limited stay permit) lets you stay for a set period and is usually issued on arrival for long-stay (E) visas. A KITAP is a permanent stay permit. Read the Indonesian explainer: <a href="/blog/perbedaan-visa-kitas-kitap/">Perbedaan Visa, KITAS dan KITAP</a>.</p>
<p>Questions? <a href="/kontak/">Talk to us</a> — free consultation in English.</p>
HTML
),

);
