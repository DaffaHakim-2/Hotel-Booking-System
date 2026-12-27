<?php

namespace App\Http\Controllers;

use App\Models\Hotel;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Mengarahkan pengguna ke dashboard sesuai role.
     */
    public function index(Request $request)
    {
        $role = $request->user()->role->role_name;

        return match ($role) {
            'Super Admin' => redirect()->route('super-admin.dashboard'),
            'Hotel Admin' => redirect()->route('hotel-admin.dashboard'),
            'Customer' => redirect()->route('customer.dashboard'),
            default => abort(403, 'Role pengguna tidak dikenali.'),
        };
    }

    /**
     * Dashboard Super Admin.
     */
    public function superAdmin()
    {
        return view('dashboards.super-admin');
    }

    /**
     * Dashboard Hotel Admin.
     */
    public function hotelAdmin()
    {
        $totalHotels = Hotel::where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->count();

        return view('dashboards.hotel-admin', compact('totalHotels'));
    }

    /**
     * Dashboard Customer.
     */
    public function customer()
    {
        return view('dashboards.customer');
    }
}
