import React, { useEffect, useState } from 'react';
import axios from 'axios';
import { Users, Heart, MapPin, Cpu, ShieldAlert, CheckCircle, AlertTriangle, AlertOctagon } from 'lucide-react';
import PuskesmasMap from '../components/PuskesmasMap';

export default function AdminDashboard() {
  const [data, setData] = useState(null);
  const [mapData, setMapData] = useState([]);
  const [models, setModels] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchDashboardData();
  }, []);

  const fetchDashboardData = async () => {
    try {
      setLoading(true);
      const [resDash, resMap, resModels] = await Promise.all([
        axios.get('/api/admin/dashboard'),
        axios.get('/api/admin/map'),
        axios.get('/api/admin/models')
      ]);

      if (resDash.data.success) setData(resDash.data);
      if (resMap.data.success) setMapData(resMap.data.puskesmas);
      if (resModels.data.success) setModels(resModels.data.models);
    } catch (err) {
      console.error('Error fetching admin dashboard:', err);
    } finally {
      setLoading(false);
    }
  };

  const kpis = data?.kpis || { total_children: 0, total_mothers: 0, total_kader: 0, total_puskesmas: 0, bblr_count: 0 };
  const risk = data?.risk_summary || { rendah: 0, sedang: 0, tinggi: 0 };

  return (
    <div>
      <div className="hero-section">
        <div className="hero-inner">
          <div style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', background: 'rgba(255,255,255,0.15)', padding: '0.4rem 1rem', borderRadius: '9999px', fontSize: '0.85rem', fontWeight: 600, marginBottom: '1rem' }}>
            <Cpu size={16} /> Admin Portal Aggregation & Spatial Analytics
          </div>
          <h1 style={{ fontSize: '2.5rem', fontWeight: 800, marginBottom: '0.5rem' }}>Dashboard Monitoring & Machine Learning Si Tumbuh</h1>
          <p style={{ color: '#cbd5e1', maxWidth: '640px', fontSize: '1rem', lineHeight: 1.5 }}>
            Pemantauan statistik tumbuh kembang anak, pemetaan lokasi puskesmas berbasis OpenStreetMap, dan analisis performa model Machine Learning prediksi risiko stunting.
          </p>
        </div>
      </div>

      <div className="main-content">
        {/* KPI Metrics */}
        <div className="stats-grid">
          <div className="metric-card">
            <div className="metric-icon" style={{ background: 'linear-gradient(135deg, #0d9488, #0f766e)' }}>
              <Users size={26} />
            </div>
            <div>
              <div className="metric-value">{kpis.total_children}</div>
              <div className="metric-label">Total Anak Terdaftar</div>
            </div>
          </div>

          <div className="metric-card">
            <div className="metric-icon" style={{ background: 'linear-gradient(135deg, #6366f1, #4f46e5)' }}>
              <Heart size={26} />
            </div>
            <div>
              <div className="metric-value">{kpis.total_mothers}</div>
              <div className="metric-label">Total Ibu Terdaftar</div>
            </div>
          </div>

          <div className="metric-card">
            <div className="metric-icon" style={{ background: 'linear-gradient(135deg, #f59e0b, #d97706)' }}>
              <ShieldAlert size={26} />
            </div>
            <div>
              <div className="metric-value">{kpis.bblr_count}</div>
              <div className="metric-label">Kasus BBLR (&lt;2500g)</div>
            </div>
          </div>

          <div className="metric-card">
            <div className="metric-icon" style={{ background: 'linear-gradient(135deg, #3b82f6, #1d4ed8)' }}>
              <MapPin size={26} />
            </div>
            <div>
              <div className="metric-value">{kpis.total_puskesmas}</div>
              <div className="metric-label">Wilayah Puskesmas</div>
            </div>
          </div>
        </div>

        {/* Stunting Risk Distribution & Map */}
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(320px, 1fr))', gap: '1.5rem', marginBottom: '2rem' }}>
          <div className="card">
            <h3 className="card-title"><ShieldAlert size={22} color="#0d9488" /> Distribusi Risk Stunting Nasional</h3>
            <div style={{ display: 'grid', gap: '1rem', marginTop: '1.25rem' }}>
              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', padding: '1rem', background: '#f0fdf4', borderRadius: '12px', border: '1px solid #bbf7d0' }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
                  <CheckCircle size={24} color="#16a34a" />
                  <div>
                    <div style={{ fontWeight: 700, color: '#15803d' }}>Risiko Rendah</div>
                    <div style={{ fontSize: '0.75rem', color: '#166534' }}>Pertumbuhan Normal</div>
                  </div>
                </div>
                <div style={{ fontSize: '1.75rem', fontWeight: 800, color: '#15803d' }}>{risk.rendah}</div>
              </div>

              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', padding: '1rem', background: '#fffbeb', borderRadius: '12px', border: '1px solid #fde68a' }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
                  <AlertTriangle size={24} color="#d97706" />
                  <div>
                    <div style={{ fontWeight: 700, color: '#b45309' }}>Risiko Sedang</div>
                    <div style={{ fontSize: '0.75rem', color: '#92400e' }}>Butuh Pemantauan Gizi</div>
                  </div>
                </div>
                <div style={{ fontSize: '1.75rem', fontWeight: 800, color: '#b45309' }}>{risk.sedang}</div>
              </div>

              <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', padding: '1rem', background: '#fff1f2', borderRadius: '12px', border: '1px solid #fecdd3' }}>
                <div style={{ display: 'flex', alignItems: 'center', gap: '0.75rem' }}>
                  <AlertOctagon size={24} color="#e11d48" />
                  <div>
                    <div style={{ fontWeight: 700, color: '#be123c' }}>Risiko Tinggi</div>
                    <div style={{ fontSize: '0.75rem', color: '#9f1239' }}>Rujukan &amp; Intervensi Spesifik</div>
                  </div>
                </div>
                <div style={{ fontSize: '1.75rem', fontWeight: 800, color: '#be123c' }}>{risk.tinggi}</div>
              </div>
            </div>
          </div>

          <div className="card">
            <h3 className="card-title"><MapPin size={22} color="#0d9488" /> Peta Persebaran Data (OpenStreetMap)</h3>
            <PuskesmasMap puskesmasList={mapData} />
          </div>
        </div>

        {/* Machine Learning Models Performance */}
        <div className="card">
          <h3 className="card-title"><Cpu size={22} color="#0d9488" /> Model Machine Learning (Linear Regression &amp; XGBoost)</h3>
          <div className="table-responsive">
            <table className="custom-table">
              <thead>
                <tr>
                  <th>Nama Model</th>
                  <th>Algoritma</th>
                  <th>Versi</th>
                  <th>Accuracy</th>
                  <th>Precision</th>
                  <th>Recall</th>
                  <th>F1-Score</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                {models.length > 0 ? (
                  models.map((m) => (
                    <tr key={m.id}>
                      <td style={{ fontWeight: 700 }}>{m.name}</td>
                      <td><span style={{ padding: '0.2rem 0.5rem', background: '#e0e7ff', color: '#3730a3', borderRadius: '6px', fontSize: '0.75rem', fontWeight: 700 }}>{m.algorithm}</span></td>
                      <td>v{m.version}</td>
                      <td>{m.accuracy ? `${(m.accuracy * 100).toFixed(1)}%` : '-'}</td>
                      <td>{m.precision_score ? `${(m.precision_score * 100).toFixed(1)}%` : '-'}</td>
                      <td>{m.recall_score ? `${(m.recall_score * 100).toFixed(1)}%` : '-'}</td>
                      <td>{m.f1_score ? `${(m.f1_score * 100).toFixed(1)}%` : '-'}</td>
                      <td>
                        {m.is_active ? (
                          <span style={{ padding: '0.25rem 0.75rem', background: '#dcfce7', color: '#15803d', borderRadius: '9999px', fontSize: '0.75rem', fontWeight: 700 }}>● Aktif</span>
                        ) : (
                          <span style={{ padding: '0.25rem 0.75rem', background: '#f1f5f9', color: '#64748b', borderRadius: '9999px', fontSize: '0.75rem', fontWeight: 600 }}>Inaktif</span>
                        )}
                      </td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="8" style={{ textAlign: 'center', color: '#94a3b8' }}>Belum ada data model.</td>
                  </tr>
                )}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  );
}
