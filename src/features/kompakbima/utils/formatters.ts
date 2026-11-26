const BULAN_INDONESIA = [
  'Januari',
  'Februari',
  'Maret',
  'April',
  'Mei',
  'Juni',
  'Juli',
  'Agustus',
  'September',
  'Oktober',
  'November',
  'Desember',
];

export function formatTanggalIndonesia(dateValue: string): string {
  if (!dateValue) return '-';
  const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(dateValue.trim());
  if (!match) return dateValue;
  const year = Number(match[1]);
  const monthIdx = Number(match[2]) - 1;
  const day = Number(match[3]);
  const monthName = BULAN_INDONESIA[monthIdx];
  if (!monthName || !day || !year) return dateValue;
  return `${day} ${monthName} ${year}`;
}

export function formatTtlDisplay(tempatLahir: string, tanggalLahir: string): string {
  const tempat = (tempatLahir || '').trim();
  const tanggal = formatTanggalIndonesia(tanggalLahir);
  if (!tempat && (!tanggal || tanggal === '-')) return '-';
  if (!tempat) return tanggal;
  if (!tanggal || tanggal === '-') return tempat;
  return `${tempat}, ${tanggal}`;
}
