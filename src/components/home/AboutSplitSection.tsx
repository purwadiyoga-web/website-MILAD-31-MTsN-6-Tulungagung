import React from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { SITE_CONFIG } from '../../data/siteConfig';

export function AboutSplitSection() {
  return (
    <section
      id="info-milad"
      className="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-16 sm:py-24"
    >
      <div className="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-stretch">
        {/* Left Column: Micro-label + Bold Mint Green Headline + Paragraph */}
        <div className="lg:col-span-5 flex flex-col justify-center text-left">
          <p className="font-heading text-xs font-bold tracking-[0.14em] text-white/80 uppercase mb-3">
            {SITE_CONFIG.eventName}
          </p>
          <h3 className="font-heading font-extrabold text-2xl sm:text-[28px] text-brand-mint uppercase leading-[1.2] tracking-tight mb-5">
            Ajang Kreativitas, Sportivitas dan Syiar Pelajar Berprestasi.
          </h3>
          <p className="text-sm text-brand-lavender leading-[1.8] mb-6">
            Seluruh cabang lomba seni, bahasa, dan keagamaan kini telah memiliki halaman informasi masing-masing lengkap dengan petunjuk teknis (Juknis), brosur resmi, serta tautan pendaftaran Google Form. Khusus KOMPAKBIMA telah dibuka melalui portal pendaftaran Mandiri dan Kolektif (.xlsx).
          </p>

          <div className="flex flex-wrap items-center gap-4">
            <Link
              to="/event/kaligrafi"
              className="inline-flex items-center gap-2 text-xs font-heading font-bold text-white hover:text-brand-mint transition-colors"
            >
              <span>Lihat Juknis Lomba</span>
              <ArrowRight className="w-3.5 h-3.5" />
            </Link>
            <span className="text-white/20" aria-hidden="true">/</span>
            <Link
              to="/kompakbima"
              className="inline-flex items-center gap-2 text-xs font-heading font-bold text-brand-lavender hover:text-brand-mint transition-colors"
            >
              <span>Buka Portal KOMPAKBIMA</span>
              <ArrowRight className="w-3.5 h-3.5" />
            </Link>
          </div>
        </div>

        {/* Right Column: Duotone Architectural Showcase Card (Self-contained CSS + SVG, zero external image failures) */}
        <div className="lg:col-span-7">
          <div className="relative h-full min-h-[280px] sm:min-h-[340px] w-full overflow-hidden rounded-2xl bg-[#3c2473] border border-white/10 shadow-2xl flex flex-col justify-between p-6 sm:p-8">
            {/* Layered Duotone Mesh & Islamic Geometric Arch SVG */}
            <div
              aria-hidden="true"
              className="absolute inset-0 bg-gradient-to-tr from-[#281854] via-[#5b2c86] to-[#93469b] opacity-90"
            />
            <svg
              aria-hidden="true"
              viewBox="0 0 600 380"
              className="absolute inset-0 w-full h-full object-cover opacity-20 text-white"
              fill="none"
              stroke="currentColor"
              strokeWidth="1.2"
            >
              <path d="M80 380V190C80 120 140 70 210 70C280 70 340 120 340 190V380" />
              <path d="M260 380V210C260 140 320 90 390 90C460 90 520 140 520 210V380" />
              <circle cx="300" cy="190" r="110" strokeDasharray="6 6" />
              <circle cx="300" cy="190" r="155" strokeDasharray="3 8" />
              <path d="M0 330H600" />
            </svg>

            {/* Top Header Inside Visual */}
            <div className="relative z-10 flex items-start justify-between gap-4">
              <div>
                <p className="font-heading font-bold text-xs tracking-[0.16em] uppercase text-brand-mint">
                  Edisi {SITE_CONFIG.year}
                </p>
                <p className="font-heading font-extrabold text-xl sm:text-2xl text-white mt-1">
                  31 Tahun Menginspirasi
                </p>
              </div>
              <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-full bg-brand-mint text-brand-darker flex flex-col items-center justify-center shadow-xl shadow-black/30 shrink-0">
                <span className="font-heading font-black text-xl sm:text-2xl leading-none tabular-nums">
                  31
                </span>
                <span className="font-heading font-bold text-[10px] tracking-widest uppercase mt-0.5">
                  THN
                </span>
              </div>
            </div>

            {/* Bottom Summary Points */}
            <div className="relative z-10 pt-8 mt-8 border-t border-white/15 grid grid-cols-1 sm:grid-cols-3 gap-4">
              <div>
                <p className="font-heading font-extrabold text-lg text-white tabular-nums">5 Cabang</p>
                <p className="text-xs text-white/80 mt-0.5">Akademik, Seni, Vokal &amp; Pidato</p>
              </div>
              <div>
                <p className="font-heading font-extrabold text-lg text-brand-mint tabular-nums">KOMPAKBIMA</p>
                <p className="text-xs text-white/80 mt-0.5">Portal Mandiri &amp; Kolektif (.xlsx)</p>
              </div>
              <div>
                <p className="font-heading font-extrabold text-lg text-white">SD / MI</p>
                <p className="text-xs text-white/80 mt-0.5">Terbuka Pelajar Negeri &amp; Swasta</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  );
}
