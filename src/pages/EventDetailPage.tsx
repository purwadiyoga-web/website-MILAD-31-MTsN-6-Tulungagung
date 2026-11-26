import React, { useEffect, useState } from 'react';
import { Link, Navigate, useParams } from 'react-router-dom';
import {
  ArrowLeft,
  ArrowRight,
  Calendar,
  Check,
  Copy,
  ExternalLink,
  MapPin,
  MessageCircle,
  Users,
} from 'lucide-react';
import { getAllEvents, getEventBySlug } from '../data/events';
import { SiteLayout } from '../components/layout/SiteLayout';
import { EventLineArtIcon } from '../components/icons/EventIcons';
import { JuknisViewer } from '../components/events/JuknisViewer';
import { BrochureCard } from '../components/events/BrochureCard';

export function EventDetailPage() {
  const { slug } = useParams<{ slug: string }>();
  const event = slug ? getEventBySlug(slug) : undefined;
  const [copiedLink, setCopiedLink] = useState(false);

  useEffect(() => {
    window.scrollTo({ top: 0 });
  }, [slug]);

  if (!event) {
    return <Navigate to="/" replace />;
  }

  // If someone visits /event/kompakbima, redirect to its standalone portal route /kompakbima
  if (event.isStandalonePortal) {
    return <Navigate to={event.routePath} replace />;
  }

  const otherEvents = getAllEvents().filter((item) => item.slug !== event.slug);

  const handleCopyFormLink = async () => {
    try {
      await navigator.clipboard.writeText(event.registration.googleFormUrl);
      setCopiedLink(true);
      setTimeout(() => setCopiedLink(false), 2500);
    } catch {
      setCopiedLink(false);
    }
  };

  return (
    <SiteLayout>
      <div className="max-w-5xl mx-auto px-4 sm:px-8 pt-6 pb-20">
        {/* Breadcrumb */}
        <nav aria-label="Breadcrumb" className="no-print mb-8">
          <ol className="flex flex-wrap items-center gap-2 text-xs text-brand-lavender">
            <li>
              <Link to="/" className="hover:text-brand-mint transition-colors inline-flex items-center gap-1.5">
                <ArrowLeft className="w-3.5 h-3.5" />
                <span>Beranda</span>
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li>
              <Link to="/#mata-lomba" className="hover:text-brand-mint transition-colors">
                Mata Lomba
              </Link>
            </li>
            <li aria-hidden="true">/</li>
            <li className="text-white font-semibold" aria-current="page">
              {event.title}
            </li>
          </ol>
        </nav>

        {/* Event Hero Header */}
        <header className="pb-8 border-b border-white/10">
          <div className="flex flex-col md:flex-row md:items-center justify-between gap-8">
            <div className="flex items-start gap-5">
              <div className="w-16 h-16 sm:w-20 sm:h-20 rounded-2xl bg-brand-surface border border-white/10 flex items-center justify-center text-brand-mint shrink-0">
                <EventLineArtIcon iconKey={event.iconKey} className="w-12 h-12 sm:w-14 sm:h-14" />
              </div>
              <div>
                <p className="text-xs font-heading font-bold tracking-wide text-brand-mint mb-1.5">
                  {event.category} · {event.level} · {event.format}
                </p>
                <h1 className="font-heading font-black text-3xl sm:text-4xl text-white tracking-tight mb-3 print-text-dark">
                  {event.title}
                </h1>
                <p className="text-sm sm:text-base text-brand-lavender leading-relaxed max-w-2xl print-text-dark">
                  {event.description}
                </p>
              </div>
            </div>

            {/* Primary CTA: Google Form Registration or Contact Person fallback */}
            <div className="no-print flex flex-col sm:flex-row md:flex-col gap-3 shrink-0">
              {event.registration.isFormLive && event.registration.googleFormUrl ? (
                <>
                  <a
                    href={event.registration.googleFormUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-all shadow-lg shadow-brand-mint/20 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                  >
                    <span>Daftar via Google Form</span>
                    <ExternalLink className="w-4 h-4" />
                  </a>

                  <button
                    type="button"
                    onClick={handleCopyFormLink}
                    className="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-brand-surface hover:bg-white/10 border border-white/10 text-xs font-heading font-bold text-white transition-colors whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
                  >
                    {copiedLink ? (
                      <>
                        <Check className="w-3.5 h-3.5 text-brand-mint" />
                        <span className="text-brand-mint">Tautan Form Disalin</span>
                      </>
                    ) : (
                      <>
                        <Copy className="w-3.5 h-3.5" />
                        <span>Salin Link Pendaftaran</span>
                      </>
                    )}
                  </button>
                </>
              ) : (
                <>
                  <a
                    href={event.registration.whatsappUrl}
                    target="_blank"
                    rel="noopener noreferrer"
                    className="inline-flex items-center justify-center gap-2.5 px-7 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-all shadow-lg shadow-brand-mint/20 whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white"
                  >
                    <MessageCircle className="w-4 h-4" />
                    <span>Daftar via WhatsApp Panitia</span>
                  </a>
                  <p className="text-[11px] text-center text-brand-lavender">
                    Tautan Google Form menyusul
                  </p>
                </>
              )}
            </div>
          </div>

          {/* 4-Column Schedule & Logistics Strip */}
          <div className="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div className="p-4 rounded-xl bg-brand-surface/60 border border-white/10 print-surface">
              <div className="flex items-center gap-2 text-xs font-heading font-bold text-brand-mint mb-1">
                <Calendar className="w-3.5 h-3.5" aria-hidden="true" />
                <span>Pendaftaran</span>
              </div>
              <p className="text-sm text-white font-semibold tabular-nums print-text-dark">
                {event.schedule.registrationPeriod}
              </p>
              <p className="text-xs text-brand-lavender mt-1 print-text-dark">
                {event.registration.fee}
              </p>
            </div>

            <div className="p-4 rounded-xl bg-brand-surface/60 border border-white/10 print-surface">
              <div className="flex items-center gap-2 text-xs font-heading font-bold text-brand-mint mb-1">
                <Users className="w-3.5 h-3.5" aria-hidden="true" />
                <span>Technical Meeting</span>
              </div>
              <p className="text-sm text-white font-semibold tabular-nums print-text-dark">
                {event.schedule.technicalMeeting}
              </p>
              <p className="text-xs text-brand-lavender mt-1 print-text-dark">
                Wajib diikuti perwakilan/pembina
              </p>
            </div>

            <div className="p-4 rounded-xl bg-brand-surface/60 border border-white/10 print-surface">
              <div className="flex items-center gap-2 text-xs font-heading font-bold text-brand-mint mb-1">
                <Calendar className="w-3.5 h-3.5" aria-hidden="true" />
                <span>Hari Pelaksanaan</span>
              </div>
              <p className="text-sm text-white font-semibold tabular-nums print-text-dark">
                {event.schedule.competitionDate}
              </p>
              <p className="text-xs text-brand-lavender mt-1 print-text-dark">
                Hadir 30 menit sebelum dimulai
              </p>
            </div>

            <div className="p-4 rounded-xl bg-brand-surface/60 border border-white/10 print-surface">
              <div className="flex items-center gap-2 text-xs font-heading font-bold text-brand-mint mb-1">
                <MapPin className="w-3.5 h-3.5" aria-hidden="true" />
                <span>Lokasi &amp; Cakupan</span>
              </div>
              <p className="text-sm text-white font-semibold print-text-dark">
                {event.schedule.venue}
              </p>
              <p className="text-xs text-brand-lavender mt-1 tabular-nums print-text-dark">
                {event.schedule.quota}
              </p>
            </div>
          </div>
        </header>

        {/* Main Content Grid: Juknis (Left 7 cols) + Brosur & Registration Guide (Right 5 cols) */}
        <div className="mt-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
          <div className="lg:col-span-7">
            <JuknisViewer event={event} />
          </div>

          <aside className="lg:col-span-5 space-y-6">
            <BrochureCard event={event} />

            {/* Registration & Contact Card */}
            <div className="no-print rounded-2xl bg-brand-surface/70 border border-white/10 p-6">
              <p className="font-heading font-bold text-xs uppercase tracking-wider text-brand-mint mb-1">
                Alur Pendaftaran
              </p>
              <h3 className="font-heading font-bold text-lg text-white mb-4">
                Cara Mendaftar {event.shortTitle}
              </h3>

              <ol className="space-y-3 mb-6">
                {event.registration.quickSteps.map((step, index) => (
                  <li key={index} className="flex items-start gap-3 text-sm text-brand-lavender">
                    <span className="font-heading font-bold text-xs text-brand-darker bg-brand-mint w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5 tabular-nums">
                      {index + 1}
                    </span>
                    <span className="leading-relaxed">{step}</span>
                  </li>
                ))}
              </ol>

              {event.registration.isFormLive && event.registration.googleFormUrl ? (
                <a
                  href={event.registration.googleFormUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-extrabold text-xs tracking-wide uppercase transition-colors shadow-lg shadow-brand-mint/15"
                >
                  <span>Buka Formulir Google Form</span>
                  <ExternalLink className="w-4 h-4" />
                </a>
              ) : (
                <div className="p-3.5 rounded-xl bg-brand-darker/60 border border-white/10 text-xs text-brand-lavender text-center">
                  Link pendaftaran Google Form belum tersedia. Pendaftaran dan konfirmasi dapat menghubungi narahubung di bawah ini.
                </div>
              )}

              <div className="mt-5 pt-5 border-t border-white/10">
                <p className="text-xs font-heading font-bold text-white/80 uppercase tracking-wider mb-2">
                  Narahubung Lomba
                </p>
                <p className="text-sm font-semibold text-white">
                  {event.registration.contactPersonName}
                </p>
                <p className="text-xs text-brand-lavender tabular-nums mb-3">
                  WhatsApp: {event.registration.contactPersonPhone}
                </p>
                <a
                  href={event.registration.whatsappUrl}
                  target="_blank"
                  rel="noopener noreferrer"
                  className="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/10 text-xs font-heading font-bold text-brand-mint transition-colors"
                >
                  <MessageCircle className="w-4 h-4" />
                  <span>Hubungi via WhatsApp</span>
                </a>
              </div>
            </div>
          </aside>
        </div>

        {/* Other Competitions Switcher */}
        <section className="no-print mt-16 pt-12 border-t border-white/10">
          <div className="flex items-center justify-between gap-4 mb-6">
            <h2 className="font-heading font-bold text-lg sm:text-xl text-white">
              Cabang Lomba Lainnya
            </h2>
            <Link
              to="/#mata-lomba"
              className="text-xs font-heading font-bold text-brand-mint hover:underline whitespace-nowrap"
            >
              Lihat Semua
            </Link>
          </div>

          <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {otherEvents.map((other) => (
              <Link
                key={other.id}
                to={other.routePath}
                className="p-4 rounded-xl bg-brand-surface/50 hover:bg-brand-surface border border-white/10 hover:border-brand-mint/40 transition-colors flex flex-col justify-between group"
              >
                <div>
                  <p className="text-[11px] font-heading font-semibold text-brand-mint mb-1">
                    {other.status === 'coming-soon' ? 'Segera Hadir' : other.category}
                  </p>
                  <h3 className="font-heading font-bold text-sm text-white group-hover:text-brand-mint transition-colors">
                    {other.title}
                  </h3>
                </div>
                <div className="mt-4 inline-flex items-center gap-1.5 text-xs text-brand-lavender group-hover:text-white transition-colors">
                  <span>{other.isStandalonePortal ? 'Info Portal' : 'Buka Halaman'}</span>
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
