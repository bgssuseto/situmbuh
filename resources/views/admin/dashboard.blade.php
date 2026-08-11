@extends('layouts.app')

@section('content')
<div x-data="adminDashboard()" x-init="initData()" class="flex h-screen overflow-hidden bg-[#0f172a]">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-[#0b0f19] border-r border-white/5 flex flex-col">
        <div class="p-6">
            <div class="flex items-center gap-3 text-teal-400 font-bold text-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Si Tumbuh</span>
            </div>
            <div class="text-[0.65rem] text-slate-500 font-bold uppercase tracking-wider mt-1 ml-9">Super Administrator</div>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-4">
            <div class="text-xs font-bold text-slate-500 uppercase tracking-wider mb-2 px-4">Menu Utama</div>
            <button @click="activeMenu = 'dashboard'" :class="activeMenu === 'dashboard' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'text-slate-400 hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                Overview
            </button>
            <button @click="activeMenu = 'users'" :class="activeMenu === 'users' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'text-slate-400 hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                Manajemen Pengguna
            </button>
            <button @click="activeMenu = 'ml_status'" :class="activeMenu === 'ml_status' ? 'bg-teal-500/10 text-teal-400 border border-teal-500/20' : 'text-slate-400 hover:bg-white/5'" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
                Status Python ML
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
            <h1 class="text-3xl font-extrabold text-white mb-2 relative z-10">Admin Control Panel 👋</h1>
            <p class="text-slate-400 max-w-xl relative z-10">Kelola master data, pantau penyebaran stunting, dan pastikan integrasi Machine Learning berjalan tanpa hambatan.</p>
        </div>

        <!-- Dashboard View -->
        <div x-show="activeMenu === 'dashboard'" class="grid grid-cols-4 gap-6">
            <div class="bg-[#172033] rounded-2xl p-6 border border-white/5 flex items-center gap-4 shadow-lg">
                <div class="w-12 h-12 rounded-full bg-indigo-500/20 text-indigo-400 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
                <div><div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Total Balita</div><div class="text-2xl font-bold text-white" x-text="data?.kpis?.total_children || 0"></div></div>
            </div>
            <div class="bg-[#172033] rounded-2xl p-6 border border-white/5 flex items-center gap-4 shadow-lg">
                <div class="w-12 h-12 rounded-full bg-rose-500/20 text-rose-400 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
                <div><div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Risiko BBLR</div><div class="text-2xl font-bold text-white" x-text="data?.kpis?.bblr_count || 0"></div></div>
            </div>
            <div class="bg-[#172033] rounded-2xl p-6 border border-white/5 flex items-center gap-4 shadow-lg">
                <div class="w-12 h-12 rounded-full bg-teal-500/20 text-teal-400 flex items-center justify-center"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
                <div><div class="text-slate-400 text-xs font-semibold uppercase tracking-wider">Kader</div><div class="text-2xl font-bold text-white" x-text="data?.kpis?.total_kader || 0"></div></div>
            </div>
        </div>

        <!-- Users View -->
        <div x-show="activeMenu === 'users'" style="display: none;" class="bg-[#172033] rounded-2xl border border-white/5 shadow-lg flex flex-col h-[600px]">
            <div class="p-6 border-b border-white/5">
                <h3 class="text-lg font-bold text-white">Daftar Pengguna Sistem</h3>
            </div>
            <div class="flex-1 overflow-y-auto p-0">
                <table class="w-full text-left text-sm text-slate-300">
                    <thead class="text-xs uppercase bg-white/5 text-slate-400">
                        <tr>
                            <th class="px-6 py-4">Nama & Email</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Puskesmas</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <template x-for="u in usersData.users" :key="u.id">
                            <tr class="border-b border-white/5 hover:bg-white/5">
                                <td class="px-6 py-4">
                                    <div class="font-bold text-white" x-text="u.name"></div>
                                    <div class="text-xs text-slate-500" x-text="u.email"></div>
                                </td>
                                <td class="px-6 py-4 uppercase tracking-wider text-xs font-bold text-indigo-400" x-text="u.role?.name"></td>
                                <td class="px-6 py-4" x-text="u.puskesmas?.name || '-'"></td>
                                <td class="px-6 py-4">
                                    <span x-show="u.is_active" class="px-2 py-1 bg-emerald-500/10 text-emerald-400 rounded text-xs font-bold border border-emerald-500/20">Aktif</span>
                                    <span x-show="!u.is_active" class="px-2 py-1 bg-rose-500/10 text-rose-400 rounded text-xs font-bold border border-rose-500/20">Nonaktif</span>
                                </td>
                                <td class="px-6 py-4">
                                    <button @click="toggleUser(u.id)" class="px-3 py-1.5 rounded-lg border text-xs font-bold transition-all"
                                        :class="u.is_active ? 'border-rose-500/30 text-rose-400 hover:bg-rose-500/10' : 'border-emerald-500/30 text-emerald-400 hover:bg-emerald-500/10'"
                                        x-text="u.is_active ? 'Nonaktifkan' : 'Aktifkan'">
                                    </button>
                                </td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- ML Status View -->
        <div x-show="activeMenu === 'ml_status'" style="display: none;">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-xl font-bold text-white">Status Python Service & Retraining</h2>
                <div class="flex gap-2">
                    <button x-show="mlStatusData?.ml_service?.status !== 'running'" @click="startPythonServer()" class="bg-emerald-600 hover:bg-emerald-500 text-white font-bold py-2 px-4 rounded-xl shadow-lg transition-all text-sm">
                        ▶ Autostart Python
                    </button>
                    <button x-show="mlStatusData?.ml_service?.status === 'running'" @click="stopPythonServer()" class="bg-rose-600 hover:bg-rose-500 text-white font-bold py-2 px-4 rounded-xl shadow-lg transition-all text-sm">
                        ⏹ Stop Python
                    </button>
                    <button @click="fetchMlStatus()" class="bg-teal-500/10 hover:bg-teal-500/20 text-teal-400 border border-teal-500/30 font-bold py-2 px-4 rounded-xl shadow-lg transition-all text-sm">
                        ↻ Refresh Status
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Status Card -->
                <div class="bg-[#172033] rounded-2xl p-6 border border-white/5 shadow-lg">
                    <div class="text-slate-400 text-sm font-semibold uppercase tracking-wider mb-4">Koneksi Server (Port 5050)</div>
                    <div x-show="mlStatusData?.ml_service?.status === 'running'" class="flex items-center gap-3 text-emerald-400 font-extrabold text-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                        RUNNING
                        <span class="text-sm font-normal text-slate-500 ml-2">(Resp: <span x-text="mlStatusData?.ml_service?.response_time_ms"></span>ms)</span>
                    </div>
                    <div x-show="mlStatusData?.ml_service?.status !== 'running'" class="flex items-center gap-3 text-rose-400 font-extrabold text-2xl">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
                        OFFLINE
                    </div>

                    <div class="mt-6 space-y-3">
                        <div class="bg-white/5 border border-white/10 rounded-lg p-3 flex justify-between">
                            <span class="text-slate-400 text-sm font-semibold">Model Linear Regression</span>
                            <span :class="mlStatusData?.ml_service?.models_loaded?.linear_regression ? 'text-emerald-400' : 'text-rose-400'" class="font-bold text-sm" x-text="mlStatusData?.ml_service?.models_loaded?.linear_regression ? 'Loaded ✅' : 'Missing ❌'"></span>
                        </div>
                        <div class="bg-white/5 border border-white/10 rounded-lg p-3 flex justify-between">
                            <span class="text-slate-400 text-sm font-semibold">Model XGBoost</span>
                            <span :class="mlStatusData?.ml_service?.models_loaded?.xgboost ? 'text-emerald-400' : 'text-rose-400'" class="font-bold text-sm" x-text="mlStatusData?.ml_service?.models_loaded?.xgboost ? 'Loaded ✅' : 'Missing ❌'"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>
</div>

<script>
function adminDashboard() {
    return {
        activeMenu: 'dashboard',
        data: null,
        usersData: { users: [] },
        mlStatusData: null,

        initData() {
            this.fetchDashboard();
            this.$watch('activeMenu', val => {
                if(val === 'users') this.fetchUsers();
                if(val === 'ml_status') this.fetchMlStatus();
            });
        },

        async fetchDashboard() {
            try {
                const res = await axios.get('/api/admin/dashboard');
                if (res.data.success) this.data = res.data;
            } catch (err) { console.error(err); }
        },

        async fetchUsers() {
            try {
                const res = await axios.get('/api/admin/users');
                if (res.data.success) this.usersData = res.data;
            } catch (err) { console.error(err); }
        },

        async toggleUser(id) {
            try {
                await axios.patch('/api/admin/users/' + id + '/toggle');
                this.fetchUsers();
            } catch (err) { console.error(err); }
        },

        async fetchMlStatus() {
            try {
                const res = await axios.get('/api/admin/ml-status');
                if (res.data.success) this.mlStatusData = res.data;
            } catch (err) { console.error(err); }
        },

        async startPythonServer() {
            try {
                const res = await axios.post('/api/admin/python-start');
                if (res.data.success) {
                    alert('Command dikirim! Tunggu beberapa detik dan refresh status.');
                    setTimeout(() => this.fetchMlStatus(), 3000);
                }
            } catch (err) { alert('Gagal memulai service. Error: ' + err.message); }
        },
        
        async stopPythonServer() {
            if(!confirm('Yakin ingin mematikan service Python (Port 5000)?')) return;
            try {
                const res = await axios.post('/api/admin/python-stop');
                if (res.data.success) {
                    alert('Command stop dikirim!');
                    setTimeout(() => this.fetchMlStatus(), 2000);
                }
            } catch (err) { alert('Gagal mematikan service. Error: ' + err.message); }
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
