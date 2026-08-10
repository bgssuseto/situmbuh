import React, { useEffect, useState } from 'react';
import { createRoot } from 'react-dom/client';
import axios from 'axios';
import Header from './components/Header';
import AdminDashboard from './pages/AdminDashboard';
import KaderDashboard from './pages/KaderDashboard';
import IbuPortal from './pages/IbuPortal';

function App() {
  const [user, setUser] = useState(null);
  const [currentRole, setCurrentRole] = useState('admin');
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    checkUserSession();
  }, []);

  const checkUserSession = async () => {
    try {
      const res = await axios.get('/api/user');
      if (res.data.user) {
        setUser(res.data.user);
        setCurrentRole(res.data.user.role || 'admin');
      }
    } catch (err) {
      console.log('User session check:', err);
    } finally {
      setLoading(false);
    }
  };

  const handleSwitchRole = (newRole) => {
    setCurrentRole(newRole);
  };

  const handleLogout = async () => {
    try {
      await axios.post('/api/logout');
      setUser(null);
    } catch (err) {
      console.error('Logout error:', err);
    }
  };

  if (loading) {
    return (
      <div style={{ display: 'flex', height: '100vh', justifyContent: 'center', alignItems: 'center', background: '#0f172a', color: '#2dd4bf', fontFamily: 'sans-serif' }}>
        <h2>Inisialisasi Si Tumbuh...</h2>
      </div>
    );
  }

  return (
    <div className="app-container">
      <Header
        user={user}
        currentRole={currentRole}
        onSwitchRole={handleSwitchRole}
        onLogout={handleLogout}
      />

      <main style={{ flex: 1 }}>
        {currentRole === 'admin' && <AdminDashboard />}
        {currentRole === 'kader' && <KaderDashboard />}
        {currentRole === 'ibu' && <IbuPortal />}
      </main>

      <footer style={{ background: '#0f172a', color: '#94a3b8', padding: '1.5rem', textAlign: 'center', fontSize: '0.875rem', borderTop: '1px solid rgba(255,255,255,0.1)' }}>
        © 2026 Aplikasi Si Tumbuh — System Monitoring Tumbuh Kembang Anak &amp; Prediksi Stunting Machine Learning
      </footer>
    </div>
  );
}

const rootElement = document.getElementById('root');
if (rootElement) {
  createRoot(rootElement).render(
    <React.StrictMode>
      <App />
    </React.StrictMode>
  );
}
