import React from 'react';
import { MadrasahDomeIcon } from '../icons/EventIcons';
import { SITE_CONFIG } from '../../data/siteConfig';
import { Navbar } from '../layout/Navbar';

export function HeroSection() {
  const scrollToEvents = (e: React.MouseEvent<HTMLAnchorElement>) => {
    e.preventDefault();
    const target = document.getElementById('mata-lomba');
    if (target) {
      target.scrollIntoView({ behavior: 'smooth' });
    }
  };

  return (
    <div className="relative z-10 w-full overflow-hidden">
      {/* Layered Deep Violet Architectural Atmospheric Backdrop & Mint Smoke Glow */}
      <div className="absolute inset-0 z-0 pointer-events-none" aria-hidden="true">
        <div
          className="w-full h-full opacity-20"
          style={{
            backgroundImage:
              'radial-gradient(circle at 20% 25%, rgba(165, 152, 199, 0.18) 0%, transparent 45%), radial-gradient(circle at 80% 30%, rgba(40, 208, 138, 0.14) 0%, transparent 40%)',
          }}
        />
        <div className="absolute inset-0 bg-gradient-to-b from-[#1e1338]/85 via-[#241644]/90 to-[#1e1338]" />
        <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/3 w-[280px] sm:w-[460px] h-[220px] sm:h-[320px] bg-brand-mint/25 rounded-full blur-[85px] sm:blur-[110px]" />
      </div>

      {/* Embedded Navbar inside Hero Wrapper for seamless top backdrop */}
      <Navbar />

      {/* Hero Centerpiece */}
      <section
        id="beranda"
        className="relative z-20 max-w-4xl mx-auto px-4 sm:px-8 pt-10 pb-20 sm:pt-16 sm:pb-28 text-center flex flex-col items-center"
      >
        <div className="mb-4 text-white/85">
          <MadrasahDomeIcon className="w-12 h-9 mx-auto" />
        </div>

        <p className="font-heading text-xs font-bold tracking-[0.18em] text-white/90 mb-4">
          {SITE_CONFIG.editionLabel} · {SITE_CONFIG.city} · {SITE_CONFIG.year}
        </p>

        <h1 className="font-heading font-black text-4xl sm:text-6xl md:text-[64px] text-white uppercase leading-[1.06] tracking-[-0.02em] mb-8 drop-shadow-sm max-w-3xl">
          MILAD KE-31
          <br />
          MTsN 6
          <br />
          TULUNGAGUNG.
        </h1>

        <p className="text-sm sm:text-base text-brand-lavender max-w-xl leading-relaxed mb-8">
          Temukan petunjuk teknis (Juknis), brosur resmi, jadwal pelaksanaan, dan tautan pendaftaran untuk setiap cabang lomba MILAD Ke-31.
        </p>

        <a
          href="#mata-lomba"
          onClick={scrollToEvents}
          className="inline-flex items-center justify-center px-8 py-3.5 sm:px-10 sm:py-4 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-[0.12em] uppercase transition-all duration-200 shadow-xl shadow-brand-mint/20 hover:-translate-y-0.5 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
        >
          Rangkaian Lomba
        </a>

        <a
          href="#mata-lomba"
          onClick={scrollToEvents}
          aria-label="Gulir ke daftar mata lomba"
          className="mt-12 sm:mt-16 inline-flex items-center justify-center w-6 h-10 rounded-full border border-white/40 hover:border-brand-mint transition-colors"
        >
          <span className="w-1 h-2 rounded-full bg-white animate-bounce" />
        </a>
      </section>
    </div>
  );
}
