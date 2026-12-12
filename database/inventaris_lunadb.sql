-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versi server:                 8.0.30 - MySQL Community Server - GPL
-- OS Server:                    Win64
-- HeidiSQL Versi:               12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- membuang struktur untuk table inventaris_lunadb.assets
CREATE TABLE IF NOT EXISTS `assets` (
  `id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock` smallint unsigned NOT NULL DEFAULT '0',
  `min_stock` smallint unsigned NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `assets_category_id_foreign` (`category_id`),
  KEY `assets_unit_id_foreign` (`unit_id`),
  CONSTRAINT `assets_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `assets_unit_id_foreign` FOREIGN KEY (`unit_id`) REFERENCES `units` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.assets: ~10 rows (lebih kurang)
INSERT INTO `assets` (`id`, `name`, `image`, `category_id`, `unit_id`, `stock`, `min_stock`, `description`, `created_at`, `updated_at`) VALUES
	('BRG-001', 'Camera CCTV Hikvision DS-2CD2T46G2-2I', 'assets_images/ehn8raXf0wbKbOZvwKe3G9YhdjSgQEjRVG5ir75C.png', 'KAT-005', 'SAT-004', 6, 3, '•  Kamera & Sensor: 1/3" Progressive Scan CMOS, resolusi 4 MP (2688 × 1520)\r\n•  Lensa & Sudut Pandang: Pilihan lensa tetap 2.8 mm, 4 mm, atau 6 mm (FOV diagonal 123° untuk 2.8 mm, 98° untuk 4 mm, 62° untuk 6 mm)\r\n•  Pencahayaan Malam (IR): Lampu inframerah (IR) hingga jarak 80 meter dengan teknologi cerdas (Smart IR)\r\n•  Sensitivitas Cahaya: Warna 0.003 Lux @ (F1.4, AGC ON), B/W 0 Lux dengan IR\r\n•  Kompresi Video: H.265+, H.265, H.264+, H.264\r\n•  Fitur Pintar (AcuSense): Fokus pada pengurangan alarm palsu dengan membedakan bentuk manusia dan kendaraan secara mendalam (deep learning)\r\n•  Penyimpanan: Slot kartu microSD/microSDHC/microSDXC terpadu hingga 512 GB\r\n•  Daya & Ketahanan: 12 VDC atau PoE (Power over Ethernet), bodi tahan air/debu bersertifikasi IP67.', '2026-07-30 07:51:03', '2026-08-19 03:00:40'),
	('BRG-002', 'Camera CCTV Hikvision PTZ 2MP 25X-2DE4225iW-DE', 'assets_images/OP25zobXmdcCh1Ix14PraMnHOCHMc5RrpFrEkBCe.png', 'KAT-005', 'SAT-004', 2, 3, '•  Sensor Gambar: 1/2.8" progressive scan CMOS\r\n•  Resolusi Maksimal: 1920 × 1080 (2 Megapixel) pada 30fps\r\n•  Lensa & Zoom: 25x optical zoom, 16x digital zoom\r\n•  Pan & Tilt: Pan 360° (endless), Tilt -15° hingga 90°\r\n•  Jarak Inframerah (IR): Hingga 100 meter\r\n•  WDR: 120 dB True WDR\r\n•  Teknologi Cahaya Rendah: Powered-by-DarkFighter\r\n•  Kompresi Video: H.265+, H.265, H.264+, H.264\r\n•  Penyimpanan: Slot kartu MicroSD/SDHC/SDXC hingga 256 GB\r\n•  Ketahanan: Standar IP66, perlindungan petir TVS 4000V [1, 2, 3]\r\n\r\n•  Daya: 12V DC & PoE+ (Power over Ethernet)\r\n•  Antarmuka Jaringan: RJ45 10M/100M self-adaptive.', '2026-07-30 07:51:41', '2026-08-10 03:19:08'),
	('BRG-003', 'Laptop Lenovo Ideapad Slim 3', 'assets_images/F7bZbE3GUHoJH2gRh2bvrXgWymYl7pYiikxfQ9p4.png', 'KAT-007', 'SAT-005', 1, 3, '•  Prosesor: Intel Core (seperti Gen ke-12 i5-12450H atau Gen ke-13 i7) atau AMD Ryzen (seperti seri 5000 dan 7000).\r\n•  Grafis (GPU): Terintegrasi Intel UHD/Iris Xe atau AMD Radeon Graphics.\r\n•  Memori (RAM): 8GB atau 16GB (tergantung konfigurasi, beberapa model disolder/tidak bisa di-upgrade).\r\n•  Penyimpanan (Storage): 256GB / 512GB / 1TB M.2 NVMe PCIe SSD.\r\n•  Layar (Display): 14" atau 15.6" beresolusi FHD (1920x1080), panel IPS atau TN, anti-glare, dan bersertifikasi TÜV Low Blue Light.\r\n•  Sistem Operasi & Software: Windows 11 Home + Office Home & Student (OHS) 2021 bawaan.\r\n•  Konektivitas & Port: USB-C (mendukung pengisian daya dan transfer data), USB-A, HDMI, jack audio 3,5 mm, dan SD card reader.', '2026-07-30 07:53:10', '2026-08-09 06:13:21'),
	('BRG-004', 'Laptop Lenovo Yoga Slim 7i Pro', 'assets_images/nGUQ0IvmIquPv18u0KpzNwPKiyd0XRf8pcg58bRH.png', 'KAT-007', 'SAT-005', 0, 2, '•  Prosesor: Intel Core i5 / i7 (Seri H atau G, generasi ke-11/12)\r\n•  Grafis: Intel Iris Xe / Intel Arc / NVIDIA GeForce (tergantung varian)\r\n•  RAM: 16GB LPDDR4x (terpatri/soldered)\r\n•  Penyimpanan: Hingga 1TB SSD M.2 NVMe\r\n•  Layar: 14 inci atau 16 inci, pilihan resolusi QHD+ / OLED / IPS, rasio 16:10, refresh rate 90Hz–120Hz\r\n•  Konektivitas: Intel Wi-Fi 6, port Thunderbolt 4', '2026-07-30 07:53:46', '2026-08-09 06:18:36'),
	('BRG-005', 'Micros POS Oracle', 'assets_images/RQZhJD8HIO60kOi02zIrMpOSK2lQDrBLp4H78dhi.png', 'KAT-002', 'SAT-005', 0, 2, '•  Layar: 14 inci hingga 15,6 inci Widescreen Full HD (1920 x 1080) dengan teknologi multi-touch anti-glare.\r\n•  Prosesor: Intel Atom, Celeron Dual-Core, hingga Intel Core i5 Quad-Core.\r\n•  Penyimpanan: Solid State Drive (SSD) mulai dari 128GB, 256GB, hingga 512GB.\r\n•  Ketahanan: Desain fanless (tanpa kipas pada seri tertentu), tahan tumpahan cairan, debu, serta dirancang untuk suhu panas dapur (0°C hingga 50°C).\r\n•  Konektivitas: Terintegrasi port LAN, USB, MSR (Magnetic Stripe Reader), dan pilihan Wi-Fi atau pembaca sidik jari.', '2026-07-30 07:54:53', '2026-08-11 12:07:51'),
	('BRG-006', 'Monitor Lenovo D27-40', 'assets_images/1Jvdd2p5O60pr8sxRSTA4JxohPMLEqUEvby06qIn.png', 'KAT-006', 'SAT-005', 1, 1, '•  Ukuran: 27 inci (3-side NearEdgeless VA)\r\n•  Resolusi: FHD 1920 x 1080 piksel (16:9)\r\n•  Refresh Rate: 75Hz\r\n•  Waktu Respons: 4ms (ekstrem) / 5ms (normal)\r\n•  Kecerahan (Brightness): 250 cd/m²\r\n•  Rasio Kontras: 3000:1 (Statik)\r\n•  Gamut Warna: 72% NTSC, 102.2% sRGB\r\n•  Sudut Pandang: 178° horizontal / 178° vertikal [1, 2, 3, 4, 5]\r\n\r\n•  Teknologi Sinkronisasi: AMD FreeSync\r\n•  Perlindungan Mata: Natural Low Blue Light\r\n•  Port Koneksi: 1x HDMI 1.4, 1x VGA\r\n•  Port Audio: 1x Audio-out (3.5 mm)\r\n•  Penyesuaian Dudukan (Stand): Hanya Tilt (kemiringan -5° hingga +22°)\r\n•  VESA Mount: Ya (100 x 100 mm).', '2026-07-30 07:55:29', '2026-08-09 06:20:47'),
	('BRG-007', 'Monitor Lenovo L22-4E', 'assets_images/4zjksU20B3sRiGzRs9iTmxOPKf9ISpNg4Ep5SDh0.png', 'KAT-006', 'SAT-005', 0, 1, '•  Ukuran Layar: 21,5 inci (16:9)\r\n•  Jenis Panel: In-Plane Switching (IPS) berbingkai tipis 3 sisi\r\n•  Resolusi: FHD 1920 x 1080\r\n•  Refresh Rate: 100Hz\r\n•  Akurasi Warna: 99% sRGB\r\n•  Rasio Kontras: 1300:1\r\n•  Waktu Respons: 4ms (Ekstrem) / 6ms (Normal) / 14ms (Off)\r\n•  Kecerahan: 250 nits / cd/m²\r\n•  Konektivitas: 1x HDMI 1.4, 1x VGA\r\n•  Dukungan VESA: Ya, 100 x 100 mm\r\n•  Penyesuaian Dudukan: Kemiringan (Tilt) -5° / +22°\r\n•  Konsumsi Daya: Tipikal 10,5 W, Maksimum 20 W', '2026-07-30 07:55:55', '2026-08-13 13:22:56'),
	('BRG-008', 'Printer Dot Matrix Epson TM-U220B', 'assets_images/p5EYzZJEP1NDEQsyjtFa2sST1EsOY3PQKab9gfsh.png', 'KAT-008', 'SAT-005', 3, 2, '•  Metode Cetak: 9-pin, serial impact dot matrix\r\n•  Kecepatan Cetak: 4.7 lps (40 kolom) hingga 6.0 lps (30 kolom)\r\n•  Kapasitas Kolom: 40 atau 42 kolom (standar)\r\n•  Ukuran Kertas: Lebar 58 mm, 70 mm, atau 76 mm (diameter maks 83 mm)\r\n•  Fitur Tambahan: Dilengkapi auto-cutter (pemotong otomatis)\r\n•  Koneksi (Interface): Tersedia pilihan Serial, Parallel, USB, atau Ethernet (LAN) tergantung sub-model\r\n•  Buffer Data: 4 KB', '2026-07-30 07:57:21', '2026-08-13 13:24:02'),
	('BRG-010', 'Tab Lenovo P12 Pro', 'assets_images/tjNgm7JkFigcfndtad80yKtZp5jLPxpRTcFUp4ut.png', 'KAT-009', 'SAT-005', 2, 3, '•  Layar: 12.6 inci 2K (2560 x 1600) AMOLED, Dolby Vision, HDR10+, refresh rate 120Hz, dan tingkat kecerahan hingga 600 nits.\r\n•  Prosesor: Qualcomm Snapdragon 870 Octa-core.\r\n•  GPU: Adreno 650.\r\n•  RAM & Penyimpanan: Pilihan RAM 6GB / 8GB dan memori internal 128GB / 256GB (mendukung slot microSD hingga 1TB).\r\n•  Kamera Belakang: Kamera utama 13 MP dan kamera ultrawide 5 MP.\r\n•  Kamera Depan: Kamera 8 MP (dilengkapi sensor ToF untuk face unlock).\r\n•  Baterai & Pengisian Daya: 10.200 mAh dengan dukungan fast charging 45W (mendukung Quick Charge 4.0).\r\n•  Audio: 4 buah speaker (quad-speaker) buatan JBL dengan teknologi Dolby Atmos.\r\n•  Konektivitas: Wi-Fi 6, Bluetooth 5.2, NFC, dan opsi model seluler 5G.\r\n•  Sistem Operasi: Android 11 (dapat ditingkatkan).\r\n•  Fitur Pendukung: Sensor sidik jari di tombol daya, dukungan Precision Pen 3.', '2026-07-30 07:58:46', '2026-08-11 12:09:21'),
	('BRG-011', 'Switch', 'assets_images/1R50rxVY2YorR1t6Wl1SnbXuugp5Zpo4xZChUclR.png', 'KAT-004', 'SAT-004', 4, 2, '•  Kecepatan Port: Mendukung port Multi-Gigabit 2.5 GbE RJ45 dan uplink 10G / SFP+.\r\n•  Daya PoE: Mendukung standar PoE+ (802.3at) hingga PoE++ (802.3bt) dengan budget daya besar (misalnya 400W–600W+) untuk kebutuhan daya tinggi.\r\n•  Fitur Tambahan: Manajemen Layer 3 tingkat lanjut, sistem pendingin kipas cerdas, dan opsi konektor catu daya redundan (USP RPS).\r\n•  Manajemen Terpusat: Diatur melalui aplikasi UniFi Network Controller / Konsol UniFi (Cloud Key, Dream Machine).\r\n•  VLAN Support: Mendukung hingga 255 VLAN untuk segmentasi jaringan.\r\n•  Konstruksi: Sebagian besar model ukuran 24 dan 48 port siap dipasang di rak server (rack-mountable). [1, 2, 3, 4]', '2026-08-18 03:14:29', '2026-08-18 03:16:25');

-- membuang struktur untuk table inventaris_lunadb.asset_histories
CREATE TABLE IF NOT EXISTS `asset_histories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `asset_out_goings_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `old_values` json NOT NULL,
  `new_values` json NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_histories_asset_out_goings_id_foreign` (`asset_out_goings_id`),
  KEY `asset_histories_user_id_foreign` (`user_id`),
  CONSTRAINT `asset_histories_asset_out_goings_id_foreign` FOREIGN KEY (`asset_out_goings_id`) REFERENCES `asset_out_goings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asset_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.asset_histories: ~72 rows (lebih kurang)
INSERT INTO `asset_histories` (`id`, `asset_out_goings_id`, `user_id`, `old_values`, `new_values`, `created_at`, `updated_at`) VALUES
	(1, 6, 2, '{"notes": "Dipasang di lorong menuju pintu Owner.", "condition": "Baik", "location_id": "LOK-008"}', '{"notes": "Dilakukan pemeliharaan karena beberapa bagian korosi.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-09 06:40:41', '2026-08-09 06:40:41'),
	(2, 6, 2, '{"notes": "Dilakukan pemeliharaan karena beberapa bagian korosi.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dipasang kembali di lorong menuju ruang Owner.", "condition": "Baik", "location_id": "LOK-008"}', '2026-08-09 06:41:10', '2026-08-09 06:41:10'),
	(3, 6, 1, '{"notes": "Dipasang kembali di lorong menuju ruang Owner.", "condition": "Baik", "location_id": "LOK-008"}', '{"notes": "Kamera ini mengalami kerusakan pada lensa, sudah diletakkan di Gudang Afkir.", "condition": "Rusak", "location_id": "LOK-006"}', '2026-08-09 06:42:46', '2026-08-09 06:42:46'),
	(4, 5, 1, '{"notes": "Dipasang di IT Office pengganti monitor sebelumnya yang rusak.", "condition": "Baik"}', '{"notes": "Dilakukan pemeliharaan (Update Windows).", "condition": "Pemeliharaan"}', '2026-08-09 06:44:14', '2026-08-09 06:44:14'),
	(5, 7, 2, '{"notes": "Kamera ini dipasang di dekat bar pintu masuk.", "location_id": "LOK-002"}', '{"notes": "Kamera ini dipasang di dekat pintu masuk.", "location_id": "LOK-004"}', '2026-08-09 14:31:04', '2026-08-09 14:31:04'),
	(6, 7, 2, '{"notes": "Kamera ini dipasang di dekat pintu masuk.", "condition": "Baik", "location_id": "LOK-004"}', '{"notes": "Kamera ini sednag dalam pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-09 14:31:33', '2026-08-09 14:31:33'),
	(7, 7, 1, '{"date": "2026-08-09", "notes": "Kamera ini sednag dalam pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"date": "2026-08-11", "notes": "Dipasang di restaurant.", "condition": "Baik", "location_id": "LOK-002"}', '2026-08-09 14:46:14', '2026-08-09 14:46:14'),
	(8, 8, 1, '{"date": "2026-08-06", "condition": "Baik", "location_id": "LOK-008"}', '{"date": "2026-08-10", "condition": "Pemeliharaan", "location_id": "LOK-006"}', '2026-08-09 14:58:38', '2026-08-09 14:58:38'),
	(9, 6, 3, '{"date": "2026-08-09", "notes": "Kamera ini mengalami kerusakan pada lensa, sudah diletakkan di Gudang Afkir.", "condition": "Rusak", "location_id": "LOK-006"}', '{"date": "2026-08-10", "notes": "Kamera berfungsi normal kembali, dipasang di depan pintu masuk elysium.", "condition": "Baik", "location_id": "LOK-004"}', '2026-08-10 02:06:51', '2026-08-10 02:06:51'),
	(10, 7, 1, '{"date": "2026-08-11"}', '{"date": "2026-08-09"}', '2026-08-10 02:08:07', '2026-08-10 02:08:07'),
	(11, 8, 1, '{"date": "2026-08-10"}', '{"date": "2026-08-09"}', '2026-08-10 02:08:16', '2026-08-10 02:08:16'),
	(12, 9, 1, '{"date": "2026-08-10"}', '{"date": "2026-08-09"}', '2026-08-10 02:29:04', '2026-08-10 02:29:04'),
	(13, 9, 1, '{"condition": "Baik"}', '{"condition": "Rusak"}', '2026-08-10 02:45:25', '2026-08-10 02:45:25'),
	(14, 9, 1, '{"location_id": "LOK-001"}', '{"location_id": "LOK-007"}', '2026-08-10 02:45:32', '2026-08-10 02:45:32'),
	(15, 11, 1, '{"notes": "Dipasang di dekat pintu masuk.", "location_id": "LOK-003"}', '{"notes": "test", "location_id": "LOK-004"}', '2026-08-10 03:18:36', '2026-08-10 03:18:36'),
	(16, 13, 1, '{"notes": "test", "location_id": "LOK-004"}', '{"notes": "testtttttttttt", "location_id": "LOK-007"}', '2026-08-10 03:47:14', '2026-08-10 03:47:14'),
	(17, 13, 1, '{"notes": "testtttttttttt", "location_id": "LOK-007"}', '{"notes": "eeeeeeeeeeeee", "location_id": "LOK-002"}', '2026-08-10 03:47:24', '2026-08-10 03:47:24'),
	(18, 13, 1, '{"notes": "eeeeeeeeeeeee"}', '{"notes": "vvvvvvvvvvvvv"}', '2026-08-10 03:47:36', '2026-08-10 03:47:36'),
	(19, 14, 3, '{"condition": "Baik"}', '{"condition": "Pemeliharaan"}', '2026-08-10 04:03:23', '2026-08-10 04:03:23'),
	(20, 14, 3, '{"condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"condition": "Baik", "location_id": "LOK-004"}', '2026-08-10 04:03:33', '2026-08-10 04:03:33'),
	(21, 14, 3, '{"notes": "jjjjjjjjjjjjj", "condition": "Baik", "location_id": "LOK-004"}', '{"notes": "fff", "condition": "Rusak", "location_id": "LOK-006"}', '2026-08-10 04:03:43', '2026-08-10 04:03:43'),
	(22, 14, 3, '{"notes": "fff", "condition": "Rusak", "location_id": "LOK-006"}', '{"notes": "berfungsi normal", "condition": "Baik", "location_id": "LOK-002"}', '2026-08-10 04:06:48', '2026-08-10 04:06:48'),
	(23, 14, 3, '{"notes": "berfungsi normal", "condition": "Baik", "location_id": "LOK-002"}', '{"notes": "pemeliharaan", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 04:06:58', '2026-08-10 04:06:58'),
	(24, 15, 1, '{"notes": "Dipasang di ruang Sales Marketing.", "condition": "Baik", "location_id": "LOK-008"}', '{"notes": "Dilakukan pemeliharaan (take out).", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 04:10:09', '2026-08-10 04:10:09'),
	(25, 15, 1, '{"notes": "Dilakukan pemeliharaan (take out).", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Kembali normal, sudah di pasang di ruang Sales Marketing.", "condition": "Baik", "location_id": "LOK-008"}', '2026-08-10 04:10:35', '2026-08-10 04:10:35'),
	(26, 16, 1, '{"notes": "Dipasang di Main Stage", "condition": "Baik", "location_id": "LOK-001"}', '{"notes": "Dilakukan pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 04:12:36', '2026-08-10 04:12:36'),
	(27, 16, 1, '{"notes": "Dilakukan pemeliharaan di ruang IT.", "condition": "Pemeliharaan"}', '{"notes": "berfungsi baik, dikembalikan ke gudang.", "condition": "Baik"}', '2026-08-10 04:13:01', '2026-08-10 04:13:01'),
	(28, 17, 1, '{"notes": "Dipasang di restaurant"}', '{"notes": "Dikembalikan ke gudang"}', '2026-08-10 09:44:42', '2026-08-10 09:44:42'),
	(29, 18, 1, '{"notes": "Dipasang di pintu masuk owner.", "location_id": "LOK-008"}', '{"notes": "Dipasang di pintu masuk Elysium.", "location_id": "LOK-004"}', '2026-08-10 09:46:15', '2026-08-10 09:46:15'),
	(30, 18, 1, '{"notes": "Dipasang di pintu masuk Elysium.", "location_id": "LOK-004"}', '{"notes": "Dipasang di pintu masuk Restaurant 369.", "location_id": "LOK-002"}', '2026-08-10 09:46:34', '2026-08-10 09:46:34'),
	(31, 18, 1, '{"notes": "Dipasang di pintu masuk Restaurant 369.", "condition": "Baik", "location_id": "LOK-002"}', '{"notes": "Sedang dalam pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 09:46:55', '2026-08-10 09:46:55'),
	(32, 18, 1, '{"notes": "Sedang dalam pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dikembalikan ke gudang.", "condition": "Baik", "location_id": "LOK-009"}', '2026-08-10 09:49:50', '2026-08-10 09:49:50'),
	(33, 19, 1, '{"notes": "Dipasang di depan pintu Owner pojok kiri atas.", "location_id": "LOK-008"}', '{"notes": "Dipindahkan ke Elysium, depan pintu masuk.", "location_id": "LOK-004"}', '2026-08-10 09:52:14', '2026-08-10 09:52:14'),
	(34, 19, 1, '{"notes": "Dipindahkan ke Elysium, depan pintu masuk.", "condition": "Baik", "location_id": "LOK-004"}', '{"notes": "Dipindahkan ke IT Office untuk pemeliharaan.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 09:52:54', '2026-08-10 09:52:54'),
	(35, 19, 1, '{"notes": "Dipindahkan ke IT Office untuk pemeliharaan.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dikembalikan ke gudang aset.", "condition": "Baik", "location_id": "LOK-009"}', '2026-08-10 09:53:14', '2026-08-10 09:53:14'),
	(36, 20, 1, '{"notes": "Dipasang di bar restaurant.", "condition": "Baik", "location_id": "LOK-002"}', '{"notes": "Dilakukan pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 09:55:16', '2026-08-10 09:55:16'),
	(37, 20, 1, '{"notes": "Dilakukan pemeliharaan di ruang IT.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dipasang di bar restauran, menghadap main stage.", "condition": "Baik", "location_id": "LOK-002"}', '2026-08-10 09:55:40', '2026-08-10 09:55:40'),
	(38, 20, 1, '{"notes": "Dipasang di bar restauran, menghadap main stage.", "condition": "Baik", "location_id": "LOK-002"}', '{"notes": "Kamera rusak pada lensa.", "condition": "Rusak", "location_id": "LOK-006"}', '2026-08-10 09:56:06', '2026-08-10 09:56:06'),
	(39, 8, 1, '{"location_id": "LOK-006"}', '{"location_id": "LOK-007"}', '2026-08-10 09:58:12', '2026-08-10 09:58:12'),
	(40, 20, 3, '{"notes": "Kamera rusak pada lensa.", "condition": "Rusak", "location_id": "LOK-006"}', '{"notes": "Dilakukan pemeliharaan lensa di IT Office.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-10 10:02:36', '2026-08-10 10:02:36'),
	(41, 20, 3, '{"notes": "Dilakukan pemeliharaan lensa di IT Office.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dikembalikan ke Gudang Aset.", "condition": "Baik", "location_id": "LOK-009"}', '2026-08-10 10:02:58', '2026-08-10 10:02:58'),
	(42, 21, 3, '{"notes": "Dipasang karena ada event Donor Darah, digunakan oleh waiters LBG.", "location_id": "LOK-004"}', '{"notes": "Digunakan di Table 369.", "location_id": "LOK-003"}', '2026-08-11 12:10:14', '2026-08-11 12:10:14'),
	(43, 21, 3, '{"notes": "Digunakan di Table 369.", "condition": "Baik", "location_id": "LOK-003"}', '{"notes": "Diletakkan di IT Office untuk pemeliharaan.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-11 12:10:45', '2026-08-11 12:10:45'),
	(44, 22, 3, '{"notes": "Dipasang dekat section A", "location_id": "LOK-002"}', '{"notes": "Dipindahkan, dipasang di Elysium.", "location_id": "LOK-004"}', '2026-08-13 13:24:51', '2026-08-13 13:24:51'),
	(45, 22, 3, '{"notes": "Dipindahkan, dipasang di Elysium.", "condition": "Baik", "location_id": "LOK-004"}', '{"notes": "Pemeliharaan di IT Office.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-13 13:25:14', '2026-08-13 13:25:14'),
	(48, 22, 1, '{"serial_number": "KHYTR45321"}', '{"serial_number": "KHYTR4532111"}', '2026-08-18 02:42:55', '2026-08-18 02:42:55'),
	(49, 22, 1, '{"notes": "Pemeliharaan di IT Office.", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Rusak tidak bisa \\"ON\\" dan autocutter tidak berfungsi.", "condition": "Rusak", "location_id": "LOK-006"}', '2026-08-18 02:43:55', '2026-08-18 02:43:55'),
	(50, 24, 3, '{"notes": "Dipasang di server Elysium", "location_id": "LOK-004"}', '{"notes": "Dipasang di server Restaurant", "location_id": "LOK-002"}', '2026-08-18 03:16:47', '2026-08-18 03:16:47'),
	(51, 24, 3, '{"notes": "Dipasang di server Restaurant", "condition": "Baik", "location_id": "LOK-002"}', '{"notes": "Pemeliharaan di office", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '2026-08-18 03:17:03', '2026-08-18 03:17:03'),
	(52, 24, 1, '{"notes": "Pemeliharaan di office", "condition": "Pemeliharaan", "location_id": "LOK-007"}', '{"notes": "Dipasang di server Main Stage.", "condition": "Baik", "location_id": "LOK-001"}', '2026-08-18 03:40:20', '2026-08-18 03:40:20'),
	(53, 24, 1, '{"location_id": "LOK-001"}', '{"location_id": "LOK-004"}', '2026-08-18 03:43:28', '2026-08-18 03:43:28'),
	(54, 24, 1, '{"location_id": "LOK-004"}', '{"location_id": "LOK-003"}', '2026-08-18 03:43:52', '2026-08-18 03:43:52'),
	(55, 24, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-19"}', '2026-08-19 02:55:06', '2026-08-19 02:55:06'),
	(56, 24, 1, '{"next_maintenance_date": "2026-08-19"}', '{"next_maintenance_date": "2026-08-25"}', '2026-08-19 02:56:19', '2026-08-19 02:56:19'),
	(57, 24, 1, '{"next_maintenance_date": "2026-08-25"}', '{"next_maintenance_date": "2026-09-25"}', '2026-08-19 02:56:55', '2026-08-19 02:56:55'),
	(58, 24, 1, '{"next_maintenance_date": "2026-09-25"}', '{"next_maintenance_date": null}', '2026-08-19 02:57:34', '2026-08-19 02:57:34'),
	(59, 25, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-09-19"}', '2026-08-19 03:01:10', '2026-08-19 03:01:10'),
	(60, 25, 1, '{"next_maintenance_date": "2026-09-19"}', '{"next_maintenance_date": "2026-08-19"}', '2026-08-19 03:01:29', '2026-08-19 03:01:29'),
	(61, 24, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-21"}', '2026-08-19 03:02:22', '2026-08-19 03:02:22'),
	(62, 10, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-24"}', '2026-08-19 03:02:30', '2026-08-19 03:02:30'),
	(63, 25, 1, '{"next_maintenance_date": "2026-08-19"}', '{"next_maintenance_date": null}', '2026-08-19 03:03:20', '2026-08-19 03:03:20'),
	(64, 24, 1, '{"next_maintenance_date": "2026-08-21"}', '{"next_maintenance_date": null}', '2026-08-19 03:03:27', '2026-08-19 03:03:27'),
	(65, 25, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-19"}', '2026-08-19 03:04:50', '2026-08-19 03:04:50'),
	(66, 25, 1, '{"next_maintenance_date": "2026-08-19"}', '{"next_maintenance_date": null}', '2026-08-19 03:05:06', '2026-08-19 03:05:06'),
	(67, 10, 1, '{"next_maintenance_date": "2026-08-24"}', '{"next_maintenance_date": null}', '2026-08-19 03:05:22', '2026-08-19 03:05:22'),
	(68, 25, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-22"}', '2026-08-19 03:05:36', '2026-08-19 03:05:36'),
	(69, 25, 3, '{"next_maintenance_date": "2026-08-22"}', '{"next_maintenance_date": null}', '2026-08-19 03:06:09', '2026-08-19 03:06:09'),
	(70, 25, 1, '{"next_maintenance_date": null}', '{"next_maintenance_date": "2026-08-22"}', '2026-08-21 06:48:23', '2026-08-21 06:48:23'),
	(71, 25, 1, '{"next_maintenance_date": "2026-08-22"}', '{"next_maintenance_date": "2026-08-23"}', '2026-08-26 02:40:59', '2026-08-26 02:40:59'),
	(72, 25, 1, '{"next_maintenance_date": "2026-08-23"}', '{"next_maintenance_date": "2026-08-28"}', '2026-08-26 02:41:24', '2026-08-26 02:41:24'),
	(73, 25, 1, '{"next_maintenance_date": "2026-08-28"}', '{"next_maintenance_date": "2026-08-26"}', '2026-08-26 02:45:06', '2026-08-26 02:45:06'),
	(74, 25, 1, '{"next_maintenance_date": "2026-08-26"}', '{"next_maintenance_date": null}', '2026-08-26 02:45:27', '2026-08-26 02:45:27');

-- membuang struktur untuk table inventaris_lunadb.asset_incomings
CREATE TABLE IF NOT EXISTS `asset_incomings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `asset_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `quantity` int NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_incomings_asset_id_foreign` (`asset_id`),
  KEY `asset_incomings_supplier_id_foreign` (`supplier_id`),
  CONSTRAINT `asset_incomings_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asset_incomings_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.asset_incomings: ~9 rows (lebih kurang)
INSERT INTO `asset_incomings` (`id`, `asset_id`, `supplier_id`, `date`, `quantity`, `notes`, `created_at`, `updated_at`) VALUES
	(10, 'BRG-001', 'SUP-003', '2026-06-02', 5, 'Pembelian baru untuk stok.', '2026-08-09 06:06:03', '2026-08-09 06:06:03'),
	(11, 'BRG-002', 'SUP-004', '2026-06-08', 3, 'Pembelian baru untuk stok dan mengganti 1 kamera yang rusak di Elysium.', '2026-08-09 06:07:15', '2026-08-09 06:07:15'),
	(12, 'BRG-008', 'SUP-003', '2026-06-17', 4, 'Pembelian baru untuk cadangan Event LOCUS bulan September.', '2026-08-09 06:11:11', '2026-08-09 06:11:11'),
	(13, 'BRG-003', 'SUP-005', '2026-06-24', 2, 'Pembelian baru untuk mengganti sementara tablet Event-5.', '2026-08-09 06:12:05', '2026-08-09 06:12:05'),
	(14, 'BRG-004', 'SUP-002', '2026-07-06', 2, 'Pembelian baru untuk staf Sales Marketing.', '2026-08-09 06:14:31', '2026-08-09 06:14:31'),
	(15, 'BRG-006', 'SUP-002', '2026-08-09', 2, 'Pembelian baru untuk stok gudang.', '2026-08-09 06:19:16', '2026-08-09 06:19:16'),
	(16, 'BRG-010', 'SUP-002', '2026-08-04', 3, 'Pembelian baru untuk cadangan Event LUNA Fest 2026.', '2026-08-09 06:22:05', '2026-08-09 06:22:05'),
	(22, 'BRG-001', 'SUP-002', '2026-08-16', 5, 'pembelian untul stok', '2026-08-16 13:22:51', '2026-08-16 13:22:51'),
	(23, 'BRG-011', 'SUP-002', '2026-08-18', 5, 'Pembelian baru untuk stok', '2026-08-18 03:15:39', '2026-08-18 03:15:39');

-- membuang struktur untuk table inventaris_lunadb.asset_out_goings
CREATE TABLE IF NOT EXISTS `asset_out_goings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `asset_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `location_id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date` date NOT NULL,
  `quantity` int NOT NULL,
  `serial_number` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `condition` enum('Baik','Rusak','Pemeliharaan') COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `next_maintenance_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asset_out_goings_asset_id_foreign` (`asset_id`),
  KEY `asset_out_goings_location_id_foreign` (`location_id`),
  CONSTRAINT `asset_out_goings_asset_id_foreign` FOREIGN KEY (`asset_id`) REFERENCES `assets` (`id`) ON DELETE CASCADE,
  CONSTRAINT `asset_out_goings_location_id_foreign` FOREIGN KEY (`location_id`) REFERENCES `locations` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.asset_out_goings: ~24 rows (lebih kurang)
INSERT INTO `asset_out_goings` (`id`, `asset_id`, `location_id`, `date`, `quantity`, `serial_number`, `condition`, `notes`, `next_maintenance_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
	(1, 'BRG-002', 'LOK-004', '2026-06-09', 1, '1804G848F69E2', 'Baik', 'Dipasang di atap Elysium tepat setelah pintu masuk.', NULL, NULL, '2026-08-09 06:09:05', '2026-08-09 06:09:05'),
	(2, 'BRG-003', 'LOK-001', '2026-06-24', 1, 'ZAA123BCS', 'Baik', 'Dipasang di Main Stage, Section A.', NULL, NULL, '2026-08-09 06:13:21', '2026-08-09 06:13:21'),
	(3, 'BRG-004', 'LOK-008', '2026-07-08', 1, 'X6MX701888', 'Baik', 'Digunakan oleh Afifah di Ruang Sales Marketing.', NULL, NULL, '2026-08-09 06:17:42', '2026-08-09 06:17:42'),
	(4, 'BRG-004', 'LOK-008', '2026-07-09', 1, 'F6XG153006', 'Baik', 'Digunakan oleh Sisil di Ruang Sales Marketing.', NULL, NULL, '2026-08-09 06:18:36', '2026-08-09 06:18:36'),
	(5, 'BRG-006', 'LOK-007', '2026-07-22', 1, 'UDB1X9Z8', 'Pemeliharaan', 'Dilakukan pemeliharaan (Update Windows).', NULL, NULL, '2026-08-09 06:20:47', '2026-08-09 06:44:14'),
	(6, 'BRG-001', 'LOK-004', '2026-08-10', 1, 'V3A1B2C3', 'Baik', 'Kamera berfungsi normal kembali, dipasang di depan pintu masuk elysium.', NULL, '2026-08-10 02:08:57', '2026-08-09 06:23:38', '2026-08-10 02:08:57'),
	(7, 'BRG-001', 'LOK-002', '2026-08-09', 1, 'KAHSJ53629HSKHDY', 'Baik', 'Dipasang di restaurant.', NULL, NULL, '2026-08-09 14:28:58', '2026-08-10 02:08:07'),
	(8, 'BRG-001', 'LOK-007', '2026-08-09', 1, 'JDBDYTWBS6452', 'Pemeliharaan', 'Dipasang di ruang owner', NULL, NULL, '2026-08-09 14:57:16', '2026-08-10 09:58:12'),
	(9, 'BRG-001', 'LOK-007', '2026-08-09', 1, 'V3A1B2C3', 'Rusak', 'test', NULL, '2026-08-10 03:09:40', '2026-08-10 02:09:33', '2026-08-10 03:09:40'),
	(10, 'BRG-001', 'LOK-001', '2026-08-10', 1, 'V3A1B2C3', 'Baik', 'test', NULL, NULL, '2026-08-10 03:09:57', '2026-08-19 03:05:22'),
	(11, 'BRG-002', 'LOK-004', '2026-08-10', 1, 'HDGYET5342314', 'Baik', 'test', NULL, '2026-08-10 03:19:08', '2026-08-10 03:17:30', '2026-08-10 03:19:08'),
	(12, 'BRG-001', 'LOK-008', '2026-08-10', 1, 'HDGYET5342314', 'Baik', 'terdddddddd', NULL, '2026-08-10 03:34:10', '2026-08-10 03:19:45', '2026-08-10 03:34:10'),
	(13, 'BRG-001', 'LOK-002', '2026-08-10', 1, 'HDGYET5342314', 'Baik', 'vvvvvvvvvvvvv', NULL, '2026-08-10 03:47:52', '2026-08-10 03:34:27', '2026-08-10 03:47:52'),
	(14, 'BRG-001', 'LOK-007', '2026-08-10', 1, 'HDGYET5342314', 'Pemeliharaan', 'pemeliharaan', NULL, '2026-08-10 04:09:13', '2026-08-10 03:54:40', '2026-08-10 04:09:13'),
	(15, 'BRG-001', 'LOK-008', '2026-08-10', 1, 'MNHAGSFT245109', 'Baik', 'Kembali normal, sudah di pasang di ruang Sales Marketing.', NULL, '2026-08-10 04:11:15', '2026-08-10 04:09:48', '2026-08-10 04:11:15'),
	(16, 'BRG-001', 'LOK-007', '2026-08-10', 1, 'MNHAGSFT245109', 'Baik', 'berfungsi baik, dikembalikan ke gudang.', NULL, '2026-08-10 04:13:09', '2026-08-10 04:11:47', '2026-08-10 04:13:09'),
	(17, 'BRG-001', 'LOK-002', '2026-08-10', 1, 'MNHAGSFT245109', 'Baik', 'Dikembalikan ke gudang', NULL, '2026-08-10 09:44:47', '2026-08-10 09:43:10', '2026-08-10 09:44:47'),
	(18, 'BRG-001', 'LOK-009', '2026-08-10', 1, 'LKDJHR563428', 'Baik', 'Dikembalikan ke gudang.', NULL, '2026-08-10 09:49:55', '2026-08-10 09:45:55', '2026-08-10 09:49:55'),
	(19, 'BRG-001', 'LOK-009', '2026-08-10', 1, 'KJHT341092', 'Baik', 'Dikembalikan ke gudang aset.', NULL, '2026-08-10 09:53:22', '2026-08-10 09:51:50', '2026-08-10 09:53:22'),
	(20, 'BRG-001', 'LOK-009', '2026-08-10', 1, 'KJHT341092', 'Baik', 'Dikembalikan ke Gudang Aset.', NULL, '2026-08-10 10:03:03', '2026-08-10 09:54:58', '2026-08-10 10:03:03'),
	(21, 'BRG-010', 'LOK-007', '2026-08-11', 1, 'KHFDTR3874565', 'Pemeliharaan', 'Diletakkan di IT Office untuk pemeliharaan.', NULL, NULL, '2026-08-11 12:09:21', '2026-08-11 12:10:44'),
	(22, 'BRG-008', 'LOK-006', '2026-08-13', 1, 'KHYTR4532111', 'Rusak', 'Rusak tidak bisa "ON" dan autocutter tidak berfungsi.', NULL, NULL, '2026-08-13 13:24:02', '2026-08-18 02:43:55'),
	(24, 'BRG-011', 'LOK-003', '2026-08-18', 1, 'KJHGT45673', 'Baik', 'Dipasang di server Main Stage.', NULL, NULL, '2026-08-18 03:16:25', '2026-08-19 03:03:27'),
	(25, 'BRG-001', 'LOK-008', '2026-08-19', 1, 'KAJHSE3524', 'Baik', 'test', NULL, NULL, '2026-08-19 03:00:40', '2026-08-26 02:45:27');

-- membuang struktur untuk table inventaris_lunadb.cache
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.cache: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.cache_locks
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.cache_locks: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.categories
CREATE TABLE IF NOT EXISTS `categories` (
  `id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.categories: ~9 rows (lebih kurang)
INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
	('KAT-002', 'Point of Sale', '2026-07-30 06:50:58', '2026-07-30 06:50:58'),
	('KAT-003', 'Audio Visual', '2026-07-30 06:51:07', '2026-07-30 06:51:07'),
	('KAT-004', 'Switch', '2026-07-30 06:51:37', '2026-07-30 06:57:25'),
	('KAT-005', 'CCTV & Security', '2026-07-30 06:52:26', '2026-07-30 06:52:26'),
	('KAT-006', 'Monitor', '2026-07-30 07:03:24', '2026-07-30 07:03:24'),
	('KAT-007', 'Laptop', '2026-07-30 07:03:39', '2026-07-30 07:03:39'),
	('KAT-008', 'Printer', '2026-07-30 07:56:55', '2026-07-30 07:56:55'),
	('KAT-009', 'Tablet/Tab', '2026-07-30 07:58:59', '2026-07-30 07:58:59'),
	('KAT-010', 'Router', '2026-08-13 13:18:15', '2026-08-13 13:18:15');

-- membuang struktur untuk table inventaris_lunadb.failed_jobs
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.failed_jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.jobs
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.jobs: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.job_batches
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.job_batches: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.locations
CREATE TABLE IF NOT EXISTS `locations` (
  `id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.locations: ~8 rows (lebih kurang)
INSERT INTO `locations` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	('LOK-001', 'Main Stage', 'Main Stage hadir dengan desain amfiteater luas yang menyatu dengan alam asri dan keindahan Pantai Nyanyi, menciptakan atmosfer terbuka yang sempurna untuk bersantai maupun berpesta. Sebagai destinasi day-to-night unggulan, tempat ini menawarkan pemandangan matahari terbenam yang memukau, pertunjukan lampu spektakuler, serta ikon Patung Luna setinggi 25 meter. Dilengkapi dengan 61 daybed eksklusif, sistem suara KRA, dan lantai dansa, LUNA Beach Club menjadi lokasi ideal untuk berbagai acara seperti festival musik, kegiatan korporat, hingga perayaan pernikahan.', '2026-07-30 07:14:34', '2026-07-30 07:14:34'),
	('LOK-002', 'Restaurant 369', 'Terhubung langsung dengan Luna Beach Club, Restaurant 369 menawarkan ruang yang luas dan penuh semangat dengan desain bambu yang unik serta dapur terbuka yang dinamis. Berlokasi di tepi kolam renang dengan akses terpisah, restoran ini menyajikan pemandangan matahari terbenam yang memukau dan kenyamanan furnitur mewah bagi 132 tamu. Dengan atmosfer alami yang elegan, Restaurant 369 menjadi pilihan ideal untuk berbagai acara, mulai dari makan malam korporat dan perayaan ulang tahun, hingga sesi koktail eksklusif di sore hari.', '2026-07-30 07:14:47', '2026-07-30 07:14:47'),
	('LOK-003', 'Table 369', 'Table 369 merupakan ruang makan privat yang elegan dengan kapasitas hingga 10 orang, mengusung filosofi angka 369 yang melambangkan pencerahan dan harmoni penciptaan. Ruangan ini menawarkan pengalaman kuliner eksklusif melalui menu tasting kelas atas yang dipadukan dengan koleksi wine melimpah, di mana para tamu dapat menikmati hidangan di atas meja ikonik yang terbuat dari kerang mutiara. Dilengkapi dengan fasilitas kamar mandi pribadi, Table 369 menjadi destinasi paling intim dan mewah untuk makan malam privat maupun perayaan momen spesial yang berkesan.', '2026-07-30 07:14:58', '2026-07-30 07:14:58'),
	('LOK-004', 'Elysium', 'Elysium merupakan ruang acara eksklusif di tepi tebing yang memadukan desain estetik kaca dan bambu dengan kenyamanan pendingin udara penuh. Menawarkan pemandangan laut tanpa batas dan matahari terbenam yang megah, lounge ini menjadi latar belakang ideal untuk pernikahan, pertemuan korporat, maupun jamuan makan malam privat. Dengan akses masuk khusus dan fleksibilitas pengaturan ruangan, Elysium mampu menampung hingga 100 tamu, menjadikannya destinasi impian bagi mereka yang mencari ketenangan dan kemewahan dalam setiap momen spesial.', '2026-07-30 07:15:08', '2026-07-30 07:15:08'),
	('LOK-006', 'Gudang Afkir/Disposal', 'Tempat penampungan sementara atau zona khusus untuk menyimpan barang-barang yang sudah tidak layak pakai, kedaluwarsa, rusak, atau tidak bernilai ekonomis sebelum dimusnahkan.', '2026-07-30 07:15:40', '2026-07-30 07:15:40'),
	('LOK-007', 'IT Office', 'Departemen TI, unit krusial dalam organisasi yang mengelola infrastruktur teknologi, perangkat keras, perangkat lunak, jaringan, dan keamanan data untuk memastikan operasional bisnis berjalan lancar.', '2026-07-30 07:16:23', '2026-07-30 07:16:23'),
	('LOK-008', 'Back of House (BOH)', 'Ruangan kerja Owner, Ruang Finance, Ruang Sales Marketing, Ruang Human Asset, Ruang Direktur Human Aset, Ruang Creative.', '2026-08-09 06:16:31', '2026-08-09 14:25:43'),
	('LOK-009', 'Gudang Aset', 'Gudang Aset IT adalah tempat penyimpanan fisik dan sistem digital terpadu untuk mencatat, melacak, memelihara, serta mengelola perangkat keras (hardware), perangkat lunak (software), dan infrastruktur teknologi perusahaan dari awal pengadaan hingga pemusnahan.', '2026-08-10 09:49:25', '2026-08-10 09:49:25');

-- membuang struktur untuk table inventaris_lunadb.migrations
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.migrations: ~15 rows (lebih kurang)
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
	(1, '0001_01_01_000000_create_users_table', 1),
	(2, '0001_01_01_000001_create_cache_table', 1),
	(3, '0001_01_01_000002_create_jobs_table', 1),
	(4, '2026_02_19_041545_create_categories_table', 1),
	(5, '2026_02_19_041608_create_units_table', 1),
	(6, '2026_02_19_041628_create_assets_table', 1),
	(7, '2026_02_21_054503_create_locations_table', 1),
	(8, '2026_02_21_142412_create_suppliers_table', 1),
	(9, '2026_02_23_132446_create_asset_incomings_table', 1),
	(10, '2026_02_24_030013_create_asset_out_goings_table', 1),
	(11, '2026_06_19_025501_create_roles_table', 1),
	(12, '2026_06_21_031544_create_asset_histories_table', 1),
	(13, '2026_08_19_100958_add_maintenance_date_to_asset_out_goings_table', 2),
	(14, '2026_08_19_120633_create_procurements_table', 3),
	(15, '2026_08_22_122017_add_supplier_id_to_procurements_table', 4);

-- membuang struktur untuk table inventaris_lunadb.password_reset_tokens
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.password_reset_tokens: ~0 rows (lebih kurang)

-- membuang struktur untuk table inventaris_lunadb.procurements
CREATE TABLE IF NOT EXISTS `procurements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `supplier_id` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `specifications` text COLLATE utf8mb4_unicode_ci,
  `quantity` int NOT NULL,
  `status` enum('Menunggu','Diproses','Selesai','Dibatalkan') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Menunggu',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `procurements_user_id_foreign` (`user_id`),
  KEY `procurements_supplier_id_foreign` (`supplier_id`),
  CONSTRAINT `procurements_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `procurements_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.procurements: ~4 rows (lebih kurang)
INSERT INTO `procurements` (`id`, `user_id`, `item_name`, `supplier_id`, `specifications`, `quantity`, `status`, `notes`, `created_at`, `updated_at`) VALUES
	(5, 1, 'Laptop Lenovo Yoga 9i', 'SUP-003', '•  Sensor Gambar: 1/2.8" progressive scan CMOS\r\n•  Resolusi Maksimal: 1920 × 1080 (2 Megapixel) pada 30fps\r\n•  Lensa & Zoom: 25x optical zoom, 16x digital zoom\r\n•  Pan & Tilt: Pan 360° (endless), Tilt -15° hingga 90°\r\n•  Jarak Inframerah (IR): Hingga 100 meter\r\n•  WDR: 120 dB True WDR\r\n•  Teknologi Cahaya Rendah: Powered-by-DarkFighter\r\n•  Kompresi Video: H.265+, H.265, H.264+, H.264\r\n•  Penyimpanan: Slot kartu MicroSD/SDHC/SDXC hingga 256 GB\r\n•  Ketahanan: Standar IP66, perlindungan petir TVS 4000V [1, 2, 3]\r\n\r\n•  Daya: 12V DC & PoE+ (Power over Ethernet)\r\n•  Antarmuka Jaringan: RJ45 10M/100M self-adaptive [1, 2, 3]', 2, 'Selesai', 'test', '2026-08-19 06:51:26', '2026-08-22 04:53:08'),
	(7, 1, 'Camera CCTV Hikvision PTZ 2MP 25X-2DE4225iW-DE', 'SUP-001', 'test', 4, 'Diproses', 'test', '2026-08-22 04:52:25', '2026-08-22 04:53:14'),
	(8, 1, 'Router', 'SUP-002', 'test', 2, 'Selesai', 'test', '2026-08-22 04:53:01', '2026-08-27 03:05:41'),
	(9, 1, 'Switch', 'SUP-003', '•  Kecepatan Port: Mendukung port Multi-Gigabit 2.5 GbE RJ45 dan uplink 10G / SFP+.\r\n•  Daya PoE: Mendukung standar PoE+ (802.3at) hingga PoE++ (802.3bt) dengan budget daya besar (misalnya 400W–600W+) untuk kebutuhan daya tinggi.\r\n•  Fitur Tambahan: Manajemen Layer 3 tingkat lanjut, sistem pendingin kipas cerdas, dan opsi konektor catu daya redundan (USP RPS).\r\n•  Manajemen Terpusat: Diatur melalui aplikasi UniFi Network Controller / Konsol UniFi (Cloud Key, Dream Machine).\r\n•  VLAN Support: Mendukung hingga 255 VLAN untuk segmentasi jaringan.\r\n•  Konstruksi: Sebagian besar model ukuran 24 dan 48 port siap dipasang di rak server (rack-mountable). [1, 2, 3, 4]', 2, 'Menunggu', 'Untuk server Main Stage.', '2026-08-27 03:04:40', '2026-08-27 03:06:04');

-- membuang struktur untuk table inventaris_lunadb.roles
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.roles: ~2 rows (lebih kurang)
INSERT INTO `roles` (`id`, `name`, `description`, `created_at`, `updated_at`) VALUES
	(1, 'Admin', 'Administrator adalah profesional yang bertanggung jawab penuh untuk mengelola, memelihara, dan memastikan sebuah situs web (website) atau aplikasi web dapat beroperasi dengan lancar, aman, dan dapat diakses oleh pengguna.', '2026-07-30 06:43:23', '2026-07-30 06:43:23'),
	(2, 'Staf', 'Staf adalah sekelompok orang atau individu dalam suatu organisasi atau perusahaan yang bertugas membantu pimpinan dalam mengelola kegiatan operasional harian, administrasi, dan fungsi-fungsi pendukung lainnya.', '2026-07-30 06:43:23', '2026-07-30 06:43:23');

-- membuang struktur untuk table inventaris_lunadb.sessions
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.sessions: ~10 rows (lebih kurang)
INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
	('FXWTxD7bAQRMNxW9nqWVF0QhK1zEgvKMal9t2J7j', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.134.0 Chrome/148.0.7778.280 Electron/42.8.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZWdtd0VEY0ozenA4YUN6Zm5ZbU9iQ1RVeVpCaDFOMjRTcDVZSTZESCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1787799395),
	('iEWcpHUB12pu2q5PGKwtaLbVuXVHLUt8nkq38vU0', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOWhacFRIQlNKSDZPZkc0SkFwaUwzazhNSk9OT1c2ZkhSQmhLcXhkMiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hc3NldF9vdXRnb2luZ3MiO3M6NToicm91dGUiO3M6MjE6ImFzc2V0X291dGdvaW5ncy5pbmRleCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1788010398),
	('kaZFiCaAZ4qOMxOSmVJ3dfFcbHFWl5FjxsHH17Th', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.134.0 Chrome/148.0.7778.280 Electron/42.8.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRXdINUI4NHhHSnd4VEJ2ZDBCVWRCZzVEODcyWjlhaG1laTNIQVRtayI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1787813790),
	('ljF5v67zFZCokofSr7Tjrv9LXGphHGx0SbEKhaLZ', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.135.0 Chrome/148.0.7778.280 Electron/42.8.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiczlmQ1lhWXhnTWk0ZmNyZ0hjWDZuZFcySHhUOVJlQm52dXppRkRSNiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1788239159),
	('P25w6XnBzHbNKtZ0z4Ys3XyAGhVVlHJ9JWZEuLZX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicWVLbDFCem1NcEl1Vm5GUFRLZFFvMThPR25HWDQwMDVSUGE4UmRocSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fX0=', 1787801159),
	('rgJ3SeMvpvoJqHs7JgtAQzJ42Gwrg0ivV9kyyzQl', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQW9yNUVCamhpMXF2QnFkbUs3Z242dTJpVDZpUGJwZkp1UXZ1blBsVyI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9oaXN0b3JpLWFzZXQ/c249S0FKSFNFMzUyNCI7czo1OiJyb3V0ZSI7czoxMzoiaGlzdG9yaS5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1788240202),
	('SkoUf0lW0I2Pxs6oVbE7MsvLKT4n9esMEGSFEUEp', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/151.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiQVA3Z0JFaXZ1N2ZDdGlZQjdyUmRGWEl3SDMwS0RjMnJJR3AwNFUxWCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzQ6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9wcm9jdXJlbWVudHMiO3M6NToicm91dGUiO3M6MTg6InByb2N1cmVtZW50cy5pbmRleCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1787815234),
	('u2RrAuDKYudOYpr6Flp4Y0BXmK2QaRFvWydyN8Wp', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'YToyOntzOjY6Il90b2tlbiI7czo0MDoieXlvSTdhdkpBbFF0WmdNZEF4eEd2cXl2QlUxS25HbHlmTFpja3ZSTSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1788239264),
	('UdLlYo6TfuXQDFHJqTsk65XEknCXWFd2zsSoC4hu', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiOGVYb2hhYkgxRVljRVBFaUJxVGJMZEV2cGxCck9FU2g4djZjVHRhaiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7czo1OiJyb3V0ZSI7czo1OiJsb2dpbiI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7fQ==', 1788239307),
	('VWoEEdovSKETEc7jjRpZyGYQIZy3ql7uTuzYjuNB', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.134.0 Chrome/148.0.7778.280 Electron/42.8.1 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQThtRWF2dTNXbThoVkFxeVhQUVdwcTg3RW4wa2g2TVk0ZkNMVm5yeiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7Tjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1788009826);

-- membuang struktur untuk table inventaris_lunadb.suppliers
CREATE TABLE IF NOT EXISTS `suppliers` (
  `id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.suppliers: ~5 rows (lebih kurang)
INSERT INTO `suppliers` (`id`, `name`, `telephone`, `address`, `created_at`, `updated_at`) VALUES
	('SUP-001', 'Citra Nusantara Komputar', '081946543234', 'Pulau Tarakan Ruko 3a, Denpasar, Simpang Jl. Teuku Umar No.6, Kota Denpasar, Bali 80114', '2026-07-30 07:05:47', '2026-07-30 07:05:47'),
	('SUP-002', 'Blessing Computer', '081534254344', 'Jl. Pulau Kawe No.40e, Dauh Puri Klod, Kec. Denpasar Bar., Kota Denpasar, Bali 80114', '2026-07-30 07:06:05', '2026-07-30 07:06:05'),
	('SUP-003', 'Bali Techno Grosir Computer', '084543267543', 'Jl. Gn. Agung No.173A, Pemecutan Kaja, Kec. Denpasar Bar., Kota Denpasar, Bali 80118', '2026-07-30 07:06:33', '2026-07-30 07:17:30'),
	('SUP-004', 'Masterdata Bali', '086543543232', 'Jl. Padang Mekar No.3A, Padangsambian, Kec. Denpasar Bar., Kota Denpasar, Bali 80119', '2026-07-30 07:07:01', '2026-07-30 07:07:01'),
	('SUP-005', 'Norton Bali Computer & Smartphone', '086545643233', 'Jl. Uluwatu II No.2B, Jimbaran, Kec. Kuta Sel., Kabupaten Badung, Bali 80361, Indonesia.', '2026-07-30 07:12:41', '2026-07-30 07:17:36');

-- membuang struktur untuk table inventaris_lunadb.units
CREATE TABLE IF NOT EXISTS `units` (
  `id` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.units: ~3 rows (lebih kurang)
INSERT INTO `units` (`id`, `name`, `created_at`, `updated_at`) VALUES
	('SAT-004', 'Unit', '2026-07-30 06:45:22', '2026-07-30 06:45:22'),
	('SAT-005', 'Set', '2026-07-30 06:45:30', '2026-08-09 14:20:33'),
	('SAT-006', 'Buah', '2026-08-16 02:52:15', '2026-08-16 02:52:15');

-- membuang struktur untuk table inventaris_lunadb.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(15) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','tidak aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `profile_photo_path` varchar(2084) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Membuang data untuk tabel inventaris_lunadb.users: ~3 rows (lebih kurang)
INSERT INTO `users` (`id`, `name`, `email`, `telephone`, `status`, `profile_photo_path`, `email_verified_at`, `password`, `role_id`, `remember_token`, `created_at`, `updated_at`) VALUES
	(1, 'I Putu Ari Pramana Putra', 'aripramana123@gmail.com', '081234567890', 'aktif', 'profile-photos/FFg1vRHN0VAoU1gYE0Q3jrLNxaAKgdLA3vxtMsu8.jpg', NULL, '$2y$12$S9o4k5DzShAzk737jGw.ROG8zyjm2QAwZG717f/c/Bv/7QL3I7fZO', 1, NULL, '2026-07-30 06:43:24', '2026-08-13 14:19:01'),
	(2, 'I Kadek Adi Reynathan', 'reynathan321@gmail.com', '089876543210', 'aktif', NULL, NULL, '$2y$12$ImNAIgCbbd5YKtSLrGLXeuO6fX.oCJ.sxAL22Msnud6GrtZbNBTBO', 2, NULL, '2026-07-30 06:43:24', '2026-07-30 06:43:24'),
	(3, 'I Made Agus Ari Saputra', 'agusari123@gmail.com', '081676523455', 'aktif', NULL, NULL, '$2y$12$6y//IvBh3LV5ElV8cY4wEu8uUycLCGdAZw7xehGlyQE32lo4C5A.S', 2, NULL, '2026-08-09 14:39:38', '2026-08-10 02:05:56');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
