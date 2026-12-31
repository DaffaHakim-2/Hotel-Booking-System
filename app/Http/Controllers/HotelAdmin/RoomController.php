<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    /**
     * Mengambil hotel yang dimiliki oleh Hotel Admin yang sedang login.
     */
    private function getHotel($hotelId): Hotel
    {
        return Hotel::where('id', $hotelId)
            ->where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->firstOrFail();
    }

    /**
     * Mengambil kamar berdasarkan hotel dan status aktif.
     */
    private function getRoom(Hotel $hotel, $roomId): Room
    {
        return Room::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->findOrFail($roomId);
    }

    /**
     * Aturan validasi data kamar.
     */
    private function validationRules(
        Hotel $hotel,
        ?Room $room = null
    ): array {
        $roomNumberRule = Rule::unique(
            'tbl_rooms',
            'room_number'
        )->where(function ($query) use ($hotel) {
            return $query->where('hotel_id', $hotel->id);
        });

        if ($room) {
            $roomNumberRule->ignore($room->id);
        }

        return [
            'room_type_id' => [
                'required',
                'integer',
                Rule::exists('tbl_room_types', 'id')
                    ->where(function ($query) use ($hotel) {
                        return $query->where('hotel_id', $hotel->id)
                            ->whereNull('archived');
                    }),
            ],
            'room_number' => [
                'required',
                'string',
                'max:20',
                $roomNumberRule,
            ],
            'floor' => [
                'nullable',
                'string',
                'max:20',
            ],
            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    private function validationMessages(): array
    {
        return [
            'room_type_id.required' => 'Tipe kamar wajib dipilih.',
            'room_type_id.exists' => 'Tipe kamar tidak valid atau bukan milik hotel ini.',
            'room_number.required' => 'Nomor kamar wajib diisi.',
            'room_number.unique' => 'Nomor kamar tersebut sudah digunakan di hotel ini.',
            'status.required' => 'Status kamar wajib dipilih.',
            'status.in' => 'Status kamar tidak valid.',
        ];
    }
        /**
     * Menampilkan daftar kamar fisik.
     */
    public function index($hotelId)
    {
        $hotel = $this->getHotel($hotelId);

        $rooms = Room::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->with('roomType')
            ->latest()
            ->paginate(10);

        $totalRooms = Room::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->count();

        $activeRooms = Room::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->where('status', 'active')
            ->count();

        $inactiveRooms = Room::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->where('status', 'inactive')
            ->count();

        return view('hotel-admin.rooms.index', compact(
            'hotel',
            'rooms',
            'totalRooms',
            'activeRooms',
            'inactiveRooms'
        ));
    }
        /**
     * Menampilkan formulir tambah kamar fisik.
     */
    public function create($hotelId)
    {
        $hotel = $this->getHotel($hotelId);

        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->orderBy('room_type_name')
            ->get();

        return view('hotel-admin.rooms.create', compact(
            'hotel',
            'roomTypes'
        ));
    }

    /**
     * Menyimpan kamar fisik baru.
     */
    public function store(Request $request, $hotelId)
    {
        // Pastikan hotel merupakan milik Hotel Admin yang login.
        $hotel = $this->getHotel($hotelId);

        // Validasi data kamar.
        $validated = $request->validate(
            $this->validationRules($hotel),
            $this->validationMessages()
        );

        // Simpan kamar fisik.
        Room::create([
            'hotel_id' => $hotel->id,
            'room_type_id' => $validated['room_type_id'],
            'room_number' => $validated['room_number'],
            'floor' => $validated['floor'] ?? null,
            'status' => $validated['status'],
        ]);

        // Kembali ke daftar kamar.
        return redirect()
            ->route('hotel-admin.rooms.index', $hotel->id)
            ->with('success', 'Kamar fisik berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit kamar fisik.
     */
    public function edit($hotelId, $roomId)
    {
        // Pastikan hotel merupakan milik Hotel Admin yang login.
        $hotel = $this->getHotel($hotelId);

        // Ambil kamar yang akan diedit.
        $room = $this->getRoom($hotel, $roomId);

        // Ambil tipe kamar aktif milik hotel.
        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->orderBy('room_type_name')
            ->get();

        return view('hotel-admin.rooms.edit', compact(
            'hotel',
            'room',
            'roomTypes'
        ));
    }
    /**
     * Memperbarui data kamar fisik.
     */
    public function update(Request $request, $hotelId, $roomId)
    {
        // Pastikan hotel merupakan milik Hotel Admin yang login.
        $hotel = $this->getHotel($hotelId);

        // Ambil kamar yang akan diperbarui.
        $room = $this->getRoom($hotel, $roomId);

        // Validasi data kamar.
        $validated = $request->validate(
            $this->validationRules($hotel, $room),
            $this->validationMessages()
        );

        // Perbarui data kamar fisik.
        $room->update([
            'room_type_id' => $validated['room_type_id'],
            'room_number' => $validated['room_number'],
            'floor' => $validated['floor'] ?? null,
            'status' => $validated['status'],
        ]);

        // Kembali ke daftar kamar.
        return redirect()
            ->route('hotel-admin.rooms.index', $hotel->id)
            ->with('success', 'Data kamar fisik berhasil diperbarui.');
    }
}
