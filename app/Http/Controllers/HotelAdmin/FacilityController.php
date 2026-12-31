<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FacilityController extends Controller
{
    /**
     * Menampilkan daftar fasilitas.
     */
    public function index()
    {
        // Ambil fasilitas yang belum diarsipkan.
        $facilities = Facility::whereNull('archived')
            ->withCount('roomTypes')
            ->latest()
            ->paginate(10);

        // Hitung seluruh fasilitas aktif.
        $totalFacilities = Facility::whereNull('archived')
            ->count();

        return view('hotel-admin.facilities.index', compact(
            'facilities',
            'totalFacilities'
        ));
    }
    /**
     * Menampilkan formulir tambah fasilitas.
     */
    public function create()
    {
        return view('hotel-admin.facilities.create');
    }
    /**
     * Menyimpan fasilitas baru.
     */
    public function store(Request $request)
    {
        // Validasi data fasilitas.
        $validated = $request->validate([
            'facility_name' => [
                'required',
                'string',
                'max:100',
                'unique:tbl_facilities,facility_name',
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'facility_name.required' => 'Nama fasilitas wajib diisi.',
            'facility_name.unique' => 'Nama fasilitas tersebut sudah digunakan.',
            'facility_name.max' => 'Nama fasilitas maksimal 100 karakter.',
        ]);

        // Simpan fasilitas baru.
        Facility::create([
            'facility_name' => $validated['facility_name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('hotel-admin.facilities.index')
            ->with('success', 'Fasilitas berhasil ditambahkan.');
    }
    /**
     * Menampilkan formulir edit fasilitas.
     */
    public function edit($facilityId)
    {
        // Ambil fasilitas yang belum diarsipkan.
        $facility = Facility::whereNull('archived')
            ->findOrFail($facilityId);

        return view('hotel-admin.facilities.edit', compact(
            'facility'
        ));
    }
    /**
     * Memperbarui data fasilitas.
     */
    public function update(Request $request, $facilityId)
    {
        // Ambil fasilitas yang belum diarsipkan.
        $facility = Facility::whereNull('archived')
            ->findOrFail($facilityId);

        // Validasi data fasilitas.
        $validated = $request->validate([
            'facility_name' => [
                'required',
                'string',
                'max:100',
                Rule::unique('tbl_facilities', 'facility_name')
                    ->ignore($facility->id),
            ],
            'description' => [
                'nullable',
                'string',
            ],
        ], [
            'facility_name.required' => 'Nama fasilitas wajib diisi.',
            'facility_name.unique' => 'Nama fasilitas tersebut sudah digunakan.',
            'facility_name.max' => 'Nama fasilitas maksimal 100 karakter.',
        ]);

        // Perbarui data fasilitas.
        $facility->update([
            'facility_name' => $validated['facility_name'],
            'description' => $validated['description'] ?? null,
        ]);

        return redirect()
            ->route('hotel-admin.facilities.index')
            ->with('success', 'Data fasilitas berhasil diperbarui.');
    }
    
    /**
     * Mengarsipkan fasilitas.
    */
    public function archive($facilityId)
    {
        // Ambil fasilitas yang belum diarsipkan.
        $facility = Facility::whereNull('archived')
            ->findOrFail($facilityId);

        // Periksa apakah fasilitas masih digunakan oleh tipe kamar aktif.
        $isUsed = $facility->roomTypes()
            ->whereNull('tbl_room_types.archived')
            ->exists();

        // Cegah pengarsipan jika masih digunakan.
        if ($isUsed) {
            return redirect()
                ->route('hotel-admin.facilities.index')
                ->with(
                    'error',
                    'Fasilitas tidak dapat diarsipkan karena masih digunakan oleh tipe kamar aktif.'
                );
        }

        // Arsipkan fasilitas tanpa menghapus data permanen.
        $facility->update([
            'archived' => now(),
        ]);

        return redirect()
            ->route('hotel-admin.facilities.index')
            ->with('success', 'Fasilitas berhasil diarsipkan.');
    }
}