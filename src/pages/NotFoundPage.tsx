import React from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft } from 'lucide-react';
import { SiteLayout } from '../components/layout/SiteLayout';

export function NotFoundPage() {
  return (
    <SiteLayout>
      <div className="max-w-3xl mx-auto px-4 sm:px-8 py-24 text-center">
        <p className="font-heading text-xs font-bold tracking-[0.16em] uppercase text-brand-mint mb-3">
          Halaman Tidak Ditemukan
        </p>
        <h1 className="font-heading font-black text-3xl sm:text-5xl text-white mb-4">
          Tautan Lomba Tidak Tersedia
        </h1>
        <p className="text-sm sm:text-base text-brand-lavender leading-relaxed max-w-md mx-auto mb-8">
          Halaman yang Anda tuju tidak tersedia atau telah dipindahkan. Silakan kembali ke beranda untuk melihat rangkaian lomba MILAD Ke-31 MTsN 6 Tulungagung.
        </p>
        <Link
          to="/"
          className="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-colors"
        >
          <ArrowLeft className="w-4 h-4" />
          <span>Kembali ke Beranda</span>
        </Link>
      </div>
    </SiteLayout>
  );
}
