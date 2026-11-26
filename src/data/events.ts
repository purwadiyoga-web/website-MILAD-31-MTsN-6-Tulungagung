import { CompetitionEvent } from '../types/event';

/**
 * REGISTRY MATA LOMBA MILAD KE-31 MTsN 6 TULUNGAGUNG
 * ---------------------------------------------------------------------------
 * File ini dirancang agar sangat mudah dikembangkan (scalable):
 * 1. Untuk memperbarui link Google Form, ubah `registration.googleFormUrl` & set `isFormLive: true`.
 * 2. Untuk melampirkan file PDF Juknis resmi (misal Google Drive), isi `juknis.pdfUrl`.
 * 3. Untuk melampirkan file JPG/PNG Brosur resmi, isi `brosur.imageUrl` dan `brosur.downloadUrl`.
 * 4. Untuk menambah cabang lomba baru, cukup tambahkan 1 objek baru ke array `EVENTS_REGISTRY`.
 */
export const EVENTS_REGISTRY: CompetitionEvent[] = [
  {
    id: 'kompakbima',
    slug: 'kompakbima',
    routePath: '/kompakbima',
    isStandalonePortal: true,
    status: 'open',
    title: 'KOMPAKBIMA',
    shortTitle: 'KOMPAKBIMA',
    category: 'Akademik',
    level: 'SD/MI Sederajat',
    format: 'Mandiri & Kolektif · Portal Khusus',
    summary:
      'Kompetensi Akademik Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Tersedia pendaftaran Mandiri & Kolektif (.xlsx).',
    description:
      'Ajang olimpiade akademik terpadu bagi siswa-siswi SD/MI yang mengujikan 4 mata pelajaran: Bahasa Indonesia, IPA, Matematika, dan Pendidikan Agama. Kuota pendaftar bebas; peserta peringkat 200 besar hasil tes berhak mendapatkan Golden Ticket (diumumkan melalui akun masing-masing).',
    iconKey: 'kompakbima',
    schedule: {
      registrationPeriod: '7 – 16 Januari 2027 (s.d. pukul 12.00 WIB)',
      technicalMeeting: 'Verifikasi Data: 19 – 21 Januari 2027',
      competitionDate: 'Minggu, 24 Januari 2027',
      venue: 'Kampus MTsN 6 Tulungagung',
      quota: 'Kuota Pendaftar Bebas · Peringkat 200 Besar Dapat Golden Ticket',
    },
    registration: {
      googleFormUrl: '',
      isFormLive: false,
      fee: 'Rp 25.000 / peserta',
      contactPersonName: 'Panitia KOMPAKBIMA',
      contactPersonPhone: '0812-3456-7891',
      whatsappUrl: 'https://wa.me/6281234567891',
      quickSteps: [
        'Daftar secara Mandiri atau Kolektif (template .xlsx oleh Guru Penanggung Jawab) di portal /kompakbima (kuota pendaftar bebas).',
        'Pendaftaran dibuka tanggal 7 – 16 Januari 2027 pukul 12.00 WIB dengan biaya Rp 25.000.',
        'Cetak Bukti Pendaftaran PDF untuk dibawa saat verifikasi data (19 – 21 Januari 2027), dan unggah bukti pembayaran untuk membuka unduhan Nomor Tes.',
        'Pelaksanaan tes tanggal 24 Januari 2027. Peringkat 200 besar memperoleh Golden Ticket dan diumumkan melalui akun masing-masing.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-KPB-31',
      lastUpdated: 'Portal Aktif · KOMPAKBIMA 2027',
      isJuknisReady: false,
      generalRules: [],
      scoringCriteria: [],
      prizes: [],
    },
    brosur: {
      headline: 'KOMPAKBIMA MILAD KE-31',
      subheadline: 'Kompetensi Akademik Terpadu SD/MI',
      highlights: [
        'Mapel: Bahasa Indonesia, IPA, Matematika & Agama',
        'Biaya Pendaftaran Rp 25.000 · Kuota Pendaftar Bebas',
        'Peringkat 200 Besar Hasil Tes Dapat Golden Ticket (Diumumkan via Akun)',
      ],
      accentGradient: 'from-[#281854] via-[#46247a] to-[#1e1338]',
    },
  },
  {
    id: 'kaligrafi',
    slug: 'kaligrafi',
    routePath: '/event/kaligrafi',
    status: 'open',
    title: 'Lomba Kaligrafi',
    shortTitle: 'Kaligrafi',
    category: 'Seni & Khat Islami',
    level: 'SD/MI Sederajat',
    format: 'Individu',
    summary:
      'Ekspresi seni lukis mushaf dan khat Islami yang memadukan kaidah penulisan indah serta harmoni warna.',
    description:
      'Lomba Kaligrafi Mushaf & Dekorasi Islami mengundang talenta muda SD/MI untuk menuangkan kreativitas seni tulis huruf Arab yang sesuai kaidah khat Naskhi dengan komposisi ornamen warna yang estetik dan rapi.',
    iconKey: 'kaligrafi',
    schedule: {
      registrationPeriod: '28 Desember 2026 – 25 Januari 2027',
      technicalMeeting: 'Senin, 25 Januari 2027',
      competitionDate: 'Rabu, 27 Januari 2027',
      venue: 'Aula Utama MTsN 6 Tulungagung',
      quota: 'Terbuka SD/MI Sederajat',
    },
    registration: {
      googleFormUrl: 'https://forms.gle/Uvxs5Cgyoki9gUB3A',
      isFormLive: true,
      fee: 'Rp 25.000',
      contactPersonName: 'Panitia Lomba Kaligrafi',
      contactPersonPhone: '0812-3456-7892',
      whatsappUrl:
        'https://wa.me/6281234567892?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Kaligrafi%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Pelajari seluruh ketentuan pada bagian Juknis di halaman ini.',
        'Siapkan data diri peserta dan asal sekolah/madrasah.',
        'Klik tombol "Daftar via Google Form" untuk mengisi formulir resmi Lomba Kaligrafi.',
        'Konfirmasi ke narahubung apabila memerlukan informasi lanjutan terkait Technical Meeting.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-KAL-31/2027',
      lastUpdated: 'MILAD Ke-31 · MTsN 6 Tulungagung',
      isJuknisReady: true,
      generalRules: [
        {
          title: 'Persyaratan Peserta',
          items: [
            'Peserta merupakan siswa/siswi aktif tingkat SD/MI sederajat di Kabupaten Tulungagung dan sekitarnya.',
            'Mengisi formulir pendaftaran melalui tautan Google Form resmi Lomba Kaligrafi.',
            'Mengenakan seragam identitas sekolah/madrasah masing-masing saat pelaksanaan lomba.',
          ],
        },
        {
          title: 'Teknis Pelaksanaan & Perlengkapan',
          items: [
            'Cabang yang dilombakan adalah Kaligrafi Golongan Hiasan Mushaf menggunakan khat Naskhi.',
            'Lafadz/ayat yang ditulis akan disampaikan oleh panitia dan disediakan teks panduannya di meja peserta.',
            'Panitia menyediakan media kertas gambar ukuran A3.',
            'Peserta membawa peralatan menggambar dan mewarnai masing-masing (pensil, penggaris, spidol/handam, tinta, krayon/cat air/pensil warna).',
            'Peserta dilarang membawa mal/pola jadi, jiplakan, atau dibantu oleh pendamping di dalam ruangan lomba.',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Kebenaran & Kaidah Khat (Naskhi)',
          weight: '40%',
          description: 'Ketepatan harakat, anatomi huruf Arab, proporsi, serta kelengkapan lafadz ayat.',
        },
        {
          aspect: 'Keindahan Ornamen & Komposisi Warna',
          weight: '35%',
          description: 'Keserasian iluminasi/hiasan mushaf, gradasi warna, dan keseimbangan tata letak.',
        },
        {
          aspect: 'Kebersihan & Kerapian Karya',
          weight: '25%',
          description: 'Ketuntasan finishing, kebersihan media kertas A3, dan bebas noda tinta berlebih.',
        },
      ],
      prizes: [
        { rank: 'Juara 1', reward: 'Sertifikat + Piala + Uang Pembinaan' },
        { rank: 'Juara 2', reward: 'Sertifikat + Piala + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Sertifikat + Piala + Uang Pembinaan' },
      ],
    },
    brosur: {
      headline: 'Lomba Kaligrafi Mushaf',
      subheadline: 'Goresan Khat Indah & Harmoni Warna Islami',
      highlights: [
        'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
        'TM: 25 Januari 2027 · Pelaksanaan: Rabu, 27 Januari 2027',
        'Juara 1, 2 & 3 · Daftar via Google Form Resmi',
      ],
      accentGradient: 'from-[#281854] via-[#5b2c86] to-[#2e1654]',
    },
  },
  {
    id: 'menyanyi-islami',
    slug: 'menyanyi-islami',
    routePath: '/event/menyanyi-islami',
    status: 'open',
    title: 'Lomba Menyanyi Islami (Singer)',
    shortTitle: 'Lomba Singer',
    category: 'Vokal Pop Religi Solo',
    level: 'Kelas V & VI SD/MI',
    format: '1 Putra & 1 Putri',
    summary:
      'Kompetisi solo vokal pop religi putra dan putri kelas V & VI SD/MI yang dilaksanakan secara offline di panggung terbuka.',
    description:
      'Lomba Menyanyi Islami / Lomba Singer (Pop Religi) dalam rangka MILAD Ke-31 MTsN 6 Tulungagung untuk peserta 1 putra dan 1 putri kelas V–VI SD/MI. Dilaksanakan secara offline di panggung terbuka dengan kategori kejuaraan terpisah Putra dan Putri.',
    iconKey: 'menyanyi-islami',
    schedule: {
      registrationPeriod: '28 Desember 2026 – 25 Januari 2027',
      technicalMeeting: 'Senin, 25 Januari 2027 (Undian & Setor Flashdisk)',
      competitionDate: 'Rabu, 27 Januari 2027',
      venue: 'Panggung Terbuka MTsN 6 Tulungagung (Offline)',
      quota: '1 Putra & 1 Putri per Lembaga (Kelas V & VI SD/MI)',
    },
    registration: {
      googleFormUrl: 'https://forms.gle/tuURszfzPaGrfXq39',
      isFormLive: true,
      fee: 'Rp 25.000',
      contactPersonName: 'Bu Susiana',
      contactPersonPhone: '0812-3470-773',
      whatsappUrl:
        'https://wa.me/628123470773?text=Assalamualaikum%20Bu%20Susiana%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Singer%20(Menyanyi%20Religi)%20Milad%20Ke-31%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Tentukan peserta 1 putra dan 1 putri dari kelas V atau VI SD/MI serta pilih 1 lagu pop religi dari daftar resmi pada Juknis.',
        'Klik tombol "Daftar via Google Form" untuk mengisi Formulir Pendaftaran Menyanyi Religi.',
        'Siapkan file musik iringan dalam flashdisk masing-masing (tidak direkam melalui HP) dengan format penamaan: Nomor Peserta_Nama Peserta_Judul Lagu_Asal Sekolah.',
        'Ikuti Technical Meeting untuk pengambilan nomor undian dan penyerahan flashdisk iringan kepada panitia.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-SINGER-31/2027',
      lastUpdated: 'Resmi · Petunjuk Teknis Pelaksanaan Lomba Singer',
      isJuknisReady: true,
      generalRules: [
        {
          title: 'Peraturan Kompetensi',
          items: [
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
        },
        {
          title: 'Daftar Lagu Pilihan Putri (Pilih 1 Lagu)',
          items: [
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
        },
        {
          title: 'Daftar Lagu Pilihan Putra (Pilih 1 Lagu)',
          items: [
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
        },
        {
          title: 'Protes & Ketentuan Lain',
          items: [
            'Protes dalam hal non-teknis hanya dapat diajukan ke panitia penyelenggara.',
            'Keputusan juri yang sesuai dengan kewenangannya adalah mutlak.',
            'Apabila ada hal-hal lain yang memerlukan perubahan atau belum tercantum dalam peraturan tata tertib lomba ini, akan disampaikan pada saat Technical Meeting.',
            'Narahubung / Koordinator Lomba Singer: Bu Susiana (HP/WA: 08123470773).',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Suara / Vokal',
          weight: 'Unsur 1',
          description: 'Sonaritas, warna suara, dan jangkauan nada (menjadi prioritas penentu jika terjadi nilai sama).',
        },
        {
          aspect: 'Pembawaan',
          weight: 'Unsur 2',
          description: 'Ekspresi, frasering (pemenggalan kalimat lagu), dan dinamika.',
        },
        {
          aspect: 'Penampilan',
          weight: 'Unsur 3',
          description: 'Kostum busana muslim rapi & sopan, penguasaan panggung, kewajaran, dan keserasian.',
        },
      ],
      prizes: [
        { rank: 'Juara 1, 2 & 3 Putra', reward: 'Sertifikat + Piala + Uang Pembinaan' },
        { rank: 'Juara 1, 2 & 3 Putri', reward: 'Sertifikat + Piala + Uang Pembinaan' },
      ],
    },
    brosur: {
      headline: 'Lomba Singer (Menyanyi Religi)',
      subheadline: 'Kategori Putra & Putri Kelas V–VI SD/MI · Panggung Terbuka',
      highlights: [
        'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
        'TM: 25 Januari 2027 · Pelaksanaan: Rabu, 27 Januari 2027',
        'Narahubung: Bu Susiana (0812-3470-773)',
      ],
      accentGradient: 'from-[#281854] via-[#6d2c86] to-[#231445]',
    },
  },
  {
    id: 'pidato-bahasa-inggris',
    slug: 'pidato-bahasa-inggris',
    routePath: '/event/pidato-bahasa-inggris',
    status: 'open',
    title: 'Pidato Bahasa Inggris',
    shortTitle: 'Pidato Inggris',
    category: 'Bahasa & Public Speaking',
    level: 'Kelas V & VI SD/MI',
    format: 'Maks. 2 Peserta / Sekolah',
    summary:
      'Cabang Seni Pidato Bahasa Inggris tingkat SD/MI kelas V & VI wilayah Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
    description:
      'Lomba Cabang Seni Pidato Bahasa Inggris dalam rangka MILAD Ke-31 MTsN 6 Tulungagung untuk peserta didik kelas V atau VI SD/MI di wilayah Kecamatan Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
    iconKey: 'pidato-inggris',
    schedule: {
      registrationPeriod: '28 Desember 2026 – 25 Januari 2027',
      technicalMeeting: 'Senin, 25 Januari 2027 (08.00 WIB – Selesai · Guru Pembina)',
      competitionDate: 'Rabu, 27 Januari 2027 (08.00 WIB – Selesai)',
      venue: 'MTsN 6 Tulungagung',
      quota: 'Maks. 2 Peserta / Sekolah (Kelas V & VI SD/MI)',
    },
    registration: {
      googleFormUrl: 'https://forms.gle/pnRfJXhBpnrenFxC8',
      isFormLive: true,
      fee: 'Rp 25.000',
      contactPersonName: 'Panitia Pidato Bahasa Inggris',
      contactPersonPhone: '0812-3456-7894',
      whatsappUrl:
        'https://wa.me/6281234567894?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Pidato%20Bahasa%20Inggris%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Pastikan peserta merupakan siswa/i kelas V atau VI SD/MI dari wilayah Kec. Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, atau Mojo (maks. 2 peserta per sekolah).',
        'Pilih 1 dari 3 tema pidato resmi dan siapkan 2 rangkap dokumen print out naskah pidato.',
        'Klik tombol "Daftar via Google Form" untuk mendaftar sebelum 25 Januari 2027 (biaya Rp 25.000).',
        'Guru pembina wajib mengikuti Technical Meeting pada Senin, 25 Januari 2027 pukul 08.00 WIB untuk pengambilan nomor peserta/undian.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-ENG-31/2027',
      lastUpdated: 'Resmi · Petunjuk Teknis Cabang Seni Pidato Bahasa Inggris',
      isJuknisReady: true,
      generalRules: [
        {
          title: 'Umum & Ketentuan Peserta',
          items: [
            'Pelaksanaan lomba dilaksanakan pada hari Rabu, 27 Januari 2027 pukul 08.00 WIB – selesai bertempat di MTsN 6 Tulungagung.',
            'Peserta adalah peserta didik MI/SD Kelas V atau Kelas VI di wilayah Kecamatan Sendang, Gondang, Karangrejo, Pagerwojo, Kedungwaru, Ngantru, dan Mojo.',
            'Masing-masing sekolah maksimal mendaftarkan 2 (dua) peserta.',
            'Nomor peserta diambil pada saat Technical Meeting pada hari Senin, 25 Januari 2027 pukul 08.00 WIB – selesai yang diikuti oleh Guru Pembina.',
            'Peserta mengenakan seragam khas sekolah dan mengenakan nomor undian pada dada sebelah kiri.',
            'Pendaftaran dilakukan melalui Google Form resmi (juga tercantum tautan alternatif Juknis: https://forms.gle/i844BQUff3ZNo5UR9).',
          ],
        },
        {
          title: '3 Pilihan Tema Pidato (Pilih Satu Tema)',
          items: [
            '1. Tema Inovasi dan Akhlak: "Growing with Good Technology, Shining with Good Morals".',
            '2. Tema Lingkungan Hidup: "Saving our Earth, Saving Our Future".',
            '3. Tema Keutamaan Adab dan Ilmu: "Respecting Teachers and Parents".',
            'Naskah pidato diserahkan kepada panitia pada saat lomba dalam bentuk 2 dokumen print out.',
          ],
        },
        {
          title: 'Ketentuan Perlombaan & Indikator Lampu',
          items: [
            'Peserta melakukan daftar ulang dan datang 30 menit sebelum pelaksanaan lomba.',
            'Nomor urut penampilan berdasarkan undian yang dilakukan pada saat Technical Meeting; pemanggilan peserta sesuai nomor undian dan nama peserta tanpa menyebutkan asal sekolah.',
            'Pemanggilan peserta dilaksanakan maksimal 3 kali; apabila 3 kali panggilan belum hadir, maka dinyatakan tampil pada urutan terakhir.',
            'Setiap peserta menyampaikan pidato dalam waktu 3 – 7 menit tanpa diperkenankan menggunakan teks.',
            'Peserta yang menyampaikan pidato kurang dari atau melebihi waktu yang telah ditentukan akan dikenakan pengurangan nilai.',
            'Indikator Lampu: Lampu Hijau (peserta mulai berpidato), Lampu Kuning (waktu berpidato kurang 3 menit), Lampu Merah (waktu habis, peserta harus mengakhiri lomba).',
            'Hal-hal lain yang belum tercantum dalam ketentuan ini akan ditentukan kemudian, dan apabila terdapat kekeliruan akan dilakukan perubahan sebagaimana mestinya.',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Pelafalan (Pronunciation)',
          weight: 'Kriteria 1',
          description: 'Ketepatan pelafalan kosakata bahasa Inggris secara jelas dan benar.',
        },
        {
          aspect: 'Kelancaran (Fluency)',
          weight: 'Kriteria 2',
          description: 'Kefasihan alur penyampaian pidato tanpa teks dalam durasi 3–7 menit.',
        },
        {
          aspect: 'Isi (Content)',
          weight: 'Kriteria 3',
          description: 'Kesesuaian isi pidato dengan salah satu dari 3 tema resmi yang dipilih.',
        },
        {
          aspect: 'Tata Bahasa (Grammar)',
          weight: 'Kriteria 4',
          description: 'Ketepatan struktur kalimat dan kaidah tata bahasa Inggris.',
        },
        {
          aspect: 'Penampilan & Penguasaan Materi (Performance)',
          weight: 'Kriteria 5',
          description: 'Ekspresi, intonasi, kepercayaan diri, serta penguasaan materi dan panggung.',
        },
      ],
      prizes: [
        { rank: 'Juara 1', reward: 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan' },
        { rank: 'Juara 2', reward: 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Sertifikat / Piagam Penghargaan + Piala + Uang Pembinaan' },
      ],
    },
    brosur: {
      headline: 'Pidato Bahasa Inggris',
      subheadline: 'Kelas V & VI SD/MI · Maks. 2 Peserta / Sekolah',
      highlights: [
        'Pendaftaran: 28 Des 2026 – 25 Jan 2027 · Biaya Rp 25.000',
        'TM: Senin, 25 Jan 2027 · Lomba: Rabu, 27 Jan 2027 (08.00 WIB)',
        '3 Tema Resmi · Durasi 3–7 Menit Tanpa Teks',
      ],
      accentGradient: 'from-[#281854] via-[#3c388e] to-[#1e1338]',
    },
  },
  {
    id: 'hadroh',
    slug: 'hadroh',
    routePath: '/event/hadroh',
    status: 'open',
    title: 'Festival Hadrah 2027 (Hadrah Al-Habsy)',
    shortTitle: 'Festival Hadrah',
    category: 'Seni Musik Islami',
    level: 'SD/MI Swasta & Negeri',
    format: 'Beregu (Maks. 15 Orang)',
    summary:
      'Festival Sholawat Habsy tingkat SD/MI untuk wilayah Kecamatan Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru, dan Mojo.',
    description:
      'Festival Hadrah Dalam Rangka Milad MTsN 6 Tulungagung ke-31 untuk tingkat SD/MI wilayah Kecamatan Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru, dan Mojo. Petunjuk Pelaksanaan (Juklak) & Petunjuk Teknis (Juknis), brosur resmi, serta formulir pendaftaran telah tersedia.',
    iconKey: 'hadroh',
    schedule: {
      registrationPeriod: '28 Desember 2026 – 23 Januari 2027 (08.00 – 12.00 WIB)',
      technicalMeeting: 'Sabtu, 23 Januari 2027 (08.00 WIB · Musholla MTsN 6 Tulungagung)',
      competitionDate: 'Kamis, 28 Januari 2027 (08.00 WIB s/d Selesai)',
      venue: 'MTsN 6 Tulungagung (Jl. Raya Dahlia No. 36, Karangrejo)',
      quota: 'Kuota Terbatas · Kec. Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru & Mojo',
    },
    registration: {
      googleFormUrl:
        'https://docs.google.com/forms/d/e/1FAIpQLSdd5PmHfh-2CbTX8rh0aTNx6GKzLI1jqYjmLtj-dYy1hkbGpA/viewform?usp=dialog',
      isFormLive: true,
      fee: 'Rp 100.000 / grup',
      contactPersonName: 'Umi Maghfiroh',
      contactPersonPhone: '0813-3558-5575',
      whatsappUrl:
        'https://wa.me/6281335585575?text=Assalamualaikum%20Umi%20Maghfiroh%2C%20saya%20ingin%20mendaftar%20dan%20konfirmasi%20terkait%20Festival%20Hadrah%202027%20Milad%20Ke-31%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Pelajari Juklak & Juknis Festival Hadrah 2027 pada halaman ini dan unduh Brosur Resmi.',
        'Daftar melalui tombol "Daftar via Google Form" (atau formulir panitia di MTsN 6 Tulungagung) pada 28 Desember 2026 – 23 Januari 2027 jam 08.00 – 12.00 WIB.',
        'Bayar biaya pendaftaran Rp 100.000/grup dan lakukan konfirmasi pembayaran paling lambat 1 minggu setelah mendaftar ke Umi Maghfiroh (0813-3558-5575).',
        'Kirim 1 utusan saat Technical Meeting (Sabtu, 23 Januari 2027 pukul 08.00 WIB di Musholla MTsN 6 Tulungagung) sambil menyerahkan bukti pembayaran, berkas pendaftaran hard file, dan maqro’ / teks lagu.',
      ],
    },
    juknis: {
      documentCode: 'JUKLAK-JUKNIS-HADRAH-2027',
      lastUpdated: 'Resmi · Festival Hadrah 2027 MTsN 6 Tulungagung',
      isJuknisReady: true,
      generalRules: [
        {
          title: 'Ketentuan Umum',
          items: [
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
        },
        {
          title: 'Pendaftaran & Technical Meeting',
          items: [
            'Pendaftaran dibuka mulai tanggal 28 Desember 2026 s/d 23 Januari 2027 jam 08.00 – 12.00 WIB di MTsN 6 Tulungagung serta melalui formulir pendaftaran online.',
            'Membayar uang pendaftaran sebesar Rp 100.000 per grup dan konfirmasi pembayaran selambat-lambatnya 1 minggu setelah mendaftarkan grup.',
            'Setiap grup dinyatakan sebagai peserta apabila telah melengkapi berkas pendaftaran serta membayar biaya pendaftaran (kuota peserta terbatas).',
            'Technical Meeting dilaksanakan hari Sabtu, 23 Januari 2027 pukul 08.00 WIB bertempat di Musholla MTsN 6 Tulungagung, dihadiri oleh 1 utusan setiap grup.',
            'Setiap grup wajib menyerahkan bukti pembayaran dan berkas pendaftaran berupa hard file pada waktu Technical Meeting.',
            'Peserta/grup yang tidak menghadiri Technical Meeting secara sah dianggap menyetujui dan mengikuti peraturan pelaksanaan perlombaan.',
            'Catatan Penting: Apabila peserta lomba kurang dari 10 grup, maka perlombaan ditiadakan dan uang pendaftaran dikembalikan.',
          ],
        },
        {
          title: 'Teknis Pelaksanaan & Tata Tertib',
          items: [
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
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Vokal (Suara & Lagu)',
          weight: '40%',
          description:
            'Suara: Keutuhan & Power Suara, Kejernihan & Kehalusan Suara, Kesesuaian Vokal & Backing Vokal. Lagu: Peralihan Lagu, Keutuhan & Tempo Lagu, Keindahan Lagu, dan Kreativitas.',
        },
        {
          aspect: 'Musik Hadrah',
          weight: '35%',
          description:
            'Irama Dasar Habsy, Power Pukulan, Akurasi Pukulan, Tempo, Dinamika, Keutuhan, Variasi, serta Keserasian Musik dan Lagu.',
        },
        {
          aspect: 'Adab dan Syair',
          weight: '25%',
          description:
            'Muro’atul kalimat, Kesiapan peserta dan performance, serta Ekspresi dan penghayatan.',
        },
      ],
      prizes: [
        { rank: 'Juara 1, 2 & 3', reward: 'Tropi + Sertifikat + Uang Pembinaan' },
        { rank: 'Juara Harapan 1, 2 & 3', reward: 'Tropi + Sertifikat + Uang Pembinaan' },
      ],
    },
    brosur: {
      headline: 'Festival Hadrah 2027',
      subheadline: 'Tingkat SD/MI Kec. Karangrejo, Sendang, Kauman, Kedungwaru, Ngantru & Mojo',
      highlights: [
        'Pelaksanaan: Kamis, 28 Januari 2027 (08.00 – Selesai)',
        'Pendaftaran: 28 Des 2026 – 23 Jan 2027 · Rp 100.000/grup',
        'Technical Meeting: Sabtu, 23 Jan 2027 (08.00 WIB · Musholla)',
      ],
      imageUrl: '/assets/aistudio/WhatsApp_Image_2026-11-26_at_07.57.35_6cc68947.jpeg',
      downloadUrl: '/assets/aistudio/WhatsApp_Image_2026-11-26_at_07.57.35_6cc68947.jpeg',
      accentGradient: 'from-[#281854] via-[#7a2c7c] to-[#1e1338]',
    },
  },
];

export function getAllEvents(): CompetitionEvent[] {
  return EVENTS_REGISTRY;
}

export function getStandardEvents(): CompetitionEvent[] {
  return EVENTS_REGISTRY.filter((event) => !event.isStandalonePortal);
}

export function getEventBySlug(slug: string): CompetitionEvent | undefined {
  return EVENTS_REGISTRY.find((event) => event.slug === slug);
}
