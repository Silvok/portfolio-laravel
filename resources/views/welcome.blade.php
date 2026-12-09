<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta
            name="description"
            content="Portofolio Silva Oktaria Putri, S.Kom. — Quality Assurance Digitalization & Application Developer lulusan Teknik Informatika ITERA. Berpengalaman mengembangkan aplikasi web, dashboard monitoring, sistem inspeksi, dan solusi IoT."
        >

        <title>Silva Oktaria Putri, S.Kom. — QA Digitalization & Application Developer</title>

        @fonts
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/devicon@2.17.0/devicon.min.css">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="ekizr-body">
        @php
            $profileImage = asset('documents/silva-oktaria-putri-photo.jpeg') . '?v=20261126';
            $aboutImage = asset('documents/silva-oktaria-putri-about.jpeg') . '?v=20261126';
            $cvUrl = asset('documents/silva-oktaria-putri-cv-2026.pdf');
            $waUrl = 'https://wa.me/6287825729377?text=' . rawurlencode('Halo Silva, saya telah meninjau website portofolio Anda dan tertarik untuk berdiskusi mengenai peluang kerja / kolaborasi proyek.');

            $navItems = [
                ['label' => 'Beranda', 'href' => '#home'],
                ['label' => 'Profil', 'href' => '#tentang'],
                ['label' => 'Pengalaman', 'href' => '#pengalaman'],
                ['label' => 'Portofolio', 'href' => '#proyek'],
                ['label' => 'Kontak', 'href' => '#kontak'],
            ];

            $heroTechPills = ['Laravel', 'PHP', 'JavaScript', 'MySQL', 'Figma', 'Looker Studio', 'Power Apps', 'Dataverse', 'Power Automate'];

            $projects = [
                [
                    'id' => 'umas-integrated-inspection',
                    'type' => 'Web Application & Dashboard',
                    'year' => '2026',
                    'client' => 'PT Umas Jaya Agrotama',
                    'title' => 'Sistem Inspeksi Terintegrasi (5R • K3 • GMP)',
                    'role' => 'Software Developer',
                    'context' => 'Quality Assurance & Operational Compliance',
                    'canvasKicker' => 'PT Umas Jaya Agrotama',
                    'canvasTitle' => 'Inspeksi 5R • K3 • GMP',
                    'canvasSub' => 'Dashboard Evaluasi Kepatuhan Area',
                    'body' => 'Aplikasi web pemantauan dan evaluasi kepatuhan yang mengintegrasikan 3 pilar audit industri—5R (Office), K3 (Keselamatan Kerja), dan GMP (Mutu & Higiene)—dilengkapi sinkronisasi data Google Sheets dan matriks evaluasi area.',
                    'problem' => 'Proses audit kepatuhan lintas standar (5R Office, K3 Keselamatan Kerja, dan GMP Mutu & Higiene) di puluhan area operasional pabrik maupun kantor sulit dipantau secara terpusat apabila masih mengandalkan rekapitulasi spreadsheet terpisah.',
                    'solution' => 'Membangun aplikasi web Sistem Inspeksi Terintegrasi untuk PT Umas Jaya Agrotama yang menyatukan evaluasi 3 pilar utama (16 Area 5R, 32 Area K3, dan 32 Area GMP), terhubung dengan sinkronisasi data Google Sheets, ringkasan predikat kepatuhan, serta rekomendasi tindakan korektif berbasis PIC area.',
                    'deliverables' => [
                        'Perancangan dashboard multi-pilar (Overview Terintegrasi, 5R Office, K3, dan GMP) beserta modul Pemeriksaan Form, Temuan & Koreksi, Riwayat Audit, dan Laporan Ringkas.',
                        'Integrasi sinkronisasi data otomatis dengan Google Sheets untuk pembaruan skor kepatuhan mingguan.',
                        'Implementasi fitur Ringkasan Evaluasi Kepatuhan yang menghitung rata-rata gabungan, departemen kinerja tertinggi, dan area prioritas perbaikan.',
                        'Pengembangan Matriks Evaluasi Kepatuhan Area dilengkapi fitur pencarian, filter area, pemantauan PIC, serta pengelolaan pengguna dan Master Data.',
                    ],
                    'impact' => 'Mempermudah tim Quality Assurance PT Umas Jaya Agrotama dalam memantau skor kepatuhan area secara terpusat dan mempercepat tindak lanjut perbaikan temuan audit. Proyek SITEPAT untuk digitalisasi inspeksi 5R, K3, dan GMP meraih juara 1 kategori System Level Middle pada 2026.',
                    'tags' => ['Web Application', '5R • K3 • GMP', 'Google Sheets Sync', 'UI/UX'],
                    'image' => asset('documents/umas-jaya-agrotama-inspection-dashboard.jpg'),
                    'visualType' => 'laptop-showcase',
                ],
                [
                    'id' => 'umas-hygiene-apd-inspection',
                    'type' => 'Mobile Inspection Application',
                    'year' => '2026',
                    'client' => 'PT Umas Jaya Agrotama',
                    'title' => 'QA Inspection — Personal Hygiene & APD',
                    'role' => 'Application Developer',
                    'context' => 'Divisi Quality Assurance — PT Umas Jaya Agrotama',
                    'canvasKicker' => 'PT Umas Jaya Agrotama',
                    'canvasTitle' => 'QA Inspection',
                    'canvasSub' => 'Personal Hygiene & APD',
                    'body' => 'Aplikasi inspeksi lapangan berbasis mobile untuk mencatat dan merekapitulasi kepatuhan Personal Hygiene serta pemakaian Alat Pelindung Diri (APD) karyawan, dilengkapi filter laporan dan ekspor PDF/Excel.',
                    'problem' => 'Pemeriksaan kepatuhan Personal Hygiene dan kelengkapan Alat Pelindung Diri (APD) karyawan lintas departemen membutuhkan pencatatan langsung di lapangan yang cepat serta mudah direkapitulasi oleh tim Quality Assurance.',
                    'solution' => 'Merancang aplikasi QA Inspection (Personal Hygiene & APD) berorientasi mobile untuk PT Umas Jaya Agrotama yang memudahkan pencatatan inspeksi karyawan, pemantauan status (Total Inspeksi, Sesuai, Tidak Sesuai, Belum Follow Up), pencarian data, serta pengunduhan laporan PDF dan Excel.',
                    'deliverables' => [
                        'Perancangan antarmuka (UI/UX) mobile untuk halaman login dan dashboard Laporan Inspeksi.',
                        'Pengembangan ringkasan metrik inspeksi (Total Inspeksi, Sesuai, Tidak Sesuai, dan Belum Follow Up).',
                        'Implementasi pencarian nomor inspeksi/nama karyawan serta filter berdasarkan kategori (Hygiene / APD), tanggal, departemen, dan status.',
                        'Penyediaan fitur Download Laporan (PDF) dan Download Data (Excel) untuk pelaporan rutin Quality Assurance.',
                    ],
                    'impact' => 'Mendigitalisasi pencatatan pemeriksaan Personal Hygiene & APD karyawan di lapangan sehingga rekapitulasi laporan audit lebih rapi dan cepat.',
                    'tags' => ['Mobile Web App', 'Hygiene & APD', 'PDF & Excel Export', 'UI/UX'],
                    'image' => asset('documents/uja-qa-hygiene-apd-report.png'),
                    'secondImage' => asset('documents/uja-qa-hygiene-apd-login.png'),
                    'visualType' => 'dual-phone-showcase',
                ],
                [
                    'id' => 'decanter-monitoring',
                    'type' => 'Web Dashboard & Early Warning',
                    'year' => '2025 — 2026',
                    'client' => 'PT Great Giant Pineapple',
                    'title' => 'Dashboard Monitoring Kondisi Mesin Decanter',
                    'role' => 'Web Developer',
                    'context' => 'Sistem Internal Pabrik & Tugas Akhir S1',
                    'canvasKicker' => 'PT Great Giant Pineapple',
                    'canvasTitle' => 'Decanter Monitoring',
                    'canvasSub' => 'Early Warning Threshold System',
                    'body' => 'Dashboard berbasis web untuk memantau parameter operasional mesin decanter secara terstruktur, dilengkapi peringatan dini berbasis ambang batas (Early Warning Threshold) ketika parameter mesin melewati batas aman.',
                    'problem' => 'Pemantauan parameter operasional mesin decanter di pabrik memerlukan pengawasan berkala yang terstruktur agar potensi anomali atau parameter yang berada di luar batas aman dapat segera diketahui.',
                    'solution' => 'Mengembangkan aplikasi web Dashboard Monitoring Kondisi Mesin Decanter dengan fitur Early Warning Threshold yang menandai parameter di luar batas normal, menyajikan grafik tren kondisi mesin, serta menyimpan riwayat data di MySQL.',
                    'deliverables' => [
                        'Analisis kebutuhan pengguna di lapangan, perancangan UML, serta desain UI/UX dashboard.',
                        'Implementasi logika peringatan dini berbasis threshold pada parameter operasional mesin decanter.',
                        'Perancangan basis data MySQL dan penyajian visualisasi grafik kondisi mesin.',
                        'Pelaksanaan pengujian fungsional, User Acceptance Testing (UAT), penyempurnaan sistem, dan dokumentasi teknis.',
                    ],
                    'impact' => 'Membantu pengguna operasional di PT Great Giant Pineapple memantau kondisi mesin decanter secara terstruktur dan mendeteksi anomali parameter lebih dini.',
                    'tags' => ['PHP / Laravel', 'MySQL', 'Threshold Alert', 'UAT & Dokumentasi'],
                    'image' => asset('documents/premain-dashboard-screenshot.jpeg'),
                    'visualType' => 'laptop-showcase',
                ],
                [
                    'id' => 'factory-central-dashboard',
                    'type' => 'Web Portal System',
                    'year' => '2025',
                    'client' => 'PT Great Giant Pineapple',
                    'title' => 'Sentralisasi Dashboard Factory',
                    'role' => 'Web Developer',
                    'context' => 'Sistem Internal PT Great Giant Pineapple',
                    'canvasKicker' => 'PT Great Giant Pineapple',
                    'canvasTitle' => 'Factory Dashboard',
                    'canvasSub' => 'Portal Sentralisasi Data Operasional',
                    'body' => 'Portal dashboard terpusat untuk kebutuhan factory di PT Great Giant Pineapple yang dirancang agar data dan modul operasional lebih mudah diakses serta dipantau oleh pengguna.',
                    'problem' => 'Modul dan laporan dashboard operasional pabrik tersebar di beberapa akses terpisah, sehingga pengguna memerlukan satu portal pintu masuk yang terorganisir.',
                    'solution' => 'Membangun portal Sentralisasi Dashboard Factory dengan halaman autentikasi terpadu dan struktur navigasi yang rapi untuk menyatukan akses data operasional.',
                    'deliverables' => [
                        'Perancangan UI/UX halaman autentikasi (Login Portal) dan navigasi utama dashboard factory.',
                        'Pengembangan antarmuka web yang responsif dan selaras dengan identitas visual perusahaan.',
                        'Integrasi tautan modul dashboard operasional agar mudah dikelola pengguna internal.',
                        'Pengujian tampilan dan penyusunan dokumentasi penggunaan.',
                    ],
                    'impact' => 'Mempermudah pengguna internal di lingkungan factory PT Great Giant Pineapple dalam mengakses berbagai dashboard operasional dari satu portal.',
                    'tags' => ['Web Portal', 'UI/UX', 'Factory System', 'Frontend & Backend'],
                    'image' => asset('documents/ggf-factory-dashboard-login.png'),
                    'visualType' => 'laptop-showcase',
                ],
                [
                    'id' => 'iot-operational-monitoring',
                    'type' => 'IoT & Web Integration',
                    'year' => '2025',
                    'client' => 'PT Great Giant Pineapple',
                    'title' => 'Sistem Monitoring IoT Operasional',
                    'role' => 'IoT Developer Intern',
                    'context' => 'Divisi Digital Innovation — PT Great Giant Pineapple',
                    'canvasKicker' => 'PT Great Giant Pineapple',
                    'canvasTitle' => 'IoT Monitoring',
                    'canvasSub' => 'Integrasi Sensor & Dashboard Web',
                    'body' => 'Integrasi perangkat sensor berbasis Internet of Things (IoT) dengan aplikasi web untuk menampilkan hasil pembacaan data operasional lapangan ke dalam visualisasi dashboard.',
                    'problem' => 'Kebutuhan pemantauan data operasional lapangan secara otomatis melalui perangkat sensor agar hasil pengukuran dapat langsung dianalisis melalui dashboard web.',
                    'solution' => 'Mengintegrasikan perangkat sensor IoT dengan aplikasi berbasis web, mengolah data pembacaan sensor, dan menyajikannya dalam bentuk visualisasi grafik bersama tim Digital Innovation.',
                    'deliverables' => [
                        'Integrasi perangkat keras sensor IoT dengan aplikasi berbasis web.',
                        'Pengolahan dan penyajian data pembacaan sensor ke dalam dashboard visual.',
                        'Pengujian akurasi pembacaan, evaluasi fungsi sistem, dan perbaikan bersama tim Digital Innovation.',
                        'Penyusunan dokumentasi teknis sistem monitoring IoT.',
                    ],
                    'impact' => 'Mendukung pemantauan data operasional berbasis sensor secara lebih terstruktur di Departemen Digital Innovation PT Great Giant Pineapple.',
                    'tags' => ['IoT', 'Sensor Integration', 'Web Dashboard', 'Dokumentasi'],
                    'image' => asset('documents/iot-monitoring-device.jpeg'),
                    'visualType' => 'laptop-showcase',
                ],
                [
                    'id' => 'skywise-air-quality',
                    'type' => 'Frontend Web Application',
                    'year' => '2025',
                    'client' => 'Proyek Pengembangan Web',
                    'title' => 'SkyWise — Sistem Pemantauan Kualitas Udara',
                    'role' => 'Frontend & UI/UX Developer',
                    'context' => 'Aplikasi Web React & Vite',
                    'canvasKicker' => 'React & Vite Web App',
                    'canvasTitle' => 'SkyWise',
                    'canvasSub' => 'Pemantauan Kualitas Udara & Cuaca',
                    'body' => 'Aplikasi web untuk memantau kualitas udara dan cuaca berbasis React & Vite dengan tampilan ringkas, navigasi sederhana, serta ringkasan prediksi yang mudah dibaca.',
                    'problem' => 'Informasi indeks kualitas udara (AQI) dan parameter cuaca membutuhkan penyajian visual yang ringkas agar pengguna dapat segera memahami kondisi lingkungan sekitar.',
                    'solution' => 'Merancang dan membangun antarmuka aplikasi web menggunakan React dan Vite yang menampilkan metrik kualitas udara, indikator warna, dan grafik tren cuaca secara bersih.',
                    'deliverables' => [
                        'Perancangan tata letak UI/UX dashboard kualitas udara dan cuaca.',
                        'Pengembangan komponen frontend menggunakan React.js dan Vite.',
                        'Penyajian kartu indikator kualitas udara, suhu, kelembapan, serta prediksi harian.',
                        'Penyesuaian tampilan responsif untuk layar desktop dan mobile.',
                    ],
                    'impact' => 'Menghasilkan aplikasi web pemantauan kualitas udara yang informatif, ringan, dan nyaman digunakan.',
                    'tags' => ['React', 'Vite', 'UI/UX', 'Data Visualization'],
                    'image' => asset('documents/skywise-air-quality-dashboard-clean.jpeg'),
                    'visualType' => 'laptop-showcase',
                ],
                [
                    'id' => 'iklimify-mobile-ux',
                    'type' => 'UI/UX Design',
                    'year' => '2025',
                    'client' => 'Proyek Desain UI/UX',
                    'title' => 'Iklimify — Aplikasi Mobile Kepedulian Iklim',
                    'role' => 'UI/UX Designer',
                    'context' => 'Perancangan Antarmuka Aplikasi Mobile (Figma)',
                    'canvasKicker' => 'Figma Mobile UI/UX',
                    'canvasTitle' => 'Iklimify',
                    'canvasSub' => 'Desain Aplikasi Edukasi & Aksi Iklim',
                    'body' => 'Desain antarmuka aplikasi mobile bertema kepedulian iklim di Figma dengan alur onboarding sederhana, konten edukatif visual, dan ajakan aksi lingkungan yang jelas.',
                    'problem' => 'Merancang aplikasi edukasi iklim yang memiliki alur pengenalan (onboarding) dan navigasi yang ramah pengguna agar tidak terasa rumit bagi pengguna baru.',
                    'solution' => 'Menyusun desain antarmuka mobile Iklimify di Figma dengan hierarki visual yang bersih, ilustrasi pendukung, dan pengelompokan fitur aksi lingkungan yang terarah.',
                    'deliverables' => [
                        'Perancangan alur pengguna (User Flow) dan struktur navigasi aplikasi mobile.',
                        'Pembuatan komponen antarmuka, palet warna, dan tipografi di Figma.',
                        'Desain layar Onboarding, halaman utama kampanye iklim, dan pelacakan aktivitas.',
                        'Penyusunan prototipe interaktif untuk simulasi pengalaman pengguna.',
                    ],
                    'impact' => 'Menyajikan rancangan UI/UX aplikasi bertema lingkungan yang rapi, komunikatif, dan mudah dipahami.',
                    'tags' => ['Figma', 'Mobile UI/UX', 'Wireframing', 'Prototyping'],
                    'image' => asset('documents/iklimify-uiux-onboarding.png'),
                    'cropBack' => 'crop-top',
                    'cropFront' => 'crop-mid',
                    'visualType' => 'dual-phone-showcase',
                ],
                [
                    'id' => 'medicare-healthcare-ux',
                    'type' => 'UI/UX Design',
                    'year' => '2025',
                    'client' => 'Proyek Desain UI/UX',
                    'title' => 'Medicare — Desain Aplikasi Layanan Kesehatan',
                    'role' => 'UI/UX Designer',
                    'context' => 'Perancangan Antarmuka Mobile Kesehatan (Figma)',
                    'body' => 'Desain antarmuka aplikasi kesehatan untuk alur onboarding, pemilihan poli spesialis, pencarian dokter, dan pembuatan janji temu (appointment) yang ramah pengguna.',
                    'problem' => 'Pengguna layanan kesehatan membutuhkan alur pemesanan konsultasi dokter yang ringkas tanpa harus melewati terlalu banyak tahapan menu.',
                    'solution' => 'Merancang antarmuka aplikasi Medicare di Figma yang mengelompokkan layanan spesialis medis secara jelas dan mempermudah proses pencarian dokter hingga penjadwalan.',
                    'deliverables' => [
                        'Pemetaan alur pengguna dari halaman sambutan hingga pemilihan jadwal dokter.',
                        'Desain layar utama dengan fitur pengecekan kondisi harian dan daftar kategori spesialis.',
                        'Desain halaman pencarian dan daftar profil dokter yang bersih.',
                        'Pengaturan konsistensi warna dan keterbacaan teks untuk kenyamanan pengguna.',
                    ],
                    'impact' => 'Menghasilkan rancangan antarmuka aplikasi kesehatan dengan alur interaksi yang sederhana dan jelas.',
                    'tags' => ['Figma', 'Mobile UI/UX', 'Healthcare App', 'User Flow'],
                    'image' => asset('documents/medicare-uiux-preview.png'),
                    'visualType' => 'full-image',
                ],
                [
                    'id' => 'starborne-strife-game',
                    'type' => 'Game Development',
                    'year' => '2025',
                    'client' => 'Proyek Pengembangan Game',
                    'title' => 'Starborne Strife',
                    'role' => 'Game Developer',
                    'context' => 'Pengembangan Game Interaktif & Antarmuka',
                    'body' => 'Proyek pembuatan gim bertema luar angkasa dengan fokus pada logika alur permainan (gameplay), antarmuka visual (HUD), dan pengalaman interaksi pengguna.',
                    'problem' => 'Menggabungkan logika pergerakan permainan yang responsif dengan tampilan indikator status pemain yang tetap jelas dilihat selama permainan berlangsung.',
                    'solution' => 'Mengembangkan mekanika permainan bertema luar angkasa yang terstruktur serta merancang antarmuka layar permainan (skor, status energi, dan menu) yang rapi.',
                    'deliverables' => [
                        'Perancangan konsep aturan permainan, sistem skor, dan alur level.',
                        'Pembuatan elemen visual antarmuka (HUD) dan layar navigasi gim.',
                        'Implementasi logika kontrol pemain dan interaksi objek di dalam gim.',
                        'Pengujian jalannya permainan untuk memastikan kontrol berfungsi baik.',
                    ],
                    'impact' => 'Melatih kemampuan logika pemrograman interaktif, pengelolaan state, dan desain antarmuka visual.',
                    'tags' => ['Game Development', 'Interactive UI', 'Gameplay Logic'],
                    'image' => asset('documents/starborne-strife-preview.png'),
                    'visualType' => 'full-image',
                ],
            ];

            $certificates = [
                [
                    'title' => 'Mahasiswa Termuda ke-3 Fakultas Teknologi Industri',
                    'issuer' => 'Yudisium FTI — Institut Teknologi Sumatera',
                    'year' => 'Juni 2026',
                    'badge' => 'Penghargaan Akademik',
                    'url' => asset('documents/sertifikat-mahasiswa-termuda-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-mahasiswa-termuda-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Asisten Praktikum Komputer & Pengembangan Perangkat Lunak',
                    'issuer' => 'Institut Teknologi Sumatera',
                    'year' => '2024',
                    'badge' => 'Asisten Laboratorium',
                    'url' => asset('documents/sertifikat-asisten-praktikum-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-asisten-praktikum-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Project: Data Visualization in Looker Data Studio II',
                    'issuer' => 'MySkill',
                    'year' => 'Juli 2026',
                    'badge' => 'Visualisasi Data',
                    'url' => asset('documents/sertifikat-data-analysis-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-data-analysis-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Microsoft Excel Basic',
                    'issuer' => 'MySkill',
                    'year' => 'Juli 2026',
                    'badge' => 'Pengolahan Data',
                    'url' => asset('documents/sertifikat-basic-formula-excel-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-basic-formula-excel-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Problem Solving & Decision Making',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Pelatihan Industri',
                    'url' => asset('documents/sertifikat-ggf-problem-solving-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-problem-solving-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'Dasar Keselamatan dan Kesehatan Kerja (K3)',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Standar K3 Industri',
                    'url' => asset('documents/sertifikat-ggf-dasar-k3-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-dasar-k3-silva-oktaria-putri.png'),
                ],
                [
                    'title' => '5R Dasar — Operational Workplace Standard',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Standar 5R Industri',
                    'url' => asset('documents/sertifikat-ggf-5r-dasar-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-5r-dasar-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'Assertive Communication',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Komunikasi Profesional',
                    'url' => asset('documents/sertifikat-ggf-assertive-communication-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-assertive-communication-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'GGF Corporate Values',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Budaya Kerja Industri',
                    'url' => asset('documents/sertifikat-ggf-values-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-values-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'GGF Company Profile',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Pengenalan Korporat',
                    'url' => asset('documents/sertifikat-ggf-company-profile-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-company-profile-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'Perjanjian Kerja Bersama',
                    'issuer' => 'Great Giant Foods (GGF)',
                    'year' => 'Agustus 2026',
                    'badge' => 'Kepatuhan Korporat',
                    'url' => asset('documents/sertifikat-ggf-perjanjian-kerja-bersama-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-ggf-perjanjian-kerja-bersama-silva-oktaria-putri.png'),
                ],
                [
                    'title' => 'Pembicara Materi Sidang Organisasi',
                    'issuer' => 'HMIF ITERA',
                    'year' => 'November 2025',
                    'badge' => 'Narasumber Pelatihan',
                    'url' => asset('documents/sertifikat-pembicara-sidang-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-pembicara-sidang-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Staff Divisi Kaderisasi HMIF ITERA',
                    'issuer' => 'HMIF ITERA',
                    'year' => '2024 — 2025',
                    'badge' => 'Pengalaman Organisasi',
                    'url' => asset('documents/sertifikat-staff-kaderisasi-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-staff-kaderisasi-silva-oktaria-putri.png') . '?v=cropped2',
                ],
                [
                    'title' => 'Panitia PPLK Institut Teknologi Sumatera',
                    'issuer' => 'Institut Teknologi Sumatera',
                    'year' => '2023 — 2024',
                    'badge' => 'Kepanitiaan Kampus',
                    'url' => asset('documents/sertifikat-pplk-silva-oktaria-putri.pdf'),
                    'previewImage' => asset('documents/certificate-previews/sertifikat-pplk-silva-oktaria-putri.png') . '?v=cropped2',
                ],
            ];

            $techStack = [
                ['name' => 'HTML5', 'category' => 'Frontend', 'iconClass' => 'devicon-html5-plain colored'],
                ['name' => 'CSS3', 'category' => 'Frontend', 'iconClass' => 'devicon-css3-plain colored'],
                ['name' => 'JavaScript', 'category' => 'Frontend', 'iconClass' => 'devicon-javascript-plain colored'],
                ['name' => 'PHP', 'category' => 'Backend', 'iconClass' => 'devicon-php-plain colored'],
                ['name' => 'Laravel', 'category' => 'Framework', 'iconClass' => 'devicon-laravel-original colored'],
                ['name' => 'MySQL', 'category' => 'Database', 'iconClass' => 'devicon-mysql-original colored'],
                ['name' => 'Python', 'category' => 'Programming', 'iconClass' => 'devicon-python-plain colored'],
                ['name' => 'C++', 'category' => 'Programming', 'iconClass' => 'devicon-cplusplus-plain colored'],
                ['name' => 'ESP32', 'category' => 'IoT Hardware', 'svgIcon' => 'esp32'],
                ['name' => 'MQTT', 'category' => 'IoT Messaging', 'svgIcon' => 'mqtt'],
                ['name' => 'Firebase Firestore', 'category' => 'Database', 'svgIcon' => 'firestore'],
                ['name' => 'Figma', 'category' => 'UI/UX Design', 'iconClass' => 'devicon-figma-plain colored'],
                ['name' => 'Looker Studio', 'category' => 'Visualisasi Data', 'svgIcon' => 'looker'],
                ['name' => 'Power Apps', 'category' => 'Low-Code App', 'svgIcon' => 'powerapps'],
                ['name' => 'Dataverse', 'category' => 'Low-Code Database', 'svgIcon' => 'dataverse'],
                ['name' => 'Power Automate', 'category' => 'Workflow Automation', 'svgIcon' => 'powerautomate'],
                ['name' => 'SharePoint', 'category' => 'Manajemen Dokumen', 'svgIcon' => 'sharepoint'],
                ['name' => 'Microsoft Excel', 'category' => 'Pengolahan Data', 'svgIcon' => 'excel'],
                ['name' => 'Microsoft Word', 'category' => 'Produktivitas', 'svgIcon' => 'word'],
                ['name' => 'Microsoft PowerPoint', 'category' => 'Presentasi', 'svgIcon' => 'powerpoint'],
                ['name' => 'Canva', 'category' => 'Desain Visual', 'svgIcon' => 'canva'],
                ['name' => 'Git & GitHub', 'category' => 'Version Control', 'iconClass' => 'devicon-git-plain colored'],
                ['name' => 'VS Code', 'category' => 'Code Editor', 'iconClass' => 'devicon-vscode-plain colored'],
            ];

            $experiences = [
                [
                    'period' => 'Agu 2026 — Sekarang',
                    'badge' => 'Digitalisasi Sistem QA',
                    'role' => 'Quality Assurance Digitalization & Application Developer',
                    'company' => 'Great Giant Foods — Lampung Tengah, Lampung',
                    'summary' => 'Mendukung digitalisasi proses Quality Assurance melalui pengembangan aplikasi dan sistem inspeksi dengan Microsoft Power Platform.',
                    'bullets' => [
                        'Mengidentifikasi kebutuhan digitalisasi pada 7 proses Quality Assurance (Inspeksi, Audit, CAPA, NCR, Complaint, KPI, dan 5R) serta menyusun roadmap pengembangan sistem.',
                        'Merancang struktur database, validasi dan standardisasi data, serta pengaturan hak akses pengguna (RBAC) untuk 2 inisiatif aplikasi digital QA menggunakan Microsoft Power Apps, Dataverse, SharePoint, Excel Online, dan Power Automate.',
                        'Mengembangkan dan menyempurnakan sistem inspeksi 5R, K3, dan GMP yang mencakup 80 area, serta aplikasi Personal Hygiene & APD melalui functional testing, debugging, dan pendampingan pengguna.',
                    ],
                    'tags' => ['Microsoft Power Apps', 'SharePoint', 'Power Automate', 'QA Digitalization', 'Database & Dashboard', 'UAT & User Training'],
                ],
                [
                    'period' => 'Agu 2025 — Mar 2026',
                    'badge' => 'Research Intern — Digital Innovation',
                    'role' => 'Research Intern — Digital Innovation',
                    'company' => 'Great Giant Foods — Lampung Tengah, Lampung',
                    'summary' => 'Merancang dan mengembangkan dashboard monitoring mesin Decanter berbasis web menggunakan Laravel, MySQL, Tailwind CSS, dan Chart.js dengan metode Extreme Programming (XP).',
                    'bullets' => [
                        'Mengintegrasikan data getaran 3 sumbu (X, Y, Z) dan suhu, serta mengembangkan visualisasi RMS, peringatan berbasis threshold, analisis FFT, dan deteksi anomali.',
                        'Melaksanakan Black Box Testing dan UAT terhadap 10 responden dengan tingkat penerimaan 91,6%.',
                        'Mencatat 672 data sensor selama pengujian 20 jam 39 menit.',
                    ],
                    'tags' => ['PHP / Laravel', 'MySQL', 'Threshold Alert', 'UI/UX', 'UAT & Dokumentasi'],
                ],
                [
                    'period' => 'Jun 2025 — Jul 2025',
                    'badge' => 'IoT Intern — Digital Innovation',
                    'role' => 'IoT Intern — Digital Innovation',
                    'company' => 'Great Giant Foods — Lampung Tengah, Lampung',
                    'summary' => 'Mengembangkan prototipe monitoring vibrasi mesin berbasis ESP32 dan MPU6050 dengan firmware C++ untuk akuisisi getaran 3 sumbu dan suhu.',
                    'bullets' => [
                        'Mengintegrasikan MQTT, Python, Firebase Firestore, dan SD Card untuk transmisi serta penyimpanan data IoT.',
                        'Memvalidasi prototipe menggunakan EXTECH Vibration Meter.',
                        'Mencapai sinkronisasi ulang 100% data offline dan transmisi tanpa kehilangan paket saat jaringan stabil.',
                    ],
                    'tags' => ['IoT Integration', 'Sensor Data', 'Web Dashboard', 'Dokumentasi Sistem'],
                ],
                [
                    'period' => 'Agu 2023 — Mei 2024',
                    'badge' => 'Akademik & Laboratorium',
                    'role' => 'Asisten Praktikum Komputer & Pengembangan Perangkat Lunak',
                    'company' => 'Institut Teknologi Sumatera (ITERA) — Lampung Selatan',
                    'summary' => 'Membimbing mahasiswa dalam 14 materi praktikum komputer dan pengembangan perangkat lunak.',
                    'bullets' => [
                        'Membimbing materi dasar komputer, Microsoft Word, Excel, dan pengembangan perangkat lunak.',
                        'Membantu mahasiswa mengatasi kendala pemrograman dan menyelesaikan tugas praktikum.',
                        'Mengevaluasi tugas serta berkoordinasi dengan dosen dan asisten untuk kelancaran praktikum.',
                    ],
                    'tags' => ['Rekayasa Perangkat Lunak', 'Asistensi Teknis', 'Evaluasi Tugas', 'Koordinasi Tim'],
                ],
            ];

            $organizations = [
                [
                    'period' => 'Mar 2025 — Mei 2026',
                    'role' => 'Sekretaris Umum',
                    'org' => 'Himpunan Mahasiswa Informatika (HMIF) ITERA',
                    'metric' => '5.000+ Dokumen Dikelola',
                    'body' => 'Mengelola dan mengarsipkan lebih dari 5.000 dokumen organisasi, meliputi surat-menyurat, proposal, notulensi rapat, dan laporan kegiatan. Mengoordinasikan administrasi pada 5 departemen dan 16 divisi serta mengawasi standardisasi dokumentasi dan alur kerja.',
                ],
                [
                    'period' => 'November 2024',
                    'role' => 'Sekretaris Umum — Informatics Goes to TPB',
                    'org' => 'Himpunan Mahasiswa Informatika (HMIF) ITERA',
                    'metric' => '260+ Mahasiswa Baru',
                    'body' => 'Mengelola administrasi kegiatan penyambutan dan pengenalan program studi bagi sekitar 260 mahasiswa baru Teknik Informatika, meliputi persuratan, notulen rapat, rekapitulasi informasi, dan laporan akhir.',
                ],
                [
                    'period' => 'Okt 2024 — Jan 2025',
                    'role' => 'Presidium III Sidang',
                    'org' => 'Himpunan Mahasiswa Informatika (HMIF) ITERA',
                    'metric' => 'Fasilitasi Persidangan',
                    'body' => 'Memfasilitasi sidang Musyawarah Kerja HMIF ITERA, mengarahkan diskusi agar terstruktur sesuai agenda, serta mendukung pengambilan keputusan melalui koordinasi jalannya persidangan.',
                ],
                [
                    'period' => 'Nov 2023 — Mei 2024',
                    'role' => 'Kepala Divisi Manajemen Acara — Musyawarah Besar',
                    'org' => 'Himpunan Mahasiswa Informatika (HMIF) ITERA',
                    'metric' => 'Koordinasi Acara',
                    'body' => 'Merancang jadwal kegiatan, mengatur alur jalannya sidang permusyawaratan, dan mengoordinasikan tim operasional di lapangan.',
                ],
                [
                    'period' => 'Mei 2024 — Des 2024',
                    'role' => 'Staff Kaderisasi',
                    'org' => 'Himpunan Mahasiswa Informatika (HMIF) ITERA',
                    'metric' => '200+ Peserta Kegiatan',
                    'body' => 'Berkontribusi dalam program rekrutmen dan pengembangan anggota melalui pelatihan, workshop, serta kegiatan kaderisasi, termasuk pembinaan sekitar 200 mahasiswa baru.',
                ],
            ];
        @endphp

        <a class="skip-link" href="#konten">Lewati ke konten utama</a>
        <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>

        <!-- Subtle Background Grid -->
        <div class="ambient-canvas" aria-hidden="true">
            <div class="glow-orb orb-blue"></div>
            <div class="grid-overlay"></div>
        </div>

        <!-- Sticky Top Navigation -->
        <header class="ek-navbar" data-site-header>
            <div class="ek-container ek-nav-inner">
                <a class="ek-brand" href="#home">
                    <span class="ek-brand-gradient">Silva</span> Oktaria Putri
                </a>

                <button class="ek-menu-toggle" type="button" data-menu-toggle aria-expanded="false" aria-controls="site-nav">
                    <span></span>
                    <span></span>
                    <span></span>
                    <span class="sr-only">Buka navigasi</span>
                </button>

                <nav class="ek-nav-links" id="site-nav" data-site-nav aria-label="Navigasi Utama">
                    @foreach ($navItems as $item)
                        <a href="{{ $item['href'] }}" class="{{ $loop->first ? 'is-active' : '' }}" data-nav-link>
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>
            </div>
        </header>

        <main id="konten">
            <!-- ============================================================
                 1. HERO SECTION
                 ============================================================ -->
            <section class="ek-hero section-observe" id="home">
                <div class="ek-container ek-hero-grid">
                    <div class="ek-hero-left">
                        <div class="ek-badge-glow reveal-up">
                            <span class="ek-status-dot" aria-hidden="true"></span>
                            <span>S1 Teknik Informatika ITERA &bull; QA Digitalization &amp; Application Developer</span>
                        </div>

                        <h1 class="ek-hero-title reveal-up">
                            Software<br>
                            <span class="ek-gradient-text">Developer</span>
                        </h1>

                        <p class="ek-typing-row reveal-up">
                            <span class="ek-typing-text">Web &amp; Dashboard Systems &bull; UI/UX Design &bull; IoT &amp; Dokumentasi Sistem</span>
                        </p>

                        <p class="ek-hero-desc reveal-up">
                            Lulusan S1 Teknik Informatika dengan pengalaman mengembangkan aplikasi berbasis web, <strong>dashboard monitoring operasional</strong>, dan sistem inspeksi kepatuhan untuk mendukung digitalisasi proses bisnis industri. Terlibat dalam proses end-to-end, mulai dari analisis kebutuhan pengguna dan perancangan UI/UX hingga implementasi, integrasi basis data, pengujian fungsional, UAT, dan dokumentasi teknis.
                        </p>

                        <div class="ek-tech-pills reveal-up" aria-label="Keahlian Teknologi">
                            @foreach ($heroTechPills as $pill)
                                <span>{{ $pill }}</span>
                            @endforeach
                        </div>

                        <div class="ek-hero-buttons reveal-up">
                            <a class="ek-btn ek-btn-glow" href="#proyek">
                                <span>Lihat Proyek</span>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a class="ek-btn ek-btn-glass" href="{{ $cvUrl }}" target="_blank" rel="noopener">
                                <span>Unduh CV (PDF)</span>
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v12"/><path d="m7 10 5 5 5-5"/><path d="M5 21h14"/></svg>
                            </a>
                        </div>

                        <div class="ek-social-icons reveal-up" aria-label="Tautan Kontak">
                            <a href="https://github.com/Silvok" target="_blank" rel="noopener" aria-label="GitHub" title="GitHub: github.com/Silvok">
                                <svg viewBox="0 0 24 24"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5a14 14 0 0 0-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.4.5-.7 1.05-.85 1.65-.18.6-.23 1.23-.15 1.85v4"/><path d="M9 18c-4.5 2-5-2-7-2"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/in/silvaoktariaputri" target="_blank" rel="noopener" aria-label="LinkedIn" title="LinkedIn: linkedin.com/in/silvaoktariaputri">
                                <svg viewBox="0 0 24 24"><path d="M6.5 9.5V18M6.5 6.5v.01M10.5 18v-4.25a2.25 2.25 0 0 1 4.5 0V18M10.5 10v8"/></svg>
                            </a>
                            <a href="{{ $waUrl }}" target="_blank" rel="noopener" aria-label="WhatsApp" title="WhatsApp: +62 878-2572-9377">
                                <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                            </a>
                            <a href="mailto:Silvaptr9@gmail.com" aria-label="Email" title="Email: Silvaptr9@gmail.com">
                                <svg viewBox="0 0 24 24"><path d="m22 7-8.99 5.73a2 2 0 0 1-2.02 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
                            </a>
                        </div>
                    </div>

                    <div class="ek-hero-right reveal-scale">
                        <div class="ek-visual-hub">
                            <figure class="ek-code-card">
                                <div class="ek-portrait-box">
                                    <img src="{{ $profileImage }}" alt="Silva Oktaria Putri, S.Kom.">
                                </div>
                                <figcaption class="ek-portrait-meta">
                                    <div>
                                        <strong>Silva Oktaria Putri, S.Kom.</strong>
                                        <span>S1 Teknik Informatika &bull; ITERA</span>
                                    </div>
                                    <span class="ek-status-chip">IPK 3,32</span>
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================================
                 2. PROFIL SINGKAT & RINGKASAN CAPAIAN
                 ============================================================ -->
            <section class="ek-about section-observe" id="tentang">
                <div class="ek-container">
                    <div class="ek-section-head reveal-up">
                        <span class="ek-section-label">01 / PROFIL</span>
                        <h2>Profil Profesional</h2>
                        <p class="ek-head-sub">Latar belakang akademik, pengalaman pengembangan sistem di industri, dan fokus keahlian.</p>
                    </div>

                    <div class="ek-about-grid">
                        <div class="ek-about-text reveal-up">
                            <span class="ek-hello">Perkenalkan, saya</span>
                            <h3>Silva Oktaria Putri, S.Kom.</h3>
                            <p>
                                Saya merupakan lulusan <strong>S1 Teknik Informatika Institut Teknologi Sumatera (ITERA)</strong> tahun 2026 (IPK 3,32/4,00) dengan pengalaman pengembangan aplikasi web, dashboard monitoring operasional, sistem inspeksi kepatuhan, dan integrasi IoT di lingkungan industri.
                            </p>
                            <p>
                                Saya terbiasa terlibat dalam pengembangan sistem secara end-to-end, mulai dari analisis kebutuhan pengguna, perancangan UI/UX, implementasi fitur, integrasi basis data, hingga pengujian fungsional, <em>User Acceptance Testing (UAT)</em>, dan dokumentasi teknis. Keahlian saya mencakup PHP, Laravel, JavaScript, MySQL, Microsoft Power Platform, serta integrasi IoT dan visualisasi data.
                            </p>
                            <p>
                                Selain pengalaman teknis, peran saya sebagai <strong>Sekretaris Umum HMIF ITERA</strong> yang mengelola lebih dari 5.000 dokumen organisasi lintas 5 departemen dan 16 divisi membentuk kebiasaan kerja yang rapi, terstruktur, dan komunikatif dalam berkoordinasi dengan tim.
                            </p>

                            <div class="ek-about-actions">
                                <button type="button" class="ek-btn ek-btn-glow" data-doc-preview="{{ $cvUrl }}" data-doc-title="Curriculum Vitae — Silva Oktaria Putri" data-doc-type="pdf">
                                    <svg viewBox="0 0 24 24"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                    <span>Lihat Preview CV</span>
                                </button>
                                <a class="ek-btn ek-btn-glass" href="{{ $cvUrl }}" target="_blank" rel="noopener">
                                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                                    <span>Unduh CV (PDF)</span>
                                </a>
                            </div>
                        </div>

                        <div class="ek-about-photo-col reveal-scale">
                            <div class="ek-about-profile-stack">
                                <div class="ek-photo-halo">
                                    <img src="{{ $aboutImage }}" alt="Potret Silva Oktaria Putri">
                                </div>

                                <div class="ek-academic-spotlight">
                                    <div class="ek-award-row">
                                        <span class="ek-trophy-icon" aria-hidden="true">
                                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="#60a5fa" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                        </span>
                                        <div>
                                            <strong>Wisudawan Termuda ke-3 FTI ITERA</strong>
                                            <small>Yudisium Fakultas Teknologi Industri (~400 Peserta, Juni 2026)</small>
                                        </div>
                                    </div>
                                    <div class="ek-thesis-mini">
                                        <span>Tugas Akhir / Skripsi Berbasis Studi Kasus Industri</span>
                                        <p>“Rancang Bangun Dashboard Monitoring Kondisi Mesin Decanter Berbasis Web dengan Peringatan Dini Berbasis Threshold di PT Great Giant Pineapple”</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- 3 Interactive Stat Cards -->
                    <div class="ek-stats-grid">
                        <a href="#proyek" class="ek-stat-card reveal-up" data-jump-tab="projects">
                            <div class="ek-stat-top">
                                <div class="ek-stat-icon">
                                    <svg viewBox="0 0 24 24"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
                                </div>
                                <strong class="ek-stat-num" data-counter="{{ count($projects) }}" data-suffix="">0</strong>
                            </div>
                            <div class="ek-stat-bottom">
                                <div>
                                    <h4>PROYEK &amp; SISTEM</h4>
                                    <p>Aplikasi web, dashboard industri, IoT &amp; desain UI/UX</p>
                                </div>
                                <span class="ek-stat-arrow">&nearr;</span>
                            </div>
                        </a>

                        <a href="#proyek" class="ek-stat-card reveal-up" data-jump-tab="certificates">
                            <div class="ek-stat-top">
                                <div class="ek-stat-icon">
                                    <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                </div>
                                <strong class="ek-stat-num" data-counter="{{ count($certificates) }}" data-suffix="">0</strong>
                            </div>
                            <div class="ek-stat-bottom">
                                <div>
                                    <h4>SERTIFIKAT &amp; PENGHARGAAN</h4>
                                    <p>Sertifikasi kompetensi teknis, pelatihan industri &amp; akademik</p>
                                </div>
                                <span class="ek-stat-arrow">&nearr;</span>
                            </div>
                        </a>

                        <a href="#pengalaman" class="ek-stat-card reveal-up">
                            <div class="ek-stat-top">
                                <div class="ek-stat-icon">
                                    <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M16 13H8"/><path d="M16 17H8"/><path d="M10 9H8"/></svg>
                                </div>
                                <strong class="ek-stat-num" data-counter="5000" data-suffix="+">0</strong>
                            </div>
                            <div class="ek-stat-bottom">
                                <div>
                                    <h4>DOKUMEN &amp; ARSIP DIKELOLA</h4>
                                    <p>Pengelolaan administrasi &amp; dokumentasi lintas departemen</p>
                                </div>
                                <span class="ek-stat-arrow">&nearr;</span>
                            </div>
                        </a>
                    </div>
                </div>
            </section>

            <!-- ============================================================
                 3. PENGALAMAN KERJA & KEPEMIMPINAN ORGANISASI
                 ============================================================ -->
            <section class="ek-experience section-observe" id="pengalaman">
                <div class="ek-container">
                    <div class="ek-section-head-bar reveal-up">
                        <div class="ek-section-head">
                            <span class="ek-section-label">02 / REKAM JEJAK</span>
                            <h2>Pengalaman Kerja &amp; Organisasi</h2>
                            <p class="ek-head-sub">Pengalaman di Great Giant Foods, pengembangan sistem untuk proses Quality Assurance, asistensi praktikum di ITERA, serta kepengurusan di HMIF ITERA.</p>
                        </div>

                        <div class="ek-exp-switcher" role="tablist">
                            <button type="button" class="ek-exp-tab is-active" data-exp-tab="work" role="tab" aria-selected="true">
                                Pengalaman Kerja ({{ count($experiences) }})
                            </button>
                            <button type="button" class="ek-exp-tab" data-exp-tab="org" role="tab" aria-selected="false">
                                Pengalaman Organisasi ({{ count($organizations) }})
                            </button>
                        </div>
                    </div>

                    <div class="ek-exp-panel is-active" data-exp-panel="work">
                        <div class="ek-timeline-list">
                            @foreach ($experiences as $exp)
                                <article class="ek-timeline-item reveal-up">
                                    <div class="ek-timeline-meta">
                                        <strong>{{ $exp['period'] }}</strong>
                                        <span>{{ $exp['badge'] }}</span>
                                    </div>
                                    <div class="ek-timeline-content">
                                        <h3>{{ $exp['role'] }}</h3>
                                        <p class="ek-exp-company">{{ $exp['company'] }}</p>
                                        <p class="ek-exp-summary">{{ $exp['summary'] }}</p>
                                        <ul class="ek-exp-list">
                                            @foreach ($exp['bullets'] as $bullet)
                                                <li>{{ $bullet }}</li>
                                            @endforeach
                                        </ul>
                                        <div class="ek-project-tags">
                                            @foreach ($exp['tags'] as $tag)
                                                <span>{{ $tag }}</span>
                                            @endforeach
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <div class="ek-exp-panel" data-exp-panel="org" hidden>
                        <div class="ek-timeline-list">
                            @foreach ($organizations as $org)
                                <article class="ek-timeline-item">
                                    <div class="ek-timeline-meta">
                                        <strong>{{ $org['period'] }}</strong>
                                        <span>{{ $org['metric'] }}</span>
                                    </div>
                                    <div class="ek-timeline-content">
                                        <h3>{{ $org['role'] }}</h3>
                                        <p class="ek-exp-company">{{ $org['org'] }}</p>
                                        <p class="ek-exp-summary">{{ $org['body'] }}</p>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================================
                 4. PORTOFOLIO KARYA, SERTIFIKAT & TEKNOLOGI
                 ============================================================ -->
            <section class="ek-showcase section-observe" id="proyek">
                <div class="ek-container">
                    <div class="ek-section-head-bar reveal-up">
                        <div class="ek-section-head">
                            <span class="ek-section-label">03 / PORTOFOLIO &amp; KREDENSIAL</span>
                            <h2>Karya Proyek, Sertifikat &amp; Teknologi</h2>
                            <p class="ek-head-sub">Daftar proyek sistem yang pernah saya kerjakan beserta dokumentasi sertifikat dan perangkat teknologi yang digunakan.</p>
                        </div>

                        <!-- Compact Segmented Control Tab Bar -->
                        <div class="ek-showcase-tabs" role="tablist" aria-label="Kategori Portofolio">
                            <button type="button" class="ek-tab-btn is-active" role="tab" aria-selected="true" data-showcase-tab="projects">
                                <svg viewBox="0 0 24 24"><path d="m18 16 4-4-4-4"/><path d="m6 8-4 4 4 4"/><path d="m14.5 4-5 16"/></svg>
                                <span>Proyek ({{ count($projects) }})</span>
                            </button>
                            <button type="button" class="ek-tab-btn" role="tab" aria-selected="false" data-showcase-tab="certificates">
                                <svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                                <span>Sertifikat ({{ count($certificates) }})</span>
                            </button>
                            <button type="button" class="ek-tab-btn" role="tab" aria-selected="false" data-showcase-tab="stack">
                                <svg viewBox="0 0 24 24"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>
                                <span>Teknologi ({{ count($techStack) }})</span>
                            </button>
                        </div>
                    </div>

                    <!-- TAB PANEL 1: PROJECTS -->
                    <div class="ek-tab-panel is-active" data-showcase-panel="projects">
                        <div class="ek-projects-grid">
                            @foreach ($projects as $project)
                                <article class="ek-project-card reveal-up">
                                    <div class="ek-project-media" data-modal-open="modal-{{ $project['id'] }}">
                                        @if (($project['visualType'] ?? '') === 'dual-phone-showcase' && isset($project['image']))
                                            <div class="visual-canvas canvas-indigo">
                                                <div class="canvas-copy">
                                                    <small>{{ $project['canvasKicker'] ?? $project['type'] }}</small>
                                                    <strong>{{ $project['canvasTitle'] ?? $project['title'] }}</strong>
                                                    <span>{{ $project['canvasSub'] ?? $project['client'] }}</span>
                                                </div>
                                                <div class="canvas-phones">
                                                    <div class="c-phone c-phone-back">
                                                        <img src="{{ $project['secondImage'] ?? $project['image'] }}" alt="" class="{{ $project['cropBack'] ?? '' }}">
                                                    </div>
                                                    <div class="c-phone c-phone-front">
                                                        <img src="{{ $project['image'] }}" alt="" class="{{ $project['cropFront'] ?? '' }}">
                                                    </div>
                                                </div>
                                            </div>
                                        @elseif (isset($project['image']))
                                            <img src="{{ $project['image'] }}" alt="Preview {{ $project['title'] }}" class="ek-project-img">
                                        @endif
                                    </div>

                                    <div class="ek-project-body">
                                        <div class="ek-project-meta">
                                            <span>{{ $project['type'] }}</span>
                                            <small>{{ $project['year'] }}</small>
                                        </div>
                                        <h3>{{ $project['title'] }}</h3>
                                        <p>{{ $project['body'] }}</p>

                                        <div class="ek-project-tags">
                                            @foreach ($project['tags'] as $tag)
                                                <span>{{ $tag }}</span>
                                            @endforeach
                                        </div>

                                        <div class="ek-project-actions">
                                            <span class="ek-client-tag">{{ $project['client'] }}</span>
                                            <button type="button" class="ek-details-btn" data-modal-open="modal-{{ $project['id'] }}">
                                                <span>Rincian</span>
                                                <svg viewBox="0 0 24 24"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                            </button>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <!-- TAB PANEL 2: CERTIFICATES -->
                    <div class="ek-tab-panel" data-showcase-panel="certificates" hidden>
                        <div class="ek-certs-grid">
                            @foreach ($certificates as $cert)
                                <article class="ek-cert-card" data-spotlight>
                                    <button
                                        type="button"
                                        class="ek-cert-media"
                                        data-doc-preview="{{ $cert['previewImage'] }}"
                                        data-doc-pdf="{{ $cert['url'] }}"
                                        data-doc-title="{{ $cert['title'] }} — {{ $cert['issuer'] }}"
                                        data-doc-type="image"
                                    >
                                        <img src="{{ $cert['previewImage'] }}" alt="Sertifikat {{ $cert['title'] }}">
                                        <div class="ek-cert-overlay">
                                            <span>Perbesar Sertifikat</span>
                                        </div>
                                    </button>
                                    <div class="ek-cert-body">
                                        <div class="ek-project-meta">
                                            <span>{{ $cert['badge'] }}</span>
                                            <small>{{ $cert['year'] }}</small>
                                        </div>
                                        <h3>{{ $cert['title'] }}</h3>
                                        <p>{{ $cert['issuer'] }}</p>
                                        <div class="ek-project-actions">
                                            <button
                                                type="button"
                                                class="ek-details-btn"
                                                data-doc-preview="{{ $cert['previewImage'] }}"
                                                data-doc-pdf="{{ $cert['url'] }}"
                                                data-doc-title="{{ $cert['title'] }} — {{ $cert['issuer'] }}"
                                                data-doc-type="image"
                                            >
                                                <span>Preview</span>
                                            </button>
                                            <a href="{{ $cert['url'] }}" target="_blank" rel="noopener" class="ek-details-btn">
                                                <span>Buka PDF</span>
                                                <svg viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>

                    <!-- TAB PANEL 3: TECH STACK -->
                    <div class="ek-tab-panel" data-showcase-panel="stack" hidden>
                        <div class="ek-stack-grid">
                            @foreach ($techStack as $tech)
                                <article class="ek-stack-card">
                                    <div class="ek-stack-icon">
                                        @isset($tech['iconClass'])
                                            <i class="{{ $tech['iconClass'] }}"></i>
                                        @elseif (($tech['svgIcon'] ?? '') === 'looker')
                                            <svg viewBox="0 0 24 24" width="34" height="34" fill="none"><circle cx="8" cy="15" r="3" fill="#4285F4"/><circle cx="12" cy="9" r="3.5" fill="#34A853"/><circle cx="17" cy="13" r="2.5" fill="#FBBC05"/><path d="M8 15L12 9L17 13" stroke="#93C5FD" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'powerapps')
                                            <svg viewBox="0 0 24 24" width="34" height="34" fill="none"><path d="M11 3L3 12L11 21L16 15.5L11 10L16 4.5L11 3Z" fill="#A855F7"/><path d="M14 7.5L21 12L14 16.5L10.5 12L14 7.5Z" fill="#D8B4FE"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'sharepoint')
                                            <svg viewBox="0 0 24 24" width="34" height="34" fill="none"><circle cx="14" cy="8" r="5" fill="#0284C7"/><circle cx="9" cy="13" r="5.5" fill="#0EA5E9"/><circle cx="14.5" cy="16.5" r="4" fill="#38BDF8"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'excel')
                                            <svg viewBox="0 0 24 24" width="34" height="34" fill="none"><rect x="4" y="3" width="16" height="18" rx="2.5" fill="#16A34A"/><path d="M12 3H17.5C18.88 3 20 4.12 20 5.5V18.5C20 19.88 18.88 21 17.5 21H12V3Z" fill="#22C55E"/><path d="M7.5 8.5L12.5 15.5M12.5 8.5L7.5 15.5" stroke="#FFFFFF" stroke-width="2.2" stroke-linecap="round"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'esp32')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M11 7v4m6-4v4m6-4v4m6-4v4M11 29v4m6-4v4m6-4v4m6-4v4M7 11h4m-4 6h4m-4 6h4m22-12h4m-4 6h4m-4 6h4" stroke="#F97316" stroke-width="2.5" stroke-linecap="round"/><rect x="10" y="10" width="20" height="20" rx="4" fill="#1E293B" stroke="#FB923C" stroke-width="2"/><rect x="15" y="15" width="10" height="10" rx="2" fill="#F97316"/><circle cx="20" cy="20" r="2" fill="#FFF7ED"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'mqtt')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><circle cx="20" cy="20" r="4" fill="#7C3AED"/><circle cx="8" cy="11" r="3.5" fill="#A78BFA"/><circle cx="32" cy="11" r="3.5" fill="#A78BFA"/><circle cx="8" cy="29" r="3.5" fill="#A78BFA"/><circle cx="32" cy="29" r="3.5" fill="#A78BFA"/><path d="m11 13 6 5m12-5-6 5m-12 9 6-5m12 5-6-5" stroke="#C4B5FD" stroke-width="2.5" stroke-linecap="round"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'firestore')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M18 4c1.7 5.5-2.7 7.7-2.7 12.1-2.8-1-4.1-4-4.1-4C5.7 20 9 29.7 16 34c-1.6-6.8 2.3-9.2 4.1-12.5 3.1 3.2 4.4 6.4 4.2 12.1 7.3-3.1 11-11.2 7.6-18.7-1.6 3-4.1 4.4-6.2 4.8C26.4 12.1 22.2 7 18 4Z" fill="#FF9100"/><path d="M19.8 21.5c-1.4 2.6-3.8 4.2-3.8 8.2 2.8 1.2 5.7 1.1 8.3-.1.2-3.5-1.1-5.8-4.5-8.1Z" fill="#FFC400"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'dataverse')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M8 13.5 20 6l12 7.5-12 7-12-7Z" fill="#7C3AED"/><path d="M8 20 20 13l12 7-12 7-12-7Z" fill="#2563EB"/><path d="m8 26.5 12-7 12 7L20 34l-12-7.5Z" fill="#06B6D4"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'powerautomate')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M7 9.5 19 4l13 7-12 6.5L7 9.5Z" fill="#7C3AED"/><path d="m7 9.5 13 8v17L7 27V9.5Z" fill="#2563EB"/><path d="m20 17.5 12-6.5v13L20 34V17.5Z" fill="#38BDF8"/><path d="m13 13.5 7 4 7-3.8" stroke="#EDE9FE" stroke-width="2"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'word')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M16 5h14l5 5v25H16V5Z" fill="#185ABD"/><path d="M30 5v6h5" fill="#8AB4F8"/><path d="M5 11h19v19H5z" fill="#2B7CD3"/><path d="m9 16 2.2 10h2l1.5-6.2 1.5 6.2h2L20 16h-2.1l-1 6.6-1.5-6.6h-1.6l-1.5 6.6-1-6.6H9Z" fill="#FFF"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'powerpoint')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><path d="M21 5a14 14 0 1 1-13.6 17H21V5Z" fill="#ED6C47"/><path d="M23 7v12h12A14 14 0 0 0 23 7Z" fill="#FF8F6B"/><rect x="5" y="13" width="20" height="17" rx="2.5" fill="#C43E1C"/><path d="M11 17h4.2c2.6 0 4.1 1.3 4.1 3.4s-1.5 3.5-4.1 3.5h-1.7V27H11V17Zm4 5c1.1 0 1.7-.5 1.7-1.5S16.1 19 15 19h-1.5v3H15Z" fill="#FFF"/></svg>
                                        @elseif (($tech['svgIcon'] ?? '') === 'canva')
                                            <svg viewBox="0 0 40 40" width="34" height="34" fill="none" aria-hidden="true"><defs><linearGradient id="canva-gradient" x1="5" y1="8" x2="35" y2="33" gradientUnits="userSpaceOnUse"><stop stop-color="#00C4CC"/><stop offset="1" stop-color="#7D2AE8"/></linearGradient></defs><path d="M28.5 13.5c-2.1-2.1-5.1-3.2-8.4-3.2-7 0-12 4.7-12 10.4 0 5 3.7 8.5 8.4 8.5 3.2 0 6.1-1.4 8-3.6l-2.6-2.1c-1.2 1.4-2.9 2.2-4.9 2.2-2.7 0-4.7-2-4.7-5 0-3.6 3.2-6.8 7.6-6.8 2.2 0 4.2.8 5.7 2.3l2.9-2.7Z" fill="url(#canva-gradient)"/><path d="M27.3 17.6c-2.9 0-5.2 2.5-5.2 5.6 0 2.2 1.3 3.9 3.3 3.9 1.5 0 2.7-.9 3.7-2.5l-.5 2.3h3.8l1.8-9h-3.8l-.4 2.1c-.3-1.5-1.3-2.4-2.7-2.4Zm-.2 6.6c-.7 0-1.1-.6-1.1-1.4 0-1.1.6-2 1.4-2 .7 0 1.1.6 1.1 1.4 0 1.1-.6 2-1.4 2Z" fill="#00C4CC"/></svg>
                                        @else
                                            <strong class="ek-custom-icon icon-blue">{{ strtoupper(substr($tech['name'], 0, 2)) }}</strong>
                                        @endisset
                                    </div>
                                    <h4>{{ $tech['name'] }}</h4>
                                    <span>{{ $tech['category'] }}</span>
                                </article>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- ============================================================
                 5. KONTAK
                 ============================================================ -->
            <section class="ek-contact section-observe" id="kontak">
                <div class="ek-container">
                    <div class="ek-section-head reveal-up">
                        <span class="ek-section-label">04 / KONTAK</span>
                        <h2>Hubungi Saya</h2>
                        <p class="ek-head-sub">Terbuka untuk diskusi peluang kerja pada posisi Application Developer, QA Digitalization, Software Developer, Web Developer, UI/UX, maupun Project Support.</p>
                    </div>

                    <div class="ek-contact-grid">
                        <!-- Left Card: Direct Contact Channels -->
                        <div class="ek-contact-card reveal-up">
                            <h3>Saluran Kontak Resmi</h3>
                            <p>Anda dapat menghubungi saya melalui WhatsApp, email, LinkedIn, atau mengunduh dokumen CV lengkap di bawah ini.</p>

                            <div class="ek-connect-list">
                                <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="ek-connect-item">
                                    <div class="ek-connect-icon icon-cyan">
                                        <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                    </div>
                                    <div>
                                        <strong>WhatsApp / Telepon</strong>
                                        <span>+62 878-2572-9377</span>
                                    </div>
                                    <span class="ek-stat-arrow">&nearr;</span>
                                </a>

                                <a href="mailto:Silvaptr9@gmail.com" class="ek-connect-item">
                                    <div class="ek-connect-icon icon-blue">
                                        <svg viewBox="0 0 24 24"><path d="m22 7-8.99 5.73a2 2 0 0 1-2.02 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
                                    </div>
                                    <div>
                                        <strong>Alamat Email</strong>
                                        <span>Silvaptr9@gmail.com</span>
                                    </div>
                                    <span class="ek-stat-arrow">&nearr;</span>
                                </a>

                                <a href="https://github.com/Silvok" target="_blank" rel="noopener" class="ek-connect-item">
                                    <div class="ek-connect-icon icon-indigo">
                                        <svg viewBox="0 0 24 24"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5a14 14 0 0 0-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.4 5.4 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.4.5-.7 1.05-.85 1.65-.18.6-.23 1.23-.15 1.85v4"/><path d="M9 18c-4.5 2-5-2-7-2"/></svg>
                                    </div>
                                    <div>
                                        <strong>Profil GitHub</strong>
                                        <span>github.com/Silvok</span>
                                    </div>
                                    <span class="ek-stat-arrow">&nearr;</span>
                                </a>

                                <a href="https://www.linkedin.com/in/silvaoktariaputri" target="_blank" rel="noopener" class="ek-connect-item">
                                    <div class="ek-connect-icon icon-blue">
                                        <svg viewBox="0 0 24 24"><path d="M6.5 9.5V18M6.5 6.5v.01M10.5 18v-4.25a2.25 2.25 0 0 1 4.5 0V18M10.5 10v8"/></svg>
                                    </div>
                                    <div>
                                        <strong>Profil LinkedIn</strong>
                                        <span>linkedin.com/in/silvaoktariaputri</span>
                                    </div>
                                    <span class="ek-stat-arrow">&nearr;</span>
                                </a>

                                <a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="ek-connect-item">
                                    <div class="ek-connect-icon icon-emerald">
                                        <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6"/><path d="M12 18v-6"/><path d="m9 15 3 3 3-3"/></svg>
                                    </div>
                                    <div>
                                        <strong>Curriculum Vitae (PDF)</strong>
                                        <span>Unduh Dokumen CV</span>
                                    </div>
                                    <span class="ek-stat-arrow">&nearr;</span>
                                </a>
                            </div>
                        </div>

                        <!-- Right Card: Direct Message Form -->
                        <div class="ek-contact-card reveal-up">
                            <h3>Kirim Pesan Langsung</h3>
                            <p>Isi formulir singkat di bawah ini untuk langsung meneruskan pesan ke WhatsApp atau aplikasi Email Anda.</p>

                            <form class="ek-contact-form" data-contact-form>
                                <div class="ek-field">
                                    <label for="sender-name">Nama / Instansi</label>
                                    <input type="text" id="sender-name" name="name" placeholder="Nama Anda atau Nama Perusahaan" required>
                                </div>
                                <div class="ek-field">
                                    <label for="sender-subject">Perihal / Posisi</label>
                                    <input type="text" id="sender-subject" name="subject" placeholder="Contoh: Undangan Wawancara Kerja" required>
                                </div>
                                <div class="ek-field">
                                    <label for="sender-message">Pesan</label>
                                    <textarea id="sender-message" name="message" rows="4" placeholder="Tuliskan pesan Anda..." required></textarea>
                                </div>
                                <div class="ek-form-buttons">
                                    <button type="submit" name="channel" value="whatsapp" class="ek-btn ek-btn-glow">
                                        <svg viewBox="0 0 24 24"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                        <span>Kirim ke WhatsApp</span>
                                    </button>
                                    <button type="submit" name="channel" value="email" class="ek-btn ek-btn-glass" data-send-email>
                                        <svg viewBox="0 0 24 24"><path d="m22 7-8.99 5.73a2 2 0 0 1-2.02 0L2 7"/><rect x="2" y="4" width="20" height="16" rx="2"/></svg>
                                        <span>Kirim via Email</span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <!-- Case Study Detail Modals -->
        @foreach ($projects as $project)
            <div
                class="case-modal-backdrop"
                id="modal-{{ $project['id'] }}"
                role="dialog"
                aria-modal="true"
                aria-labelledby="modal-title-{{ $project['id'] }}"
                hidden
                data-case-modal
            >
                <div class="case-modal-dialog">
                    <div class="case-modal-header">
                        <div>
                            <span class="case-modal-kicker">{{ $project['type'] }} &bull; {{ $project['year'] }}</span>
                            <h2 id="modal-title-{{ $project['id'] }}">{{ $project['title'] }}</h2>
                            <p class="case-modal-role">{{ $project['role'] }} &mdash; {{ $project['context'] }}</p>
                        </div>
                        <button type="button" class="case-modal-close" data-modal-close aria-label="Tutup">
                            &times;
                        </button>
                    </div>

                    <div class="case-modal-body">
                        @if (isset($project['image'], $project['secondImage']))
                            <div class="case-modal-media case-modal-dual-media">
                                <img src="{{ $project['secondImage'] }}" alt="Halaman Login {{ $project['title'] }}">
                                <img src="{{ $project['image'] }}" alt="Halaman Laporan {{ $project['title'] }}">
                            </div>
                        @elseif (isset($project['image']))
                            <div class="case-modal-media">
                                <img src="{{ $project['image'] }}" alt="Tampilan {{ $project['title'] }}">
                            </div>
                        @endif

                        <div class="case-modal-grid">
                            <article class="case-modal-box box-problem">
                                <h3>Latar Belakang &amp; Kebutuhan</h3>
                                <p>{{ $project['problem'] }}</p>
                            </article>
                            <article class="case-modal-box box-solution">
                                <h3>Solusi yang Dikembangkan</h3>
                                <p>{{ $project['solution'] }}</p>
                            </article>
                        </div>

                        <article class="case-modal-box case-modal-deliverables">
                            <h3>Ruang Lingkup Pekerjaan</h3>
                            <ul>
                                @foreach ($project['deliverables'] as $deliverable)
                                    <li>{{ $deliverable }}</li>
                                @endforeach
                            </ul>
                        </article>

                        <article class="case-modal-box case-modal-impact">
                            <h3>Manfaat &amp; Hasil</h3>
                            <p>{{ $project['impact'] }}</p>
                        </article>

                        <div class="case-modal-footer">
                            <div class="ek-project-tags">
                                @foreach ($project['tags'] as $tag)
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                            <button type="button" class="ek-btn ek-btn-glass" data-modal-close>Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach

        <footer class="ek-footer">
            <div class="ek-container ek-footer-inner">
                <p>&copy; {{ date('Y') }} <strong>Silva Oktaria Putri, S.Kom.</strong> &mdash; Bandar Lampung, Indonesia.</p>
                <div class="ek-footer-links">
                    <a href="#home">Beranda</a>
                    <a href="#tentang">Profil</a>
                    <a href="#proyek">Portofolio</a>
                    <a href="#pengalaman">Pengalaman</a>
                    <a href="{{ $cvUrl }}" target="_blank" rel="noopener">CV (PDF)</a>
                </div>
            </div>
        </footer>

        <!-- In-Page Document & Certificate Lightbox Preview Modal -->
        <div
            class="case-modal-backdrop"
            id="doc-preview-modal"
            role="dialog"
            aria-modal="true"
            aria-labelledby="doc-preview-title"
            hidden
            data-doc-modal
        >
            <div class="case-modal-dialog doc-modal-dialog">
                <div class="case-modal-header">
                    <div>
                        <span class="case-modal-kicker">Pratinjau Dokumen</span>
                        <h2 id="doc-preview-title" data-doc-modal-title>Preview Dokumen</h2>
                    </div>
                    <div class="doc-modal-header-actions">
                        <a href="{{ $cvUrl }}" target="_blank" rel="noopener" class="ek-btn ek-btn-glow ek-btn-sm" data-doc-modal-download>
                            <span>Buka / Unduh PDF</span>
                            <svg viewBox="0 0 24 24"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>
                        </a>
                        <button type="button" class="case-modal-close" data-doc-modal-close aria-label="Tutup">
                            &times;
                        </button>
                    </div>
                </div>
                <div class="doc-modal-content" data-doc-modal-body></div>
            </div>
        </div>
    </body>
</html>
