import React from 'react';
import { EventIconKey } from '../../types/event';

export function MadrasahLogoBlob({ className = 'w-11 h-11' }: { className?: string }) {
  return (
    <div className={`relative flex items-center justify-center shrink-0 ${className}`}>
      <svg
        viewBox="0 0 60 60"
        className="w-full h-full text-brand-mint fill-current transition-transform duration-300 group-hover:scale-105"
        aria-hidden="true"
      >
        <path d="M46.5,11.2C52.8,16.4,56.9,24.8,55.3,32.7C53.7,40.6,46.4,48,38.1,51.6C29.8,55.2,20.5,55,13.6,50.1C6.7,45.2,2.2,35.6,3.8,26.8C5.4,18,13.1,10,21.8,7.1C30.5,4.2,40.2,6,46.5,11.2Z" />
      </svg>
      <div className="absolute inset-0 flex flex-col items-center justify-center text-brand-darker font-heading font-black leading-[0.85] tracking-tighter text-[10px]">
        <span>MTsN</span>
        <span>6 TA.</span>
      </div>
    </div>
  );
}

export function MadrasahDomeIcon({ className = 'w-11 h-8' }: { className?: string }) {
  return (
    <svg
      className={className}
      viewBox="0 0 64 44"
      fill="none"
      stroke="currentColor"
      strokeWidth="1.5"
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <path d="M32 6C24 14 22 22 22 26H42C42 22 40 14 32 6Z" />
      <path d="M32 2V6" />
      <path d="M12 26V38H52V26" />
      <path d="M8 38H56" />
      <path d="M18 26V38M27 26V38M37 26V38M46 26V38" />
      <path d="M16 20C14 22 14 26 14 26H22" />
      <path d="M48 20C50 22 50 26 50 26H42" />
    </svg>
  );
}

export function EventLineArtIcon({
  iconKey,
  className = 'w-16 h-16',
}: {
  iconKey: EventIconKey;
  className?: string;
}) {
  switch (iconKey) {
    case 'kompakbima':
      return (
        <svg
          className={className}
          viewBox="0 0 64 64"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
          aria-hidden="true"
        >
          <path d="M12 22C12 20.8954 12.8954 20 14 20H28C30.2091 20 32 21.7909 32 24V48C32 45.7909 30.2091 44 28 44H14C12.8954 44 12 43.1046 12 42V22Z" />
          <path d="M52 22C52 20.8954 51.1046 20 50 20H36C33.7909 20 32 21.7909 32 24V48C32 45.7909 33.7909 44 36 44H50C51.1046 44 52 43.1046 52 42V22Z" />
          <path d="M17 27H26M17 32H24M17 37H26" />
          <path d="M38 28H46M42 24V32" stroke="#28d08a" />
          <path d="M38 37H46" stroke="#28d08a" />
          <path d="M32 8L33.5 11.5L37 13L33.5 14.5L32 18L30.5 14.5L27 13L30.5 11.5L32 8Z" stroke="#28d08a" />
        </svg>
      );

    case 'kaligrafi':
      return (
        <svg
          className={className}
          viewBox="0 0 64 64"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
          aria-hidden="true"
        >
          <circle cx="26" cy="24" r="12" />
          <circle cx="38" cy="24" r="12" />
          <circle cx="32" cy="35" r="12" />
          <path d="M32 27L28 37L32 41L36 37L32 27Z" stroke="#28d08a" />
          <circle cx="32" cy="34" r="1.2" fill="#28d08a" />
        </svg>
      );

    case 'menyanyi-islami':
      return (
        <svg
          className={className}
          viewBox="0 0 64 64"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
          aria-hidden="true"
        >
          <rect x="26" y="12" width="12" height="22" rx="6" />
          <path d="M20 28C20 34.6274 25.3726 40 32 40C38.6274 40 44 34.6274 44 28" />
          <path d="M32 40V50" />
          <path d="M24 50H40" />
          <path d="M14 22C12.5 25 12.5 29 14 32" stroke="#28d08a" />
          <path d="M50 22C51.5 25 51.5 29 50 32" stroke="#28d08a" />
        </svg>
      );

    case 'pidato-inggris':
      return (
        <svg
          className={className}
          viewBox="0 0 64 64"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
          aria-hidden="true"
        >
          <rect x="12" y="14" width="24" height="16" rx="4" />
          <path d="M18 30L14 35V30" />
          <rect x="28" y="26" width="24" height="16" rx="4" />
          <path d="M46 42L50 47V42" />
          <path d="M18 20H30M18 24H25" stroke="#28d08a" />
          <path d="M34 32H46M34 36H41" stroke="#28d08a" />
        </svg>
      );

    case 'hadroh':
      return (
        <svg
          className={className}
          viewBox="0 0 64 64"
          fill="none"
          stroke="currentColor"
          strokeWidth="1.6"
          strokeLinecap="round"
          strokeLinejoin="round"
          aria-hidden="true"
        >
          <circle cx="28" cy="34" r="14" />
          <circle cx="28" cy="34" r="10" />
          <circle cx="28" cy="18" r="1.5" fill="currentColor" />
          <circle cx="42" cy="26" r="1.5" fill="currentColor" />
          <circle cx="42" cy="42" r="1.5" fill="currentColor" />
          <circle cx="28" cy="50" r="1.5" fill="currentColor" />
          <circle cx="14" cy="42" r="1.5" fill="currentColor" />
          <circle cx="14" cy="26" r="1.5" fill="currentColor" />
          <path d="M44 18V10L52 8V16" stroke="#28d08a" />
          <circle cx="42" cy="18" r="2" stroke="#28d08a" />
          <circle cx="50" cy="16" r="2" stroke="#28d08a" />
        </svg>
      );
  }
}
