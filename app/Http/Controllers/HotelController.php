<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelController extends Controller
{
    /**
     * Menampilkan daftar hotel.
     */
    public function index()
    {
        $hotels = Hotel::with('hotelAdmin')
            ->latest()
            ->paginate(10);

        return view('super-admin.hotels.index', compact('hotels'));
    }
}
