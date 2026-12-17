@extends('layouts.app')

@section('title', 'Dashboard Admin - KosFinder UIN Samata')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Data kos (<span id="total-kos">0</span>)</h1>
        <div class="flex gap-2">
            <button onclick="openFormModal()" class="bg-[#1b4332] text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-[#143326]">
                Tambah kos
            </button>
            <button onclick="logout()" class="border border-gray-300 bg-white px-4 py-2 rounded-md text-sm hover:bg-gray-50">
                Keluar
            </button>
        </div>
    </div>

    <div class="bg-white rounded-lg border overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="border-b bg-gray-50 text-gray-700">
                <tr>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">Harga</th>
                    <th class="px-4 py-3">Alamat</th>
                    <th class="px-4 py-3">Jarak</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody id="table-body" class="divide-y"></tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah Kos -->
<div id="form-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-lg max-w-lg w-full p-6 max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center border-b pb-3 mb-4">
            <h2 class="text-lg font-bold">Tambah Data Kos</h2>
            <button onclick="closeFormModal()" class="text-gray-500 text-xl">&times;</button>
        </div>
        <form id="kos-form" class="space-y-3 text-sm">
            <input type="text" name="nama_kos" required placeholder="Nama Kos" class="w-full border rounded px-3 py-2">
            <input type="text" name="alamat" required placeholder="Alamat" class="w-full border rounded px-3 py-2">
            <div class="grid grid-cols-2 gap-2">
                <input type="number" name="harga" required placeholder="Harga (Rp)" class="w-full border rounded px-3 py-2">
                <select name="periode_bayar" class="w-full border rounded px-3 py-2">
                    <option value="bulanan">Bulanan</option>
                    <option value="tahunan">Tahunan</option>
                </select>
            </div>
            <input type="number" step="0.1" name="jarak_km" placeholder="Jarak ke kampus (km)" class="w-full border rounded px-3 py-2">
            <input type="text" name="fasilitas" required placeholder="Fasilitas (contoh: WiFi, AC, Parkir)" class="w-full border rounded px-3 py-2">
            <input type="text" name="aturan" placeholder="Aturan kos" class="w-full border rounded px-3 py-2">
            <input type="text" name="kontak_diizinkan" placeholder="Kontak WhatsApp / HP" class="w-full border rounded px-3 py-2">
            <input type="url" name="link_lokasi" placeholder="Link Google Maps (opsional)" class="w-full border rounded px-3 py-2">
            <div>
                <label class="text-xs text-gray-500">Foto Kos (maks 2MB)</label>
                <input type="file" name="foto" accept="image/*" class="w-full border rounded px-3 py-1.5 mt-1">
            </div>
            <button type="submit" class="w-full bg-[#1b4332] text-white py-2 rounded font-medium hover:bg-[#143326]">Simpan Kos</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    const token = localStorage.getItem('admin_token');
    if (!token) window.location.href = '/admin/login';

    async function loadTable() {
        const res = await fetch('/api/kos', { headers: { 'Accept': 'application/json' } });
        const { data } = await res.json();
        document.getElementById('total-kos').textContent = data.length;

        const tbody = document.getElementById('table-body');
        tbody.innerHTML = '';
        data.forEach(kos => {
            tbody.innerHTML += `
                <tr>
                    <td class="px-4 py-3 font-medium">${kos.nama_kos}</td>
                    <td class="px-4 py-3">Rp ${Number(kos.harga).toLocaleString('id-ID')}/${kos.periode_bayar === 'bulanan' ? 'bln' : 'thn'}</td>
                    <td class="px-4 py-3">${kos.alamat}</td>
                    <td class="px-4 py-3">${kos.jarak_km ?? '-'} km</td>
                    <td class="px-4 py-3 flex gap-2">
                        <button onclick="hapusKos(${kos.id})" class="bg-red-700 text-white px-3 py-1 rounded text-xs hover:bg-red-800">Hapus</button>
                    </td>
                </tr>
            `;
        });
    }

    document.getElementById('kos-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const formData = new FormData(e.target);

        const res = await fetch('/api/kos', {
            method: 'POST',
            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' },
            body: formData
        });

        if (res.ok) {
            e.target.reset();
            closeFormModal();
            loadTable();
        } else {
            const err = await res.json();
            alert('Gagal menyimpan: ' + (err.message || 'Periksa kembali inputan'));
        }
    });

    async function hapusKos(id) {
        if (!confirm('Yakin ingin menghapus data kos ini?')) return;
        const res = await fetch(`/api/kos/${id}`, {
            method: 'DELETE',
            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
        });
        if (res.ok) loadTable();
    }

    async function logout() {
        await fetch('/api/logout', {
            method: 'POST',
            headers: { 'Authorization': 'Bearer ' + token, 'Accept': 'application/json' }
        });
        localStorage.removeItem('admin_token');
        window.location.href = '/admin/login';
    }

    function openFormModal() { document.getElementById('form-modal').classList.remove('hidden'); }
    function closeFormModal() { document.getElementById('form-modal').classList.add('hidden'); }

    loadTable();
</script>
@endsection