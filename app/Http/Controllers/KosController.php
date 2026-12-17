<?php

namespace App\Http\Controllers;

use App\Models\Kos;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class KosController extends Controller
{
    // 1. Tampilkan semua kos + fitur pencarian & filter
    public function index(Request $request)
    {
        $query = Kos::query();

        // Filter berdasarkan nama kos atau alamat
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_kos', 'like', "%{$keyword}%")
                ->orWhere('alamat', 'like', "%{$keyword}%");
            });
        }

        // Filter berdasarkan harga maksimal
        if ($request->filled('max_harga')) {
            $query->where('harga', '<=', $request->max_harga);
        }
        // Filter berdasarkan harga minimal (baru)
        if ($request->filled('min_harga')) {
            $query->where('harga', '>=', $request->min_harga);
        }

        // Filter berdasarkan jarak maksimal ke kampus dalam km (baru)
        if ($request->filled('max_jarak')) {
            $query->where('jarak_km', '<=', $request->max_jarak);
        }

        // Filter berdasarkan fasilitas (contoh: WiFi, AC)
        if ($request->filled('fasilitas')) {
            $query->where('fasilitas', 'like', "%{$request->fasilitas}%");
        }

        $data = $query->get();

        return response()->json([
            'status' => 'success',
            'total' => $data->count(),
            'data' => $data,
        ], 200);
    }

    // 2. Tambah data kos baru (Admin)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kos' => 'required|string|max:255',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'alamat' => 'required|string',
            'link_lokasi' => 'nullable|url',
            'jarak_km' => 'nullable|numeric',
            'harga' => 'required|integer|min:0',
            'periode_bayar' => 'required|in:bulanan,tahunan',
            'fasilitas' => 'required|string',
            'aturan' => 'nullable|string',
            'kontak_diizinkan' => 'nullable|string|max:100',
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('foto-kos', 'public');
        }

        $kos = Kos::create($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data kos berhasil ditambahkan',
            'data' => $kos,
        ], 201);
    }

    // 3. Tampilkan detail 1 kos berdasarkan ID
    public function show(string $id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kos tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $kos,
        ], 200);
    }

    // 4. Ubah data kos (Admin)
    public function update(Request $request, string $id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kos tidak ditemukan',
            ], 404);
        }

        $validated = $request->validate([
            'nama_kos' => 'sometimes|required|string|max:255',
            'alamat' => 'sometimes|required|string',
            'link_lokasi' => 'nullable|url',
            'jarak_km' => 'nullable|numeric',
            'harga' => 'sometimes|required|integer|min:0',
            'periode_bayar' => 'sometimes|required|in:bulanan,tahunan',
            'fasilitas' => 'sometimes|required|string',
            'aturan' => 'nullable|string',
            'kontak_diizinkan' => 'nullable|string|max:100',
        ]);

        $kos->update($validated);

        return response()->json([
            'status' => 'success',
            'message' => 'Data kos berhasil diperbarui',
            'data' => $kos,
        ], 200);
    }

    // 5. Hapus data kos (Admin)
    public function destroy(string $id)
    {
        $kos = Kos::find($id);

        if (!$kos) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kos tidak ditemukan',
            ], 404);
        }

        if ($kos->foto) {
            Storage::disk('public')->delete($kos->foto);
        }

        $kos->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Data kos berhasil dihapus',
        ], 200);
    }
    // 6. Bandingkan 2 atau lebih kos sekaligus
    public function compare(Request $request)
    {
        if (!$request->filled('ids')) {
            return response()->json([
                'status' => 'error',
                'message' => 'Masukkan minimal 2 ID kos, contoh: ?ids=1,2',
            ], 400);
        }

        $ids = explode(',', $request->ids);

        if (count($ids) < 2) {
            return response()->json([
                'status' => 'error',
                'message' => 'Minimal pilih 2 kos untuk dibandingkan',
            ], 400);
        }

        $kosList = Kos::whereIn('id', $ids)->get();

        if ($kosList->count() < 2) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data kos yang ditemukan kurang dari 2. Pastikan ID valid.',
            ], 404);
        }

        // Format perbandingan seragam + ringkasan termurah & terdekat
        $perbandingan = $kosList->map(function ($kos) {
            return [
                'id' => $kos->id,
                'nama_kos' => $kos->nama_kos,
                'harga' => $kos->harga,
                'periode_bayar' => $kos->periode_bayar,
                'jarak_km' => $kos->jarak_km,
                'fasilitas' => $kos->fasilitas,
                'aturan' => $kos->aturan,
                'alamat' => $kos->alamat,
            ];
        });

        return response()->json([
            'status' => 'success',
            'ringkasan' => [
                'termurah' => $kosList->sortBy('harga')->first()->nama_kos,
                'terdekat' => $kosList->sortBy('jarak_km')->first()->nama_kos,
            ],
            'data' => $perbandingan,
        ], 200);
    }
}