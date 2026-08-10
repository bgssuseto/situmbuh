import React, { useEffect, useState } from 'react';
import axios from 'axios';
import { Plus, Search, Activity, UserPlus, FileText, Check, AlertCircle, Calendar } from 'lucide-react';
import GrowthChart from '../components/GrowthChart';

export default function KaderDashboard() {
  const [children, setChildren] = useState([]);
  const [puskesmas, setPuskesmas] = useState(null);
  const [selectedChild, setSelectedChild] = useState(null);
  const [childDetail, setChildDetail] = useState(null);
  const [search, setSearch] = useState('');
  const [showAddChildModal, setShowAddChildModal] = useState(false);
  const [showMeasurementModal, setShowMeasurementModal] = useState(false);
  const [loading, setLoading] = useState(false);

  // Add Child Form State
  const [newChild, setNewChild] = useState({
    mother_name: '',
    mother_nik: '',
    mother_age: 26,
    puskesmas_id: 1,
    child_name: '',
    gender: 'L',
    birth_date: '2025-01-01',
    birth_weight_gram: 3100,
    birth_length_cm: 49.0,
    birth_head_circumference_cm: 34.0,
    lila_cm: 24.0,
    anc_visits: 4,
  });

  // Measurement Form State
  const [newMeasurement, setNewMeasurement] = useState({
    measurement_date: new Date().toISOString().split('T')[0],
    age_month: 12,
    weight_kg: 8.5,
    height_cm: 72.0,
    head_circumference_cm: 43.0,
    notes: '',
  });

  useEffect(() => {
    fetchChildren();
  }, [search]);

  const fetchChildren = async () => {
    try {
      const res = await axios.get('/api/kader/children', { params: { search } });
      if (res.data.success) {
        setChildren(res.data.children);
        if (res.data.puskesmas) setPuskesmas(res.data.puskesmas);
      }
    } catch (err) {
      console.error('Error fetching children:', err);
    }
  };

  const handleSelectChild = async (childId) => {
    try {
      setLoading(true);
      const res = await axios.get(`/api/kader/children/${childId}`);
      if (res.data.success) {
        setChildDetail(res.data.child);
        setSelectedChild(childId);
      }
    } catch (err) {
      console.error('Error fetching child detail:', err);
    } finally {
      setLoading(false);
    }
  };

  const handleSaveChild = async (e) => {
    e.preventDefault();
    try {
      const res = await axios.post('/api/kader/children', {
        ...newChild,
        puskesmas_id: puskesmas ? puskesmas.id : 1,
      });

      if (res.data.success) {
        alert('Data anak berhasil ditambahkan!');
        setShowAddChildModal(false);
        fetchChildren();
      }
    } catch (err) {
      alert('Gagal menambahkan data anak. Periksa inputan.');
    }
  };

  const handleSaveMeasurement = async (e) => {
    e.preventDefault();
    if (!selectedChild) return;

    try {
      const res = await axios.post(`/api/kader/children/${selectedChild}/measurement`, newMeasurement);
      if (res.data.success) {
        alert(`Pengukuran berhasil disimpan & Prediksi ML: Risk Level ${res.data.prediction.risk_level.toUpperCase()}`);
        setShowMeasurementModal(false);
        handleSelectChild(selectedChild);
      }
    } catch (err) {
      alert('Gagal menyimpan pengukuran.');
    }
  };

  return (
    <div>
      <div className="hero-section">
        <div className="hero-inner">
          <div style={{ display: 'inline-flex', alignItems: 'center', gap: '0.5rem', background: 'rgba(255,255,255,0.15)', padding: '0.4rem 1rem', borderRadius: '9999px', fontSize: '0.85rem', fontWeight: 600, marginBottom: '1rem' }}>
            <Activity size={16} /> Portal Pemantauan Kader Posyandu
          </div>
          <h1 style={{ fontSize: '2.5rem', fontWeight: 800, marginBottom: '0.5rem' }}>
            Wilayah: {puskesmas ? puskesmas.name : 'Puskesmas Sidorekso'}
          </h1>
          <p style={{ color: '#cbd5e1', maxWidth: '640px', fontSize: '1rem' }}>
            Pencatatan data bayi, pengukuran antropometri bulanan, pemicu prediksi Machine Learning risiko stunting, dan catatan intervensi gizi.
          </p>
        </div>
      </div>

      <div className="main-content">
        <div style={{ display: 'grid', gridTemplateColumns: selectedChild ? '1fr 1.3fr' : '1fr', gap: '1.5rem' }}>
          {/* Children List Column */}
          <div className="card">
            <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between', marginBottom: '1.25rem' }}>
              <h3 className="card-title" style={{ margin: 0 }}><Activity size={22} color="#0d9488" /> Daftar Anak</h3>
              <button onClick={() => setShowAddChildModal(true)} className="btn btn-primary">
                <UserPlus size={18} /> Tambah Anak
              </button>
            </div>

            {/* Search input */}
            <div className="form-group" style={{ position: 'relative' }}>
              <Search size={18} color="#94a3b8" style={{ position: 'absolute', left: '12px', top: '12px' }} />
              <input
                type="text"
                className="form-control"
                style={{ paddingLeft: '38px' }}
                placeholder="Cari nama anak / NIK / nama ibu..."
                value={search}
                onChange={(e) => setSearch(e.target.value)}
              />
            </div>

            <div style={{ display: 'grid', gap: '0.75rem', maxHeight: '550px', overflowY: 'auto' }}>
              {children.map((c) => {
                const latestRisk = c.latest_prediction?.risk_level || 'rendah';
                const isSelected = selectedChild === c.id;

                return (
                  <div
                    key={c.id}
                    onClick={() => handleSelectChild(c.id)}
                    style={{
                      padding: '1rem',
                      borderRadius: '12px',
                      border: isSelected ? '2px solid #0d9488' : '1px solid #e2e8f0',
                      background: isSelected ? '#f0fdf4' : '#ffffff',
                      cursor: 'pointer',
                      transition: 'all 0.2s ease',
                    }}
                  >
                    <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
                      <div style={{ fontWeight: 700, fontSize: '1rem', color: '#0f172a' }}>{c.name}</div>
                      <span className={`risk-badge risk-${latestRisk}`}>{latestRisk}</span>
                    </div>

                    <div style={{ fontSize: '0.8125rem', color: '#64748b', marginTop: '0.35rem' }}>
                      Ibu: <b>{c.mother?.name}</b> • Lahir: {c.birth_date}
                    </div>

                    <div style={{ display: 'flex', gap: '0.5rem', marginTop: '0.5rem', fontSize: '0.75rem' }}>
                      {c.bblr_status ? (
                        <span style={{ background: '#ffe4e6', color: '#be123c', padding: '0.15rem 0.5rem', borderRadius: '4px', fontWeight: 700 }}>BBLR</span>
                      ) : (
                        <span style={{ background: '#f1f5f9', color: '#475569', padding: '0.15rem 0.5rem', borderRadius: '4px', fontWeight: 600 }}>BB Normal</span>
                      )}
                      <span style={{ background: '#e0e7ff', color: '#3730a3', padding: '0.15rem 0.5rem', borderRadius: '4px', fontWeight: 600 }}>{c.gender === 'L' ? 'Laki-Laki' : 'Perempuan'}</span>
                    </div>
                  </div>
                );
              })}
            </div>
          </div>

          {/* Child Detail Column */}
          {selectedChild && childDetail && (
            <div style={{ display: 'grid', gap: '1.5rem' }}>
              <div className="card">
                <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: '1rem' }}>
                  <div>
                    <h2 style={{ fontSize: '1.5rem', fontWeight: 800, color: '#0f172a' }}>{childDetail.name}</h2>
                    <div style={{ color: '#64748b', fontSize: '0.875rem' }}>
                      NIK: {childDetail.nik || '-'} • Ibu: <b>{childDetail.mother?.name}</b> ({childDetail.mother?.puskesmas?.name})
                    </div>
                  </div>
                  <button onClick={() => setShowMeasurementModal(true)} className="btn btn-primary">
                    <Plus size={18} /> Input Pengukuran ML
                  </button>
                </div>

                {/* Stunting ML Banner */}
                {childDetail.latest_prediction && (
                  <div style={{ padding: '1.25rem', borderRadius: '14px', background: childDetail.latest_prediction.risk_level === 'tinggi' ? '#fff1f2' : (childDetail.latest_prediction.risk_level === 'sedang' ? '#fffbeb' : '#f0fdf4'), border: '1px solid #cbd5e1', marginBottom: '1.5rem' }}>
                    <div style={{ display: 'flex', alignItems: 'center', justifyContent: 'space-between' }}>
                      <div>
                        <div style={{ fontSize: '0.75rem', textTransform: 'uppercase', letterSpacing: '0.05em', fontWeight: 700, color: '#64748b' }}>Prediksi ML Risiko Stunting</div>
                        <div style={{ fontSize: '1.25rem', fontWeight: 800, textTransform: 'capitalize', color: childDetail.latest_prediction.risk_level === 'tinggi' ? '#be123c' : (childDetail.latest_prediction.risk_level === 'sedang' ? '#b45309' : '#15803d') }}>
                          Kategori Risk: {childDetail.latest_prediction.risk_level}
                        </div>
                      </div>
                      <div style={{ textAlign: 'right' }}>
                        <div style={{ fontSize: '0.75rem', color: '#64748b' }}>Prediksi Tinggi Badan Target:</div>
                        <div style={{ fontSize: '1.25rem', fontWeight: 800, color: '#0d9488' }}>{childDetail.latest_prediction.predicted_height} cm</div>
                      </div>
                    </div>
                    <div style={{ marginTop: '0.75rem', fontSize: '0.875rem', color: '#334155', lineHeight: 1.5, background: 'rgba(255,255,255,0.7)', padding: '0.75rem', borderRadius: '8px' }}>
                      💡 <b>Rekomendasi:</b> {childDetail.latest_prediction.recommendation}
                    </div>
                  </div>
                )}

                {/* Time-series Growth Chart */}
                <h4 style={{ fontSize: '1rem', fontWeight: 700, marginBottom: '0.75rem' }}>Grafik Tumbuh Kembang Time-Series</h4>
                <GrowthChart growthMeasurements={childDetail.growth_measurements} />
              </div>
            </div>
          )}
        </div>
      </div>

      {/* Modal Add Child */}
      {showAddChildModal && (
        <div className="modal-overlay">
          <div className="modal-content">
            <h3 style={{ fontSize: '1.25rem', fontWeight: 800, marginBottom: '1.25rem' }}>Registrasi Ibu &amp; Anak Baru</h3>
            <form onSubmit={handleSaveChild}>
              <div className="form-group">
                <label className="form-label">Nama Ibu</label>
                <input type="text" className="form-control" required value={newChild.mother_name} onChange={(e) => setNewChild({ ...newChild, mother_name: e.target.value })} />
              </div>

              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
                <div className="form-group">
                  <label className="form-label">Nama Anak</label>
                  <input type="text" className="form-control" required value={newChild.child_name} onChange={(e) => setNewChild({ ...newChild, child_name: e.target.value })} />
                </div>
                <div className="form-group">
                  <label className="form-label">Jenis Kelamin</label>
                  <select className="form-control" value={newChild.gender} onChange={(e) => setNewChild({ ...newChild, gender: e.target.value })}>
                    <option value="L">Laki-Laki</option>
                    <option value="P">Perempuan</option>
                  </select>
                </div>
              </div>

              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
                <div className="form-group">
                  <label className="form-label">Berat Lahir (Gram)</label>
                  <input type="number" className="form-control" required value={newChild.birth_weight_gram} onChange={(e) => setNewChild({ ...newChild, birth_weight_gram: e.target.value })} />
                  <span style={{ fontSize: '0.75rem', color: '#64748b' }}>&lt; 2500g tergolong BBLR</span>
                </div>
                <div className="form-group">
                  <label className="form-label">Panjang Lahir (cm)</label>
                  <input type="number" step="0.1" className="form-control" required value={newChild.birth_length_cm} onChange={(e) => setNewChild({ ...newChild, birth_length_cm: e.target.value })} />
                </div>
              </div>

              <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.75rem', marginTop: '1.5rem' }}>
                <button type="button" onClick={() => setShowAddChildModal(false)} className="btn btn-secondary">Batal</button>
                <button type="submit" className="btn btn-primary">Simpan Data</button>
              </div>
            </form>
          </div>
        </div>
      )}

      {/* Modal Input Measurement */}
      {showMeasurementModal && (
        <div className="modal-overlay">
          <div className="modal-content">
            <h3 style={{ fontSize: '1.25rem', fontWeight: 800, marginBottom: '1.25rem' }}>Input Pengukuran Bulanan &amp; Prediksi ML</h3>
            <form onSubmit={handleSaveMeasurement}>
              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
                <div className="form-group">
                  <label className="form-label">Usia Anak (Bulan)</label>
                  <input type="number" className="form-control" required value={newMeasurement.age_month} onChange={(e) => setNewMeasurement({ ...newMeasurement, age_month: e.target.value })} />
                </div>
                <div className="form-group">
                  <label className="form-label">Tanggal Pengukuran</label>
                  <input type="date" className="form-control" required value={newMeasurement.measurement_date} onChange={(e) => setNewMeasurement({ ...newMeasurement, measurement_date: e.target.value })} />
                </div>
              </div>

              <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '1rem' }}>
                <div className="form-group">
                  <label className="form-label">Berat Badan (kg)</label>
                  <input type="number" step="0.01" className="form-control" required value={newMeasurement.weight_kg} onChange={(e) => setNewMeasurement({ ...newMeasurement, weight_kg: e.target.value })} />
                </div>
                <div className="form-group">
                  <label className="form-label">Tinggi/Panjang Badan (cm)</label>
                  <input type="number" step="0.1" className="form-control" required value={newMeasurement.height_cm} onChange={(e) => setNewMeasurement({ ...newMeasurement, height_cm: e.target.value })} />
                </div>
              </div>

              <div style={{ display: 'flex', justifyContent: 'flex-end', gap: '0.75rem', marginTop: '1.5rem' }}>
                <button type="button" onClick={() => setShowMeasurementModal(false)} className="btn btn-secondary">Batal</button>
                <button type="submit" className="btn btn-primary">Simpan &amp; Kalkulasi ML</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </div>
  );
}
