@extends('layouts.app')

@section('title', 'KosFinder UIN Samata - Temukan Kos Terbaik')

@section('content')
<!-- Header & Search -->
<section class="bg-white border-b py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900">Temukan Kos Terbaik di Sekitar Kampus UIN Alauddin</h1>
        <p class="text-gray-500 mt-1 text-sm">Bandingkan harga, fasilitas, dan lokasi kos di sekitar Kampus II Samata langsung di peta.</p>
        
        <div class="mt-5 flex gap-2 max-w-2xl">
            <input type="text" id="search" placeholder="Cari nama kos, alamat, atau wilayah..." 
                class="flex-1 border rounded-md px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#1b4332]">
            <button onclick="loadKos()" class="bg-[#1b4332] text-white px-6 py-2 rounded-md text-sm font-medium hover:bg-[#143326]">
                Cari
            </button>
        </div>
    </div>
</section>

<!-- Filter + Daftar Kos (Kiri) & Peta (Kanan) -->
<section id="jelajahi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        
        <!-- Sidebar Kiri -->
        <div class="lg:col-span-4 space-y-4">
            <!-- Box Filter -->
            <div class="bg-white p-4 rounded-lg border space-y-3">
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Harga min (Rp)</label>
                        <input type="number" id="min_harga" class="w-full border rounded px-2.5 py-1.5 text-sm mt-1" placeholder="500000">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Harga maks (Rp)</label>
                        <input type="number" id="max_harga" class="w-full border rounded px-2.5 py-1.5 text-sm mt-1" placeholder="1500000">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs text-gray-500">Jarak maks (km)</label>
                        <input type="number" step="0.1" id="max_jarak" class="w-full border rounded px-2.5 py-1.5 text-sm mt-1" placeholder="2">
                    </div>
                    <div>
                        <label class="text-xs text-gray-500">Fasilitas</label>
                        <input type="text" id="fasilitas" class="w-full border rounded px-2.5 py-1.5 text-sm mt-1" placeholder="WiFi, AC">
                    </div>
                </div>
                <div class="flex gap-2 pt-1">
                    <button onclick="loadKos()" class="bg-[#1b4332] text-white px-4 py-1.5 rounded text-sm font-medium hover:bg-[#143326]">Terapkan</button>
                    <button onclick="resetFilter()" class="border px-4 py-1.5 rounded text-sm hover:bg-gray-50">Hapus filter</button>
                </div>
            </div>

            <!-- Baris Info & Tombol Bandingkan -->
            <div class="flex items-center justify-between">
                <p id="jumlah-kos" class="text-sm font-semibold text-gray-700">Memuat data kos...</p>
                <button id="btn-compare" onclick="bandingkanKos()" class="hidden bg-emerald-700 text-white text-xs px-3 py-1.5 rounded font-medium hover:bg-emerald-800">
                    Bandingkan (<span id="count-compare">0</span>)
                </button>
            </div>

            <!-- Daftar Kartu Kos -->
            <div id="list-kos" class="space-y-3 max-h-[500px] overflow-y-auto pr-1"></div>
        </div>

        <!-- Peta OpenStreetMap (Kanan) -->
        <div class="lg:col-span-8">
            <div id="map" class="w-full h-[620px] rounded-lg border shadow-sm z-0"></div>
        </div>
    </div>
</section>

<!-- Modal Detail / Compare -->
<div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-2xl w-full p-6 max-h-[85vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h2 id="modal-title" class="text-lg font-bold"></h2>
            <button onclick="closeModal()" class="text-gray-500 hover:text-black text-xl">&times;</button>
        </div>
        <div id="modal-body" class="text-sm space-y-2"></div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Inisialisasi Peta di Kampus II UIN Alauddin Samata
    const map = L.map('map').setView([-5.2030, 119.4980], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
    }).addTo(map);

    // Pin Kampus UIN Samata
    L.marker([-5.2032, 119.4978]).addTo(map)
        .bindPopup('<b>Kampus II UIN Alauddin Makassar (Samata)</b>').openPopup();

    let selectedIds = [];

    async function loadKos() {
        const params = new URLSearchParams();
        ['search', 'min_harga', 'max_harga', 'max_jarak', 'fasilitas'].forEach(id => {
            const val = document.getElementById(id).value;
            if (val) params.append(id, val);
        });

        const res = await fetch('/api/kos?' + params.toString(), { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        const data = json.data || [];

        document.getElementById('jumlah-kos').textContent = `${data.length} kos ditemukan`;
        const container = document.getElementById('list-kos');
        container.innerHTML = '';

        data.forEach(kos => {
            const harga = Number(kos.harga).toLocaleString('id-ID');
            const fotoHtml = kos.foto 
                ? `<img src="/storage/${kos.foto}" class="w-16 h-16 object-cover rounded border">` 
                : `<div class="w-16 h-16 bg-gray-100 rounded border flex items-center justify-center text-xs text-gray-400">No Foto</div>`;

            container.innerHTML += `
                <div class="bg-white p-3.5 rounded-lg border hover:border-[#1b4332] transition flex gap-3">
                    ${fotoHtml}
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between items-start">
                            <h3 class="font-bold text-sm text-gray-900 truncate">${kos.nama_kos}</h3>
                            <input type="checkbox" onchange="toggleCompare(${kos.id}, this.checked)" title="Pilih untuk dibandingkan">
                        </div>
                        <p class="text-sm font-semibold text-[#1b4332]">Rp ${harga} / ${kos.periode_bayar}</p>
                        <p class="text-xs text-gray-500 truncate">${kos.alamat}</p>
                        <div class="mt-2 flex gap-3 text-xs">
                            <button onclick="showDetail(${kos.id})" class="text-[#1b4332] font-medium hover:underline">Lihat Detail</button>
                            ${kos.link_lokasi ? `<a href="${kos.link_lokasi}" target="_blank" class="text-blue-600 hover:underline">Buka Peta</a>` : ''}
                        </div>
                    </div>
                </div>
            `;
        });
    }

    function resetFilter() {
        ['search', 'min_harga', 'max_harga', 'max_jarak', 'fasilitas'].forEach(id => document.getElementById(id).value = '');
        loadKos();
    }

    function toggleCompare(id, checked) {
        if (checked) selectedIds.push(id);
        else selectedIds = selectedIds.filter(x => x !== id);

        const btn = document.getElementById('btn-compare');
        document.getElementById('count-compare').textContent = selectedIds.length;
        btn.classList.toggle('hidden', selectedIds.length < 2);
    }

    async function showDetail(id) {
        const res = await fetch(`/api/kos/${id}`, { headers: { 'Accept': 'application/json' } });
        const { data: kos } = await res.json();
        document.getElementById('modal-title').textContent = kos.nama_kos;
        document.getElementById('modal-body').innerHTML = `
            ${kos.foto ? `<img src="/storage/${kos.foto}" class="w-full h-48 object-cover rounded mb-3">` : ''}
            <p><b>Harga:</b> Rp ${Number(kos.harga).toLocaleString('id-ID')} / ${kos.periode_bayar}</p>
            <p><b>Alamat:</b> ${kos.alamat}</p>
            <p><b>Jarak ke Kampus:</b> ${kos.jarak_km ?? '-'} km</p>
            <p><b>Fasilitas:</b> ${kos.fasilitas}</p>
            <p><b>Aturan:</b> ${kos.aturan ?? '-'}</p>
            <p><b>Kontak:</b> ${kos.kontak_diizinkan ?? '-'}</p>
            ${kos.link_lokasi ? `<p><a href="${kos.link_lokasi}" target="_blank" class="text-blue-600 underline">Buka Lokasi di Google Maps</a></p>` : ''}
        `;
        document.getElementById('modal').classList.remove('hidden');
    }

    async function bandingkanKos() {
        const res = await fetch(`/api/kos/compare?ids=${selectedIds.join(',')}`, { headers: { 'Accept': 'application/json' } });
        const json = await res.json();
        document.getElementById('modal-title').textContent = 'Perbandingan Kos';
        
        let html = `<div class="bg-emerald-50 border border-emerald-200 p-3 rounded mb-4 text-xs">
            <b>Termurah:</b> ${json.ringkasan.termurah} &nbsp;|&nbsp; <b>Terdekat:</b> ${json.ringkasan.terdekat}
        </div><div class="grid grid-cols-1 sm:grid-cols-2 gap-3">`;

        json.data.forEach(k => {
            html += `<div class="border rounded p-3 space-y-1">
                <h4 class="font-bold">${k.nama_kos}</h4>
                <p class="text-[#1b4332] font-semibold">Rp ${Number(k.harga).toLocaleString('id-ID')} / ${k.periode_bayar}</p>
                <p class="text-xs"><b>Jarak:</b> ${k.jarak_km ?? '-'} km</p>
                <p class="text-xs"><b>Fasilitas:</b> ${k.fasilitas}</p>
                <p class="text-xs"><b>Alamat:</b> ${k.alamat}</p>
            </div>`;
        });
        html += '</div>';
        document.getElementById('modal-body').innerHTML = html;
        document.getElementById('modal').classList.remove('hidden');
    }

    function closeModal() { document.getElementById('modal').classList.add('hidden'); }
    loadKos();
</script>
@endsection