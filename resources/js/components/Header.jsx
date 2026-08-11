import React from 'react';
import { Activity, LogOut, LogIn, User, Shield, Stethoscope, Heart } from 'lucide-react';

export default function Header({ user, currentRole, onSwitchRole, onLogout, onOpenLogin }) {
  return (
    <header className="header-glass">
      <div className="header-inner">
        <a href="/" className="logo-brand" style={{ textDecoration: 'none' }}>
          <Activity size={28} color="#2dd4bf" />
          <span>Si Tumbuh</span>
        </a>

        {user ? (
          /* Authenticated Header View */
          <div style={{ display: 'flex', alignItems: 'center', gap: '1.25rem' }}>
            {/* Quick Role Switcher for Demo / Multi-role */}
            <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', background: 'rgba(255,255,255,0.1)', padding: '0.35rem 0.75rem', borderRadius: '12px' }}>
              <span style={{ fontSize: '0.75rem', color: '#94a3b8', fontWeight: 600 }}>Role Akses:</span>
              <button
                onClick={() => onSwitchRole('admin')}
                className={`role-badge ${currentRole === 'admin' ? 'role-admin' : ''}`}
                style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'admin' ? 1 : 0.5 }}
              >
                Admin
              </button>
              <button
                onClick={() => onSwitchRole('kader')}
                className={`role-badge ${currentRole === 'kader' ? 'role-kader' : ''}`}
                style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'kader' ? 1 : 0.5 }}
              >
                Kader
              </button>
              <button
                onClick={() => onSwitchRole('ibu')}
                className={`role-badge ${currentRole === 'ibu' ? 'role-ibu' : ''}`}
                style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'ibu' ? 1 : 0.5 }}
              >
                Ibu
              </button>
            </div>

            <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
              <div style={{ textAlign: 'right' }}>
                <div style={{ fontSize: '0.875rem', fontWeight: 700, color: '#ffffff' }}>
                  {user.name}
                </div>
                <div style={{ fontSize: '0.75rem', color: '#94a3b8' }}>
                  {currentRole.toUpperCase()} {user?.puskesmas ? `• ${user.puskesmas.name}` : ''}
                </div>
              </div>

              <button
                onClick={onLogout}
                className="btn-logout"
                title="Keluar / Logout"
              >
                <LogOut size={18} />
                <span className="hide-mobile">Keluar</span>
              </button>
            </div>
          </div>
        ) : (
          /* Unauthenticated Header View */
          <div style={{ display: 'flex', alignItems: 'center', gap: '1.5rem' }}>
            <nav className="header-nav hide-mobile">
              <a href="#profil" className="nav-link">Profil Aplikasi</a>
              <a href="#profil" className="nav-link">Fitur Utama</a>
            </nav>

            <button onClick={onOpenLogin} className="btn btn-primary" style={{ padding: '0.5rem 1.25rem', fontSize: '0.875rem' }}>
              <LogIn size={16} />
              <span>Masuk</span>
            </button>
          </div>
        )}
      </div>
    </header>
  );
}
