import React, { useEffect, useState } from 'react';
import { Download, Maximize2, Printer, X } from 'lucide-react';
import { CompetitionEvent } from '../../types/event';
import { SITE_CONFIG } from '../../data/siteConfig';
import { EventLineArtIcon, MadrasahLogoBlob } from '../icons/EventIcons';

interface BrochureCardProps {
  event: CompetitionEvent;
}

function PosterArtwork({ event, isModal = false }: { event: CompetitionEvent; isModal?: boolean }) {
  if (event.brosur.imageUrl) {
    return (
      <div className="w-full h-full bg-brand-darker flex items-center justify-center">
        <img
          src={event.brosur.imageUrl}
          alt={`Brosur resmi ${event.title} ${SITE_CONFIG.eventName}`}
          referrerPolicy="no-referrer"
          className={`w-full h-full object-contain ${isModal ? 'max-h-[85vh]' : ''}`}
        />
      </div>
    );
  }

  return (
    <div
      className={`relative w-full h-full bg-gradient-to-br ${event.brosur.accentGradient} p-6 sm:p-7 flex flex-col justify-between text-white overflow-hidden`}
    >
      {/* Decorative Geometric Background Lines */}
      <svg
        aria-hidden="true"
        viewBox="0 0 400 520"
        className="absolute inset-0 w-full h-full opacity-15 pointer-events-none"
        fill="none"
        stroke="currentColor"
        strokeWidth="1"
      >
        <circle cx="320" cy="90" r="120" strokeDasharray="5 5" />
        <circle cx="60" cy="430" r="140" />
        <path d="M0 120H400M0 400H400" strokeOpacity="0.4" />
      </svg>

      {/* Poster Top */}
      <div className="relative z-10 flex items-center justify-between gap-3">
        <div className="flex items-center gap-2.5">
          <MadrasahLogoBlob className="w-9 h-9" />
          <div className="text-left">
            <p className="font-heading font-bold text-[10px] tracking-[0.14em] uppercase text-brand-mint">
              {SITE_CONFIG.editionLabel}
            </p>
            <p className="font-heading font-bold text-xs text-white">
              {SITE_CONFIG.schoolName}
            </p>
          </div>
        </div>
        <span className="font-heading font-bold text-xs text-white/80 tabular-nums">
          {SITE_CONFIG.year}
        </span>
      </div>

      {/* Poster Center */}
      <div className="relative z-10 my-auto py-6 flex flex-col items-center text-center">
        <div className="w-20 h-20 rounded-2xl bg-white/[0.06] border border-white/15 flex items-center justify-center text-brand-mint mb-4">
          <EventLineArtIcon iconKey={event.iconKey} className="w-14 h-14" />
        </div>
        <p className="font-heading text-[11px] font-bold tracking-[0.14em] uppercase text-brand-mint mb-1.5">
          {event.level} · {event.format}
        </p>
        <h4 className="font-heading font-black text-2xl sm:text-[26px] leading-tight uppercase tracking-tight text-white mb-2">
          {event.brosur.headline}
        </h4>
        <p className="text-xs text-white/85 max-w-[260px] leading-relaxed mb-5">
          {event.brosur.subheadline}
        </p>

        <ul className="w-full space-y-1.5 text-left bg-brand-darker/50 border border-white/10 rounded-xl p-3.5 text-xs">
          {event.brosur.highlights.map((item) => (
            <li key={item} className="flex items-start gap-2 text-white/90">
              <span className="text-brand-mint font-bold mt-0.5" aria-hidden="true">
                •
              </span>
              <span>{item}</span>
            </li>
          ))}
        </ul>
      </div>

      {/* Poster Footer */}
      <div className="relative z-10 pt-3 border-t border-white/15 flex items-center justify-between gap-2 text-[11px] text-white/85">
        <span className="truncate">{event.schedule.competitionDate}</span>
        <span className="font-heading font-bold text-brand-mint shrink-0">RESMI</span>
      </div>
    </div>
  );
}

export function BrochureCard({ event }: BrochureCardProps) {
  const [isLightboxOpen, setIsLightboxOpen] = useState(false);

  useEffect(() => {
    if (!isLightboxOpen) return;
    const handleKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') {
        setIsLightboxOpen(false);
      }
    };
    window.addEventListener('keydown', handleKeyDown);
    return () => window.removeEventListener('keydown', handleKeyDown);
  }, [isLightboxOpen]);

  const hasImageFile = Boolean(event.brosur.imageUrl);

  return (
    <>
      <div className="rounded-2xl bg-brand-surface/70 border border-white/10 p-5 print-surface">
        <div className="flex items-center justify-between gap-3 mb-4">
          <div>
            <p className="font-heading font-bold text-xs uppercase tracking-wider text-brand-mint">
              Brosur Resmi
            </p>
            <h3 className="font-heading font-bold text-base text-white print-text-dark">
              Poster Informasi {event.shortTitle}
            </h3>
          </div>
          <button
            type="button"
            onClick={() => setIsLightboxOpen(true)}
            className="no-print inline-flex items-center justify-center w-10 h-10 rounded-lg bg-white/5 hover:bg-white/10 text-white hover:text-brand-mint transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
            aria-label="Perbesar tampilan brosur"
          >
            <Maximize2 className="w-4 h-4" />
          </button>
        </div>

        {/* Brochure Frame (9:16 for uploaded vertical poster, 3:4 for generated digital poster) */}
        <div
          onClick={() => setIsLightboxOpen(true)}
          role="button"
          tabIndex={0}
          onKeyDown={(e) => {
            if (e.key === 'Enter' || e.key === ' ') {
              e.preventDefault();
              setIsLightboxOpen(true);
            }
          }}
          aria-label={`Lihat ukuran penuh brosur ${event.title}`}
          className={`${
            hasImageFile ? 'aspect-[9/16]' : 'aspect-[3/4]'
          } w-full rounded-xl overflow-hidden border border-white/15 cursor-pointer group transition-transform duration-200 hover:scale-[1.01] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint`}
        >
          <PosterArtwork event={event} />
        </div>

        <div className="no-print mt-4 flex flex-wrap items-center gap-3">
          <button
            type="button"
            onClick={() => setIsLightboxOpen(true)}
            className="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-heading font-bold text-white transition-colors whitespace-nowrap"
          >
            <Maximize2 className="w-3.5 h-3.5" />
            <span>Lihat Penuh</span>
          </button>

          {event.brosur.downloadUrl ? (
            <a
              href={event.brosur.downloadUrl}
              download={`Brosur-${event.slug}-Milad-31-MTsN-6-Tulungagung.jpeg`}
              className="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-heading font-bold transition-colors whitespace-nowrap"
            >
              <Download className="w-3.5 h-3.5" />
              <span>Unduh Brosur</span>
            </a>
          ) : (
            <button
              type="button"
              onClick={() => window.print()}
              className="flex-1 inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker text-xs font-heading font-bold transition-colors whitespace-nowrap"
            >
              <Printer className="w-3.5 h-3.5" />
              <span>Simpan / Cetak</span>
            </button>
          )}
        </div>
      </div>

      {/* Lightbox Modal */}
      {isLightboxOpen && (
        <div
          className="no-print fixed inset-0 z-50 bg-black/85 backdrop-blur-sm flex items-center justify-center p-4"
          onClick={() => setIsLightboxOpen(false)}
          role="dialog"
          aria-modal="true"
          aria-label={`Pratinjau Brosur ${event.title}`}
        >
          <div
            className={`relative w-full ${
              hasImageFile ? 'max-w-lg max-h-[90vh]' : 'max-w-md aspect-[3/4]'
            } rounded-2xl overflow-hidden shadow-2xl border border-white/20 bg-brand-darker`}
            onClick={(e) => e.stopPropagation()}
          >
            <button
              type="button"
              onClick={() => setIsLightboxOpen(false)}
              className="absolute top-3 right-3 z-20 inline-flex items-center justify-center w-10 h-10 rounded-full bg-brand-darker/85 text-white hover:text-brand-mint transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
              aria-label="Tutup pratinjau brosur"
            >
              <X className="w-5 h-5" />
            </button>
            <PosterArtwork event={event} isModal />
          </div>
        </div>
      )}
    </>
  );
}
