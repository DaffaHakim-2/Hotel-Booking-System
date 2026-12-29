<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\HotelImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HotelImageController extends Controller
{
    /**
     * Menampilkan seluruh foto hotel.
     */
    public function index($hotelId)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($hotelId);

        $images = $hotel->images()
            ->whereNull('archived')
            ->orderByDesc('is_primary')
            ->latest()
            ->paginate(12);

        return view('hotel-admin.hotels.images.index', compact(
            'hotel',
            'images'
        ));
    }

    /**
     * Mengunggah foto hotel.
     */
    public function store(Request $request, $hotelId)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($hotelId);

        $validated = $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'image_caption' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        $imagePath = $request->file('image')
            ->store('hotels/' . $hotel->id, 'public');

        $hotel->images()->create([
            'image_path' => $imagePath,
            'image_caption' => $validated['image_caption'] ?? null,
            'is_primary' => false,
        ]);

        return redirect()
            ->route('hotel-admin.hotels.images.index', $hotel->id)
            ->with('success', 'Foto hotel berhasil ditambahkan.');
    }



    /**
     * Memperbarui keterangan atau mengganti file foto.
     */
    public function update(Request $request, $hotelId, $imageId)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($hotelId);

        $image = $hotel->images()
            ->whereNull('archived')
            ->findOrFail($imageId);

        $validated = $request->validate([
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
            'image_caption' => [
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        // Jika tidak ada file baru, cukup perbarui keterangan.
        if (!$request->hasFile('image')) {
            $image->update([
                'image_caption' => $validated['image_caption'] ?? null,
            ]);

            return redirect()
                ->route('hotel-admin.hotels.images.index', $hotel->id)
                ->with('success', 'Keterangan foto berhasil diperbarui.');
        }

        // Simpan status foto utama sebelum foto lama diarsipkan.
        $isPrimary = $image->is_primary;

        // Simpan file foto baru.
        $newImagePath = $request->file('image')
            ->store('hotels/' . $hotel->id, 'public');

        try {
            DB::transaction(function () use (
                $hotel,
                $image,
                $validated,
                $newImagePath,
                $isPrimary
            ) {
                // Arsipkan foto lama.
                $image->update([
                    'archived' => now(),
                    'is_primary' => false,
                ]);

                // Buat data foto pengganti.
                $hotel->images()->create([
                    'image_path' => $newImagePath,
                    'image_caption' => $validated['image_caption'] ?? null,
                    'is_primary' => $isPrimary,
                ]);
            });
        } catch (\Throwable $exception) {
            // Hapus file baru jika transaksi database gagal.
            Storage::disk('public')->delete($newImagePath);

            throw $exception;
        }

        return redirect()
            ->route('hotel-admin.hotels.images.index', $hotel->id)
            ->with('success', 'Foto hotel berhasil diganti.');
    }



    /**
     * Menentukan foto utama hotel.
     */
    public function setPrimary($hotelId, $imageId)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($hotelId);

        DB::transaction(function () use ($hotel, $imageId) {

            $image = $hotel->images()
                ->whereNull('archived')
                ->lockForUpdate()
                ->findOrFail($imageId);

            $hotel->images()
                ->whereNull('archived')
                ->update(['is_primary' => false]);

            $image->update(['is_primary' => true]);
        });

        return redirect()
            ->route('hotel-admin.hotels.images.index', $hotel->id)
            ->with('success', 'Foto utama hotel berhasil diperbarui.');
    }

    /**
     * Mengarsipkan foto hotel.
     */
    public function archive($hotelId, $imageId)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($hotelId);

        $image = $hotel->images()
            ->whereNull('archived')
            ->findOrFail($imageId);

        $image->update([
            'is_primary' => false,
            'archived' => now(),
        ]);

        return redirect()
            ->route('hotel-admin.hotels.images.index', $hotel->id)
            ->with('success', 'Foto hotel berhasil diarsipkan.');
    }
}
