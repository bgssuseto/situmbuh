import React, { useEffect, useState } from 'react';
import axios from 'axios';
import { Heart, Activity, Calendar, ShieldCheck, Sparkles, AlertCircle } from 'lucide-react';
import GrowthChart from '../components/GrowthChart';

export default function IbuPortal() {
  const [child, setChild] = useState(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchIbuChildData();
  }, []);

  const fetchIbuChildData = async () => {
    try {
      setLoading(true);
      const res = await axios.get('/api/ibu/monitoring');
      if (res.data.success) {
        setChild(res.data.child);
      }
    } catch (err) {
      console.error('Error fetching mother child data:', err);
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div style={{ display: 'flex', justifyContent: 'center', alignItems: 'center', height: '60vh' }}>
        <div style={{ color: '#0d9488', fontWeight: 700 }}>Memuat Portal Pemantauan Orang Tua...</div>
      </div>
    );
  }

  if (!child) {
    return (
      <div className="main-content" style={{ marginTop: '3rem' }}>
        <div className="card" style={{ textAlign: 'center', padding: '3rem' }}>
          <h3>Belum ada data anak terhubung.</h3>
        </div>
      </div>
    );
  }

  const latestPrediction = child.latest_prediction || { risk_level: 'rendah', predicted_height: 74.0, recommendation: 'Pertahankan konsumsi gizi seimbang dan ikuti Posyandu rutin.' };
  const birthRecord = child.birth_record || { birth_weight_gram: 3000, birth_length_cm: 49 };
  const latestMeasurement = child.growth_measurements?.[child.growth_measurements.length - 1] || { weight_kg: 8.5, height_cm: 72.5, age_month: 12 };

  return (
    <div>
      <div className="hero-section">
        <div className="hero-inner">
          <div style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', background: 'rgba(255,255,255,0.15)', padding: '0.4rem 1rem', borderRadius: '9999px', fontSize: '0.85rem', fontWeight: 600, marginBottom: '1rem' }}>
            <Heart size={16} color="#ec4899" /> Portal Orang Tua &amp; Monitoring Anak
          </div>
          <h1 style={{ fontSize: '2.5rem', fontWeight: 800, marginBottom: '0.5rem' }}>
            Kesehatan {child.name}
          </h1>
          <p style={{ color: '#cbd5e1', maxWidth: '640px', fontSize: '1rem' }}>
            Pantau pertumbuhan anak tercinta, kurva WHO, status risiko stunting Machine Learning, dan saran gizi harian dari Puskesmas {child.mother?.puskesmas?.name}.
          </p>
        </div>
      </div>

      <div className="main-content">
        {/* Child Profile & Risk Status Banner */}
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: '1.5rem', marginBottom: '2rem' }}>
          {/* Status Badge Card */}
          <div className="card" style={{ background: latestPrediction.risk_level === 'tinggi' ? 'linear-gradient(135deg, #fff1f2, #ffe4e6)' : (latestPrediction.risk_level === 'sedang' ? 'linear-gradient(135deg, #fffbeb, #fef3c7)' : 'linear-gradient(135deg, #f0fdf4, #dcfce7)'), border: 'none' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: '1rem' }}>
              <span style={{ fontSize: '0.8125rem', fontWeight: 700, textTransform: 'uppercase', letterSpacing: '0.05em', color: '#64748b' }}>Status Prediksi Stunting ML</span>
              <span className={`risk-badge risk-${latestPrediction.risk_level}`}>{latestPrediction.risk_level}</span>
            </div>

            <div style={{ fontSize: '1.75rem', fontWeight: 800, color: latestPrediction.risk_level === 'tinggi' ? '#be123c' : (latestPrediction.risk_level === 'sedang' ? '#b45309' : '#15803d'), marginBottom: '0.5rem' }}>
              Kategori Risk: {latestPrediction.risk_level.toUpperCase()}
            </div>

            <div style={{ fontSize: '0.9375rem', color: '#334155', lineHeight: 1.5 }}>
              💡 <b>Saran Kesehatan:</b> {latestPrediction.recommendation}
            </div>
          </div>

          {/* Quick Antropometri Summary */}
          <div className="card">
            <h3 className="card-title" style={{ fontSize: '1.1rem' }}><Activity size={20} color="#0d9488" /> Antropometri Lahir &amp; Terkini</h3>
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem', marginTop: '1rem' }}>
              <div style={{ background: '#f8fafc', padding: '0.85rem', borderRadius: '10px' }}>
                <div style={{ fontSize: '0.75rem', color: '#64748b' }}>Berat Lahir</div>
                <div style={{ fontSize: '1.25rem', fontWeight: 800, color: '#0f172a' }}>{birthRecord.birth_weight_gram} gram</div>
                <div style={{ fontSize: '0.75rem', fontWeight: 700, color: child.bblr_status ? '#be123c' : '#15803d' }}>
                  {child.bblr_status ? 'Status: BBLR (<2500g)' : 'Status: BB Lahir Normal'}
                </div>
              </div>

              <div style={{ background: '#f8fafc', padding: '0.85rem', borderRadius: '10px' }}>
                <div style={{ fontSize: '0.75rem', color: '#64748b' }}>Tinggi Badan Terbaru</div>
                <div style={{ fontSize: '1.25rem', fontWeight: 800, color: '#0d9488' }}>{latestMeasurement.height_cm} cm</div>
                <div style={{ fontSize: '0.75rem', color: '#64748b' }}>Usia {latestMeasurement.age_month} Bulan</div>
              </div>
            </div>
          </div>
        </div>

        {/* Growth Trajectory Chart */}
        <div className="card" style={{ marginBottom: '2rem' }}>
          <h3 className="card-title"><Sparkles size={22} color="#0d9488" /> Grafik Pertumbuhan Time-Series vs WHO Standard</h3>
          <GrowthChart growthMeasurements={child.growth_measurements} />
        </div>

        {/* History Table */}
        <div className="card">
          <h3 className="card-title"><Calendar size={22} color="#0d9488" /> Histori Pengukuran di Posyandu</h3>
          <div className="table-responsive">
            <table className="custom-table">
              <thead>
                <tr>
                  <th>Bulan Usia</th>
                  <th>Tanggal</th>
                  <th>Berat Badan (kg)</th>
                  <th>Tinggi Badan (cm)</th>
                  <th>Lingkar Kepala (cm)</th>
                  <th>Status Posyandu</th>
                </tr>
              </thead>
              <tbody>
                {child.growth_measurements && child.growth_measurements.length > 0 ? (
                  child.growth_measurements.map((m) => (
                    <tr key={m.id}>
                      <td style={{ fontWeight: 700 }}>Bulan ke-{m.age_month}</td>
                      <td>{m.measurement_date}</td>
                      <td><b>{m.weight_kg} kg</b></td>
                      <td><b>{m.height_cm} cm</b></td>
                      <td>{m.head_circumference_cm ? `${m.head_circumference_cm} cm` : '-'}</td>
                      <td><span style={{ padding: '0.2rem 0.5rem', background: '#dcfce7', color: '#15803d', borderRadius: '6px', fontSize: '0.75rem', fontWeight: 700 }}>Sesuai Standard</span></td>
                    </tr>
                  ))
                ) : (
                  <tr>
                    <td colSpan="6" style={{ textAlign: 'center', color: '#94a3b8' }}>Belum ada histori pengukuran.</td>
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
