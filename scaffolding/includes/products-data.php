<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    $scriptFilename = isset($_SERVER['SCRIPT_FILENAME']) && is_string($_SERVER['SCRIPT_FILENAME'])
        ? realpath($_SERVER['SCRIPT_FILENAME'])
        : false;
    $currentFile    = realpath(__FILE__);
    $isDirectAccess = ($scriptFilename !== false && $currentFile !== false && $scriptFilename === $currentFile)
        || empty(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1));

    if ($isDirectAccess) {
        if (!headers_sent()) {
            header_remove('X-Powered-By');
            http_response_code(403);
            header('Content-Type: text/plain; charset=UTF-8');
            header('X-Content-Type-Options: nosniff');
            header('X-Robots-Tag: noindex, nofollow');
            header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        }
        exit('403 Forbidden');
    }
}

return [
    'mf170' => [
        'sku'            => 'SKU-RAB-MF170',
        'id_code'        => 'MF-170-SNI',
        'category_label' => 'FRAME UTAMA',
        'name'           => 'SCAFFOLDING T170 / T190',
        'subtitle'       => 'Komponen struktur vertikal utama berbahan pipa baja galvanis standar SNI untuk perancah bertingkat dan penopang cor dak.',
        'image'          => '/assets/image/products/mf17.jpg',
        'dimension'      => '170 cm × 121.9 cm × 182.9 cm',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Tipe Dimensi', 'value' => 'T170 cm / T190 cm'],
            ['label' => 'Diameter Pipa Utama', 'value' => '1¼ Inch Galvanis Hot-Dip SNI'],
            ['label' => 'Toleransi Ketebalan', 'value' => '1.8 mm – 2.0 mm (Mutu Baja SNI)'],
            ['label' => 'Kapasitas Beban Aman', 'value' => '1.800 kg / Tower Terangkai'],
            ['label' => 'Kelengkapan 1 Set', 'value' => '2 Mainframe + 2 Cross Brace + 4 Joint Pin']
        ],
        'description'    => 'Main Frame Regina Al Barakah diproduksi dengan presisi sambungan kancing snap-pin yang memudahkan pemasangan mandor di lapangan tanpa risiko goyang, longgar, atau deformasi saat menahan beban kerja maupun pengecoran beton basah.',
        'applications'   => [
            'Pekerjaan fasad luar, plesteran, dan pengecatan gedung bertingkat maupun ruko komersial.',
            'Penopang struktur bekisting pengecoran dak lantai dan balok beton bertulang.',
            'Perawatan berkala area industri, gudang logistik, dan dermaga pelabuhan di Buton Raya.'
        ],
        'k3_notes'       => [
            'Wajib Base Plate / Jack Base',
            'Ikatan Tie-Back > 4 Meter',
            'Inspeksi Rutin Kancing Snap-Pin'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Scaffolding Main Frame T170/T190.'
    ],
    'jb60' => [
        'sku'            => 'SKU-RAB-JB60',
        'id_code'        => 'JB-60-HD',
        'category_label' => 'AKSESORIS KAKI',
        'name'           => 'JACK BASE T60',
        'subtitle'       => 'Penyetel elevasi kaki perancah berulir baja kokoh untuk menjaga menara tetap tegak lurus pada permukaan tanah tidak rata.',
        'image'          => '/assets/image/products/jb60.jpg',
        'dimension'      => 'Tinggi 60 cm · Base Plate 150 × 150 × 6 mm',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Tinggi Batang Efektif', 'value' => '60 cm (Solid / Hollow Steel)'],
            ['label' => 'Ukuran Base Plate', 'value' => '150 mm × 150 mm × Tebal 6 mm'],
            ['label' => 'Sistem Ulir Pengatur', 'value' => 'Heavy-Duty Cold Rolled Acme Thread'],
            ['label' => 'Finishing Material', 'value' => 'Baja Galvanis Anti Karat'],
            ['label' => 'Fungsi Utama', 'value' => 'Perata Kontur Tanah & Penahan Pondasi']
        ],
        'description'    => 'Wajib dipasang di dasar kaki Main Frame terutama pada proyek dengan kontur tanah miring, timbunan, atau permukaan belum rata agar distribusi beban vertikal tersalur stabil tanpa risiko kaki perancah amblas.',
        'applications'   => [
            'Stabilisasi perancah pada lahan proyek berkontur miring atau tanah urug.',
            'Penyetelan level presisi tinggi sebelum pengecoran dak beton.',
            'Pengamanan beban tumpuan pada lantai kerja agar tidak merusak permukaan lantai.'
        ],
        'k3_notes'       => [
            'Batas Ulir Maksimal 40 cm',
            'Alas Papan Kayu di Tanah Lunak',
            'Pastikan Mur Kupu Terkunci Rata'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Jack Base T60.'
    ],
    'catwalk' => [
        'sku'            => 'SKU-RAB-CW183',
        'id_code'        => 'CW-PLAT-SNI',
        'category_label' => 'PLATFORM LANTAI KERJA',
        'name'           => 'CATWALK PLAT BESI',
        'subtitle'       => 'Papan pijakan plat baja berlubang anti-slip dengan pengunci kait ganda untuk keselamatan pekerja di ketinggian.',
        'image'          => '/assets/image/products/catwalk.jpg',
        'dimension'      => 'Panjang 182.9 cm × Lebar 40 / 50 cm',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Panjang Efektif', 'value' => '182.9 cm (Sesuai Bentang Mainframe)'],
            ['label' => 'Lebar Platform', 'value' => '40 cm / 50 cm'],
            ['label' => 'Permukaan Pijakan', 'value' => 'Plat Baja Embossed Holes Anti-Slip'],
            ['label' => 'Sistem Kait Pengunci', 'value' => 'Double Safety Lock Hook Otomatis'],
            ['label' => 'Kapasitas Pijakan', 'value' => '2 Pekerja + Peralatan Kerja']
        ],
        'description'    => 'Dirancang khusus menggantikan papan kayu konvensional yang rawan lapuk atau bergeser. Permukaan berlubang mencegah genangan air hujan maupun tumpahan adukan semen sehingga pijakan pekerja tetap aman.',
        'applications'   => [
            'Lantai kerja pekerja konstruksi saat pemasangan bata, plester, dan acian.',
            'Jalur akses inspeksi instalasi mekanikal, elektrikal, dan plumbing (MEP).',
            'Proyek konstruksi yang mewajibkan audit keselamatan K3 ketat tanpa papan kayu.'
        ],
        'k3_notes'       => [
            'Pastikan Hook Terkunci Penuh',
            'Wajib Body Harness > 1.8m',
            'Bebas Tumpukan Material Berlebih'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Catwalk Plat Besi Anti-Slip.'
    ],
    'wheel' => [
        'sku'            => 'SKU-RAB-WH06',
        'id_code'        => 'WH-NYLON-6IN',
        'category_label' => 'AKSESORIS MOBILISASI',
        'name'           => 'RODA NYLON 6 INCH',
        'subtitle'       => 'Roda castor heavy-duty 6 inci dengan mekanisme rem pijak ganda agar menara perancah mudah dipindah tanpa bongkar pasang.',
        'image'          => '/assets/image/products/roda6.jpg',
        'dimension'      => 'Diameter 6 Inci · Insert Stem Pipa 1¼"',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Diameter Roda', 'value' => '6 Inci Heavy-Duty Poly / Nylon'],
            ['label' => 'Mekanisme Rem', 'value' => 'Double Brake Lock (Putar & Gelinding)'],
            ['label' => 'Kapasitas Beban', 'value' => '350 kg per Unit Roda (1.400 kg / 4 Roda)'],
            ['label' => 'Sambungan Tiang', 'value' => 'Insert Stem Pasangan Pipa 1¼ Inch'],
            ['label' => 'Karakter Permukaan', 'value' => 'Halus & Tidak Merusak Lantai Keramik/Epoxy']
        ],
        'description'    => 'Mempercepat mobilitas pekerjaan interior maupun aula berplafon tinggi. Cukup buka kunci rem untuk menggeser tower perancah, lalu injak tuas rem ganda saat pekerjaan dimulai agar tower terkunci mati.',
        'applications'   => [
            'Pemasangan plafon gypsum, lampu penerangan, dan ducting AC dalam gedung.',
            'Pengecatan dinding interior gudang, aula, dan area komersial.',
            'Maintenance rutin di atas lantai keramik, beton poles, atau lantai epoxy.'
        ],
        'k3_notes'       => [
            'Kunci 4 Rem Sebelum Naik',
            'Khusus Permukaan Lantai Rata',
            'Dilarang Menggeser Saat Ada Pekerja'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Roda Nylon 6 Inch.'
    ],
    'ladder' => [
        'sku'            => 'SKU-RAB-LF90',
        'id_code'        => 'LF-90-SNI',
        'category_label' => 'FRAME TAMBAHAN',
        'name'           => 'LADDER FRAME T90',
        'subtitle'       => 'Modul frame tambahan setinggi 90 cm dengan anak tangga rapat untuk penyesuaian ketinggian setengah tingkat.',
        'image'          => '/assets/image/products/lf90.jpg',
        'dimension'      => 'Tinggi 90 cm × Lebar 121.9 cm',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Tinggi Efektif', 'value' => '90 cm (Half-Size Extension)'],
            ['label' => 'Lebar Frame', 'value' => '121.9 cm (Kompatibel Mainframe T170/T190)'],
            ['label' => 'Material Pipa', 'value' => 'Pipa Galvanis SNI 1¼ Inch'],
            ['label' => 'Desain Anak Tangga', 'value' => 'Rapat & Ergonomis Anti-Slip'],
            ['label' => 'Fungsi Utama', 'value' => 'Akses Naik-Turun & Elevasi Presisi']
        ],
        'description'    => 'Solusi tepat saat elevasi kerja tidak pas jika ditambah satu tingkat Mainframe penuh. Anak tangga bawaan juga mempermudah akses naik-turun pekerja dengan aman dan sesuai ergonomi lapangan.',
        'applications'   => [
            'Penyesuaian elevasi bekisting balok dan dak beton agar tepat pada level rencana.',
            'Pekerjaan finishing plafon dan kanopi dengan ruang ketinggian terbatas.',
            'Kombinasi modul tangga akses pada rangkaian menara scaffolding bertingkat.'
        ],
        'k3_notes'       => [
            'Wajib Terpasang Cross Brace',
            'Gunakan Joint Pin Berkunci',
            'Periksa Posisi Kunci Sebelum Naik'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Ladder Frame T90.'
    ],
    'uhead' => [
        'sku'            => 'SKU-RAB-UH60',
        'id_code'        => 'UH-60-HD',
        'category_label' => 'AKSESORIS ATAS',
        'name'           => 'U-HEAD T60',
        'subtitle'       => 'Penyangga puncak berbentuk kanal-U berulir baja sebagai dudukan balok kayu maupun besi hollow bekisting cor.',
        'image'          => '/assets/image/products/uh60.jpg',
        'dimension'      => 'Tinggi 60 cm · U-Cup 150 × 150 × 50 mm',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Tinggi Batang Efektif', 'value' => '60 cm Adjustable Ulir'],
            ['label' => 'Ukuran Kepala U-Cup', 'value' => '150 mm × 150 mm × 50 mm'],
            ['label' => 'Material Batang', 'value' => 'Baja Ulir Heavy-Duty Galvanis'],
            ['label' => 'Kompatibilitas', 'value' => 'Balok Kayu Kasau, Hollow, & Baja IWF'],
            ['label' => 'Aplikasi Utama', 'value' => 'Penahan Balok Gelagar Dak Cor']
        ],
        'description'    => 'Dipasang di ujung atas tiang Mainframe atau Ladder Frame untuk menopang gelagar balok bekisting. Ulir pengaturnya memudahkan penyetelan elevasi akhir serta mempermudah proses pelepasan bekisting setelah beton kering.',
        'applications'   => [
            'Pengecoran plat lantai dak bertingkat untuk gedung, ruko, dan rumah tinggal.',
            'Penopang balok induk struktur beton dan gelagar jembatan skala proyek.',
            'Penyetelan tinggi elevasi bekisting secara halus tanpa ganjalan kayu liar.'
        ],
        'k3_notes'       => [
            'Balok Harus Duduk di Tengah U-Cup',
            'Batas Ulir Maksimal 40 cm',
            'Cek Kerataan Sebelum Pengecoran'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa U-Head T60.'
    ],
    'pipesupport' => [
        'sku'            => 'SKU-RAB-TS90',
        'id_code'        => 'PS-TS90-HD',
        'category_label' => 'PENYANGGA TUNGGAL / PROP',
        'name'           => 'PIPE SUPPORT TS-90',
        'subtitle'       => 'Tiang penyangga teleskopik tunggal (acrow prop) fleksibel hingga 3.8 meter untuk shoring balok dan area sempit.',
        'image'          => '/assets/image/products/ts90.jpg',
        'dimension'      => 'Adjustable 2.2 m s/d 3.8 m',
        'rent_scheme'    => 'Harian · Mingguan · Bulanan',
        'specs'          => [
            ['label' => 'Rentang Ketinggian', 'value' => 'Adjustable 2.2 Meter s/d 3.8 Meter'],
            ['label' => 'Sistem Penguncian', 'value' => 'Heavy-Duty G-Pin + Ulir Fine-Tune'],
            ['label' => 'Kapasitas Beban Tegak', 'value' => 'Hingga 2.200 kg per Tiang'],
            ['label' => 'Proteksi Permukaan', 'value' => 'Galvanized Anti Karat Standar Industri'],
            ['label' => 'Keunggulan Ruang', 'value' => 'Hemat Ruang & Pemasangan Sangat Cepat']
        ],
        'description'    => 'Solusi cepat dan praktis untuk menopang balok gantung, tangga cor beton, lisplang, maupun area renovasi sempit yang tidak memungkinkan pemasangan satu set menara scaffolding penuh.',
        'applications'   => [
            'Penahan sementara bekisting balok gantung, kanopi, dan tangga cor beton.',
            'Shoring struktur pada area renovasi atau perbaikan kolom gedung.',
            'Penopang tambahan di titik-titik sudut sempit sekitar rangkaian Mainframe.'
        ],
        'k3_notes'       => [
            'Wajib Terpasang Tegak Lurus (90°)',
            'Pastikan G-Pin Masuk Sempurna',
            'Gunakan Base Tumpuan Padat'
        ],
        'wa_text'        => 'Halo Admin Regina Al Barakah, saya ingin konsultasi sewa Pipe Support TS-90.'
    ]
];