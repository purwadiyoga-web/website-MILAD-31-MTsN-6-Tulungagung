import React from 'react';
import { Link } from 'react-router-dom';
import { SITE_CONFIG } from '../../data/siteConfig';
import { getAllEvents } from '../../data/events';

export function Footer() {
  const events = getAllEvents();

  return (
    <footer
      id="kontak"
      className="relative z-10 border-t border-white/[0.07] bg-brand-darker/80 pt-12 pb-8 px-4 sm:px-8"
    >
      <div className="max-w-5xl mx-auto">
        <div className="grid grid-cols-1 md:grid-cols-12 gap-10 pb-10 border-b border-white/[0.06]">
          <div className="md:col-span-5">
            <h4 className="font-heading font-extrabold text-sm text-white tracking-wide mb-3">
              {SITE_CONFIG.eventName}
            </h4>
            <p className="text-sm text-brand-lavender leading-relaxed max-w-sm">
              {SITE_CONFIG.websiteNote}. Diselenggarakan sebagai wadah kreativitas, prestasi akademik, dan syiar pelajar Islami di Tulungagung dan sekitarnya.
            </p>
          </div>

          <div className="md:col-span-4">
            <h4 className="font-heading font-bold text-xs uppercase tracking-wider text-white/90 mb-3">
              Cabang Lomba
            </h4>
            <ul className="space-y-2 text-sm">
              {events.map((event) => (
                <li key={event.id}>
                  <Link
                    to={event.routePath}
                    className="text-brand-lavender hover:text-brand-mint transition-colors inline-flex items-center gap-2"
                  >
                    <span>{event.title}</span>
                    {event.isStandalonePortal && (
                      <span className="text-xs text-brand-mint/80">
                        {event.status === 'coming-soon' ? '· Segera Hadir' : '· Portal Khusus'}
                      </span>
                    )}
                  </Link>
                </li>
              ))}
            </ul>
          </div>

          <div className="md:col-span-3">
            <h4 className="font-heading font-bold text-xs uppercase tracking-wider text-white/90 mb-3">
              Sekretariat Panitia
            </h4>
            <address className="not-italic space-y-2 text-sm text-brand-lavender">
              <p>{SITE_CONFIG.address}</p>
              <p className="tabular-nums">Telp/WA: {SITE_CONFIG.secretariatPhone}</p>
              <p>Email: {SITE_CONFIG.secretariatEmail}</p>
              <p>Instagram: {SITE_CONFIG.instagramHandle}</p>
            </address>
          </div>
        </div>

        <div className="pt-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-brand-lavender/75">
          <p className="font-heading font-semibold tracking-wide">
            &copy; {SITE_CONFIG.year} Panitia MILAD Ke-31 {SITE_CONFIG.schoolName}
          </p>
          <p className="font-heading font-semibold text-brand-mint">
            {SITE_CONFIG.city}
          </p>
        </div>
      </div>
    </footer>
  );
}
