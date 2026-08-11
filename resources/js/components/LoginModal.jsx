import React, { useState } from 'react';
import axios from 'axios';
import { LogIn, X, User, Lock, AlertCircle, Shield, Users, HeartHandshake } from 'lucide-react';

export default function LoginModal({ isOpen, onClose, onLoginSuccess }) {
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState(null);

  if (!isOpen) return null;

  const handleSubmit = async (e) => {
    e.preventDefault();
    setLoading(true);
    setError(null);

    try {
      const response = await axios.post('/api/login', {
        email: email,
        password: password,
      });

      if (response.data.success) {
        onLoginSuccess(response.data.user);
        onClose();
      }
    } catch (err) {
      if (err.response && err.response.data && err.response.data.message) {
        setError(err.response.data.message);
      } else if (err.response && err.response.data && err.response.data.errors) {
        const firstErrKey = Object.keys(err.response.data.errors)[0];
        setError(err.response.data.errors[firstErrKey][0]);
      } else {
        setError('Gagal masuk. Silakan periksa kembali email dan kata sandi Anda.');
      }
    } finally {
      setLoading(false);
    }
  };

  const handleQuickLogin = (presetEmail) => {
    setEmail(presetEmail);
    setPassword('password');
  };

  return (
    <div className="modal-backdrop">
      <div className="modal-content animate-fade-in">
        <div className="modal-header">
          <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
            <div className="modal-icon-badge">
              <LogIn size={22} color="#2dd4bf" />
            </div>
            <div>
              <h3 style={{ fontSize: '1.25rem', fontWeight: 700, color: '#0f172a', margin: 0 }}>
                Masuk ke Si Tumbuh
              </h3>
              <p style={{ fontSize: '0.85rem', color: '#64748b', margin: 0 }}>
                Akses Layanan Monitoring & Prediksi Stunting
              </p>
            </div>
          </div>
          <button onClick={onClose} className="modal-close-btn" aria-label="Tutup">
            <X size={20} />
          </button>
        </div>

        <form onSubmit={handleSubmit} style={{ marginTop: '1.25rem' }}>
          {error && (
            <div className="alert-error animate-shake">
              <AlertCircle size={18} style={{ flexShrink: 0 }} />
              <span>{error}</span>
            </div>
          )}

          <div className="form-group" style={{ marginBottom: '1rem' }}>
            <label className="form-label">Alamat Email</label>
            <div className="input-with-icon">
              <User size={18} className="input-icon" />
              <input
                type="email"
                required
                className="form-input"
                placeholder="nama@email.com"
                value={email}
                onChange={(e) => setEmail(e.target.value)}
              />
            </div>
          </div>

          <div className="form-group" style={{ marginBottom: '1.5rem' }}>
            <label className="form-label">Kata Sandi</label>
            <div className="input-with-icon">
              <Lock size={18} className="input-icon" />
              <input
                type="password"
                required
                className="form-input"
                placeholder="••••••••"
                value={password}
                onChange={(e) => setPassword(e.target.value)}
              />
            </div>
          </div>

          <button
            type="submit"
            disabled={loading}
            className="btn btn-primary"
            style={{ width: '100%', padding: '0.85rem', fontSize: '1rem', fontWeight: 600, justifyContent: 'center' }}
          >
            {loading ? 'Memproses...' : 'Masuk Sekarang'}
          </button>
        </form>

        {/* Quick Demo Preset Login Buttons */}
        <div className="demo-preset-container" style={{ marginTop: '1.75rem', paddingTop: '1.25rem', borderTop: '1px solid #e2e8f0' }}>
          <span style={{ fontSize: '0.75rem', fontWeight: 700, textTransform: 'uppercase', letterSpacing: '0.05em', color: '#64748b', display: 'block', marginBottom: '0.75rem', textAlign: 'center' }}>
            Uji Coba Cepat (Akun Demo)
          </span>
          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(3, 1fr)', gap: '0.5rem' }}>
            <button
              type="button"
              onClick={() => handleQuickLogin('admin@situmbuh.go.id')}
              className="btn-demo-preset demo-admin"
              title="Ketik kredensial Admin"
            >
              <Shield size={14} />
              <span>Admin</span>
            </button>
            <button
              type="button"
              onClick={() => handleQuickLogin('kader@situmbuh.go.id')}
              className="btn-demo-preset demo-kader"
              title="Ketik kredensial Kader"
            >
              <Users size={14} />
              <span>Kader</span>
            </button>
            <button
              type="button"
              onClick={() => handleQuickLogin('ibu@situmbuh.go.id')}
              className="btn-demo-preset demo-ibu"
              title="Ketik kredensial Ibu"
            >
              <HeartHandshake size={14} />
              <span>Ibu</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  );
}
