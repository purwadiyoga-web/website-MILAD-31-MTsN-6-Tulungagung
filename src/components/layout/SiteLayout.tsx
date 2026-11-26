import React from 'react';
import { Navbar } from './Navbar';
import { Footer } from './Footer';

interface SiteLayoutProps {
  children: React.ReactNode;
  hideNavbar?: boolean;
}

export function SiteLayout({ children, hideNavbar = false }: SiteLayoutProps) {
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

      {!hideNavbar && <Navbar />}

      <main className="relative z-10 flex-1">{children}</main>

      <Footer />
    </div>
  );
}
