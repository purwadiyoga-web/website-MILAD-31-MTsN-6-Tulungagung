import React, { useState } from 'react';
import { Link, useLocation, useNavigate } from 'react-router-dom';
import { Menu, X } from 'lucide-react';
import { MadrasahLogoBlob } from '../icons/EventIcons';

export function Navbar() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const location = useLocation();
  const navigate = useNavigate();

  const handleSectionNavigation = (e: React.MouseEvent<HTMLAnchorElement>, sectionId: string) => {
    e.preventDefault();
    setMobileMenuOpen(false);
    if (location.pathname === '/') {
      const element = document.getElementById(sectionId);
      if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
      }
    } else {
      navigate(`/#${sectionId}`);
    }
  };

  const isKompakbima = location.pathname.startsWith('/kompakbima');
  const isHome = location.pathname === '/';

  return (
    <header className="relative z-30 max-w-6xl mx-auto px-4 sm:px-8 pt-5 pb-4">
      <div className="flex items-center justify-between gap-8">
        {/* Zone 1: Single-line Brand Wordmark */}
        <Link
          to="/"
          className="flex items-center gap-3 group whitespace-nowrap shrink-0 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint rounded-lg"
          aria-label="Beranda MILAD Ke-31 MTsN 6 Tulungagung"
        >
          <MadrasahLogoBlob className="w-11 h-11" />
          <span className="font-heading font-extrabold text-sm tracking-tight text-white">
            Milad Ke-31
          </span>
        </Link>

        {/* Zone 2: 5 concise single-line text nav links */}
        <nav className="hidden md:flex items-center gap-7 font-heading text-xs font-semibold tracking-wide">
          <Link
            to="/"
            className={`whitespace-nowrap shrink-0 py-1 border-b-2 transition-colors ${
              isHome
                ? 'text-brand-mint border-brand-mint'
                : 'text-white/80 border-transparent hover:text-white hover:border-white/30'
            }`}
          >
            Beranda
          </Link>
          <a
            href="/#mata-lomba"
            onClick={(e) => handleSectionNavigation(e, 'mata-lomba')}
            className="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors"
          >
            Mata Lomba
          </a>
          <Link
            to="/kompakbima"
            className={`whitespace-nowrap shrink-0 py-1 border-b-2 transition-colors ${
              isKompakbima
                ? 'text-brand-mint border-brand-mint'
                : 'text-white/80 border-transparent hover:text-white hover:border-white/30'
            }`}
          >
            KOMPAKBIMA
          </Link>
          <a
            href="/#info-milad"
            onClick={(e) => handleSectionNavigation(e, 'info-milad')}
            className="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors"
          >
            Tentang Milad
          </a>
          <a
            href="/#kontak"
            onClick={(e) => handleSectionNavigation(e, 'kontak')}
            className="whitespace-nowrap shrink-0 py-1 border-b-2 border-transparent text-white/80 hover:text-white hover:border-white/30 transition-colors"
          >
            Sekretariat
          </a>
        </nav>

        {/* Zone 3: 1 Primary Action + Mobile Menu Trigger */}
        <div className="flex items-center gap-3 shrink-0">
          <a
            href="/#mata-lomba"
            onClick={(e) => handleSectionNavigation(e, 'mata-lomba')}
            className="hidden sm:inline-flex items-center justify-center px-5 py-2.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs tracking-wide whitespace-nowrap shrink-0 transition-colors shadow-lg shadow-brand-mint/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
          >
            Daftar Lomba
          </a>

          <button
            type="button"
            onClick={() => setMobileMenuOpen((prev) => !prev)}
            className="md:hidden inline-flex items-center justify-center w-11 h-11 rounded-lg bg-brand-surface text-white hover:text-brand-mint transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
            aria-label={mobileMenuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'}
            aria-expanded={mobileMenuOpen}
          >
            {mobileMenuOpen ? <X className="w-5 h-5" /> : <Menu className="w-5 h-5" />}
          </button>
        </div>
      </div>

      {/* Mobile Navigation Drawer */}
      {mobileMenuOpen && (
        <nav
          aria-label="Navigasi seluler"
          className="md:hidden mt-4 p-4 rounded-xl bg-brand-surface border border-white/10 flex flex-col gap-2"
        >
          <Link
            to="/"
            onClick={() => setMobileMenuOpen(false)}
            className="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5"
          >
            Beranda
          </Link>
          <a
            href="/#mata-lomba"
            onClick={(e) => handleSectionNavigation(e, 'mata-lomba')}
            className="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5"
          >
            Mata Lomba
          </a>
          <Link
            to="/kompakbima"
            onClick={() => setMobileMenuOpen(false)}
            className="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-brand-mint hover:bg-white/5"
          >
            KOMPAKBIMA
          </Link>
          <a
            href="/#info-milad"
            onClick={(e) => handleSectionNavigation(e, 'info-milad')}
            className="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5"
          >
            Tentang Milad
          </a>
          <a
            href="/#kontak"
            onClick={(e) => handleSectionNavigation(e, 'kontak')}
            className="px-3 py-2.5 rounded-lg font-heading text-sm font-semibold text-white hover:bg-white/5"
          >
            Sekretariat
          </a>
          <a
            href="/#mata-lomba"
            onClick={(e) => handleSectionNavigation(e, 'mata-lomba')}
            className="mt-2 inline-flex items-center justify-center px-5 py-3 rounded-full bg-brand-mint text-brand-darker font-heading font-bold text-xs tracking-wide"
          >
            Daftar Lomba
          </a>
        </nav>
      )}
    </header>
  );
}
