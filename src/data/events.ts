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
    status: 'coming-soon',
    title: 'KOMPAKBIMA',
    shortTitle: 'KOMPAKBIMA',
    category: 'Akademik',
    level: 'SD/MI Sederajat',
    format: 'Portal Khusus · Segera Hadir',
    summary:
      'Kompetensi Akademik Bahasa Indonesia, IPAS, Matematika, dan Pendidikan Agama untuk menguji wawasan serta daya nalar pelajar.',
    description:
      'Ajang olimpiade akademik terpadu bagi siswa-siswi SD/MI yang mengintegrasikan literasi Bahasa Indonesia, penalaran IPAS, logika Matematika, dan pemahaman Pendidikan Agama Islam dalam satu sistem terpadu.',
    iconKey: 'kompakbima',
    schedule: {
      registrationPeriod: 'Segera Diumumkan',
      technicalMeeting: 'Segera Diumumkan',
      competitionDate: 'Segera Diumumkan',
      venue: 'Kampus MTsN 6 Tulungagung',
      quota: 'Terbuka Se-Tulungagung & Sekitarnya',
    },
    registration: {
      googleFormUrl: '',
      isFormLive: false,
      fee: 'Akan diumumkan pada portal KOMPAKBIMA',
      contactPersonName: 'Panitia KOMPAKBIMA',
      contactPersonPhone: '0812-3456-7891',
      whatsappUrl: 'https://wa.me/6281234567891',
      quickSteps: [
        'Portal KOMPAKBIMA memiliki sistem registrasi akun peserta tersendiri.',
        'Pendaftaran dan kartu peserta akan dikelola langsung di halaman /kompakbima.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-KPB-31',
      lastUpdated: 'Persiapan Rilis',
      generalRules: [],
      scoringCriteria: [],
      prizes: [],
    },
    brosur: {
      headline: 'KOMPAKBIMA MILAD KE-31',
      subheadline: 'Kompetensi Akademik Terpadu SD/MI',
      highlights: [
        'Bahasa Indonesia, IPAS, Matematika & PAI',
        'Sistem Registrasi Akun Terintegrasi',
        'Segera Hadir di Portal /kompakbima',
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
      registrationPeriod: 'Dibuka s.d. 10 Februari 2026',
      technicalMeeting: 'Kamis, 12 Februari 2026 (09.00 WIB)',
      competitionDate: 'Sabtu, 14 Februari 2026 (08.00 – 11.30 WIB)',
      venue: 'Aula Utama MTsN 6 Tulungagung',
      quota: 'Maksimal 60 Peserta',
    },
    registration: {
      googleFormUrl: 'https://docs.google.com/forms/d/e/1FAIpQLSf_MILAD31_KALIGRAFI_FORM/viewform',
      isFormLive: true,
      fee: 'Gratis (Bebas Biaya Pendaftaran)',
      contactPersonName: 'Ustadzah Dewi Rahmawati, S.Pd.',
      contactPersonPhone: '0812-3456-7892',
      whatsappUrl: 'https://wa.me/6281234567892?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Kaligrafi%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Pelajari seluruh ketentuan pada tab Juknis di halaman ini.',
        'Siapkan data diri peserta, asal sekolah/madrasah, dan surat rekomendasi/kartu pelajar.',
        'Klik tombol "Daftar via Google Form" dan lengkapi formulir pendaftaran.',
        'Konfirmasi ke narahubung apabila memerlukan validasi peserta untuk Technical Meeting.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-KAL-31/2026',
      lastUpdated: 'Revisi 1.0 · Februari 2026',
      generalRules: [
        {
          title: 'Persyaratan Peserta',
          items: [
            'Peserta merupakan siswa/siswi aktif tingkat SD/MI sederajat kelas IV, V, atau VI di Kabupaten Tulungagung dan sekitarnya.',
            'Setiap sekolah/madrasah diperbolehkan mengirimkan maksimal 3 (tiga) peserta terbaik.',
            'Mengisi formulir pendaftaran melalui tautan Google Form resmi sebelum kuota terpenuhi.',
            'Mengenakan seragam identitas sekolah/madrasah masing-masing saat pelaksanaan lomba.',
          ],
        },
        {
          title: 'Teknis Pelaksanaan & Perlengkapan',
          items: [
            'Cabang yang dilombakan adalah Kaligrafi Golongan Hiasan Mushaf menggunakan khat Naskhi.',
            'Lafadz/ayat yang ditulis akan diumumkan pada saat Technical Meeting dan disediakan teks panduannya di meja peserta.',
            'Panitia menyediakan kertas gambar ukuran A3 (kertas karton tebal standar lomba).',
            'Peserta membawa peralatan menggambar dan mewarnai sendiri (pensil, penggaris, spidol/handam, tinta, krayon/cat air/pensil warna).',
            'Waktu pengerjaan adalah 210 menit (3,5 jam) tanpa tambahan waktu bagi peserta yang terlambat.',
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
        { rank: 'Juara 1', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan + Golden Ticket PPDB Jalur Prestasi' },
        { rank: 'Juara 2', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Harapan 1 & 2', reward: 'Trophy Apresiasi + Piagam Penghargaan' },
      ],
    },
    brosur: {
      headline: 'Lomba Kaligrafi Mushaf',
      subheadline: 'Goresan Khat Indah & Harmoni Warna Islami',
      highlights: [
        'Tingkat SD/MI Sederajat (Kelas IV–VI)',
        'Media Kertas A3 Disediakan Panitia',
        'Total Hadiah Trophy, Piagam & Uang Pembinaan',
      ],
      accentGradient: 'from-[#281854] via-[#5b2c86] to-[#2e1654]',
    },
  },
  {
    id: 'menyanyi-islami',
    slug: 'menyanyi-islami',
    routePath: '/event/menyanyi-islami',
    status: 'open',
    title: 'Lomba Menyanyi Islami',
    shortTitle: 'Menyanyi Islami',
    category: 'Vokal Religi Solo',
    level: 'SD/MI Sederajat',
    format: 'Solo Vokal',
    summary:
      'Ajang unjuk kualitas olah vokal solo melalui lagu-lagu religi dan syair Islami penuh penghayatan.',
    description:
      'Kompetisi vokal tunggal bernuansa religi Islam yang melatih teknik pernapasan, ketepatan nada, artikulasi syair, serta penjiwaan panggung generasi muda madrasah dan sekolah dasar.',
    iconKey: 'menyanyi-islami',
    schedule: {
      registrationPeriod: 'Dibuka s.d. 10 Februari 2026',
      technicalMeeting: 'Kamis, 12 Februari 2026 (10.00 WIB)',
      competitionDate: 'Sabtu, 14 Februari 2026 (08.00 WIB – Selesai)',
      venue: 'Panggung Seni Terbuka MTsN 6 Tulungagung',
      quota: 'Maksimal 50 Peserta',
    },
    registration: {
      googleFormUrl: 'https://docs.google.com/forms/d/e/1FAIpQLSf_MILAD31_MENYANYI_FORM/viewform',
      isFormLive: true,
      fee: 'Gratis (Bebas Biaya Pendaftaran)',
      contactPersonName: 'Bapak Ahmad Fauzi, S.Pd.I.',
      contactPersonPhone: '0812-3456-7893',
      whatsappUrl: 'https://wa.me/6281234567893?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Menyanyi%20Islami%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Tentukan 1 lagu wajib/pilihan religi sesuai daftar pada Juknis.',
        'Siapkan file audio karaoke/minus one (format MP3) untuk diunggah atau diserahkan saat TM.',
        'Klik "Daftar via Google Form" untuk mengisi biodata peserta dan judul lagu.',
        'Hadir saat Technical Meeting untuk pengundian nomor urut tampil dan uji suara.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-MNY-31/2026',
      lastUpdated: 'Revisi 1.0 · Februari 2026',
      generalRules: [
        {
          title: 'Persyaratan Peserta',
          items: [
            'Peserta adalah siswa/siswi aktif SD/MI sederajat (putra atau putri) di wilayah Tulungagung dan sekitarnya.',
            'Lomba bersifat perorangan (solo vokal), setiap lembaga maksimal mengirimkan 2 (dua) wakil.',
            'Mengisi formulir pendaftaran melalui Google Form sebelum batas waktu pendaftaran.',
            'Berbusana muslim/muslimah yang sopan, rapi, dan mendukung penampilan panggung.',
          ],
        },
        {
          title: 'Materi Lagu & Teknis Penampilan',
          items: [
            'Setiap peserta membawakan 1 (satu) buah lagu religi Islami dari daftar pilihan panitia (misal: Ya Maulana, Rahmatun Lil Alamin, Deen Assalam, atau Qomarun).',
            'Durasi maksimal penampilan termasuk persiapan di atas panggung adalah 6 menit.',
            'Musik pengiring menggunakan format Minus One / Karaoke (MP3) yang disetorkan kepada panitia paling lambat saat Technical Meeting.',
            'Peserta wajib hadir di ruang transit 15 menit sebelum nomor urut tampil dipanggil; pemanggilan 3 kali tanpa kehadiran akan dipindah ke urutan akhir dengan pengurangan poin kedisiplinan.',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Teknik Vokal & Intonasi',
          weight: '40%',
          description: 'Ketepatan nada (pitch), kualitas suara (timbre), kontrol pernapasan, dan resonansi.',
        },
        {
          aspect: 'Penghayatan & Ekspresi',
          weight: '30%',
          description: 'Penjiwaan makna syair Islami, dinamika lagu, dan kesesuaian mimik wajah.',
        },
        {
          aspect: 'Artikulasi & Pelafalan',
          weight: '15%',
          description: 'Kejelasan pengucapan lirik berbahasa Indonesia maupun pelafalan makhraj Arab.',
        },
        {
          aspect: 'Penampilan & Adab Panggung',
          weight: '15%',
          description: 'Penguasaan panggung, busana muslim yang santun, dan etika pembukaan/penutupan.',
        },
      ],
      prizes: [
        { rank: 'Juara 1', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan + Golden Ticket PPDB Jalur Prestasi' },
        { rank: 'Juara 2', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Harapan 1 & 2', reward: 'Trophy Apresiasi + Piagam Penghargaan' },
      ],
    },
    brosur: {
      headline: 'Lomba Menyanyi Islami',
      subheadline: 'Solo Vokal Religi Pelajar Berprestasi',
      highlights: [
        'Kategori Solo Putra / Putri SD/MI',
        'Iringan Minus One Berkualitas Studio',
        'Trophy, Piagam & Uang Pembinaan',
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
    level: 'SD/MI Sederajat',
    format: 'Individu',
    summary:
      'Kompetisi public speaking berbahasa Inggris untuk mengasah gagasan, retorika, dan wawasan global siswa.',
    description:
      'Wadah pengembangan kepercayaan diri dan kecakapan komunikasi global siswa SD/MI dalam menyampaikan gagasan inspiratif bertema akhlak, pendidikan, dan generasi muda melalui pidato berbahasa Inggris.',
    iconKey: 'pidato-inggris',
    schedule: {
      registrationPeriod: 'Dibuka s.d. 10 Februari 2026',
      technicalMeeting: 'Kamis, 12 Februari 2026 (11.00 WIB)',
      competitionDate: 'Sabtu, 14 Februari 2026 (08.30 WIB – Selesai)',
      venue: 'Ruang Auditorium Lantai 2 MTsN 6 Tulungagung',
      quota: 'Maksimal 45 Peserta',
    },
    registration: {
      googleFormUrl: 'https://docs.google.com/forms/d/e/1FAIpQLSf_MILAD31_PIDATO_FORM/viewform',
      isFormLive: true,
      fee: 'Gratis (Bebas Biaya Pendaftaran)',
      contactPersonName: 'Miss Siti Nurhaliza, M.Pd.',
      contactPersonPhone: '0812-3456-7894',
      whatsappUrl: 'https://wa.me/6281234567894?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Pidato%20Bahasa%20Inggris%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Pilih salah satu tema pidato resmi yang tertera dalam Juknis.',
        'Susun naskah pidato orisinal berbahasa Inggris berdurasi 5–7 menit.',
        'Daftarkan peserta melalui Google Form dan unggah naskah PDF (atau bawa 3 rangkap cetak saat hari H).',
        'Ikuti Technical Meeting untuk pengundian nomor urut tampil.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-ENG-31/2026',
      lastUpdated: 'Revisi 1.0 · Februari 2026',
      generalRules: [
        {
          title: 'Persyaratan & Tema Pidato',
          items: [
            'Peserta adalah siswa/siswi aktif tingkat SD/MI sederajat di Tulungagung dan sekitarnya.',
            'Setiap sekolah/madrasah dapat mengirimkan maksimal 2 (dua) peserta.',
            'Pilihan Tema Pidato: (1) Building Noble Character in the Digital Era, (2) Youth Role in Preserving Environment, atau (3) The Spirit of Seeking Knowledge in Islam.',
            'Naskah pidato bersifat orisinal, tidak mengandung unsur SARA, dan diserahkan sebanyak 3 rangkap cetak kepada panitia sebelum tampil.',
          ],
        },
        {
          title: 'Teknis & Ketentuan Waktu',
          items: [
            'Durasi penyampaian pidato antara 5 hingga 7 menit. Panitia menyediakan penanda waktu (bendera hijau, kuning, merah).',
            'Peserta tampil menyampaikan pidato tanpa membaca teks secara penuh (boleh membawa catatan poin kecil jika diperlukan, namun memengaruhi nilai kelancaran).',
            'Kelebihan atau kekurangan waktu lebih dari 30 detik dikenakan pengurangan nilai 5 poin oleh dewan juri.',
            'Keputusan dewan juri bersifat mutlak dan tidak dapat diganggu gugat.',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Pronunciation, Fluency & Grammar',
          weight: '35%',
          description: 'Pelafalan kata bahasa Inggris, kefasihan alur bicara, dan ketepatan tata bahasa.',
        },
        {
          aspect: 'Content & Relevance to Theme',
          weight: '30%',
          description: 'Kedalaman pesan, struktur argumen (pembuka-isi-penutup), dan kesesuaian tema.',
        },
        {
          aspect: 'Delivery, Expression & Eye Contact',
          weight: '25%',
          description: 'Intonasi retorika, bahasa tubuh, kontak mata, dan karisma panggung.',
        },
        {
          aspect: 'Time Management',
          weight: '10%',
          description: 'Ketepatan durasi penyampaian dalam rentang 5–7 menit.',
        },
      ],
      prizes: [
        { rank: 'Juara 1', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan + Golden Ticket PPDB Jalur Prestasi' },
        { rank: 'Juara 2', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Trophy Tetap + Piagam Penghargaan + Uang Pembinaan' },
        { rank: 'Harapan 1 & 2', reward: 'Trophy Apresiasi + Piagam Penghargaan' },
      ],
    },
    brosur: {
      headline: 'English Speech Contest',
      subheadline: 'Speak with Confidence, Inspire the World',
      highlights: [
        'Kategori SD/MI Sederajat Se-Tulungagung',
        '3 Pilihan Tema Pendidikan & Karakter Islami',
        'Trophy, Piagam & Golden Ticket PPDB',
      ],
      accentGradient: 'from-[#281854] via-[#3c388e] to-[#1e1338]',
    },
  },
  {
    id: 'hadroh',
    slug: 'hadroh',
    routePath: '/event/hadroh',
    status: 'open',
    title: 'Lomba Hadroh',
    shortTitle: 'Lomba Hadroh',
    category: 'Seni Musik Islami',
    level: 'SD/MI Sederajat',
    format: 'Beregu (Tim 8–12 Orang)',
    summary:
      'Syiar sholawat melalui perpaduan harmonis tabuhan rebana dan vokal grup yang kompak serta enerjik.',
    description:
      'Festival Hadroh Al-Banjari tingkat pelajar untuk melestarikan tradisi sholawat Nabi melalui kekompakan irama rebana, harmonisasi vokal utama dan backing vocal, serta adab berkesenian Islami.',
    iconKey: 'hadroh',
    schedule: {
      registrationPeriod: 'Dibuka s.d. 10 Februari 2026',
      technicalMeeting: 'Kamis, 12 Februari 2026 (13.00 WIB)',
      competitionDate: 'Minggu, 15 Februari 2026 (08.00 WIB – Selesai)',
      venue: 'Halaman Utama MTsN 6 Tulungagung',
      quota: 'Maksimal 25 Grup Hadroh',
    },
    registration: {
      googleFormUrl: 'https://docs.google.com/forms/d/e/1FAIpQLSf_MILAD31_HADROH_FORM/viewform',
      isFormLive: true,
      fee: 'Gratis (Bebas Biaya Pendaftaran)',
      contactPersonName: 'Ustadz M. Ridwan, S.Ag.',
      contactPersonPhone: '0812-3456-7895',
      whatsappUrl: 'https://wa.me/6281234567895?text=Assalamualaikum%2C%20saya%20ingin%20bertanya%20tentang%20Lomba%20Hadroh%20Milad%2031%20MTsN%206%20Tulungagung',
      quickSteps: [
        'Siapkan daftar anggota tim (8–12 siswa dari sekolah/madrasah yang sama).',
        'Tentukan 1 lagu sholawat wajib dan 1 lagu sholawat pilihan berbahasa Arab.',
        'Lakukan pendaftaran tim melalui Google Form resmi sebelum kuota penuh.',
        'Perwakilan pembina wajib hadir pada Technical Meeting untuk pengundian tampil.',
      ],
    },
    juknis: {
      documentCode: 'JUKNIS-HDR-31/2026',
      lastUpdated: 'Revisi 1.0 · Februari 2026',
      generalRules: [
        {
          title: 'Persyaratan Grup & Anggota',
          items: [
            'Setiap grup beranggotakan 8 hingga 12 personil siswa/siswi aktif tingkat SD/MI sederajat.',
            'Setiap madrasah/sekolah diperbolehkan mendaftarkan maksimal 2 (dua) tim.',
            'Alat musik yang digunakan adalah alat hadroh murni/akustik (rebana/terbang, bass, tam, keprak) tanpa alat musik elektrik atau keyboard.',
            'Peralatan hadroh dibawa oleh masing-masing grup peserta.',
          ],
        },
        {
          title: 'Teknis Penampilan & Lagu',
          items: [
            'Setiap grup membawakan 2 (dua) lagu sholawat: 1 lagu wajib (Sholawat Badar / Ya Nabi Salam Alaika) dan 1 lagu pilihan bebas berbahasa Arab.',
            'Durasi total penampilan maksimal 10 menit (termasuk salam pembuka, cek posisi, dan penutup).',
            'Lampu hijau menandakan mulai tampil, lampu kuning pada menit ke-8, dan lampu merah menandakan waktu habis.',
            'Kostum tim harus rapi, sopan, dan mencerminkan busana muslim/muslimah yang serasi.',
          ],
        },
      ],
      scoringCriteria: [
        {
          aspect: 'Kualitas Vokal & Harmonisasi Koor',
          weight: '40%',
          description: 'Kemampuan vokal utama, kekompakan backing vocal, ketepatan nada, dan kefasihan syair Arab.',
        },
        {
          aspect: 'Irama Musik & Variasi Pukulan Rebana',
          weight: '35%',
          description: 'Kekompakan tempo antar pemukul rebana, dinamika naik-turun, serta variasi pukulan.',
        },
        {
          aspect: 'Adab, Kekompakan & Penampilan',
          weight: '25%',
          description: 'Keserasian kostum, koreografi duduk/berdiri yang santun, dan penjiwaan sholawat.',
        },
      ],
      prizes: [
        { rank: 'Juara 1', reward: 'Trophy Bergilir & Tetap + Piagam Grup + Uang Pembinaan' },
        { rank: 'Juara 2', reward: 'Trophy Tetap + Piagam Grup + Uang Pembinaan' },
        { rank: 'Juara 3', reward: 'Trophy Tetap + Piagam Grup + Uang Pembinaan' },
        { rank: 'Best Vokal & Best Perkusi', reward: 'Trophy Kategori Khusus + Piagam Penghargaan' },
      ],
    },
    brosur: {
      headline: 'Festival Hadroh Pelajar',
      subheadline: 'Gema Sholawat & Harmoni Rebana Generasi Muda',
      highlights: [
        'Beregu 8–12 Personil Tingkat SD/MI',
        'Kategori Utama & Apresiasi Best Vokal / Perkusi',
        'Trophy, Piagam & Uang Pembinaan',
      ],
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
