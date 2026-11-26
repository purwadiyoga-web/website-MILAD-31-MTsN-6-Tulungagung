import React, { useEffect } from 'react';
import { Link } from 'react-router-dom';
import { ArrowLeft, ArrowRight, BookOpen, ShieldCheck, UserPlus } from 'lucide-react';
import { SiteLayout } from '../../components/layout/SiteLayout';
import { EventLineArtIcon } from '../../components/icons/EventIcons';
import { getEventBySlug, getStandardEvents } from '../../data/events';

/**
 * MODUL KHUSUS KOMPAKBIMA (/kompakbima)
 * ---------------------------------------------------------------------------
 * Ditempatkan terisolasi di src/features/kompakbima/ agar mudah dikembangkan
 * menjadi portal registrasi akun, login peserta, kartu peserta digital,
 * hingga dashboard lomba mandiri tanpa mengganggu halaman lomba reguler.
 */
export function KompakbimaComingSoonPage() {
  const kompakbima = getEventBySlug('kompakbima');
  const openEvents = getStandardEvents();

  useEffect(() => {
    window.scrollTo({ top: 0 });
  }, []);

  const subjects = [
    { name: 'Bahasa Indonesia', desc: 'Literasi teks, pemahaman bacaan, dan kebahasaan.' },
    { name: 'IPAS', desc: 'Penalaran sains alam dan sosial terapan tingkat SD/MI.' },
    { name: 'Matematika', desc: 'Logika numerik, pemecahan masalah, dan geometri.' },
    { name: 'Pendidikan Agama', desc: 'Wawasan keislaman, akhlak, fikih, dan sejarah Islam.' },
  ];

  const upcomingPortalModules = [
    {
      icon: UserPlus,
      title: 'Registrasi Akun Peserta & Lembaga',
      desc: 'Pendaftaran akun mandiri bagi siswa atau guru pembina untuk mengelola data peserta dari tiap SD/MI.',
    },
    {
      icon: ShieldCheck,
      title: 'Verifikasi & Kartu Peserta Digital',
      desc: 'Validasi berkas secara online disertai penerbitan nomor dan kartu peserta resmi secara otomatis.',
    },
    {
      icon: BookOpen,
      title: 'Informasi Teknis & Jadwal Sesi',
      desc: 'Pengaturan ruang ujian, pengumuman hasil seleksi, dan akses informasi khusus peserta KOMPAKBIMA.',
    },
  ];

  return (
    <SiteLayout>
      <div className="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        {/* Breadcrumb */}
        <nav aria-label="Breadcrumb" className="mb-8">
          <ol className="flex items-center gap-2 text-xs text-brand-lavender">
            <li>
              <Link to="/" className="hover:text-brand-mint transition-colors inline-flex items-center gap-1.5">
                <ArrowLeft className="w-3.5 h-3.5" />
                <span>Beranda</span>
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li className="text-white font-semibold" aria-current="page">
              KOMPAKBIMA
            </li>
          </ol>
        </nav>

        {/* Hero Banner Coming Soon */}
        <section className="relative overflow-hidden rounded-2xl bg-brand-surface/80 border border-white/10 p-8 sm:p-12">
          <div
            aria-hidden="true"
            className="absolute -top-24 -right-24 w-72 h-72 rounded-full bg-brand-mint/20 blur-[90px] pointer-events-none"
          />

          <div className="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-10">
            <div className="max-w-2xl">
              <p className="font-heading text-xs font-bold tracking-[0.16em] uppercase text-brand-mint mb-3">
                Segera Hadir · Portal Khusus Peserta (/kompakbima)
              </p>

              <h1 className="font-heading font-black text-3xl sm:text-5xl text-white uppercase tracking-tight leading-[1.08] mb-5">
                Portal KOMPAKBIMA
                <br />
                Dalam Persiapan.
              </h1>

              <p className="text-sm sm:text-base text-brand-lavender leading-relaxed mb-8">
                {kompakbima?.description ??
                  'KOMPAKBIMA (Kompetensi Akademik Bahasa Indonesia, IPAS, Matematika, dan Pendidikan Agama) sedang disiapkan sebagai sistem portal tersendiri lengkap dengan fitur registrasi akun peserta dan pengelolaan kompetisi terpadu.'}
              </p>

              <div className="flex flex-wrap items-center gap-4">
                <Link
                  to="/#mata-lomba"
                  className="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-colors shadow-lg shadow-brand-mint/20"
                >
                  <span>Lihat Cabang Lomba Lain</span>
                  <ArrowRight className="w-4 h-4" />
                </Link>
                {kompakbima && (
                  <a
                    href={kompakbima.registration.whatsappUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center justify-center px-6 py-3.5 rounded-full bg-white/5 hover:bg-white/10 border border-white/15 text-white font-heading font-bold text-xs tracking-wide transition-colors"
                  >
                    Tanya Panitia KOMPAKBIMA
                  </a>
                )}
              </div>
            </div>

            <div className="flex items-center justify-center shrink-0">
              <div className="w-36 h-36 sm:w-44 sm:h-44 rounded-2xl bg-brand-darker/70 border border-white/10 flex flex-col items-center justify-center text-white p-6 text-center">
                <EventLineArtIcon iconKey="kompakbima" className="w-20 h-20 mb-2" />
                <span className="font-heading font-bold text-xs text-brand-mint tracking-wider uppercase">
                  Coming Soon
                </span>
              </div>
            </div>
          </div>
        </section>

        {/* 4 Bidang Uji KOMPAKBIMA */}
        <section className="mt-14">
          <div className="mb-6">
            <p className="font-heading text-xs font-bold tracking-[0.14em] uppercase text-brand-mint mb-1">
              Bidang Kompetisi
            </p>
            <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
              4 Mata Pelajaran Terintegrasi
            </h2>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {subjects.map((subject, idx) => (
              <div
                key={subject.name}
                className="p-5 rounded-xl bg-brand-surface/50 border border-white/10"
              >
                <p className="font-heading font-bold text-xs text-brand-mint mb-2 tabular-nums">
                  {String(idx + 1).padStart(2, '0')}.
                </p>
                <h3 className="font-heading font-bold text-base text-white mb-2">
                  {subject.name}
                </h3>
                <p className="text-xs text-brand-lavender leading-relaxed">
                  {subject.desc}
                </p>
              </div>
            ))}
          </div>
        </section>

        {/* Fitur Portal yang Akan Hadir */}
        <section className="mt-14 pt-12 border-t border-white/10">
          <div className="mb-6">
            <p className="font-heading text-xs font-bold tracking-[0.14em] uppercase text-brand-mint mb-1">
              Pengembangan Portal
            </p>
            <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
              Sistem Khusus yang Sedang Disiapkan
            </h2>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            {upcomingPortalModules.map((mod) => {
              const Icon = mod.icon;
              return (
                <div
                  key={mod.title}
                  className="p-6 rounded-2xl bg-brand-surface/50 border border-white/10"
                >
                  <div className="w-10 h-10 rounded-lg bg-brand-darker/80 border border-white/10 flex items-center justify-center text-brand-mint mb-4">
                    <Icon className="w-5 h-5" />
                  </div>
                  <h3 className="font-heading font-bold text-base text-white mb-2">
                    {mod.title}
                  </h3>
                  <p className="text-sm text-brand-lavender leading-relaxed">
                    {mod.desc}
                  </p>
                </div>
              );
            })}
          </div>
        </section>

        {/* Lomba yang Sudah Dibuka Sekarang */}
        <section className="mt-14 pt-12 border-t border-white/10">
          <div className="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
            <div>
              <p className="font-heading text-xs font-bold tracking-[0.14em] uppercase text-brand-mint mb-1">
                Pendaftaran Sudah Dibuka
              </p>
              <h2 className="font-heading font-extrabold text-xl sm:text-2xl text-white">
                Ikuti Cabang Lomba Lainnya Sekarang
              </h2>
            </div>
            <Link
              to="/"
              className="text-xs font-heading font-bold text-brand-mint hover:underline whitespace-nowrap"
            >
              Kembali ke Beranda
            </Link>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {openEvents.map((event) => (
              <Link
                key={event.id}
                to={event.routePath}
                className="p-5 rounded-xl bg-brand-surface/60 hover:bg-brand-surface border border-white/10 hover:border-brand-mint/40 transition-colors flex flex-col justify-between group"
              >
                <div>
                  <p className="text-xs text-brand-mint font-heading font-semibold mb-1.5">
                    {event.category}
                  </p>
                  <h3 className="font-heading font-bold text-base text-white group-hover:text-brand-mint transition-colors mb-2">
                    {event.title}
                  </h3>
                  <p className="text-xs text-brand-lavender leading-relaxed">
                    {event.schedule.competitionDate}
                  </p>
                </div>
                <div className="mt-4 inline-flex items-center gap-1.5 text-xs font-heading font-bold text-white/90 group-hover:text-brand-mint transition-colors">
                  <span>Juknis &amp; Daftar</span>
                  <ArrowRight className="w-3.5 h-3.5" />
                </div>
              </Link>
            ))}
          </div>
        </section>
      </div>
    </SiteLayout>
  );
}
