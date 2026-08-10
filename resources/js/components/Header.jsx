import React from 'react';
import { Activity, Shield, Users, User, LogOut, RefreshCw } from 'lucide-react';

export default function Header({ user, currentRole, onSwitchRole, onLogout }) {
  return (
    <header className="header-glass">
      <div className="header-inner">
        <div className="logo-brand">
          <Activity size={28} color="#2dd4bf" />
          <span>Si Tumbuh</span>
        </div>

        <div style={{ display: 'flex', alignItems: 'center', gap: '1.25rem' }}>
          {/* Quick Role Switcher for Demo */}
          <div style={{ display: 'flex', alignItems: 'center', gap: '0.5rem', background: 'rgba(255,255,255,0.1)', padding: '0.35rem 0.75rem', borderRadius: '12px' }}>
            <span style={{ fontSize: '0.75rem', color: '#94a3b8', fontWeight: 600 }}>Simulasi Role:</span>
            <button
              onClick={() => onSwitchRole('admin')}
              className={`role-badge ${currentRole === 'admin' ? 'role-admin' : ''}`}
              style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'admin' ? 1 : 0.6 }}
            >
              Admin
            </button>
            <button
              onClick={() => onSwitchRole('kader')}
              className={`role-badge ${currentRole === 'kader' ? 'role-kader' : ''}`}
              style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'kader' ? 1 : 0.6 }}
            >
              Kader
            </button>
            <button
              onClick={() => onSwitchRole('ibu')}
              className={`role-badge ${currentRole === 'ibu' ? 'role-ibu' : ''}`}
              style={{ border: 'none', cursor: 'pointer', opacity: currentRole === 'ibu' ? 1 : 0.6 }}
            >
              Ibu
            </button>
          </div>

          <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
            <div style={{ textAlign: 'right' }}>
              <div style={{ fontSize: '0.875rem', fontWeight: 700, color: '#ffffff' }}>
                {user ? user.name : 'Pengguna Si Tumbuh'}
              </div>
              <div style={{ fontSize: '0.75rem', color: '#94a3b8' }}>
                {currentRole.toUpperCase()} {user?.puskesmas ? `• ${user.puskesmas.name}` : ''}
              </div>
            </div>

            <button
              onClick={onLogout}
              className="btn btn-secondary"
              style={{ padding: '0.5rem', borderRadius: '50%', background: 'rgba(255,255,255,0.1)', color: '#ffffff' }}
              title="Logout"
            >
              <LogOut size={18} />
            </button>
          </div>
        </div>
      </div>
    </header>
  );
}
