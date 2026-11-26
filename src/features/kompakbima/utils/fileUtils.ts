import type { PaymentProofPayload } from '../types';

const MAX_FILE_BYTES = 2.5 * 1024 * 1024;

export async function readPaymentProofFile(file: File): Promise<PaymentProofPayload> {
  if (
    file.type !== 'image/jpeg' &&
    file.type !== 'image/png' &&
    file.type !== 'application/pdf'
  ) {
    throw new Error('Format file bukti pembayaran harus JPG, PNG, atau PDF.');
  }

  if (file.size > MAX_FILE_BYTES) {
    throw new Error('Ukuran file bukti pembayaran maksimal 2,5 MB.');
  }

  const dataUrl = await new Promise<string>((resolve, reject) => {
    const reader = new FileReader();
    reader.onload = () => {
      if (typeof reader.result === 'string') {
        resolve(reader.result);
      } else {
        reject(new Error('Gagal membaca file.'));
      }
    };
    reader.onerror = () => reject(new Error('Gagal membaca file bukti pembayaran.'));
    reader.readAsDataURL(file);
  });

  return {
    fileName: file.name,
    mimeType: file.type,
    dataUrl,
  };
}
