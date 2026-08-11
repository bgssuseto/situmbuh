@extends('layouts.app')

@section('content')
<div x-data="ibuDashboard()" x-init="initData()" class="flex h-screen overflow-hidden bg-[#0f172a]">
    
    <!-- Sidebar -->
    <aside class="w-64 bg-[#0b0f19] border-r border-white/5 flex flex-col">
        <div class="p-6">
            <div class="flex items-center gap-3 text-teal-400 font-bold text-xl">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
                <span>Si Tumbuh</span>
            </div>
            <div class="text-[0.65rem] text-slate-500 font-bold uppercase tracking-wider mt-1 ml-9">Ibu Balita</div>
        </div>

        <nav class="flex-1 px-4 space-y-2 mt-4">
            <button class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-sm font-semibold bg-teal-500/10 text-teal-400 border border-teal-500/20">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                Profil Anak Saya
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
        <div class="bg-gradient-to-r from-[#111827] to-[#0f172a] rounded-2xl p-8 border border-white/10 relative overflow-hidden mb-8 shadow-xl">
            <h1 class="text-3xl font-extrabold text-white mb-2">Halo, <span x-text="mother?.name"></span> 👋</h1>
            <p class="text-slate-400 max-w-xl">Pantau perkembangan anak Anda. Data diukur setiap bulan di <span x-text="mother?.puskesmas?.name" class="font-bold"></span>.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-[1.5fr_1fr] gap-6">
            <template x-for="child in children" :key="child.id">
                <div class="bg-[#172033] rounded-2xl border border-white/5 shadow-lg p-6">
                    <h2 class="text-2xl font-extrabold text-white mb-1" x-text="child.name"></h2>
                    <div class="text-sm text-slate-400 mb-6">Lahir: <span x-text="child.birth_date"></span></div>

                    <div x-show="child.latest_prediction" class="p-4 rounded-xl border mb-6" :class="child.latest_prediction?.risk_level === 'tinggi' ? 'bg-rose-500/10 border-rose-500/20 text-rose-200' : (child.latest_prediction?.risk_level === 'sedang' ? 'bg-amber-500/10 border-amber-500/20 text-amber-200' : 'bg-emerald-500/10 border-emerald-500/20 text-emerald-200')">
                        <div class="text-xs uppercase tracking-wider font-bold mb-1 opacity-70">Status Risiko Stunting (Machine Learning)</div>
                        <div class="text-xl font-extrabold capitalize mb-2" x-text="child.latest_prediction?.risk_level"></div>
                        <div class="text-sm opacity-90" x-text="child.latest_prediction?.recommendation"></div>
                    </div>

                    <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider mb-4 border-b border-white/10 pb-2">Riwayat Pertumbuhan</h3>
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="text-xs uppercase bg-white/5 text-slate-400">
                            <tr>
                                <th class="px-4 py-3">Usia (Bln)</th>
                                <th class="px-4 py-3">BB (kg)</th>
                                <th class="px-4 py-3">TB (cm)</th>
                                <th class="px-4 py-3">L.Kepala</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="m in child.growth_measurements" :key="m.id">
                                <tr class="border-b border-white/5 hover:bg-white/5">
                                    <td class="px-4 py-3" x-text="m.age_month"></td>
                                    <td class="px-4 py-3 font-bold text-white" x-text="m.weight_kg"></td>
                                    <td class="px-4 py-3 font-bold text-white" x-text="m.height_cm"></td>
                                    <td class="px-4 py-3 text-slate-400" x-text="m.head_circumference_cm || '-'"></td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </template>
        </div>
    </main>
</div>

<script>
function ibuDashboard() {
    return {
        mother: null,
        children: [],

        initData() {
            this.fetchData();
        },

        async fetchData() {
            try {
                const res = await axios.get('/api/ibu/monitoring');
                if (res.data.success) {
                    this.mother = res.data.mother;
                    this.children = res.data.children;
                }
            } catch (err) { console.error(err); }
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
