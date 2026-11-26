import React, { useEffect } from 'react';
import { useLocation } from 'react-router-dom';
import { HeroSection } from '../components/home/HeroSection';
import { EventGridSection } from '../components/home/EventGridSection';
import { AboutSplitSection } from '../components/home/AboutSplitSection';
import { Footer } from '../components/layout/Footer';

export function HomePage() {
  const location = useLocation();

  useEffect(() => {
    if (location.hash) {
      const id = location.hash.replace('#', '');
      const el = document.getElementById(id);
      if (el) {
        setTimeout(() => {
          el.scrollIntoView({ behavior: 'smooth' });
        }, 60);
      }
    } else {
      window.scrollTo({ top: 0 });
    }
  }, [location]);

  return (
    <div className="min-h-screen flex flex-col bg-brand-dark text-white font-body relative overflow-x-hidden">
      {/* Subtle Vertical Editorial Grid Lines */}
      <div
        aria-hidden="true"
        className="fixed inset-0 pointer-events-none z-0 max-w-6xl mx-auto px-4 sm:px-8 flex justify-between"
      >
        <div className="w-px h-full bg-white/[0.04]" />
        <div className="w-px h-full bg-white/[0.04] hidden sm:block" />
        <div className="w-px h-full bg-white/[0.04] hidden md:block" />
        <div className="w-px h-full bg-white/[0.04]" />
      </div>

      <HeroSection />

      <main className="relative z-10 flex-1">
        <EventGridSection />

        {/* Thin Horizontal Divider */}
        <div className="relative z-10 max-w-5xl mx-auto px-4 sm:px-8">
          <div className="w-full h-px bg-white/[0.07]" />
        </div>

        <AboutSplitSection />
      </main>

      <Footer />
    </div>
  );
}
