<?php
declare(strict_types=1);

function get_site_config(): array
{
    return [
        'schoolName' => 'MTsN 6 Tulungagung',
        'eventName' => 'MILAD KE-31 MTsN 6 TULUNGAGUNG',
        'editionLabel' => 'Milad Ke-31',
        'year' => '2026/2027',
        'city' => 'Tulungagung, Jawa Timur',
        'address' => 'Jl. Raya Dahlia No. 36, Karangrejo, Tulungagung',
        'secretariatPhone' => '+62 812-3456-7890',
        'secretariatEmail' => 'milad31@mtsn6tulungagung.sch.id',
        'instagramHandle' => '@mtsn6tulungagung',
        'websiteNote' => 'Portal Resmi Rangkaian Lomba MILAD Ke-31 MTsN 6 Tulungagung',
    ];
}

function get_all_events(): array
{
    return [
        [
            'id' => 'kompakbima',
            'slug' => 'kompakbima',
            'routePath' => '/kompakbima',
            'isStandalonePortal' => true,
            'status' => 'open',
            'title' => 'KOMPAKBIMA',
            'shortTitle' => 'KOMPAKBIMA',
            'category' => 'Akademik',
            'level' => 'SD/MI Sederajat',
            'format' => 'Mandiri & Kolektif · Portal Khusus',
            'summary' => 'Kompetensi Akademik Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Tersedia pendaftaran Mandiri & Kolektif (.xlsx).',
            'description' => 'Ajang olimpiade akademik terpadu bagi siswa-siswi SD/MI yang mengujikan 4 mata pelajaran: Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Kuota pendaftar bebas; peserta peringkat 200 besar hasil tes berhak mendapatkan Golden Ticket (diumumkan melalui akun masing-masing).',
            'iconKey' => 'kompakbima',
            'schedule' => [
                'registrationPeriod' => '7 – 16 Januari 2027 (s.d. pukul 12.00 WIB)',
                'technicalMeeting' => 'Verifikasi Data: 19 – 21 Januari 2027',
                'competitionDate' => 'Minggu, 24 Januari 2027',
                'venue' => 'Kampus MTsN 6 Tulungagung',
                'quota' => 'Kuota Pendaftar Bebas · Peringkat 200 Besar Dapat Golden Ticket',
            ],
            'registration' => [
                'googleFormUrl' => '',
                'isFormLive' => false,
                'fee' => 'Rp 25.000 / peserta',
                'contactPersonName' => 'Panitia KOMPAKBIMA',
                'contactPersonPhone' => '0812-3456-7891',
                'whatsappUrl' => 'https://wa.me/6281234567891',
                'quickSteps' => [
                    'Daftar secara Mandiri atau Kolektif (template .xlsx oleh Guru Penanggung Jawab) di portal /kompakbima (kuota pendaftar bebas).',
                    'Pendaftaran dibuka tanggal 7 – 16 Januari 2027 pukul 12.00 WIB dengan biaya Rp 25.000.',
                    'Cetak Bukti Pendaftaran PDF untuk dibawa saat verifikasi data (19 – 21 Januari 2027), dan unggah bukti pembayaran untuk membuka unduhan Nomor Tes.',
                    'Pelaksanaan tes tanggal 24 Januari 2027. Peringkat 200 besar memperoleh Golden Ticket dan diumumkan melalui akun masing-masing.',
                ],
            ],
            'juknis' => [
                'documentCode' => 'JUKNIS-KPB-31',
                'lastUpdated' => 'Portal Aktif · KOMPAKBIMA 2027',
                'isJuknisReady' => false,
                'pdfUrl' => '',
                'generalRules' => [],
                'scoringCriteria' => [],
                'prizes' => [],
            ],
            'brosur' => [
                'headline' => 'KOMPAKBIMA MILAD KE-31',
                'subheadline' => 'Kompetensi Akademik Terpadu SD/MI',
                'highlights' => [
                    'Mapel: Bahasa Indonesia, IPA, Matematika & Agama',
                    'Biaya Pendaftaran Rp 25.000 · Kuota Pendaftar Bebas',
                    'Peringkat 200 Besar Hasil Tes Dapat Golden Ticket (Diumumkan via Akun)',
                ],
                'imageUrl' => '',
                'downloadUrl' => '',
                'accentGradient' => 'from-[#281854] via-[#46247a] to-[#1e1338]',
            ],
        ],
        [
            'id' => 'kaligrafi',
            'slug' => 'kaligrafi',
            'routePath' => '/event/kaligrafi',
            'isStandalonePortal' => false,
            'status' => 'open',
            'title' => 'Lomba Kaligrafi',
            'shortTitle' => 'Kaligrafi',
            'category' => 'Seni & Khat Islami',
            'level' => 'SD/MI Sederajat',
            'format' => 'Individu',
            'summary' => 'Ekspresi seni lukis mushaf dan khat Islami yang memadukan kaidah penulisan indah serta harmoni warna.',
            'description' => 'Lomba Kaligrafi Mushaf & Dekorasi Islami mengundang talenta muda SD/MI untuk menuangkan kreativitas seni tulis huruf Arab yang sesuai kaidah khat Naskhi dengan komposisi ornamen warna yang estetik dan rapi.',
            'iconKey' => 'kaligrafi',
            'schedule' => [
                'registrationPeriod' => '28 Desember 2026 – 25 Januari 2027',
                'technicalMeeting' => 'Senin, 25 Januari 2027',
                'competitionDate' => 'Rabu, 27 Januari 2027',
                'venue' => 'Aula Utama MTsN 6 Tulungagung',
                'quota' => 'Terbuka SD/MI Sederajat',
            ],
            'registration' => [
                'googleFormUrl' => 'https://forms.gle/Uvxs5Cgyoki9gUB3A',
                'isFormLive' => true,
                'fee' => 'Rp 25.000',
                'contactPersonName' => 'Panitia Lomba Kaligrafi',
                'contactPersonPhone' => '0812-3456-7892',
                'whatsappUrl' => 'https://wa.me/6281234567892?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Kaligrafi%20Milad%2031%20MTsN%206%20Tulungagung',
                'quickSteps' => [
                    'Pelajari seluruh ketentuan pada bagian Juknis di halaman ini.',
                    'Siapkan data diri peserta dan asal sekolah/madrasah.',
                    'Klik tombol "Daftar via Google Form" untuk mengisi formulir resmi Lomba Kaligrafi.',
                    'Konfirmasi ke narahubung apabila memerlukan informasi lanjutan terkait Technical Meeting.',
                ],
            ],
            'juknis' => [
                'documentCode' => 'JUKNIS-KAL-31/2027',
                'lastUpdated' => 'MILAD Ke-31 · MTsN 6 Tulungagung',
                'isJuknisReady' => true,
                'pdfUrl' => '',
                'generalRules' => [
                    [
                        'title' => 'Persyaratan Peserta',
                        'items' => [
                            'Peserta merupakan siswa/siswi aktif tingkat SD/MI sederajat di Kabupaten Tulungagung dan sekitarnya.',
                            'Mengisi formulir pendaftaran melalui tautan Google Form resmi Lomba Kaligrafi.',
                            'Mengenakan seragam identitas sekolah/madrasah masing-masing saat pelaksanaan lomba.',
                        ],
                    ],
                    [
                        'title' => 'Teknis Pelaksanaan & Perlengkapan',
                        'items' => [
                            'Cabang yang dilombakan adalah Kaligrafi Golongan Hiasan Mushaf menggunakan khat Naskhi.',
                            'Lafadz/ayat yang ditulis akan disampaikan oleh panitia dan disediakan teks panduannya di meja peserta.',
                            'Panitia menyediakan media kertas gambar ukuran A3.',
                            'Peserta membawa peralatan menggambar dan mewarnai masing-masing (pensil, penggaris, spidol/handam, tinta, krayon/cat air/pensil warna).',
                            'Peserta dilarang membawa mal/pola jadi, jiplakan, atau dibantu oleh pendamping di dalam ruangan lomba.',
                        ],
                    ],
                ],
                'scoringCriteria' => [
                    [
                        'aspect' => 'Kebenaran & Kaidah Khat (Naskhi)',
                        'weight' => '40%',
                        'description' => 'Ketepatan harakat, anatomi huruf Arab, proporsi, serta kelengkapan lafadz ayat.',
                    ],
                    [
                        'aspect' => 'Keindahan Ornamen & Komposisi Warna',
                        'weight' => '35%',
                        'description' => 'Keserasian iluminasi/hiasan mushaf, gradasi warna, dan keseimbangan tata letak.',
                    ],
                    [
                        'aspect' => 'Kebersihan & Kerapian Karya',
                        'weight' => '25%',
                        'description' => 'Ketuntasan finishing, kebersihan media kertas A3, dan bebas noda tinta berlebih.',
                    ],
                ],
                'prizes' => [
                    ['rank' => 'Juara 1', 'reward' => 'Sertifikat + Piala + Uang Pembinaan'],
                    ['rank' => 'Juara 2', 'reward' => 'Sertifikat + Piala + Uang Pembinaan'],
                    ['rank' => 'Juara 3', 'reward' => 'Sertifikat + Piala + Uang Pembinaan'],
                ],
            ],
            'brosur' => [
                'headline' => 'Lomba Kaligrafi Mushaf',
                'subheadline' => 'Goresan Khat Indah & Harmoni Warna Islami',
                'highlights' => [
                    'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
                    'TM: 25 Januari 2027 · Pelaksanaan: Rabu, 27 Januari 2027',
                    'Juara 1, 2 & 3 · Daftar via Google Form Resmi',
                ],
                'imageUrl' => '',
                'downloadUrl' => '',
                'accentGradient' => 'from-[#281854] via-[#5b2c86] to-[#2e1654]',
            ],
        ],
        [
            'id' => 'menyanyi-islami',
            'slug' => 'menyanyi-islami',
            'routePath' => '/event/menyanyi-islami',
            'isStandalonePortal' => false,
            'status' => 'open',
            'title' => 'Lomba Menyanyi Islami (Singer)',
            'shortTitle' => 'Lomba Singer',
            'category' => 'Vokal Pop Religi Solo',
            'level' => 'Kelas V & VI SD/MI',
            'format' => '1 Putra & 1 Putri',
            'summary' => 'Kompetisi solo vokal pop religi putra dan putri kelas V & VI SD/MI yang dilaksanakan secara offline di panggung terbuka.',
            'description' => 'Lomba Menyanyi Islami / Lomba Singer (Pop Religi) dalam rangka MILAD Ke-31 MTsN 6 Tulungagung untuk peserta 1 putra dan 1 putri kelas V–VI SD/MI. Dilaksanakan secara offline di panggung terbuka dengan kategori kejuaraan terpisah Putra dan Putri.',
            'iconKey' => 'menyanyi-islami',
            'schedule' => [
                'registrationPeriod' => '28 Desember 2026 – 25 Januari 2027',
                'technicalMeeting' => 'Senin, 25 Januari 2027 (Undian & Setor Flashdisk)',
                'competitionDate' => 'Rabu, 27 Januari 2027',
                'venue' => 'Panggung Terbuka MTsN 6 Tulungagung (Offline)',
                'quota' => '1 Putra & 1 Putri per Lembaga (Kelas V & VI SD/MI)',
            ],
            'registration' => [
                'googleFormUrl' => 'https://forms.gle/tuURszfzPaGrfXq39',
                'isFormLive' => true,
                'fee' => 'Rp 25.000',
                'contactPersonName' => 'Bu Susiana',
                'contactPersonPhone' => '0812-3470-773',
                'whatsappUrl' => 'https://wa.me/628123470773?text=Assalamualaikum%20Bu%20Susiana%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Singer%20(Menyanyi%20Religi)%20Milad%20Ke-31%20MTsN%206%20Tulungagung',
                'quickSteps' => [
                    'Tentukan peserta 1 putra dan 1 putri dari kelas V atau VI SD/MI serta pilih 1 lagu pop religi dari daftar resmi pada Juknis.',
                    'Klik tombol "Daftar via Google Form" untuk mengisi Formulir Pendaftaran Menyanyi Religi.',
                    'Siapkan file musik iringan dalam flashdisk masing-masing (tidak direkam melalui HP) dengan format penamaan: Nomor Peserta_Nama Peserta_Judul Lagu_Asal Sekolah.',
                    'Ikuti Technical Meeting untuk pengambilan nomor undian dan penyerahan flashdisk iringan kepada panitia.',
                ],
            ],
            'juknis' => [
                'documentCode' => 'JUKNIS-SINGER-31/2027',
                'lastUpdated' => 'Resmi · Petunjuk Teknis Pelaksanaan Lomba Singer',
                'isJuknisReady' => true,
                'pdfUrl' => '',
                'generalRules' => [
                    [
                        'title' => 'Peraturan Kompetensi',
                        'items' => [
                            'Peserta 1 putra dan 1 putri berasal dari kelas V, VI SD/MI.',
                            'Peserta mengambil nomor undian pada saat Technical Meeting.',
                            'Pemanggilan peserta sesuai nomor urut undian dan nama peserta tanpa menyebutkan asal Sekolah/Madrasah.',
                            'Pemanggilan peserta dilaksanakan maksimal 3 kali; apabila dipanggil 3 kali berturut-turut tidak hadir, peserta lomba dapat tampil pada urutan terakhir.',
                            'Setiap peserta menyanyikan lagu dengan durasi waktu maksimal 10 menit. Peserta yang menyanyikan lagu melebihi waktu yang telah ditentukan akan dikenakan pengurangan nilai.',
                            'Setiap peserta lomba menyanyikan 1 lagu pop religi sesuai daftar lagu pilihan Putra atau Putri.',
                            'Peserta dimohon menyetorkan file berupa flashdisk masing-masing dengan pilihan nada sesuai keinginan, dengan menuliskan: Nomor Peserta_Nama Peserta_Judul Lagu_Asal Sekolah kepada panitia pada saat Technical Meeting.',
                            'Iringan musik tidak direkam melalui HP.',
                            'Peserta lomba memakai busana muslim bebas rapi dan sopan.',
                            'Lomba Singer dilaksanakan secara offline di panggung terbuka.',
                            'Tim juri menentukan Juara I, II, III Putra dan Putri. Apabila terjadi nilai yang sama, maka Tim Juri akan menentukan pemenang berdasarkan nilai tertinggi dalam penguasaan suara/vokal.',
                            'Keputusan dewan juri tentang hasil lomba bersifat mutlak dan tidak dapat diganggu gugat.',
                        ],
                    ],
                    [
                        'title' => 'Daftar Lagu Pilihan Putri (Pilih 1 Lagu)',
                        'items' => [
                            '1. Deen Assalam – Nissa Sabyan',
                            '2. Akhirnya – Yuni Shara',
                            '3. Ayat-Ayat Cinta – Rossa',
                            '4. Dengan Menyebut Nama Allah – Novia Kolopaking',
                            '5. Mimpi – Anggun C. Sasmi',
                            '6. Allahumma Labbaik – Nissa Sabyan',
                            '7. Waqtu Sahar – Ai Khodijah / Nissa Sabyan',
                            '8. Hijrah Cinta – Rossa',
                            '9. Ya Habibal Qolbi – Nissa Sabyan',
                            '10. Ya Maulana – Nissa Sabyan',
                        ],
                    ],
                    [
                        'title' => 'Daftar Lagu Pilihan Putra (Pilih 1 Lagu)',
                        'items' => [
                            '1. Damai Bersamamu – Chrisye',
                            '2. Sajadah Panjang – Bimbo',
                            '3. Bila Tiba – Ungu',
                            '4. Padamu Bersujud – Afgan',
                            '5. InsyaAllah – Maher Zain',
                            '6. Surgamu – Ungu',
                            '7. Kebesaran-Mu – ST 12',
                            '8. Subuh – Padi',
                            '9. Bidadari Surga – Jefri Al Buchori',
                            '10. Qolbi Fi Madinah – Maher Zain',
                        ],
                    ],
                    [
                        'title' => 'Protes & Ketentuan Lain',
                        'items' => [
                            'Protes dalam hal non-teknis hanya dapat diajukan ke panitia penyelenggara.',
                            'Keputusan juri yang sesuai dengan kewenangannya adalah mutlak.',
                            'Apabila ada hal-hal lain yang memerlukan perubahan atau belum tercantum dalam peraturan tata tertib lomba ini, akan disampaikan pada saat Technical Meeting.',
                            'Narahubung / Koordinator Lomba Singer: Bu Susiana (HP/WA: 08123470773).',
                        ],
                    ],
                ],
                'scoringCriteria' => [
                    [
                        'aspect' => 'Suara / Vokal',
                        'weight' => 'Unsur 1',
                        'description' => 'Sonaritas, warna suara, dan jangkauan nada (menjadi prioritas penentu jika terjadi nilai sama).',
                    ],
                    [
                        'aspect' => 'Pembawaan',
                        'weight' => 'Unsur 2',
                        'description' => 'Ekspresi, frasering (pemenggalan kalimat lagu), dan dinamika.',
                    ],
                    [
                        'aspect' => 'Penampilan',
                        'weight' => 'Unsur 3',
                        'description' => 'Kostum busana muslim rapi & sopan, penguasaan panggung, kewajaran, dan keserasian.',
                    ],
                ],
                'prizes' => [
                    ['rank' => 'Juara 1, 2 & 3 Putra', 'reward' => 'Sertifikat + Piala + Uang Pembinaan'],
                    ['rank' => 'Juara 1, 2 & 3 Putri', 'reward' => 'Sertifikat + Piala + Uang Pembinaan'],
                ],
            ],
            'brosur' => [
                'headline' => 'Lomba Singer (Menyanyi Religi)',
                'subheadline' => 'Kategori Putra & Putri Kelas V–VI SD/MI · Panggung Terbuka',
                'highlights' => [
                    'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
                    'TM: 25 Januari 2027 · Pelaksanaan: Rabu, 27 Januari 2027',
                    'Narahubung: Bu Susiana (0812-3470-773)',
                ],
                'imageUrl' => '',
                'downloadUrl' => '',
                'accentGradient' => 'from-[#281854] via-[#6d2c86] to-[#231445]',
            ],
        ],
        [
            'id' => 'pidato-bahasa-inggris',
            'slug' => 'pidato-bahasa-inggris',
            'routePath' => '/event/pidato-bahasa-inggris',
            'isStandalonePortal' => false,
            'status' => 'open',
            'title' => 'Pidato Bahasa Inggris',
            'shortTitle' => 'Pidato Inggris',
            'category' => 'Bahasa & Public Speaking',
            'level' => 'Kelas V & VI SD/MI',
            'format' => 'Maks. 2 Peserta / Sekolah',
            'summary' => 'Cabang Seni Pidato Bahasa Inggris tingkat SD/MI kelas V & VI wilayah Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
            'description' => 'Lomba Cabang Seni Pidato Bahasa Inggris dalam rangka MILAD Ke-31 MTsN 6 Tulungagung untuk peserta didik kelas V atau VI SD/MI di wilayah Kecamatan Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
            'iconKey' => 'pidato-inggris',
            'schedule' => [
                'registrationPeriod' => '28 Desember 2026 – 25 Januari 2027',
                'technicalMeeting' => 'Senin, 25 Januari 2027 (08.00 WIB – Selesai · Guru Pembina)',
                'competitionDate' => 'Rabu, 27 Januari 2027 (08.00 WIB – Selesai)',
                'venue' => 'MTsN 6 Tulungagung',
                'quota' => 'Maks. 2 Peserta / Sekolah (Kelas V & VI SD/MI)',
            ],
            'registration' => [
                'googleFormUrl' => 'https://forms.gle/pnRfJXhBpnrenFxC8',
                'isFormLive' => true,
                'fee' => 'Rp 25.000',
                'contactPersonName' => 'Panitia Pidato Bahasa Inggris',
                'contactPersonPhone' => '0812-3456-7894',
                'whatsappUrl' => 'https://wa.me/6281234567894?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Pidato%20Bahasa%20Inggris%20Milad%2031%20MTsN%206%20Tulungagung',
                'quickSteps' => [
                    'Pastikan peserta merupakan siswa/i kelas V atau VI SD/MI dari wilayah Kec. Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, atau Mojo (maks. 2 peserta per sekolah).',
                    'Pilih 1 dari 3 tema pidato resmi dan siapkan 2 rangkap dokumen print out naskah pidato.',
                    'Klik tombol "Daftar via Google Form" untuk mendaftar sebelum 25 Januari 2027 (biaya Rp 25.000).',
                    'Guru pembina wajib mengikuti Technical Meeting pada Senin, 25 Januari 2027 pukul 08.00 WIB untuk pengambilan nomor peserta/undian.',
                ],
            ],
            'juknis' => [
                'documentCode' => 'JUKNIS-ENG-31/2027',
                'lastUpdated' => 'Resmi · Petunjuk Teknis Cabang Seni Pidato Bahasa Inggris',
                'isJuknisReady' => true,
                'pdfUrl' => '',
                'generalRules' => [
                    [
                        'title' => 'Umum & Ketentuan Peserta',
                        'items' => [
                            'Pelaksanaan lomba dilaksanakan pada hari Rabu, 27 Januari 2027 pukul 08.00 WIB – selesai bertempat di MTsN 6 Tulungagung.',
                            'Peserta adalah peserta didik MI/SD Kelas V atau Kelas VI di wilayah Kecamatan Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
                            'Masing-masing sekolah maksimal mendaftarkan 2 (dua) peserta.',
                            'Nomor peserta diambil pada saat Technical Meeting pada hari Senin, 25 Januari 2027 pukul 08.00 WIB – selesai yang diikuti oleh Guru Pembina.',
                            'Peserta mengenakan seragam khas sekolah dan mengenakan nomor undian pada dada sebelah kiri.',
                            'Pendaftaran dilakukan melalui Google Form resmi (juga tercantum tautan alternatif Juknis: https://forms.gle/i844BQUff3ZNo5UR9).',
                        ],
                    ],
                    [
                        'title' => '3 Pilihan Tema Pidato (Pilih Satu Tema)',
                        'items' => [
                            '1. Tema Inovasi dan Akhlak: "Growing with Good Technology, Shining with Good Morals".',
                            '2. Tema Lingkungan Hidup: "Saving our Earth, Saving Our Future".',
                            '3. Tema Keutamaan Adab dan Ilmu: "Respecting Teachers and Parents".',
                            'Naskah pidato diserahkan kepada panitia pada saat lomba dalam bentuk 2 dokumen print out.',
                        ],
                    ],
                    [
                        'title' => 'Ketentuan Perlombaan & Indikator Lampu',
                        'items' => [
                            'Peserta melakukan daftar ulang dan datang 30 menit sebelum pelaksanaan lomba.',
                            'Nomor urut penampilan berdasarkan undian yang dilakukan pada saat Technical Meeting; pemanggilan peserta sesuai nomor undian dan nama peserta tanpa menyebutkan asal sekolah.',
                            'Pemanggilan peserta dilaksanakan maksimal 3 kali; apabila 3 kali panggilan belum hadir, maka dinyatakan tampil pada urutan terakhir.',
                            'Setiap peserta menyampaikan pidato dalam waktu 3 – 7 menit tanpa diperkenankan menggunakan teks.',
                            'Peserta yang menyampaikan pidato kurang dari atau melebihi waktu yang telah ditentukan akan dikenakan pengurangan nilai.',
                            'Indikator Lampu: Lampu Hijau (peserta mulai berpidato), Lampu Kuning (waktu berpidato kurang 3 menit), Lampu Merah (waktu habis, peserta harus mengakhiri lomba).',
                            'Hal-hal lain yang belum tercantum dalam ketentuan ini akan ditentukan kemudian, dan apabila terdapat kekeliruan akan dilakukan perubahan sebagaimana mestinya.',
                        ],
                    ],
                ],
                'scoringCriteria' => [
                    [
                        'aspect' => 'Pelafalan (Pronunciation)',
                        'weight' => 'Kriteria 1',
                        'description' => 'Ketepatan pelafalan kosakata bahasa Inggris secara jelas dan benar.',
                    ],
                    [
                        'aspect' => 'Kelancaran (Fluency)',
                        'weight' => 'Kriteria 2',
                        'description' => 'Kefasihan alur penyampaian pidato tanpa teks dalam durasi 3–7 menit.',
                    ],
                    [
                        'aspect' => 'Isi (Content)',
                        'weight' => 'Kriteria 3',
                        'description' => 'Kesesuaian isi pidato dengan salah satu dari 3 tema resmi yang dipilih.',
                    ],
                    [
                        'aspect' => 'Tata Bahasa (Grammar)',
                        'weight' => 'Kriteria 4',
                        'description' => 'Ketepatan struktur kalimat dan kaidah tata bahasa Inggris.',
                    ],
                    [
                        'aspect' => 'Penampilan & Penguasaan Materi (Performance)',
                        'weight' => 'Kriteria 5',
                        'description' => 'Ekspresi, intonasi, kepercayaan diri, serta penguasaan materi dan panggung.',
                    ],
                ],
                'prizes' => [
                    ['rank' => 'Juara 1', 'reward' => 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan'],
                    ['rank' => 'Juara 2', 'reward' => 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan'],
                    ['rank' => 'Juara 3', 'reward' => 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan'],
                ],
            ],
            'brosur' => [
                'headline' => 'Pidato Bahasa Inggris',
                'subheadline' => 'Kelas V & VI SD/MI · Maks. 2 Peserta / Sekolah',
                'highlights' => [
                    'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
                    'TM: Senin, 25 Jan 2027 · Lomba: Rabu, 27 Jan 2027 (08.00 WIB)',
                    '3 Tema Resmi · Durasi 3–7 Menit Tanpa Teks',
                ],
                'imageUrl' => '',
                'downloadUrl' => '',
                'accentGradient' => 'from-[#281854] via-[#3c388e] to-[#1e1338]',
            ],
        ],
        [
            'id' => 'hadroh',
            'slug' => 'hadroh',
            'routePath' => '/event/hadroh',
            'isStandalonePortal' => false,
            'status' => 'open',
            'title' => 'Festival Hadrah 2027 (Hadrah Al-Habsy)',
            'shortTitle' => 'Festival Hadrah',
            'category' => 'Seni Musik Islami',
            'level' => 'SD/MI Swasta & Negeri',
            'format' => 'Beregu (Maks. 15 Orang)',
            'summary' => 'Festival Sholawat Habsy tingkat SD/MI untuk wilayah Kecamatan Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru, dan Mojo.',
            'description' => 'Festival Hadrah Dalam Rangka Milad MTsN 6 Tulungagung ke-31 untuk tingkat SD/MI wilayah Kecamatan Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru, dan Mojo. Petunjuk Pelaksanaan (Juklak) & Petunjuk Teknis (Juknis), brosur resmi, serta formulir pendaftaran telah tersedia.',
            'iconKey' => 'hadroh',
            'schedule' => [
                'registrationPeriod' => '28 Desember 2026 – 23 Januari 2027 (08.00 – 12.00 WIB)',
                'technicalMeeting' => 'Sabtu, 23 Januari 2027 (08.00 WIB · Musholla MTsN 6 Tulungagung)',
                'competitionDate' => 'Kamis, 28 Januari 2027 (08.00 WIB s/d Selesai)',
                'venue' => 'MTsN 6 Tulungagung (Jl. Raya Dahlia No. 36, Karangrejo)',
                'quota' => 'Kuota Terbatas · Kec. Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru & Mojo',
            ],
            'registration' => [
                'googleFormUrl' => 'https://docs.google.com/forms/d/e/1FAIpQLSdd5PmHfh-2CbTX8rh0aTNx6GKzLI1jqYjmLtj-dYy1hkbGpA/viewform?usp=dialog',
                'isFormLive' => true,
                'fee' => 'Rp 100.000 / grup',
                'contactPersonName' => 'Umi Maghfiroh',
                'contactPersonPhone' => '0813-3558-5575',
                'whatsappUrl' => 'https://wa.me/6281335585575?text=Assalamualaikum%20Umi%20Maghfiroh%2C%20saya%20ingin%20mendaftar%20dan%20konfirmasi%20terkait%20Festival%20Hadrah%202027%20Milad%20Ke-31%20MTsN%206%20Tulungagung',
                'quickSteps' => [
                    'Pelajari Juklak & Juknis Festival Hadrah 2027 pada halaman ini dan unduh Brosur Resmi.',
                    'Daftar melalui tombol "Daftar via Google Form" (atau formulir panitia di MTsN 6 Tulungagung) pada 28 Desember 2026 – 23 Januari 2027 jam 08.00 – 12.00 WIB.',
                    'Bayar biaya pendaftaran Rp 100.000/grup dan lakukan konfirmasi pembayaran paling lambat 1 minggu setelah mendaftar ke Umi Maghfiroh (0813-3558-5575).',
                    'Kirim 1 utusan saat Technical Meeting (Sabtu, 23 Januari 2027 pukul 08.00 WIB di Musholla MTsN 6 Tulungagung) sambil menyerahkan bukti pembayaran, berkas pendaftaran hard file, dan maqro’ / teks lagu.',
                ],
            ],
            'juknis' => [
                'documentCode' => 'JUKLAK-JUKNIS-HADRAH-2027',
                'lastUpdated' => 'Resmi · Festival Hadrah 2027 MTsN 6 Tulungagung',
                'isJuknisReady' => true,
                'pdfUrl' => '',
                'generalRules' => [
                    [
                        'title' => 'Ketentuan Umum',
                        'items' => [
                            'Festival ini adalah festival sholawat habsy tingkat SD/MI untuk wilayah Kecamatan Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru, dan Mojo.',
                            'Jumlah personil dalam satu grup maksimal 15 orang.',
                            'Peserta adalah siswa/i SD/MI dibuktikan dengan Surat Keterangan aktif dari sekolah.',
                            'Panitia menyediakan alat hadroh; jikalau ingin membawa sendiri dipersilakan.',
                            'Peserta tidak diperkenankan memakai peralatan elektronik pada waktu tampil.',
                            'Peserta dilarang membunyikan alat hadroh (latihan kecil) di sekitar lokasi berlangsungnya acara.',
                            'Ketentuan lagu: Setiap grup menampilkan 2 lagu, yaitu 1 lagu wajib bebas berbahasa Arab dan 1 lagu bebas (berbahasa Arab, Indonesia, atau Jawa).',
                            'Setiap grup wajib menyerahkan maqro’ / teks lagu yang akan dibawakan pada saat Technical Meeting.',
                            'Festival Hadrah dilaksanakan pada hari Kamis, tanggal 28 Januari 2027 pukul 08.00 WIB s/d selesai di MTsN 6 Tulungagung.',
                        ],
                    ],
                    [
                        'title' => 'Pendaftaran & Technical Meeting',
                        'items' => [
                            'Pendaftaran dibuka mulai tanggal 28 Desember 2026 s/d 23 Januari 2027 jam 08.00 – 12.00 WIB di MTsN 6 Tulungagung serta melalui formulir pendaftaran online.',
                            'Membayar uang pendaftaran sebesar Rp 100.000 per grup dan konfirmasi pembayaran selambat-lambatnya 1 minggu setelah mendaftarkan grup.',
                            'Setiap grup dinyatakan sebagai peserta apabila telah melengkapi berkas pendaftaran serta membayar biaya pendaftaran (kuota peserta terbatas).',
                            'Technical Meeting dilaksanakan hari Sabtu, 23 Januari 2027 pukul 08.00 WIB bertempat di Musholla MTsN 6 Tulungagung, dihadiri oleh 1 utusan setiap grup.',
                            'Setiap grup wajib menyerahkan bukti pembayaran dan berkas pendaftaran berupa hard file pada waktu Technical Meeting.',
                            'Peserta/grup yang tidak menghadiri Technical Meeting secara sah dianggap menyetujui dan mengikuti peraturan pelaksanaan perlombaan.',
                            'Catatan Penting: Apabila peserta lomba kurang dari 10 grup, maka perlombaan ditiadakan dan uang pendaftaran dikembalikan.',
                        ],
                    ],
                    [
                        'title' => 'Teknis Pelaksanaan & Tata Tertib',
                        'items' => [
                            'Peserta wajib datang 1 jam sebelum tampil dengan mendaftar ulang ke bagian kesekretariatan.',
                            'Peserta tampil sesuai dengan nomor urut undian yang diambil pada waktu Technical Meeting dan wajib mengenakan ID Card sesuai nomor undian yang telah disiapkan panitia.',
                            'Peserta berpakaian atau berpenampilan rapi dan sopan (muslim dan muslimah).',
                            'Waktu penampilan maksimal 10 menit. Apabila penampilan melebihi durasi maka akan dikurangi 5 poin.',
                            'Apabila peserta dipanggil sebanyak tiga kali tidak hadir, maka akan diberi kesempatan tampil di akhir lomba dengan pengurangan nilai 10 poin.',
                            'Ketentuan isyarat lampu: Lampu kuning pertama (persiapan), Lampu hijau (tanda mulai), Lampu kuning kedua (persiapan selesai / selama 2 menit terakhir), Lampu merah (tanda selesai).',
                            'Apabila ada akumulasi nilai yang sama, maka akan diprioritaskan pada nilai Vokal.',
                            'Setiap grup atau personil grup hanya boleh tampil satu kali penampilan.',
                            'Keputusan dewan juri bersifat mutlak tidak dapat diganggu gugat.',
                        ],
                    ],
                ],
                'scoringCriteria' => [
                    [
                        'aspect' => 'Vokal (Suara & Lagu)',
                        'weight' => '40%',
                        'description' => 'Suara: Keutuhan & Power Suara, Kejernihan & Kehalusan Suara, Kesesuaian Vokal & Backing Vokal. Lagu: Peralihan Lagu, Keutuhan & Tempo Lagu, Keindahan Lagu, dan Kreativitas.',
                    ],
                    [
                        'aspect' => 'Musik Hadrah',
                        'weight' => '35%',
                        'description' => 'Irama Dasar Habsy, Power Pukulan, Akurasi Pukulan, Tempo, Dinamika, Keutuhan, Variasi, serta Keserasian Musik dan Lagu.',
                    ],
                    [
                        'aspect' => 'Adab dan Syair',
                        'weight' => '25%',
                        'description' => 'Muro’atul kalimat, Kesiapan peserta dan performance, serta Ekspresi dan penghayatan.',
                    ],
                ],
                'prizes' => [
                    ['rank' => 'Juara 1, 2 & 3', 'reward' => 'Tropi + Sertifikat + Uang Pembinaan'],
                    ['rank' => 'Juara Harapan 1, 2 & 3', 'reward' => 'Tropi + Sertifikat + Uang Pembinaan'],
                ],
            ],
            'brosur' => [
                'headline' => 'Festival Hadrah 2027',
                'subheadline' => 'Tingkat SD/MI Kec. Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru & Mojo',
                'highlights' => [
                    'Pelaksanaan: Kamis, 28 Januari 2027 (08.00 – Selesai)',
                    'Pendaftaran: 28 Des 2026 – 23 Jan 2027 · Rp 100.000/grup',
                    'Technical Meeting: Sabtu, 23 Jan 2027 (08.00 WIB · Musholla)',
                ],
                'imageUrl' => asset_url('assets/images/brosur-hadrah-2027.jpeg'),
                'downloadUrl' => asset_url('assets/images/brosur-hadrah-2027.jpeg'),
                'accentGradient' => 'from-[#281854] via-[#7a2c7c] to-[#1e1338]',
            ],
        ],
    ];
}

function get_event_by_slug(string $slug): ?array
{
    foreach (get_all_events() as $event) {
        if ($event['slug'] === $slug) {
            return $event;
        }
    }
    return null;
}

function render_madrasah_logo_blob(string $className = 'w-11 h-11'): string
{
    $cls = e($className);
    return <<<HTML
<div class="relative flex items-center justify-center shrink-0 {$cls}">
  <svg viewBox="0 0 60 60" class="w-full h-full text-brand-mint fill-current transition-transform duration-300 group-hover:scale-105" aria-hidden="true">
    <path d="M46.5,11.2C52.8,16.4,56.9,24.8,55.3,32.7C53.7,40.6,46.4,48,38.1,51.6C29.8,55.2,20.5,55,13.6,50.1C6.7,45.2,2.2,35.6,3.8,26.8C5.4,18,13.1,10,21.8,7.1C30.5,4.2,40.2,6,46.5,11.2Z" />
  </svg>
  <div class="absolute inset-0 flex flex-col items-center justify-center text-brand-darker font-heading font-black leading-[0.85] tracking-tighter text-[10px]">
    <span>MTsN</span>
    <span>6 TA.</span>
  </div>
</div>
HTML;
}

function render_madrasah_dome_icon(string $className = 'w-11 h-8'): string
{
    $cls = e($className);
    return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 44" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M32 6C24 14 22 22 22 26H42C42 22 40 14 32 6Z" />
  <path d="M32 2V6" />
  <path d="M12 26V38H52V26" />
  <path d="M8 38H56" />
  <path d="M18 26V38M27 26V38M37 26V38M46 26V38" />
  <path d="M16 20C14 22 14 26 14 26H22" />
  <path d="M48 20C50 22 50 26 50 26H42" />
</svg>
HTML;
}

function render_event_icon(string $iconKey, string $className = 'w-16 h-16'): string
{
    $cls = e($className);
    switch ($iconKey) {
        case 'kompakbima':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <path d="M12 22C12 20.8954 12.8954 20 14 20H28C30.2091 20 32 21.7909 32 24V48C32 45.7909 30.2091 44 28 44H14C12.8954 44 12 43.1046 12 42V22Z" />
  <path d="M52 22C52 20.8954 51.1046 20 50 20H36C33.7909 20 32 21.7909 32 24V48C32 45.7909 33.7909 44 36 44H50C51.1046 44 52 43.1046 52 42V22Z" />
  <path d="M17 27H26M17 32H24M17 37H26" />
  <path d="M38 28H46M42 24V32" stroke="#28d08a" />
  <path d="M38 37H46" stroke="#28d08a" />
  <path d="M32 8L33.5 11.5L37 13L33.5 14.5L32 18L30.5 14.5L27 13L30.5 11.5L32 8Z" stroke="#28d08a" />
</svg>
HTML;
        case 'kaligrafi':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="26" cy="24" r="12" />
  <circle cx="38" cy="24" r="12" />
  <circle cx="32" cy="35" r="12" />
  <path d="M32 27L28 37L32 41L36 37L32 27Z" stroke="#28d08a" />
  <circle cx="32" cy="34" r="1.2" fill="#28d08a" />
</svg>
HTML;
        case 'menyanyi-islami':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <rect x="26" y="12" width="12" height="22" rx="6" />
  <path d="M20 28C20 34.6274 25.3726 40 32 40C38.6274 40 44 34.6274 44 28" />
  <path d="M32 40V50" />
  <path d="M24 50H40" />
  <path d="M14 22C12.5 25 12.5 29 14 32" stroke="#28d08a" />
  <path d="M50 22C51.5 25 51.5 29 50 32" stroke="#28d08a" />
</svg>
HTML;
        case 'pidato-inggris':
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <rect x="12" y="14" width="24" height="16" rx="4" />
  <path d="M18 30L14 35V30" />
  <rect x="28" y="26" width="24" height="16" rx="4" />
  <path d="M46 42L50 47V42" />
  <path d="M18 20H30M18 24H25" stroke="#28d08a" />
  <path d="M34 32H46M34 36H41" stroke="#28d08a" />
</svg>
HTML;
        default:
            return <<<HTML
<svg class="{$cls}" viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
  <circle cx="28" cy="34" r="14" />
  <circle cx="28" cy="34" r="10" />
  <circle cx="28" cy="18" r="1.5" fill="currentColor" />
  <circle cx="42" cy="26" r="1.5" fill="currentColor" />
  <circle cx="42" cy="42" r="1.5" fill="currentColor" />
  <circle cx="28" cy="50" r="1.5" fill="currentColor" />
  <circle cx="14" cy="42" r="1.5" fill="currentColor" />
  <circle cx="14" cy="26" r="1.5" fill="currentColor" />
  <path d="M44 18V10L52 8V16" stroke="#28d08a" />
  <circle cx="42" cy="18" r="2" stroke="#28d08a" />
  <circle cx="50" cy="16" r="2" stroke="#28d08a" />
</svg>
HTML;
    }
}
