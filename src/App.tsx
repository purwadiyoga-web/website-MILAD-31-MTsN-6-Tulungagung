/**
 * @license
 * SPDX-License-Identifier: Apache-2.0
 */

import { BrowserRouter, Navigate, Route, Routes } from 'react-router-dom';
import { HomePage } from './pages/HomePage';
import { EventDetailPage } from './pages/EventDetailPage';
import { NotFoundPage } from './pages/NotFoundPage';
import { KompakbimaAuthProvider } from './features/kompakbima/context/KompakbimaAuthContext';
import { KompakbimaPortalPage } from './features/kompakbima/pages/KompakbimaPortalPage';
import { KompakbimaPesertaDashboard } from './features/kompakbima/pages/KompakbimaPesertaDashboard';
import { KompakbimaKoordinatorDashboard } from './features/kompakbima/pages/KompakbimaKoordinatorDashboard';
import { KompakbimaAdminPage } from './features/kompakbima/pages/KompakbimaAdminPage';

export default function App() {
  return (
    <KompakbimaAuthProvider>
      <BrowserRouter>
        <Routes>
          <Route path="/" element={<HomePage />} />
          <Route path="/kompakbima" element={<KompakbimaPortalPage />} />
          <Route path="/kompakbima/peserta" element={<KompakbimaPesertaDashboard />} />
          <Route path="/kompakbima/koordinator" element={<KompakbimaKoordinatorDashboard />} />
          <Route path="/kompakbima/admin" element={<KompakbimaAdminPage />} />
          <Route path="/kompakbima/*" element={<Navigate to="/kompakbima" replace />} />
          <Route path="/event/:slug" element={<EventDetailPage />} />
          <Route path="*" element={<NotFoundPage />} />
        </Routes>
      </BrowserRouter>
    </KompakbimaAuthProvider>
  );
}
