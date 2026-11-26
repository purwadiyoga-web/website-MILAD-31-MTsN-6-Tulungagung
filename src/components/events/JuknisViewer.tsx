import React, { useState } from 'react';
import { Award, CheckCircle2, Clock, Download, FileText, Printer } from 'lucide-react';
import { CompetitionEvent } from '../../types/event';

interface JuknisViewerProps {
  event: CompetitionEvent;
}

type JuknisTab = 'semua' | 'ketentuan' | 'penilaian' | 'hadiah';

export function JuknisViewer({ event }: JuknisViewerProps) {
  const [activeTab, setActiveTab] = useState<JuknisTab>('semua');

  const hasScoring = event.juknis.scoringCriteria.length > 0;
  const hasPrizes = event.juknis.prizes.length > 0;
  const isJuknisPending = event.juknis.isJuknisReady === false;

  const tabs: { id: JuknisTab; label: string; visible: boolean }[] = [
    { id: 'semua', label: 'Semua Bagian', visible: true },
    { id: 'ketentuan', label: 'Ketentuan & Teknis', visible: event.juknis.generalRules.length > 0 },
    { id: 'penilaian', label: 'Kriteria Penilaian', visible: hasScoring },
    { id: 'hadiah', label: 'Hadiah & Penghargaan', visible: hasPrizes },
  ];

  const showKetentuan =
    (activeTab === 'semua' || activeTab === 'ketentuan') && event.juknis.generalRules.length > 0;
  const showPenilaian = (activeTab === 'semua' || activeTab === 'penilaian') && hasScoring;
  const showHadiah = (activeTab === 'semua' || activeTab === 'hadiah') && hasPrizes;

  return (
    <section
      aria-labelledby="juknis-heading"
      className="rounded-2xl bg-brand-surface/70 border border-white/10 p-6 sm:p-8 print-surface"
    >
      {/* Header */}
      <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-6 border-b border-white/10">
        <div>
          <div className="flex items-center gap-2 text-xs text-brand-mint font-heading font-bold uppercase tracking-wider mb-1">
            <FileText className="w-4 h-4" aria-hidden="true" />
            <span>Petunjuk Teknis (Juknis)</span>
          </div>
          <h2
            id="juknis-heading"
            className="font-heading font-extrabold text-xl sm:text-2xl text-white print-text-dark"
          >
            Pedoman Pelaksanaan {event.title}
          </h2>
          <p className="text-xs text-brand-lavender mt-1 tabular-nums print-text-dark">
            Kode Dokumen: {event.juknis.documentCode} · {event.juknis.lastUpdated}
          </p>
        </div>

        <div className="no-print flex flex-wrap items-center gap-2.5 shrink-0">
          {event.juknis.pdfUrl && (
            <a
              href={event.juknis.pdfUrl}
              target="_blank"
              rel="noopener noreferrer"
              className="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-brand-mint hover:bg-brand-mintHover text-brand-darker font-heading font-bold text-xs transition-colors whitespace-nowrap"
            >
              <Download className="w-4 h-4" />
              <span>Unduh PDF</span>
            </a>
          )}
          <button
            type="button"
            onClick={() => window.print()}
            className="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-white/5 hover:bg-white/10 border border-white/15 text-white font-heading font-bold text-xs transition-colors whitespace-nowrap focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint"
          >
            <Printer className="w-4 h-4" />
            <span>Cetak / Simpan PDF</span>
          </button>
        </div>
      </div>

      {/* Notice when detailed Juknis is still pending release */}
      {isJuknisPending && (
        <div className="mt-6 p-4 rounded-xl bg-brand-darker/60 border border-brand-mint/30 flex items-start gap-3">
          <Clock className="w-5 h-5 text-brand-mint shrink-0 mt-0.5" aria-hidden="true" />
          <div>
            <p className="font-heading font-bold text-sm text-white">
              Dokumen Juknis Lengkap Segera Rilis
            </p>
            <p className="text-xs text-brand-lavender leading-relaxed mt-1">
              Saat ini informasi resmi yang telah dirilis berasal dari Brosur Resmi {event.title}. Rincian teknis penilaian dan dokumen Juknis lengkap akan diperbarui segera oleh panitia.
            </p>
          </div>
        </div>
      )}

      {/* Interactive Filter Tabs */}
      {tabs.filter((t) => t.visible).length > 1 && (
        <div
          role="tablist"
          aria-label="Bagian Petunjuk Teknis"
          className="no-print flex items-center gap-1.5 overflow-x-auto py-4 border-b border-white/10"
        >
          {tabs
            .filter((t) => t.visible)
            .map((tab) => {
              const isActive = activeTab === tab.id;
              return (
                <button
                  key={tab.id}
                  role="tab"
                  type="button"
                  aria-selected={isActive}
                  onClick={() => setActiveTab(tab.id)}
                  className={`px-3.5 py-2 rounded-lg text-xs font-heading font-bold whitespace-nowrap shrink-0 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-mint ${
                    isActive
                      ? 'bg-brand-mint text-brand-darker'
                      : 'bg-brand-darker/60 text-brand-lavender hover:text-white hover:bg-white/5'
                  }`}
                >
                  {tab.label}
                </button>
              );
            })}
        </div>
      )}

      {/* Content Sections */}
      <div className="pt-6 space-y-8">
        {showKetentuan && (
          <div className="space-y-6">
            {event.juknis.generalRules.map((group, idx) => (
              <div key={group.title}>
                <h3 className="font-heading font-bold text-base text-white mb-3 print-text-dark">
                  {String(idx + 1).padStart(2, '0')}. {group.title}
                </h3>
                <ul className="space-y-2.5">
                  {group.items.map((item, itemIdx) => (
                    <li
                      key={itemIdx}
                      className="flex items-start gap-3 text-sm text-brand-lavender leading-relaxed print-text-dark"
                    >
                      <CheckCircle2
                        className="w-4 h-4 text-brand-mint shrink-0 mt-1"
                        aria-hidden="true"
                      />
                      <span>{item}</span>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        )}

        {showPenilaian && (
          <div className={showKetentuan ? 'pt-6 border-t border-white/10' : ''}>
            <h3 className="font-heading font-bold text-base text-white mb-4 print-text-dark">
              Aspek &amp; Bobot Penilaian Dewan Juri
            </h3>
            <div className="overflow-x-auto rounded-xl border border-white/10">
              <table className="w-full text-left border-collapse text-sm">
                <thead>
                  <tr className="bg-brand-darker/70 text-xs font-heading uppercase tracking-wider text-white/90 border-b border-white/10">
                    <th className="py-3 px-4">Aspek Penilaian</th>
                    <th className="py-3 px-4 w-24 text-right">Bobot</th>
                    <th className="py-3 px-4">Indikator</th>
                  </tr>
                </thead>
                <tbody className="divide-y divide-white/10">
                  {event.juknis.scoringCriteria.map((criterion) => (
                    <tr key={criterion.aspect} className="hover:bg-white/[0.02]">
                      <td className="py-3.5 px-4 font-semibold text-white print-text-dark">
                        {criterion.aspect}
                      </td>
                      <td className="py-3.5 px-4 text-right font-heading font-bold text-brand-mint tabular-nums">
                        {criterion.weight}
                      </td>
                      <td className="py-3.5 px-4 text-brand-lavender print-text-dark">
                        {criterion.description}
                      </td>
                    </tr>
                  ))}
                </tbody>
              </table>
            </div>
          </div>
        )}

        {showHadiah && (
          <div className={showKetentuan || showPenilaian ? 'pt-6 border-t border-white/10' : ''}>
            <h3 className="font-heading font-bold text-base text-white mb-4 flex items-center gap-2 print-text-dark">
              <Award className="w-4 h-4 text-brand-mint" aria-hidden="true" />
              <span>Hadiah &amp; Apresiasi Kejuaraan</span>
            </h3>
            <div className="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
              {event.juknis.prizes.map((prize) => (
                <div
                  key={prize.rank}
                  className="p-4 rounded-xl bg-brand-darker/50 border border-white/10 print-surface"
                >
                  <p className="font-heading font-bold text-sm text-brand-mint mb-1">
                    {prize.rank}
                  </p>
                  <p className="text-sm text-white/90 leading-relaxed print-text-dark">
                    {prize.reward}
                  </p>
                </div>
              ))}
            </div>
          </div>
        )}
      </div>
    </section>
  );
}
