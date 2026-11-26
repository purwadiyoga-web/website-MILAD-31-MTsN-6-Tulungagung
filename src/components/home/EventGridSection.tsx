import React from 'react';
import { Link } from 'react-router-dom';
import { ArrowRight } from 'lucide-react';
import { CompetitionEvent } from '../../types/event';
import { getAllEvents } from '../../data/events';
import { EventLineArtIcon } from '../icons/EventIcons';

function EventGridItem({ event }: { event: CompetitionEvent }) {
  const isComingSoon = event.status === 'coming-soon';

  return (
    <Link
      to={event.routePath}
      className="flex flex-col items-center text-center group rounded-2xl p-4 -m-2 transition-colors hover:bg-white/[0.025] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
    >
      <div className="w-20 h-20 mb-5 flex items-center justify-center text-white group-hover:text-brand-mint transition-colors duration-200">
        <EventLineArtIcon iconKey={event.iconKey} className="w-16 h-16" />
      </div>

      <p className="text-xs text-brand-mint/90 font-heading font-semibold tracking-wide mb-1.5">
        {isComingSoon ? 'Segera Hadir · Portal Khusus' : `${event.level} · ${event.format}`}
      </p>

      <h2 className="font-heading font-bold text-lg text-white mb-2.5 tracking-tight group-hover:text-brand-mint transition-colors">
        {event.title}
      </h2>

      <p className="text-[13px] text-brand-lavender leading-[1.75] max-w-[280px] mb-5">
        {event.summary}
      </p>

      <div className="mt-auto inline-flex items-center gap-2.5 text-xs font-heading font-bold tracking-wide text-white/85 group-hover:text-brand-mint transition-colors">
        <span>{isComingSoon ? 'Info Portal KOMPAKBIMA' : 'Juknis, Brosur & Daftar'}</span>
        <span className="inline-flex items-center justify-center w-9 h-9 rounded-full bg-brand-surface text-white/90 group-hover:bg-brand-mint group-hover:text-brand-darker transition-colors duration-200">
          <ArrowRight className="w-4 h-4" />
        </span>
      </div>
    </Link>
  );
}

export function EventGridSection() {
  const events = getAllEvents();
  const topRowEvents = events.slice(0, 3);
  const bottomRowEvents = events.slice(3);

  return (
    <section
      id="mata-lomba"
      className="relative z-10 max-w-5xl mx-auto px-4 sm:px-8 py-14 sm:py-20"
    >
      <div className="text-center max-w-2xl mx-auto mb-14">
        <p className="font-heading text-xs font-bold tracking-[0.16em] uppercase text-brand-mint mb-2">
          Cabang Kompetisi
        </p>
        <h2 className="font-heading font-extrabold text-2xl sm:text-3xl text-white tracking-tight">
          Pilih Mata Lomba MILAD Ke-31
        </h2>
      </div>

      {/* Row 1: 3 Columns */}
      <div className="grid grid-cols-1 md:grid-cols-3 gap-12 sm:gap-10">
        {topRowEvents.map((event) => (
          <EventGridItem key={event.id} event={event} />
        ))}
      </div>

      {/* Row 2: Centered 2 Columns (scalable if more events are added later) */}
      {bottomRowEvents.length > 0 && (
        <div
          className={`grid grid-cols-1 ${
            bottomRowEvents.length === 2
              ? 'md:grid-cols-2 max-w-3xl'
              : 'md:grid-cols-3 max-w-5xl'
          } gap-12 sm:gap-10 mx-auto mt-14 sm:mt-16`}
        >
          {bottomRowEvents.map((event) => (
            <EventGridItem key={event.id} event={event} />
          ))}
        </div>
      )}
    </section>
  );
}
