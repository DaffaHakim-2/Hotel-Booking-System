<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use Illuminate\Http\Request;
//use Illuminate\Validation\Rule;

class HotelController extends Controller
{
    /**
     * Menampilkan daftar hotel yang dikelola oleh Hotel Admin.
     */
    public function index()
    {
        $hotels = Hotel::with('images')
            ->where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->latest()
            ->paginate(10);

        return view('hotel-admin.hotels.index', compact('hotels'));
    }

    /**
     * Menampilkan detail hotel yang dikelola oleh Hotel Admin.
     */
    public function show($id)
    {
        $hotel = Hotel::with([
                'images' => function ($query) {
                    $query->whereNull('archived')
                        ->orderByDesc('is_primary');
                }
            ])
            ->where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($id);

        return view('hotel-admin.hotels.show', compact('hotel'));
    }

    /**
     * Menampilkan form edit informasi hotel.
     */
    public function edit($id)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($id);

        return view('hotel-admin.hotels.edit', compact('hotel'));
    }

    /**
     * Memperbarui informasi hotel.
     */
    public function update(Request $request, $id)
    {
        $hotel = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->findOrFail($id);

        $validated = $request->validate([
            'hotel_name' => [
                'required',
                'string',
                'max:150',
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'address' => [
                'required',
                'string',
            ],
            'city' => [
                'required',
                'string',
                'max:100',
            ],
            'province' => [
                'required',
                'string',
                'max:100',
            ],
            'postal_code' => [
                'nullable',
                'string',
                'max:10',
            ],
            'country' => [
                'required',
                'string',
                'max:100',
            ],
            'latitude' => [
                'nullable',
                'numeric',
                'between:-90,90',
            ],
            'longitude' => [
                'nullable',
                'numeric',
                'between:-180,180',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],
            'email' => [
                'nullable',
                'email',
                'max:255',
            ],
            'check_in_time' => [
                'nullable',
                'date_format:H:i',
            ],
            'check_out_time' => [
                'nullable',
                'date_format:H:i',
            ],
        ]);

        $hotel->update($validated);

        return redirect()
            ->route('hotel-admin.hotels.show', $hotel->id)
            ->with('success', 'Informasi hotel berhasil diperbarui.');
    }
}
