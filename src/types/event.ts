export type CompetitionStatus = 'open' | 'coming-soon' | 'closed';

export type EventIconKey =
  | 'kompakbima'
  | 'kaligrafi'
  | 'menyanyi-islami'
  | 'pidato-inggris'
  | 'hadroh';

export interface ScoringCriterion {
  aspect: string;
  weight: string;
  description: string;
}

export interface PrizeTier {
  rank: string;
  reward: string;
}

export interface JuknisRuleGroup {
  title: string;
  items: string[];
}

export interface CompetitionSchedule {
  registrationPeriod: string;
  technicalMeeting: string;
  competitionDate: string;
  venue: string;
  quota: string;
}

export interface CompetitionRegistration {
  googleFormUrl: string;
  isFormLive: boolean;
  fee: string;
  contactPersonName: string;
  contactPersonPhone: string;
  whatsappUrl: string;
  quickSteps: string[];
}

export interface CompetitionJuknis {
  documentCode: string;
  lastUpdated: string;
  isJuknisReady?: boolean;
  pdfUrl?: string;
  generalRules: JuknisRuleGroup[];
  scoringCriteria: ScoringCriterion[];
  prizes: PrizeTier[];
}

export interface CompetitionBrochure {
  headline: string;
  subheadline: string;
  highlights: string[];
  imageUrl?: string;
  downloadUrl?: string;
  accentGradient: string;
}

export interface CompetitionEvent {
  id: string;
  slug: string;
  routePath: string;
  isStandalonePortal?: boolean;
  status: CompetitionStatus;
  title: string;
  shortTitle: string;
  category: string;
  level: string;
  format: string;
  summary: string;
  description: string;
  iconKey: EventIconKey;
  schedule: CompetitionSchedule;
  registration: CompetitionRegistration;
  juknis: CompetitionJuknis;
  brosur: CompetitionBrochure;
}

export interface SiteConfig {
  schoolName: string;
  eventName: string;
  editionLabel: string;
  year: string;
  city: string;
  address: string;
  secretariatPhone: string;
  secretariatEmail: string;
  instagramHandle: string;
  websiteNote: string;
}
