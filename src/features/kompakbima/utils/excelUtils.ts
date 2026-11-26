import * as XLSX from 'xlsx';
import type {
  AdminParticipantView,
  KompakbimaParticipantPublic,
  ParticipantBiodataInput,
  RankingRowInput,
  TestCredentialRowInput,
} from '../types';

function normalizeKey(key: string): string {
  return key.toLowerCase().replace(/[^a-z0-9]/g, '');
}

function getField(row: Record<string, unknown>, candidates: string[]): string {
  const entries = Object.entries(row);
  for (const [rawKey, rawVal] of entries) {
    const norm = normalizeKey(rawKey);
    if (candidates.some((c) => norm === c || norm.includes(c))) {
      if (rawVal === undefined || rawVal === null) return '';
      return String(rawVal).trim();
    }
  }
  return '';
}

function getRawField(row: Record<string, unknown>, candidates: string[]): unknown {
  const entries = Object.entries(row);
  for (const [rawKey, rawVal] of entries) {
    const norm = normalizeKey(rawKey);
    if (candidates.some((c) => norm === c || norm.includes(c))) {
      return rawVal;
    }
  }
  return '';
}

function normalizeExcelDate(rawVal: unknown): string {
  if (rawVal === undefined || rawVal === null || rawVal === '') return '';

  if (typeof rawVal === 'number' && Number.isFinite(rawVal)) {
    const parsed = XLSX.SSF.parse_date_code(rawVal);
    if (parsed && parsed.y && parsed.m && parsed.d) {
      return `${String(parsed.y).padStart(4, '0')}-${String(parsed.m).padStart(2, '0')}-${String(
        parsed.d
      ).padStart(2, '0')}`;
    }
  }

  if (rawVal instanceof Date && !Number.isNaN(rawVal.getTime())) {
    return rawVal.toISOString().slice(0, 10);
  }

  const str = String(rawVal).trim();
  const isoMatch = /^(\d{4})[-/](\d{1,2})[-/](\d{1,2})$/.exec(str);
  if (isoMatch) {
    const y = isoMatch[1];
    const m = isoMatch[2].padStart(2, '0');
    const d = isoMatch[3].padStart(2, '0');
    return `${y}-${m}-${d}`;
  }

  const dmyMatch = /^(\d{1,2})[-/](\d{1,2})[-/](\d{4})$/.exec(str);
  if (dmyMatch) {
    const d = dmyMatch[1].padStart(2, '0');
    const m = dmyMatch[2].padStart(2, '0');
    const y = dmyMatch[3];
    return `${y}-${m}-${d}`;
  }

  return '';
}

export function downloadKolektifTemplate(): void {
  const headers = [
    [
      'Nama',
      'Alamat',
      'Tempat Lahir',
      'Tanggal Lahir (YYYY-MM-DD)',
      'Asal Sekolah',
      'Nama Orang Tua / Guru Penanggung Jawab',
      'No. HP Orang Tua / Guru Penanggung Jawab',
    ],
    [
      'Contoh: Ahmad Fauzan (Hapus baris ini sebelum unggah)',
      'Jl. Melati No. 12, Karangrejo, Tulungagung',
      'Tulungagung',
      '2014-05-14',
      'MI Darul Huda Karangrejo',
      'Budi Santoso, S.Pd.',
      '081234567890',
    ],
  ];
  const worksheet = XLSX.utils.aoa_to_sheet(headers);
  worksheet['!cols'] = [
    { wch: 30 },
    { wch: 34 },
    { wch: 20 },
    { wch: 24 },
    { wch: 28 },
    { wch: 34 },
    { wch: 28 },
  ];
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Peserta Kolektif');
  XLSX.writeFile(workbook, 'Template_Pendaftaran_Kolektif_KOMPAKBIMA_2027.xlsx');
}

export async function parseKolektifExcel(
  file: File,
  fallbackSchool?: string,
  fallbackGuardian?: string,
  fallbackPhone?: string
): Promise<{ rows: ParticipantBiodataInput[]; errors: string[] }> {
  const buffer = await file.arrayBuffer();
  const workbook = XLSX.read(buffer, { type: 'array' });
  const firstSheet = workbook.SheetNames[0];
  if (!firstSheet) {
    return { rows: [], errors: ['File .xlsx tidak memiliki sheet data.'] };
  }

  const sheet = workbook.Sheets[firstSheet];
  const rawJson = XLSX.utils.sheet_to_json<Record<string, unknown>>(sheet, { defval: '' });

  const rows: ParticipantBiodataInput[] = [];
  const errors: string[] = [];

  rawJson.forEach((rawRow, idx) => {
    const nama = getField(rawRow, ['nama', 'namapeserta', 'namalengkap']);
    if (!nama || nama.toLowerCase().startsWith('contoh:')) {
      return;
    }

    const alamat = getField(rawRow, ['alamat', 'alamatrumah']);
    const tempatLahir = getField(rawRow, ['tempatlahir', 'kotalahir']);
    const rawTanggal = getRawField(rawRow, ['tanggallahir', 'tgllahir']);
    const tanggalLahir = normalizeExcelDate(rawTanggal);
    const asalSekolah = getField(rawRow, ['asalsekolah', 'sekolah', 'madrasah']) || fallbackSchool || '';
    const namaPenanggungJawab =
      getField(rawRow, [
        'namaorangtuagurupenanggungjawab',
        'penanggungjawab',
        'namaorangtua',
        'namaguru',
        'wali',
      ]) ||
      fallbackGuardian ||
      '';
    const noHpPenanggungJawab =
      getField(rawRow, [
        'nohp',
        'nohporangtuagurupenanggungjawab',
        'telepon',
        'whatsapp',
        'hp',
      ]) ||
      fallbackPhone ||
      '';

    const rowNum = idx + 2;
    if (
      !alamat ||
      !tempatLahir ||
      !tanggalLahir ||
      !asalSekolah ||
      !namaPenanggungJawab ||
      !noHpPenanggungJawab
    ) {
      errors.push(
        `Baris Excel ke-${rowNum} (${nama}): ada kolom wajib yang kosong atau format Tanggal Lahir belum YYYY-MM-DD (Contoh: 2014-05-14).`
      );
      return;
    }

    rows.push({
      nama,
      alamat,
      tempatLahir,
      tanggalLahir,
      asalSekolah,
      namaPenanggungJawab,
      noHpPenanggungJawab,
    });
  });

  if (rows.length === 0 && errors.length === 0) {
    errors.push('Tidak ditemukan baris data peserta yang valid di dalam file .xlsx.');
  }

  return { rows, errors };
}

export function downloadTestCredentialsTemplate(participants: KompakbimaParticipantPublic[]): void {
  const data = participants.map((p) => ({
    registration_code: p.registrationCode,
    nama: p.nama,
    asal_sekolah: p.asalSekolah,
    status_pembayaran: p.paymentStatus,
    nomor_tes: p.nomorTes ?? '',
    test_username: p.testUsername ?? '',
    test_password: p.testPassword ?? '',
  }));

  const rows =
    data.length > 0
      ? data
      : [
          {
            registration_code: 'KPB-2027-0001',
            nama: 'Contoh Nama Peserta',
            asal_sekolah: 'MI Contoh',
            status_pembayaran: 'lunas',
            nomor_tes: '27-001',
            test_username: 'tes27001',
            test_password: 'PASS1234',
          },
        ];

  const worksheet = XLSX.utils.json_to_sheet(rows);
  worksheet['!cols'] = [
    { wch: 18 },
    { wch: 26 },
    { wch: 24 },
    { wch: 20 },
    { wch: 16 },
    { wch: 18 },
    { wch: 18 },
  ];
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Kredensial Tes');
  XLSX.writeFile(workbook, 'Template_Kredensial_Tes_KOMPAKBIMA_2027.xlsx');
}

export async function parseTestCredentialsExcel(file: File): Promise<TestCredentialRowInput[]> {
  const buffer = await file.arrayBuffer();
  const workbook = XLSX.read(buffer, { type: 'array' });
  const sheet = workbook.Sheets[workbook.SheetNames[0]];
  if (!sheet) return [];

  const rawJson = XLSX.utils.sheet_to_json<Record<string, unknown>>(sheet, { defval: '' });
  const result: TestCredentialRowInput[] = [];

  for (const row of rawJson) {
    const registrationCode = getField(row, ['registrationcode', 'kodependaftaran', 'kode']);
    const nomorTes = getField(row, ['nomortes', 'notes', 'noujian']);
    const testUsername = getField(row, ['testusername', 'usernametes', 'userujian']);
    const testPassword = getField(row, ['testpassword', 'passwordtes', 'passujian']);
    if (!registrationCode) continue;
    result.push({
      registrationCode,
      nomorTes,
      testUsername,
      testPassword,
    });
  }
  return result;
}

export function downloadRankingsTemplate(participants: KompakbimaParticipantPublic[]): void {
  const data = participants.map((p) => ({
    registration_code: p.registrationCode,
    nama: p.nama,
    asal_sekolah: p.asalSekolah,
    nomor_tes: p.nomorTes ?? '',
    peringkat: p.peringkat ?? '',
    skor_akhir: p.skorAkhir ?? '',
    golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK',
  }));

  const rows =
    data.length > 0
      ? data
      : [
          {
            registration_code: 'KPB-2027-0001',
            nama: 'Contoh Nama Peserta',
            asal_sekolah: 'MI Contoh',
            nomor_tes: '27-001',
            peringkat: 1,
            skor_akhir: 95.5,
            golden_ticket: 'YA',
          },
        ];

  const worksheet = XLSX.utils.json_to_sheet(rows);
  worksheet['!cols'] = [
    { wch: 18 },
    { wch: 26 },
    { wch: 24 },
    { wch: 16 },
    { wch: 12 },
    { wch: 12 },
    { wch: 16 },
  ];
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Peringkat');
  XLSX.writeFile(workbook, 'Template_Peringkat_KOMPAKBIMA_2027.xlsx');
}

export async function parseRankingsExcel(file: File): Promise<RankingRowInput[]> {
  const buffer = await file.arrayBuffer();
  const workbook = XLSX.read(buffer, { type: 'array' });
  const sheet = workbook.Sheets[workbook.SheetNames[0]];
  if (!sheet) return [];

  const rawJson = XLSX.utils.sheet_to_json<Record<string, unknown>>(sheet, { defval: '' });
  const result: RankingRowInput[] = [];

  for (const row of rawJson) {
    const registrationCode = getField(row, ['registrationcode', 'kodependaftaran', 'kode']);
    const rankStr = getField(row, ['peringkat', 'rank', 'juara']);
    const scoreStr = getField(row, ['skorakhir', 'nilai', 'skor']);
    const goldenStr = getField(row, ['goldenticket', 'golden', 'tiket']).toUpperCase();

    if (!registrationCode) continue;
    const peringkat = Number(rankStr);
    const skorAkhir = scoreStr !== '' ? Number(scoreStr) : null;
    const goldenTicket =
      goldenStr === 'YA' ||
      goldenStr === 'YES' ||
      goldenStr === 'TRUE' ||
      goldenStr === '1' ||
      (Number.isFinite(peringkat) && peringkat >= 1 && peringkat <= 200 && goldenStr === '');

    result.push({
      registrationCode,
      peringkat: Number.isFinite(peringkat) ? peringkat : 0,
      skorAkhir: skorAkhir !== null && Number.isFinite(skorAkhir) ? skorAkhir : null,
      goldenTicket,
    });
  }
  return result;
}

export function exportAllParticipantsExcel(
  participants: (KompakbimaParticipantPublic | AdminParticipantView)[]
): void {
  const rows = participants.map((p) => ({
    registration_code: p.registrationCode,
    jenis: p.registrationType,
    portal_username: p.portalUsername,
    portal_password: 'portalPassword' in p ? p.portalPassword ?? '' : '',
    nama: p.nama,
    alamat: p.alamat,
    tempat_lahir: p.tempatLahir,
    tanggal_lahir: p.tanggalLahir,
    asal_sekolah: p.asalSekolah,
    penanggung_jawab: p.namaPenanggungJawab,
    no_hp_penanggung_jawab: p.noHpPenanggungJawab,
    bukti_bayar_diunggah: p.hasPaymentProof ? 'YA' : 'BELUM',
    status_pembayaran: p.paymentStatus,
    status_verifikasi: p.verificationStatus,
    nomor_tes: p.nomorTes ?? '',
    test_username: p.testUsername ?? '',
    test_password: p.testPassword ?? '',
    peringkat: p.peringkat ?? '',
    skor_akhir: p.skorAkhir ?? '',
    golden_ticket: p.goldenTicket ? 'YA' : 'TIDAK',
  }));

  const worksheet = XLSX.utils.json_to_sheet(rows);
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Data KOMPAKBIMA PPDB');
  XLSX.writeFile(workbook, 'Ekspor_Data_KOMPAKBIMA_2027_PPDB.xlsx');
}

export function downloadCollectiveAccountsExcel(
  receipts: {
    participant: KompakbimaParticipantPublic;
    initialPortalPassword: string;
  }[],
  schoolName: string
): void {
  const rows = receipts.map((item, idx) => ({
    no: idx + 1,
    nomor_pendaftaran: item.participant.registrationCode,
    nama_peserta: item.participant.nama,
    asal_sekolah: item.participant.asalSekolah,
    username_portal: item.participant.portalUsername,
    password_portal: item.initialPortalPassword,
  }));

  const worksheet = XLSX.utils.json_to_sheet(rows);
  worksheet['!cols'] = [
    { wch: 6 },
    { wch: 18 },
    { wch: 28 },
    { wch: 26 },
    { wch: 18 },
    { wch: 18 },
  ];
  const workbook = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(workbook, worksheet, 'Akun Peserta Kolektif');
  const safeSchool = schoolName.replace(/[^a-zA-Z0-9]/g, '_') || 'Sekolah';
  XLSX.writeFile(workbook, `Akun_Peserta_Kolektif_${safeSchool}.xlsx`);
}
