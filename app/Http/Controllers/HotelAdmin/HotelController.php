<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;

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
}
