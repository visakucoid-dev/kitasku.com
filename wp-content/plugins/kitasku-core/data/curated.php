<?php
/**
 * Konten editorial terkurasi kitasku.com.
 *
 * Prinsip: angka resmi (biaya PNBP, masa tinggal, syarat) TIDAK ditulis manual di sini —
 * semuanya diambil dari imigrasi.go.id dan diperbarui otomatis. Konten di sini fokus pada
 * panduan, pengalaman proses, kesalahan umum, dan cara kami membantu.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$steps_default = array(
	array( 'Konsultasi & cek kelayakan', 'Kami menilai tujuan tinggal, kewarganegaraan, dan dokumen Anda lalu merekomendasikan jenis visa/izin tinggal yang paling tepat dan aman secara hukum.' ),
	array( 'Daftar dokumen & verifikasi', 'Anda menerima checklist yang jelas. Tim kami memeriksa paspor, foto, rekening, dan dokumen pendukung sebelum diajukan agar tidak ditolak karena hal sepele.' ),
	array( 'Pengajuan resmi', 'Pengajuan dilakukan melalui kanal resmi Direktorat Jenderal Imigrasi (evisa.imigrasi.go.id) lengkap dengan pembayaran PNBP resmi.' ),
	array( 'Pemantauan & tindak lanjut', 'Kami memantau status, menjawab permintaan tambahan dari petugas, dan mengabari Anda di setiap perkembangan.' ),
	array( 'Kedatangan, penerbitan & pelaporan', 'Kami memandu langkah setelah visa terbit: masuk Indonesia, penerbitan izin tinggal, pelaporan, serta pengingat jadwal perpanjangan.' ),
);

return array(

	/* ------------------------------------------------------------------ */
	'cats' => array(
		'bebas-visa'       => array(
			'intro' => 'Bebas Visa Kunjungan adalah fasilitas masuk ke Indonesia tanpa visa untuk tujuan tertentu seperti wisata atau penugasan pemerintah. Fasilitas ini bergantung pada kewarganegaraan, tujuan, dan masa tinggal yang diizinkan, serta tidak dapat dialihkan menjadi izin tinggal lain di Indonesia.',
			'en'    => 'Visa-free entry facilities for specific nationalities and purposes. These stays generally cannot be converted into a longer-term permit.',
		),
		'voa'              => array(
			'intro' => 'Visa Kunjungan Saat Kedatangan (Visa on Arrival/VOA) diajukan ketika tiba di tempat pemeriksaan imigrasi tertentu, atau dibayar lebih dulu secara elektronik. Cocok untuk perjalanan singkat. Untuk tinggal lebih lama, tersedia opsi perpanjangan sesuai ketentuan atau beralih ke visa kunjungan/izin tinggal lain.',
			'en'    => 'Visa on Arrival (VOA) is obtained on arrival at designated entry points or pre-paid electronically. Ideal for short trips, with extension options under current rules.',
		),
		'kunjungan'        => array(
			'intro' => 'Visa kunjungan satu kali perjalanan (kode C) diterbitkan sesuai tujuan: wisata, bisnis, media, olahraga, seni, film, pra-investasi, audit, purna jual, dan banyak lagi. Memilih kode yang tepat sangat penting karena aktivitas yang diizinkan berbeda tiap kode — bekerja atau berjualan dengan visa yang salah dapat berujung sanksi keimigrasian.',
			'en'    => 'Single-entry visit visas (C-codes) are issued by purpose: tourism, business, media, film, sports, pre-investment, audit and more. Each code allows different activities.',
		),
		'kunjungan-multi'  => array(
			'intro' => 'Visa kunjungan beberapa kali perjalanan (kode D) memungkinkan keluar-masuk Indonesia berkali-kali selama visa berlaku, dengan batas lama tinggal per kedatangan. Cocok bagi pebisnis, wisatawan rutin, atau mereka yang bolak-balik antarnegara.',
			'en'    => 'Multiple-entry visit visas (D-codes) allow repeated entry during validity, with a stay limit per visit. Suited to frequent travelers and business visitors.',
		),
		'kerja'            => array(
			'intro' => 'Visa dan izin tinggal terbatas (KITAS) kerja diperuntukkan bagi WNA yang bekerja secara sah di Indonesia. Prosesnya melibatkan perusahaan sponsor, pengesahan rencana penggunaan tenaga kerja asing (RPTKA), pembayaran DKP-TKA, hingga penerbitan visa dan izin tinggal. Setiap jabatan (direktur, komisaris, manajer, tenaga ahli) memiliki kode berbeda.',
			'en'    => 'Work visas and limited stay permits (KITAS) for foreign nationals employed in Indonesia. Requires a sponsoring company and approved foreign-worker plan (RPTKA).',
		),
		'investor'         => array(
			'intro' => 'Visa investor ditujukan bagi pemegang saham perusahaan penanaman modal asing (PT PMA) maupun investor Golden Visa. Persyaratan investasi, kepemilikan saham, dan jangka waktu izin tinggal ditetapkan pemerintah dan dapat berubah — itulah sebabnya data resmi di halaman ini diperbarui otomatis.',
			'en'    => 'Investor visas for shareholders of foreign-owned companies (PT PMA) and Golden Visa investors. Requirements are set by the government and change over time.',
		),
		'pendidikan'       => array(
			'intro' => 'Visa pendidikan untuk belajar di sekolah, universitas, atau program pertukaran pelajar di Indonesia. Umumnya membutuhkan surat penerimaan dari lembaga pendidikan yang berizin dan bertindak sebagai penjamin.',
			'en'    => 'Student visas for schools, universities and exchange programs, normally sponsored by an accredited institution.',
		),
		'keluarga'         => array(
			'intro' => 'Visa keluarga memungkinkan WNA tinggal bersama pasangan atau keluarganya yang berstatus WNI atau pemegang izin tinggal. Setiap hubungan keluarga (suami/istri, anak, orang tua) memiliki kode berbeda dengan syarat dokumen hubungan keluarga yang dilegalisasi dan diterjemahkan.',
			'en'    => 'Family visas for foreigners living with a spouse, child or parent who is an Indonesian citizen or permit holder.',
		),
		'repatriasi'       => array(
			'intro' => 'Visa repatriasi dan keturunan ex-WNI ditujukan bagi mantan WNI dan keturunannya yang ingin kembali tinggal di Indonesia, termasuk skema Global Citizen of Indonesia (GCI) dan varian Golden Visa.',
			'en'    => 'Repatriation and ex-Indonesian descendant visas, including the Global Citizen of Indonesia (GCI) program.',
		),
		'rumah-kedua'      => array(
			'intro' => 'Kategori favorit ekspatriat: Second Home Visa, Golden Visa, visa lansia (retirement), dan visa pekerja jarak jauh (digital nomad, E33G). Kategori ini tidak selalu membutuhkan penjamin perorangan dan menawarkan masa tinggal lebih panjang dibanding visa kunjungan.',
			'en'    => 'The expat favourites: Second Home Visa, Golden Visa, retirement, and the remote-worker (digital nomad) visa E33G.',
		),
		'bekerja-berlibur' => array(
			'intro' => 'Visa Kemudahan Bekerja Saat Berlibur (Working Holiday) berlaku berdasarkan perjanjian bilateral antarnegara, memungkinkan peserta tinggal dan bekerja sementara untuk menutupi biaya perjalanan.',
			'en'    => 'Working Holiday visas based on bilateral agreements, allowing temporary stay and work while travelling.',
		),
		'layanan-izin'     => array(
			'intro' => 'Layanan pendukung izin tinggal: perpanjangan, alih status, KITAP, izin keluar-masuk, pelaporan, dan penggantian dokumen.',
			'en'    => 'Supporting immigration services: extensions, status changes, permanent residence, exit/re-entry permits and reporting.',
		),
		'layanan-bisnis'   => array(
			'intro' => 'Dukungan legalitas bisnis bagi investor dan perusahaan yang mempekerjakan WNA: pendirian PT PMA, perizinan berusaha, RPTKA, dan kepatuhan.',
			'en'    => 'Company setup and compliance support for investors and employers of foreign nationals.',
		),
	),

	/* ------------------------------------------------------------------ */
	'steps_default' => $steps_default,

	'docs_common' => array(
		'Paspor yang masih berlaku (umumnya minimal 6 bulan sebelum habis masa berlaku) — scan halaman biodata berwarna',
		'Pas foto berwarna terbaru dengan latar sesuai ketentuan Imigrasi',
		'Bukti kemampuan finansial / rekening koran sesuai jenis visa',
		'Daftar riwayat hidup (CV) dan itinerary bila diminta',
		'Dokumen pendukung sesuai tujuan: surat sponsor, kontrak kerja, akta pernikahan, surat penerimaan sekolah, dan lainnya',
		'Akun e-Visa di evisa.imigrasi.go.id (kami bantu membuat dan mengelolanya)',
	),

	'faq_global' => array(
		array( 'Apa bedanya visa dan KITAS?', 'Visa adalah izin untuk masuk ke Indonesia, sedangkan KITAS (Kartu Izin Tinggal Terbatas) atau ITAS adalah izin untuk tinggal selama jangka waktu tertentu. Banyak jenis visa tinggal terbatas (kode E) yang otomatis diikuti penerbitan ITAS dan izin masuk kembali saat Anda tiba dan diizinkan masuk oleh petugas imigrasi.' ),
		array( 'Apa itu KITAP dan bagaimana mendapatkannya?', 'KITAP (Kartu Izin Tinggal Tetap) atau ITAP adalah izin tinggal tetap. Umumnya diberikan setelah pemegang ITAS memenuhi masa tinggal dan kategori tertentu yang ditetapkan peraturan, misalnya karena pernikahan dengan WNI, investasi, atau lansia. Kami membantu mengecek kelayakan dan mempersiapkan berkas alih status.' ),
		array( 'Visa mana yang cocok untuk digital nomad / pekerja jarak jauh?', 'Indonesia menyediakan Visa Rumah Kedua Pekerja Jarak Jauh (kode E33G) bagi yang bekerja untuk perusahaan di luar Indonesia dengan persyaratan penghasilan tertentu. Syarat dan biaya resmi terbaru ditampilkan di halaman E33G dan diperbarui otomatis dari imigrasi.go.id.' ),
		array( 'Berapa lama proses pengurusan visa?', 'Waktu proses tergantung jenis visa dan kelengkapan dokumen. Setiap halaman layanan menampilkan waktu proses resmi yang dipublikasikan Imigrasi. Dengan dokumen yang lengkap dan terverifikasi sejak awal, risiko penolakan dan pengulangan berkas berkurang drastis.' ),
		array( 'Apakah saya boleh bekerja dengan visa kunjungan atau Visa on Arrival?', 'Tidak. Visa kunjungan wisata tidak mengizinkan bekerja atau menerima penghasilan dari Indonesia. Bekerja memerlukan visa dan izin tinggal kerja yang sesuai. Kami menyarankan konsultasi sebelum memulai aktivitas apa pun untuk menghindari pelanggaran keimigrasian.' ),
		array( 'Apa risiko overstay?', 'Tinggal melewati masa izin (overstay) dapat dikenai denda per hari, deportasi, dan penangkalan (larangan masuk). Segera perpanjang atau urus sebelum izin habis. Jika sudah terlanjur overstay, hubungi kami untuk panduan langkah yang tepat.' ),
		array( 'Apakah kitasku.com bagian dari Imigrasi?', 'Bukan. kitasku.com adalah layanan konsultan/jasa pengurusan swasta. Pengajuan tetap melalui kanal resmi Direktorat Jenderal Imigrasi, dan seluruh biaya PNBP dibayarkan langsung ke negara sesuai tarif resmi.' ),
		array( 'Bagaimana saya tahu data persyaratan di situs ini akurat?', 'Biaya, masa tinggal, dan persyaratan pada setiap halaman visa diambil dari halaman resmi imigrasi.go.id dan disinkronkan otomatis secara berkala. Tanggal pemeriksaan terakhir selalu ditampilkan, lengkap dengan tautan ke sumber resmi.' ),
		array( 'Apakah dokumen dalam bahasa asing perlu diterjemahkan?', 'Sering kali ya. Dokumen seperti akta nikah, akta lahir, atau ijazah umumnya perlu dilegalisasi dan diterjemahkan oleh penerjemah tersumpah ke Bahasa Indonesia. Kami membantu proses legalisasi dan penerjemahan.' ),
		array( 'Bisakah konsultasi dilakukan secara online?', 'Bisa. Anda dapat berkonsultasi lewat WhatsApp, email, atau formulir di situs ini, di mana pun Anda berada — sebelum maupun sesudah tiba di Indonesia.' ),
	),

	/* ------------------------------------------------------------------ */
	'visa' => array(

		'B1' => array(
			'slug'     => 'visa-on-arrival-voa-b1',
			'h1'       => 'Visa on Arrival (VOA) B1 Indonesia',
			'kw'       => 'visa on arrival indonesia',
			'popular'  => true,
			'intro'    => 'Visa on Arrival (VOA) B1 adalah visa kunjungan wisata yang diurus saat tiba di bandara, pelabuhan, atau tempat pemeriksaan imigrasi tertentu di Indonesia — atau dibayar lebih dulu secara elektronik sebelum berangkat. VOA ideal untuk liburan singkat, kunjungan keluarga, atau survei sebelum memutuskan tinggal lebih lama.',
			'for'      => array( 'Wisatawan dari negara yang memenuhi syarat VOA', 'Pengunjung singkat yang belum memerlukan izin tinggal', 'Calon ekspat yang ingin survei sebelum mengurus KITAS' ),
			'tips'     => array( 'Pastikan paspor berlaku cukup lama dan memiliki halaman kosong', 'Siapkan tiket keluar/lanjut sesuai ketentuan', 'Hitung tanggal berakhirnya izin tinggal agar tidak overstay', 'VOA tidak mengizinkan bekerja; jika berencana tinggal lama, pertimbangkan visa E33G, E28A, atau E31A' ),
			'en'       => 'Visa on Arrival (B1) for short tourist visits, obtained at designated entry points or pre-paid online. We help you plan extensions or transition to a longer-term visa.',
			'faq'      => array(
				array( 'Apakah VOA bisa diperpanjang?', 'VOA dapat diperpanjang sesuai ketentuan yang berlaku. Detail terkini mengenai perpanjangan dan biaya ditampilkan pada bagian data resmi di halaman ini.' ),
				array( 'Bisakah VOA dialihkan menjadi KITAS?', 'Pada umumnya peralihan dari visa kunjungan ke izin tinggal terbatas memiliki syarat khusus. Konsultasikan dengan kami agar prosesnya sesuai aturan terbaru.' ),
			),
		),

		'C1' => array(
			'slug'    => 'visa-kunjungan-wisata-c1',
			'h1'      => 'Visa Kunjungan Wisata C1 Indonesia',
			'kw'      => 'visa wisata indonesia c1',
			'popular' => true,
			'intro'   => 'Visa C1 adalah visa kunjungan wisata satu kali perjalanan yang diajukan secara elektronik sebelum Anda berangkat. Cocok bagi wisatawan yang ingin kepastian visa sebelum tiba, atau yang tidak memenuhi syarat Visa on Arrival.',
			'for'     => array( 'Wisatawan yang ingin mengurus visa dari negara asal', 'Pengunjung dengan paspor yang tidak mendapat fasilitas VOA/bebas visa', 'Keluarga yang berkunjung ke Indonesia untuk waktu terbatas' ),
			'tips'    => array( 'Ajukan jauh-jauh hari sebelum tanggal keberangkatan', 'Pastikan nama di paspor identik dengan tiket dan rekening', 'Jangan melakukan aktivitas bekerja atau menerima upah' ),
			'en'      => 'Single-entry tourist visit visa applied for online before arrival.',
		),

		'C2' => array(
			'slug'    => 'visa-bisnis-c2',
			'h1'      => 'Visa Kunjungan Bisnis C2 Indonesia',
			'kw'      => 'visa bisnis indonesia c2',
			'popular' => true,
			'intro'   => 'Visa C2 diperuntukkan bagi kunjungan bisnis seperti rapat, negosiasi, penjajakan kerja sama, atau menghadiri pameran — tanpa menerima upah dari sumber di Indonesia. Visa ini bukan izin bekerja.',
			'for'     => array( 'Pebisnis yang menghadiri rapat dan pameran', 'Calon mitra/investor yang menjajaki kerja sama', 'Perwakilan perusahaan asing dalam kunjungan singkat' ),
			'tips'    => array( 'Siapkan surat undangan dari perusahaan di Indonesia bila diminta', 'Jelaskan tujuan kunjungan dengan jelas dan konsisten', 'Untuk kunjungan sering, pertimbangkan visa D2 (multiple entry)' ),
			'en'      => 'Single-entry business visit visa for meetings, negotiations and trade events. Not a work permit.',
		),

		'D1' => array(
			'slug'    => 'visa-multiple-entry-wisata-d1',
			'h1'      => 'Visa Multiple Entry D1 (Wisata Berkali-kali)',
			'kw'      => 'visa multiple entry indonesia d1',
			'intro'   => 'Visa D1 memungkinkan Anda keluar-masuk Indonesia beberapa kali selama masa berlaku visa untuk tujuan wisata, dengan batas tinggal tertentu setiap kedatangan.',
			'for'     => array( 'Wisatawan yang sering bolak-balik ke Indonesia', 'Pemilik properti/keluarga di Indonesia yang berkunjung rutin' ),
			'en'      => 'Multiple-entry tourist visit visa for frequent travellers.',
		),

		'D2' => array(
			'slug'    => 'visa-bisnis-multiple-entry-d2',
			'h1'      => 'Visa Bisnis Multiple Entry D2 Indonesia',
			'kw'      => 'visa bisnis multiple entry d2',
			'popular' => true,
			'intro'   => 'Visa D2 adalah visa kunjungan bisnis multiple entry bagi pebisnis yang sering bepergian ke Indonesia untuk rapat, supervisi, atau penjajakan bisnis, tanpa harus mengurus visa baru setiap kedatangan.',
			'for'     => array( 'Pengusaha dan eksekutif dengan jadwal kunjungan rutin', 'Konsultan dan pemasok yang melayani klien di Indonesia' ),
			'en'      => 'Multiple-entry business visit visa for frequent business travel.',
		),

		'C5A' => array(
			'slug'    => 'visa-konten-kreator-c5a',
			'h1'      => 'Visa Konten Kreator C5A Indonesia',
			'kw'      => 'visa konten kreator indonesia',
			'popular' => true,
			'intro'   => 'Visa C5A adalah visa kunjungan khusus konten kreator. Cocok bagi kreator, influencer, dan videografer asing yang ingin membuat konten di Indonesia dalam jangka waktu terbatas.',
			'for'     => array( 'Influencer, YouTuber, fotografer, dan videografer', 'Kreator yang mengerjakan kolaborasi atau proyek konten di Indonesia' ),
			'tips'    => array( 'Siapkan portofolio dan tautan kanal media sosial', 'Jelaskan rencana konten dan lokasi dengan rinci', 'Produksi komersial berskala besar mungkin memerlukan visa/izin lain, seperti C14 untuk produksi film' ),
			'en'      => 'Short-stay visit visa for foreign content creators producing content in Indonesia.',
		),

		'C12' => array(
			'slug'    => 'visa-pra-investasi-c12',
			'h1'      => 'Visa Pra-Investasi C12 Indonesia',
			'kw'      => 'visa pra investasi indonesia',
			'intro'   => 'Visa C12 untuk calon investor yang ingin menjajaki peluang usaha sebelum mendirikan perusahaan, seperti survei lokasi, bertemu mitra, dan mempelajari regulasi.',
			'for'     => array( 'Calon investor asing', 'Pengusaha yang akan mendirikan PT PMA' ),
			'en'      => 'Pre-investment visit visa for investors exploring opportunities before setting up a company.',
		),

		'C14' => array(
			'slug'    => 'visa-produksi-film-c14',
			'h1'      => 'Visa Produksi Film C14 Indonesia',
			'kw'      => 'visa produksi film indonesia',
			'intro'   => 'Visa C14 untuk kru dan talenta asing yang melakukan pembuatan dan produksi film di Indonesia. Produksi film biasanya memerlukan izin tambahan dari instansi terkait.',
			'for'     => array( 'Kru film, sutradara, dan talenta asing', 'Rumah produksi internasional yang syuting di Indonesia' ),
			'en'      => 'Visit visa for foreign film crews producing in Indonesia.',
		),

		'E23' => array(
			'slug'    => 'kitas-kerja-e23',
			'h1'      => 'KITAS Kerja E23 Indonesia (Visa Kerja)',
			'kw'      => 'kitas kerja',
			'popular' => true,
			'intro'   => 'KITAS kerja (visa kerja E23) adalah izin bagi WNA untuk bekerja secara sah di Indonesia di perusahaan sponsor. Prosesnya mencakup pengesahan RPTKA, notifikasi penggunaan TKA, pembayaran DKP-TKA, pengajuan visa, hingga penerbitan izin tinggal. Kami menangani seluruh alur bersama perusahaan sponsor Anda.',
			'for'     => array( 'Profesional asing yang bekerja di perusahaan Indonesia', 'Tenaga ahli yang ditempatkan sementara oleh perusahaan induk', 'Perusahaan yang akan mempekerjakan tenaga kerja asing' ),
			'benefits'=> array( 'Legal bekerja sesuai jabatan dan perusahaan sponsor', 'Dapat diperpanjang sesuai ketentuan', 'Izin masuk kembali memudahkan perjalanan keluar-masuk' ),
			'tips'    => array( 'Jabatan harus sesuai posisi yang dibuka bagi TKA', 'Kualifikasi pendidikan/pengalaman perlu sesuai persyaratan jabatan', 'Perusahaan sponsor wajib memenuhi kewajiban ketenagakerjaan, termasuk pendamping TKA bila dipersyaratkan' ),
			'faq'     => array(
				array( 'Siapa yang menjadi sponsor KITAS kerja?', 'Perusahaan yang sah di Indonesia yang mempekerjakan Anda. Jika Anda belum memiliki sponsor, kami dapat membantu mendiskusikan opsi legal yang tersedia.' ),
				array( 'Apa itu DKP-TKA?', 'Dana Kompensasi Penggunaan Tenaga Kerja Asing yang dibayarkan perusahaan kepada negara untuk setiap TKA, besarannya mengikuti peraturan yang berlaku.' ),
			),
			'en'      => 'Work visa and KITAS (E23) for foreign professionals employed by an Indonesian sponsor company, including RPTKA and DKP-TKA handling.',
		),

		'E25' => array(
			'slug'    => 'kitas-direktur-komisaris-e25',
			'h1'      => 'KITAS Direktur & Komisaris E25',
			'kw'      => 'kitas direktur komisaris',
			'intro'   => 'Visa kerja E25 untuk WNA yang menjabat komisaris dan eksekutif perusahaan di Indonesia: komisaris, direktur, wakil direktur, general manager, manajer, hingga supervisor, dengan sub-kode berbeda untuk setiap jabatan.',
			'for'     => array( 'Direktur atau komisaris asing pada PT/PT PMA', 'Manajer dan supervisor asing yang ditunjuk perusahaan' ),
			'en'      => 'Work visa for foreign commissioners, directors and managers of Indonesian companies.',
		),

		'E28A' => array(
			'slug'    => 'kitas-investor-e28a',
			'h1'      => 'KITAS Investor E28A (Pemegang Saham PT PMA)',
			'kw'      => 'kitas investor',
			'popular' => true,
			'intro'   => 'KITAS Investor E28A diperuntukkan bagi WNA pemegang saham perusahaan PMA yang memenuhi ketentuan investasi dan kepemilikan saham. Izin ini memungkinkan investor tinggal di Indonesia untuk mengelola investasinya.',
			'for'     => array( 'Pemegang saham PT PMA', 'Pendiri usaha asing yang ingin tinggal dan memantau bisnisnya langsung' ),
			'benefits'=> array( 'Tinggal legal di Indonesia sebagai investor', 'Dapat dikembangkan menuju izin tinggal tetap sesuai ketentuan', 'Kami dapat menyiapkan PT PMA dan KITAS dalam satu paket' ),
			'tips'    => array( 'Struktur modal dan kepemilikan saham harus sesuai ketentuan', 'Pilih KBLI yang tepat sejak awal pendirian PT PMA' ),
			'en'      => 'Investor KITAS (E28A) for foreign shareholders of PT PMA companies. We can bundle company setup and visa.',
		),

		'E28B' => array(
			'slug'    => 'golden-visa-investor-e28b',
			'h1'      => 'Golden Visa Investor E28B (Pendirian Perusahaan)',
			'kw'      => 'golden visa indonesia investor',
			'intro'   => 'Golden Visa investor E28B ditujukan bagi investor yang mendirikan perusahaan di Indonesia dengan komitmen investasi sesuai ketentuan Golden Visa. Persyaratan nilai investasi dan masa berlaku terbaru tertera pada data resmi di bawah.',
			'for'     => array( 'Investor korporasi/individu dengan komitmen investasi besar', 'Pendiri usaha yang menginginkan izin tinggal berjangka panjang' ),
			'en'      => 'Golden Visa for investors establishing a company in Indonesia, with long-term residence.',
		),

		'E28C' => array(
			'slug'    => 'golden-visa-pasar-modal-e28c',
			'h1'      => 'Golden Visa Investor Pasar Modal E28C',
			'kw'      => 'golden visa pasar modal',
			'intro'   => 'Golden Visa E28C untuk investor yang menempatkan dana di instrumen pasar modal Indonesia sesuai ketentuan. Cek data resmi di bawah untuk nilai penempatan dan masa tinggal terbaru.',
			'en'      => 'Golden Visa for investors placing funds in Indonesian capital-market instruments.',
		),

		'E30B' => array(
			'slug'    => 'kitas-pelajar-mahasiswa-e30b',
			'h1'      => 'KITAS Pelajar & Mahasiswa E30B (Pendidikan Tinggi)',
			'kw'      => 'kitas mahasiswa',
			'intro'   => 'Visa pendidikan tinggi E30B untuk WNA yang menempuh studi di perguruan tinggi di Indonesia. Anda memerlukan surat penerimaan dari institusi yang berizin sebagai dasar pengajuan.',
			'for'     => array( 'Mahasiswa S1/S2/S3 asing', 'Peserta program bahasa dan pertukaran di perguruan tinggi' ),
			'en'      => 'Student visa for higher education in Indonesia.',
		),

		'E31A' => array(
			'slug'    => 'kitas-pasangan-wni-e31a',
			'h1'      => 'KITAS Pasangan WNI E31A (Suami/Istri WNI)',
			'kw'      => 'kitas pasangan wni',
			'popular' => true,
			'intro'   => 'KITAS Keluarga E31A diperuntukkan bagi WNA yang menikah sah dengan Warga Negara Indonesia. Pernikahan perlu tercatat dan dilegalisasi sesuai ketentuan. Izin ini menjadi pintu menuju kehidupan bersama di Indonesia dan, sesuai ketentuan, dapat berlanjut ke izin tinggal tetap.',
			'for'     => array( 'WNA yang menikah dengan WNI', 'Pasangan campuran yang ingin menetap di Indonesia' ),
			'tips'    => array( 'Pastikan akta nikah sah, tercatat, dan (bila dari luar negeri) dilegalisasi serta diterjemahkan', 'Siapkan dokumen identitas WNI pasangan sebagai penjamin', 'Simpan jejak bukti hubungan bila diminta (foto, dokumen)' ),
			'faq'     => array(
				array( 'Apakah pasangan WNI otomatis menjadi penjamin?', 'Ya, pasangan WNI umumnya bertindak sebagai penjamin, dengan dokumen kependudukan yang sah. Detail persyaratan resmi tampil pada bagian data resmi di halaman ini.' ),
			),
			'en'      => 'Family KITAS (E31A) for foreign spouses of Indonesian citizens.',
		),

		'E31B' => array(
			'slug'    => 'kitas-pasangan-pemegang-itas-e31b',
			'h1'      => 'KITAS Pasangan Pemegang ITAS/ITAP E31B',
			'kw'      => 'kitas pasangan pemegang itas',
			'intro'   => 'Visa keluarga E31B untuk suami/istri dari WNA pemegang ITAS atau ITAP di Indonesia. Cocok untuk keluarga ekspatriat yang ingin tinggal bersama.',
			'en'      => 'Family visa for spouses of ITAS/ITAP holders.',
		),

		'E31C' => array(
			'slug'    => 'kitas-anak-wni-wna-e31c',
			'h1'      => 'KITAS Anak Hasil Perkawinan WNA-WNI E31C',
			'kw'      => 'kitas anak campuran',
			'intro'   => 'Visa keluarga E31C untuk anak hasil perkawinan sah antara WNA dan WNI yang masih berstatus WNA.',
			'en'      => 'Family visa for children of a lawful marriage between a foreigner and an Indonesian citizen.',
		),

		'E32E' => array(
			'slug'    => 'global-citizen-of-indonesia-gci-e32e',
			'h1'      => 'Global Citizen of Indonesia (GCI) E32E',
			'kw'      => 'global citizen of indonesia',
			'intro'   => 'Global Citizen of Indonesia (GCI) adalah skema bagi mantan WNI untuk kembali tinggal secara tetap di Indonesia. Cek data resmi di bawah untuk persyaratan dan hak yang berlaku.',
			'en'      => 'Global Citizen of Indonesia (GCI): permanent-stay visa for repatriating ex-Indonesian citizens.',
		),

		'E33' => array(
			'slug'    => 'second-home-visa-golden-visa-e33',
			'h1'      => 'Second Home Visa & Golden Visa E33 Indonesia',
			'kw'      => 'second home visa indonesia',
			'popular' => true,
			'intro'   => 'Visa Rumah Kedua (Second Home Visa) E33 memungkinkan WNA tinggal dan menetap di Indonesia untuk periode panjang tanpa penjamin perorangan, dengan persyaratan jaminan finansial atau kepemilikan properti sesuai ketentuan. Skema ini juga termasuk dalam program Golden Visa.',
			'for'     => array( 'Ekspatriat yang ingin menjadikan Indonesia rumah kedua', 'Investor properti', 'Individu dengan kemampuan finansial mapan' ),
			'en'      => 'Second Home Visa (E33), a long-stay residence option without a personal sponsor, part of the Golden Visa program.',
		),

		'E33E' => array(
			'slug'    => 'visa-lansia-retirement-5-tahun-e33e',
			'h1'      => 'Visa Lansia (Retirement) 5 Tahun E33E',
			'kw'      => 'visa lansia retirement indonesia',
			'intro'   => 'Visa Rumah Kedua Lansia untuk 5 tahun (Golden Visa) bagi WNA lanjut usia yang ingin menikmati masa pensiun di Indonesia.',
			'en'      => 'Retirement visa for foreigners of retirement age, 5-year Golden Visa.',
		),

		'E33F' => array(
			'slug'    => 'visa-lansia-retirement-1-tahun-e33f',
			'h1'      => 'KITAS Lansia (Retirement) 1 Tahun E33F',
			'kw'      => 'kitas lansia retirement',
			'popular' => true,
			'intro'   => 'KITAS lansia E33F untuk WNA lanjut usia yang ingin tinggal 1 tahun di Indonesia dengan syarat usia dan kemampuan finansial/akomodasi sesuai ketentuan. Cocok untuk pensiunan yang menikmati Bali, Yogyakarta, atau kota lainnya.',
			'for'     => array( 'Pensiunan asing', 'Lansia yang ingin menetap sementara di Indonesia' ),
			'en'      => 'One-year retirement KITAS (E33F) for foreign retirees.',
		),

		'E33G' => array(
			'slug'    => 'visa-digital-nomad-e33g',
			'h1'      => 'Visa Digital Nomad E33G (Pekerja Jarak Jauh)',
			'kw'      => 'visa digital nomad indonesia',
			'popular' => true,
			'intro'   => 'Visa Rumah Kedua Pekerja Jarak Jauh (E33G) memungkinkan Anda tinggal di Indonesia hingga 1 tahun sambil bekerja untuk perusahaan di luar Indonesia. Anda boleh keluar-masuk selama izin masuk kembali berlaku dan menikmati aktivitas wisata. Visa ini tidak membutuhkan penjamin/sponsor.',
			'for'     => array( 'Digital nomad dan freelancer yang bekerja untuk klien/perusahaan di luar negeri', 'Karyawan remote dengan kontrak kerja perusahaan luar Indonesia', 'Founder startup yang dibayar dari perusahaan di luar Indonesia' ),
			'benefits'=> array( 'Tanpa penjamin/sponsor', 'Dapat diperpanjang secara online (sesuai data resmi)', 'Bukan visa kerja lokal: Anda dilarang menjual barang/jasa kepada pasar Indonesia' ),
			'tips'    => array( 'Siapkan bukti penghasilan (rekening koran) dan kontrak kerja dari perusahaan luar negeri', 'Rekening koran 3 bulan terakhir harus rapi dan konsisten dengan kontrak', 'Paspor wajib berlaku minimal 6 bulan' ),
			'faq'     => array(
				array( 'Apakah E33G sama dengan visa digital nomad?', 'Ya. E33G (Visa Rumah Kedua Pekerja Jarak Jauh) adalah visa remote worker/digital nomad resmi Indonesia.' ),
				array( 'Apakah boleh bekerja untuk klien di Indonesia dengan E33G?', 'Tidak. E33G hanya untuk bekerja bagi perusahaan di luar wilayah Indonesia. Menjual barang atau jasa di Indonesia dilarang kecuali diperlukan dalam pekerjaan Anda sesuai ketentuan resmi.' ),
			),
			'en'      => 'Remote Worker (Digital Nomad) Second Home Visa E33G. Live in Indonesia for up to 1 year while working for a company abroad. No sponsor required.',
		),

		'E34' => array(
			'slug'    => 'visa-perawatan-kesehatan-e34',
			'h1'      => 'Visa Perawatan Kesehatan E34',
			'kw'      => 'visa perawatan kesehatan indonesia',
			'intro'   => 'Visa E34 untuk WNA yang menjalani perawatan kesehatan di Indonesia untuk jangka waktu tertentu, termasuk pendamping bila dipersyaratkan.',
			'en'      => 'Visa for foreigners receiving medical treatment in Indonesia.',
		),

		'E35A' => array(
			'slug'    => 'working-holiday-visa-australia-e35a',
			'h1'      => 'Working Holiday Visa Australia E35A',
			'kw'      => 'working holiday visa indonesia',
			'intro'   => 'Visa kemudahan bekerja saat berlibur untuk warga Australia sesuai perjanjian bilateral. Detail persyaratan umur, durasi, dan aktivitas tertera pada data resmi.',
			'en'      => 'Working Holiday Visa for Australian citizens under the bilateral arrangement.',
		),

		'E27' => array(
			'slug'    => 'kitas-rohaniwan-e27',
			'h1'      => 'KITAS Rohaniwan E27',
			'kw'      => 'kitas rohaniwan',
			'intro'   => 'Visa kerja E27 untuk rohaniwan asing yang bertugas di lembaga keagamaan resmi di Indonesia.',
			'en'      => 'Work visa for foreign clergy serving recognised religious organisations.',
		),

		'E29' => array(
			'slug'    => 'kitas-peneliti-e29',
			'h1'      => 'KITAS Peneliti E29',
			'kw'      => 'kitas peneliti',
			'intro'   => 'Visa kerja E29 untuk peneliti asing yang melakukan penelitian di Indonesia, umumnya dengan izin dan kemitraan lembaga riset yang sah.',
			'en'      => 'Work visa for foreign researchers conducting approved research in Indonesia.',
		),
	),

	/* ------------------------------------------------------------------ */
	'layanan' => array(

		'PERPANJANGAN-ITAS' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'perpanjangan-kitas-itas',
			'name'    => 'Perpanjangan KITAS (ITAS)',
			'h1'      => 'Perpanjangan KITAS (ITAS) Online',
			'kw'      => 'perpanjangan kitas',
			'popular' => true,
			'intro'   => 'Izin Tinggal Terbatas (ITAS/KITAS) memiliki masa berlaku dan perlu diperpanjang sebelum habis. Perpanjangan umumnya diajukan secara online melalui evisa.imigrasi.go.id dengan menyertakan dokumen yang sama pentingnya dengan pengajuan pertama. Terlambat mengajukan dapat berujung denda overstay.',
			'for'     => array( 'Pemegang KITAS kerja, investor, keluarga, lansia, E33G dan jenis lainnya', 'Siapa pun yang masa izin tinggalnya mendekati akhir' ),
			'tips'    => array( 'Mulai urus 1–2 bulan sebelum masa berlaku berakhir', 'Pastikan paspor memiliki masa berlaku yang cukup', 'Periksa kesesuaian data perusahaan/sponsor sebelum mengajukan' ),
			'docs'    => array( 'Paspor dan ITAS yang masih berlaku', 'Pas foto sesuai standar', 'Dokumen pendukung terbaru sesuai jenis izin (sponsor, kontrak, rekening, dokumen keluarga)', 'Bukti pembayaran PNBP resmi' ),
			'faq'     => array(
				array( 'Berapa lama sebelum habis saya harus memperpanjang?', 'Sebaiknya 1–2 bulan sebelum izin berakhir. Cek tenggat resmi pada panduan Imigrasi atau tanyakan kami untuk kasus Anda.' ),
				array( 'Bagaimana jika ITAS saya sudah habis?', 'Segera hubungi kami. Overstay dikenai denda per hari dan dapat berdampak pada status izin. Semakin cepat ditangani, semakin kecil risikonya.' ),
			),
			'en'      => 'Extension of your limited stay permit (KITAS/ITAS) online, handled before it expires.',
		),

		'ALIH-STATUS-ITAP' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'kitap-izin-tinggal-tetap',
			'name'    => 'KITAP — Izin Tinggal Tetap',
			'h1'      => 'KITAP (Izin Tinggal Tetap) & Alih Status dari KITAS',
			'kw'      => 'kitap izin tinggal tetap',
			'popular' => true,
			'intro'   => 'KITAP (Kartu Izin Tinggal Tetap) atau ITAP adalah izin tinggal tetap bagi WNA yang memenuhi kategori dan masa tinggal tertentu menurut peraturan, misalnya pasangan WNI, investor, atau lansia. Kami membantu menganalisis kelayakan, menyiapkan berkas, dan mengawal alih status dari KITAS ke KITAP.',
			'for'     => array( 'Pemegang KITAS yang memenuhi syarat alih status', 'Keluarga campuran dan investor yang berencana menetap jangka panjang' ),
			'faq'     => array(
				array( 'Apakah KITAP berlaku selamanya?', 'KITAP berlaku untuk jangka waktu panjang dan tetap memiliki kewajiban perpanjangan/pelaporan sesuai peraturan. Kami menjelaskan ketentuan untuk kasus Anda.' ),
			),
			'en'      => 'Permanent stay permit (KITAP/ITAP) and conversion from KITAS: eligibility check, paperwork and follow-up.',
		),

		'EPO' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'exit-permit-only-epo',
			'name'    => 'Exit Permit Only (EPO)',
			'h1'      => 'Exit Permit Only (EPO) — Keluar dari Indonesia dengan Benar',
			'kw'      => 'exit permit only epo',
			'intro'   => 'Exit Permit Only (EPO) adalah izin keluar bagi pemegang izin tinggal yang akan meninggalkan Indonesia secara permanen atau mengakhiri izin tinggalnya. Mengurus EPO dengan benar membantu menghindari masalah di kedatangan berikutnya, terutama terkait pelaporan dan perpajakan.',
			'for'     => array( 'Pemegang KITAS yang pindah/kembali ke negara asal', 'Karyawan yang masa kerjanya berakhir' ),
			'en'      => 'Exit Permit Only (EPO) for stay-permit holders leaving Indonesia permanently.',
		),

		'REENTRY' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'izin-masuk-kembali-re-entry-permit',
			'name'    => 'Izin Masuk Kembali (Re-entry Permit)',
			'h1'      => 'Izin Masuk Kembali (Re-entry Permit)',
			'kw'      => 'izin masuk kembali re entry permit',
			'intro'   => 'Izin masuk kembali memungkinkan pemegang izin tinggal keluar dan masuk Indonesia kembali selama berlaku. Pada banyak jenis visa tinggal terbatas, izin ini terbit otomatis saat kedatangan; pada kondisi tertentu perlu diurus atau diperpanjang terpisah.',
			'en'      => 'Re-entry permits let stay-permit holders leave and re-enter Indonesia while valid.',
		),

		'KITAS-HILANG' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'penggantian-kitas-hilang-rusak',
			'name'    => 'Penggantian KITAS/KITAP Hilang atau Rusak',
			'h1'      => 'Penggantian KITAS/KITAP Hilang atau Rusak',
			'kw'      => 'kitas hilang',
			'intro'   => 'Kehilangan atau kerusakan KITAS/KITAP dan paspor perlu penanganan cepat: laporan kepolisian, pelaporan ke imigrasi, hingga penerbitan pengganti. Kami mendampingi alurnya agar status tinggal Anda tetap aman.',
			'en'      => 'Replacement of lost or damaged KITAS/KITAP and guidance on lost passports.',
		),

		'PELAPORAN' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'pelaporan-orang-asing-skpt-stm',
			'name'    => 'Pelaporan Orang Asing, SKTT & STM',
			'h1'      => 'Pelaporan Orang Asing: SKTT, STM & Pelaporan Domisili',
			'kw'      => 'surat tanda melapor sktt orang asing',
			'intro'   => 'Pemegang izin tinggal memiliki kewajiban pelaporan, seperti Surat Keterangan Tempat Tinggal (SKTT) dan Surat Tanda Melapor (STM) sesuai kebutuhan. Kami membantu menyiapkan dokumen domisili dan pelaporan agar Anda patuh.',
			'en'      => 'Foreigner registration and reporting: SKTT, STM and residence reporting.',
		),

		'OVERSTAY' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'bantuan-overstay',
			'name'    => 'Bantuan Penyelesaian Overstay',
			'h1'      => 'Bantuan Overstay: Denda, Prosedur & Langkah Aman',
			'kw'      => 'overstay indonesia denda',
			'intro'   => 'Overstay dapat dikenai denda per hari hingga tindakan keimigrasian. Kami menjelaskan opsi yang realistis dan mendampingi prosedur sesuai aturan tanpa janji yang tidak bisa ditepati.',
			'tips'    => array( 'Jangan menunda: konsekuensi bertambah seiring waktu', 'Siapkan paspor, bukti tiket, dan dokumen izin sebelumnya' ),
			'en'      => 'Guidance on overstay fines, procedures and safe next steps.',
		),

		'LEGALISASI' => array(
			'cat'     => 'layanan-izin',
			'slug'    => 'legalisasi-dokumen-penerjemah-tersumpah',
			'name'    => 'Legalisasi Dokumen & Penerjemah Tersumpah',
			'h1'      => 'Legalisasi Dokumen & Penerjemah Tersumpah',
			'kw'      => 'legalisasi dokumen penerjemah tersumpah',
			'intro'   => 'Dokumen dari luar negeri seperti akta nikah, akta lahir, dan ijazah sering memerlukan legalisasi (apostille/kedutaan) dan terjemahan oleh penerjemah tersumpah agar diterima Imigrasi. Kami mengarahkan Anda lengkap dengan urutan langkahnya.',
			'en'      => 'Document legalisation and sworn translation support for immigration filings.',
		),

		'PT-PMA' => array(
			'cat'     => 'layanan-bisnis',
			'slug'    => 'pendirian-pt-pma',
			'name'    => 'Pendirian PT PMA',
			'h1'      => 'Pendirian PT PMA (Perusahaan Modal Asing)',
			'kw'      => 'pendirian pt pma',
			'popular' => true,
			'intro'   => 'PT PMA adalah bentuk badan usaha bagi investor asing di Indonesia. Pendirian meliputi penentuan KBLI, struktur modal, akta pendirian, pengesahan, NPWP, NIB/OSS, dan perizinan sektor. Kami menyatukan proses badan usaha dengan visa investor atau KITAS kerja agar berjalan selaras.',
			'for'     => array( 'Investor asing yang ingin membuka usaha di Indonesia', 'Startup dan pemilik bisnis yang memerlukan entitas lokal' ),
			'tips'    => array( 'Pilih KBLI sesuai aktivitas riil, karena memengaruhi perizinan dan batasan kepemilikan asing', 'Rencanakan modal dan struktur saham sejak awal' ),
			'en'      => 'PT PMA company formation for foreign investors, combined with investor KITAS.',
		),

		'NIB-OSS' => array(
			'cat'     => 'layanan-bisnis',
			'slug'    => 'nib-oss-perizinan-berusaha',
			'name'    => 'NIB & Perizinan Berusaha (OSS)',
			'h1'      => 'NIB & Perizinan Berusaha via OSS',
			'kw'      => 'nib oss perizinan berusaha',
			'intro'   => 'Nomor Induk Berusaha (NIB) melalui sistem OSS adalah identitas dan dasar perizinan usaha. Kami membantu pendaftaran, penentuan KBLI, dan perizinan berusaha lanjutan sesuai sektor.',
			'en'      => 'Business Identification Number (NIB) and licensing via the OSS system.',
		),

		'RPTKA' => array(
			'cat'     => 'layanan-bisnis',
			'slug'    => 'rptka-notifikasi-tka',
			'name'    => 'RPTKA & Notifikasi TKA',
			'h1'      => 'RPTKA, Notifikasi & DKP-TKA untuk Perusahaan',
			'kw'      => 'rptka tka',
			'popular' => true,
			'intro'   => 'Perusahaan yang mempekerjakan WNA wajib memiliki pengesahan RPTKA (Rencana Penggunaan Tenaga Kerja Asing), notifikasi, dan memenuhi kewajiban DKP-TKA. Kami mengurus dokumen perusahaan agar KITAS kerja tenaga asing Anda berjalan mulus.',
			'for'     => array( 'HRD dan pemilik perusahaan yang akan mempekerjakan WNA', 'Perusahaan yang memperpanjang atau mengganti jabatan TKA' ),
			'en'      => 'RPTKA approval, notification and DKP-TKA compliance for companies hiring foreign staff.',
		),

		'SPONSOR' => array(
			'cat'     => 'layanan-bisnis',
			'slug'    => 'layanan-sponsor-penjamin-keimigrasian',
			'name'    => 'Penjamin / Sponsor Keimigrasian',
			'h1'      => 'Penjamin (Sponsor) Keimigrasian',
			'kw'      => 'sponsor visa indonesia',
			'intro'   => 'Banyak visa memerlukan penjamin: perusahaan, lembaga, atau keluarga. Kami menjelaskan siapa yang sah menjadi penjamin untuk kasus Anda dan opsi legal yang tersedia, sesuai peraturan tentang penjamin keimigrasian.',
			'en'      => 'Guidance on immigration sponsorship and legitimate sponsor options.',
		),
	),
);
