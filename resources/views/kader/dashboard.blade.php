@extends('layouts.app')

@section('content')
<div x-data="kaderDashboard()" x-init="initData()" class="flex h-screen overflow-hidden bg-[#0f172a]">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-[#0b0f19] border-r border-white/5 flex flex-col">
        <div class="p-6">
            <div class="flex items-center gap-3 text-teal-400 font-bold text-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Si Tumbuh</span>
            </div>
            <div class="text-[0.65rem] text-slate-500 font-bold uppercase tracking-wider mt-1 ml-9">Kader Posyandu</div>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-4">
            <button @click="activeMenu = 'dashboard'" :class="activeMenu === 'dashboard' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'text-slate-400 hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Overview
            </button>
            <button @click="activeMenu = 'children'" :class="activeMenu === 'children' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'text-slate-400 hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Data Anak & Pengukuran
            </button>
        </nav>

        <div class="p-4 border-t border-white/5">
            <button onclick="handleLogout()" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl text-rose-400 hover:bg-rose-500/10 transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                Keluar
            </button>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto p-8">
        <!-- Hero Banner -->
        <div class="bg-gradient-to-r from-[#111827] to-[#0f172a] rounded-2xl p-8 border border-white/10 relative overflow-hidden mb-8 shadow-xl">
            <div class="absolute top-0 right-0 w-64 h-64 bg-teal-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
            
            <div class="relative z-10 flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-extrabold text-white mb-2">Dashboard Kader 👋</h1>
                    <p class="text-slate-400 max-w-xl">Pencatatan antropometri balita bulanan, otomatis terhubung dengan Machine Learning (XGBoost & Linear Regression) untuk mendeteksi risiko stunting.</p>
                </div>
                <button @click="showAddChildModal = true" class="bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold py-3 px-6 rounded-full shadow-[0_8px_25px_-5px_rgba(13,148,136,0.4)] transition-all flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    Registrasi Anak Baru
                </button>
            </div>
        </div>

        <!-- Dashboard View -->
        <div x-show="activeMenu === 'dashboard'" class="grid grid-cols-2 gap-6">
            <div class="bg-[#172033] rounded-2xl p-6 border border-white/5 flex items-center gap-6 shadow-lg">
                <div class="w-16 h-16 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <div>
                    <div class="text-slate-400 text-sm font-semibold uppercase tracking-wider">Total Balita</div>
                    <div class="text-3xl font-extrabold text-white mt-1" x-text="children.length">0</div>
                </div>
            </div>
        </div>

        <!-- Children View -->
        <div x-show="activeMenu === 'children'" style="display: none;" class="grid grid-cols-1 lg:grid-cols-[1fr_1.5fr] gap-6">
            
            <!-- List -->
            <div class="bg-[#172033] rounded-2xl border border-white/5 shadow-lg flex flex-col h-[600px]">
                <div class="p-5 border-b border-white/5">
                    <h3 class="text-lg font-bold text-white mb-4">Daftar Anak</h3>
                    <input type="text" x-model="search" @input.debounce.500ms="fetchChildren()" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-2.5 text-sm text-white focus:outline-none focus:border-teal-500 transition-all" placeholder="Cari nama...">
                </div>
                <div class="flex-1 overflow-y-auto p-3 space-y-2">
                    <template x-for="child in children" :key="child.id">
                        <div @click="selectChild(child.id)" :class="selectedChildId === child.id ? 'bg-teal-500/10 border-teal-500/30' : 'bg-white/5 border-transparent hover:bg-white/10'" class="p-4 rounded-xl border cursor-pointer transition-all">
                            <div class="flex justify-between items-center mb-1">
                                <div class="font-bold text-white" x-text="child.name"></div>
                                <span :class="getRiskClass(child.latest_prediction?.risk_level)" class="px-2 py-0.5 rounded text-[0.65rem] font-bold uppercase tracking-wider" x-text="child.latest_prediction?.risk_level || 'Belum Diukur'"></span>
                            </div>
                            <div class="text-xs text-slate-400">Ibu: <span x-text="child.mother?.name"></span></div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Detail -->
            <div x-show="selectedChild" class="bg-[#172033] rounded-2xl border border-white/5 shadow-lg p-6">
                <div class="flex justify-between items-start mb-6">
                    <div>
                        <h2 class="text-2xl font-extrabold text-white" x-text="selectedChild?.name"></h2>
                        <div class="text-sm text-slate-400 mt-1">Lahir: <span x-text="selectedChild?.birth_date"></span> • NIK: <span x-text="selectedChild?.nik || '-'"></span></div>
                    </div>
                    <button @click="showMeasurementModal = true" class="bg-teal-500/10 hover:bg-teal-500/20 text-teal-400 border border-teal-500/20 font-bold py-2 px-4 rounded-lg text-sm transition-all flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                        Input Pengukuran (Auto ML)
                    </button>
                </div>

                <div x-show="selectedChild?.latest_prediction" class="mb-6 p-4 rounded-xl border" :class="getRiskContainerClass(selectedChild?.latest_prediction?.risk_level)">
                    <div class="text-xs uppercase tracking-wider font-bold mb-1 opacity-70">Hasil Prediksi Machine Learning Terakhir</div>
                    <div class="text-xl font-extrabold capitalize mb-2" x-text="'Risiko: ' + selectedChild?.latest_prediction?.risk_level"></div>
                    <div class="text-sm opacity-90" x-text="selectedChild?.latest_prediction?.recommendation"></div>
                </div>

                <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Riwayat Pengukuran</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-xs uppercase bg-white/5 text-slate-400">
                            <tr>
                                <th class="px-4 py-3 rounded-l-lg">Tanggal</th>
                                <th class="px-4 py-3">Usia (Bln)</th>
                                <th class="px-4 py-3">BB (kg)</th>
                                <th class="px-4 py-3">TB (cm)</th>
                                <th class="px-4 py-3 rounded-r-lg">L.Kepala (cm)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="m in selectedChild?.growth_measurements" :key="m.id">
                                <tr class="border-b border-white/5 hover:bg-white/5">
                                    <td class="px-4 py-3" x-text="m.measurement_date"></td>
                                    <td class="px-4 py-3" x-text="m.age_month"></td>
                                    <td class="px-4 py-3 font-bold text-white" x-text="m.weight_kg"></td>
                                    <td class="px-4 py-3 font-bold text-white" x-text="m.height_cm"></td>
                                    <td class="px-4 py-3 text-slate-400" x-text="m.head_circumference_cm || '-'"></td>
                                </tr>
                            </template>
                            <tr x-show="!selectedChild?.growth_measurements?.length">
                                <td colspan="5" class="px-4 py-8 text-center text-slate-500">Belum ada riwayat pengukuran</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Registrasi Anak -->
    <div x-show="showAddChildModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-[#172033] border border-white/10 rounded-2xl w-full max-w-3xl shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
            <div class="p-6 border-b border-white/10 flex justify-between items-center bg-white/5">
                <h3 class="text-xl font-bold text-white">Registrasi Ibu & Anak Baru</h3>
                <button @click="showAddChildModal = false" class="text-slate-400 hover:text-white"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
            </div>
            
            <form @submit.prevent="saveChild" class="p-6 overflow-y-auto flex-1">
                <h4 class="text-teal-400 text-sm font-bold uppercase tracking-wider mb-4 pb-2 border-b border-white/5">Data Ibu & Kehamilan</h4>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Nama Ibu</label><input type="text" x-model="newChild.mother_name" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">NIK Ibu</label><input type="text" x-model="newChild.mother_nik" class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Umur (Thn)</label><input type="number" x-model="newChild.mother_age" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">LILA (cm)</label><input type="number" step="0.1" x-model="newChild.lila_cm" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Kunj. ANC</label><input type="number" x-model="newChild.anc_visits" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>

                <h4 class="text-teal-400 text-sm font-bold uppercase tracking-wider mb-4 pb-2 border-b border-white/5">Data Anak & Kelahiran</h4>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Nama Anak</label><input type="text" x-model="newChild.child_name" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Jenis Kelamin</label><select x-model="newChild.gender" class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"><option value="L">Laki-Laki</option><option value="P">Perempuan</option></select></div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-4">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Tgl Lahir</label><input type="date" x-model="newChild.birth_date" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Usia Kandungan (Mg)</label><input type="number" x-model="newChild.gestational_age_weeks" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Tempat Lahir</label><input type="text" x-model="newChild.birth_place" class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Berat Lahir (g)</label><input type="number" x-model="newChild.birth_weight_gram" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Panjang (cm)</label><input type="number" step="0.1" x-model="newChild.birth_length_cm" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">L. Kepala (cm)</label><input type="number" step="0.1" x-model="newChild.birth_head_circumference_cm" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" @click="showAddChildModal = false" class="px-5 py-2.5 rounded-xl border border-white/10 text-white hover:bg-white/5 font-semibold text-sm">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-teal-500 hover:bg-teal-400 text-slate-900 font-bold text-sm shadow-[0_4px_15px_-3px_rgba(13,148,136,0.5)]">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Pengukuran -->
    <div x-show="showMeasurementModal" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-sm p-4">
        <div class="bg-[#172033] border border-white/10 rounded-2xl w-full max-w-lg shadow-2xl p-6">
            <h3 class="text-xl font-bold text-white mb-6">Input Pengukuran Bulanan & Prediksi ML</h3>
            <form @submit.prevent="saveMeasurement">
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Usia Anak (Bulan)</label><input type="number" x-model="newMeasurement.age_month" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">Tanggal</label><input type="date" x-model="newMeasurement.measurement_date" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>
                <div class="grid grid-cols-3 gap-4 mb-8">
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">BB (kg)</label><input type="number" step="0.01" x-model="newMeasurement.weight_kg" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">TB (cm)</label><input type="number" step="0.1" x-model="newMeasurement.height_cm" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                    <div><label class="block text-xs font-semibold text-slate-400 mb-1">L. Kepala (cm)</label><input type="number" step="0.1" x-model="newMeasurement.head_circumference_cm" required class="w-full bg-[#0b0f19] border border-white/10 rounded-lg px-3 py-2 text-white"></div>
                </div>

                <div class="flex justify-end gap-3">
                    <button type="button" @click="showMeasurementModal = false" class="px-5 py-2.5 rounded-xl border border-white/10 text-white hover:bg-white/5 font-semibold text-sm">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-500 hover:bg-indigo-400 text-white font-bold text-sm shadow-[0_4px_15px_-3px_rgba(99,102,241,0.5)] flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v20"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
                        Simpan & Autotrain
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function kaderDashboard() {
    return {
        activeMenu: 'dashboard',
        children: [],
        search: '',
        selectedChildId: null,
        selectedChild: null,
        showAddChildModal: false,
        showMeasurementModal: false,
        newChild: {
            mother_name: '', mother_nik: '', mother_age: 26, puskesmas_id: 1, pregnancy_number: 1,
            gestational_age_weeks: 38, lila_cm: 24.0, anc_visits: 4, child_name: '', gender: 'L',
            birth_date: new Date().toISOString().split('T')[0], birth_place: 'Puskesmas',
            birth_weight_gram: 3100, birth_length_cm: 49.0, birth_head_circumference_cm: 34.0
        },
        newMeasurement: {
            measurement_date: new Date().toISOString().split('T')[0], age_month: 12,
            weight_kg: 8.5, height_cm: 72.0, head_circumference_cm: 43.0
        },

        initData() {
            this.fetchChildren();
        },

        async fetchChildren() {
            try {
                const res = await axios.get('/api/kader/children', { params: { search: this.search } });
                if (res.data.success) {
                    this.children = res.data.children;
                }
            } catch (err) { console.error(err); }
        },

        async selectChild(id) {
            this.selectedChildId = id;
            try {
                const res = await axios.get('/api/kader/children/' + id);
                if (res.data.success) {
                    this.selectedChild = res.data.child;
                }
            } catch (err) { console.error(err); }
        },

        async saveChild() {
            try {
                const res = await axios.post('/api/kader/children', this.newChild);
                if (res.data.success) {
                    alert('Data anak berhasil ditambahkan! Sistem menjadwalkan retraining ML.');
                    this.showAddChildModal = false;
                    this.fetchChildren();
                }
            } catch (err) { alert('Gagal menambahkan data. Periksa input.'); }
        },

        async saveMeasurement() {
            if (!this.selectedChildId) return;
            try {
                const res = await axios.post('/api/kader/children/' + this.selectedChildId + '/measurement', this.newMeasurement);
                if (res.data.success) {
                    alert('Pengukuran berhasil! Risk Level: ' + res.data.prediction.risk_level.toUpperCase() + '. Proses Retraining ML Otomatis dijalankan.');
                    this.showMeasurementModal = false;
                    this.selectChild(this.selectedChildId);
                }
            } catch (err) { alert('Gagal menyimpan pengukuran.'); }
        },

        getRiskClass(level) {
            if (level === 'tinggi') return 'bg-rose-500/20 text-rose-400 border border-rose-500/30';
            if (level === 'sedang') return 'bg-amber-500/20 text-amber-400 border border-amber-500/30';
            if (level === 'rendah') return 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30';
            return 'bg-slate-500/20 text-slate-400 border border-slate-500/30';
        },

        getRiskContainerClass(level) {
            if (level === 'tinggi') return 'bg-rose-500/10 border-rose-500/20 text-rose-200';
            if (level === 'sedang') return 'bg-amber-500/10 border-amber-500/20 text-amber-200';
            if (level === 'rendah') return 'bg-emerald-500/10 border-emerald-500/20 text-emerald-200';
            return 'bg-slate-500/10 border-slate-500/20 text-slate-200';
        }
    };
}

async function handleLogout() {
    const f = document.createElement('form');
    f.method = 'POST';
    f.action = '/logout';
    const c = document.createElement('input');
    c.type = 'hidden';
    c.name = '_token';
    c.value = '{{ csrf_token() }}';
    f.appendChild(c);
    document.body.appendChild(f);
    f.submit();
}
</script>
@endsection
