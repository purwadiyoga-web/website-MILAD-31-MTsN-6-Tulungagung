import React, { createContext, useCallback, useContext, useState } from 'react';
import type { AuthRole } from '../types';

interface KompakbimaSession {
  token: string;
  role: AuthRole;
}

interface KompakbimaAuthContextValue {
  session: KompakbimaSession | null;
  setSession: (session: KompakbimaSession | null) => void;
  pesertaPassword: string;
  setPesertaPassword: (password: string) => void;
  coordinatorPassword: string;
  setCoordinatorPassword: (password: string) => void;
  issuedPasswords: Record<string, string>;
  rememberIssuedPasswords: (entries: { participantId: string; password: string }[]) => void;
  logout: () => void;
  apiFetch: <T>(url: string, options?: RequestInit) => Promise<T>;
}

const KompakbimaAuthContext = createContext<KompakbimaAuthContextValue | null>(null);

export function KompakbimaAuthProvider({ children }: { children: React.ReactNode }) {
  // Token & issued passwords kept strictly in React memory (never persisted to localStorage/sessionStorage)
  const [session, setSession] = useState<KompakbimaSession | null>(null);
  const [pesertaPassword, setPesertaPassword] = useState('');
  const [coordinatorPassword, setCoordinatorPassword] = useState('');
  const [issuedPasswords, setIssuedPasswords] = useState<Record<string, string>>({});

  const rememberIssuedPasswords = useCallback(
    (entries: { participantId: string; password: string }[]) => {
      if (entries.length === 0) return;
      setIssuedPasswords((prev) => {
        const next = { ...prev };
        for (const item of entries) {
          if (item.participantId && item.password) {
            next[item.participantId] = item.password;
          }
        }
        return next;
      });
    },
    []
  );

  const logout = useCallback(() => {
    setSession(null);
    setPesertaPassword('');
    setCoordinatorPassword('');
    setIssuedPasswords({});
  }, []);

  const apiFetch = useCallback(
    async <T,>(url: string, options: RequestInit = {}): Promise<T> => {
      const headers = new Headers(options.headers);
      if (!headers.has('Content-Type') && options.body) {
        headers.set('Content-Type', 'application/json');
      }
      if (session?.token && !headers.has('Authorization')) {
        headers.set('Authorization', `Bearer ${session.token}`);
      }

      const response = await fetch(url, {
        ...options,
        headers,
      });

      const data = (await response.json().catch(() => ({}))) as Record<string, unknown>;
      if (!response.ok) {
        const message =
          typeof data.error === 'string'
            ? data.error
            : `Permintaan gagal (${response.status}).`;
        throw new Error(message);
      }

      return data as T;
    },
    [session]
  );

  return (
    <KompakbimaAuthContext.Provider
      value={{
        session,
        setSession,
        pesertaPassword,
        setPesertaPassword,
        coordinatorPassword,
        setCoordinatorPassword,
        issuedPasswords,
        rememberIssuedPasswords,
        logout,
        apiFetch,
      }}
    >
      {children}
    </KompakbimaAuthContext.Provider>
  );
}

export function useKompakbimaAuth(): KompakbimaAuthContextValue {
  const ctx = useContext(KompakbimaAuthContext);
  if (!ctx) {
    throw new Error('useKompakbimaAuth harus digunakan di dalam KompakbimaAuthProvider.');
  }
  return ctx;
}
