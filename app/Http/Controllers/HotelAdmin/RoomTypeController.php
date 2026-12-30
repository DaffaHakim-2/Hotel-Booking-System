<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\RoomType;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomTypeController extends Controller
{
    /**
     * Mengambil hotel aktif milik Hotel Admin yang sedang login.
     */
    private function getHotel($hotelId): Hotel
    {
        return Hotel::where('id', $hotelId)
            ->where('hotel_admin_id', auth()->id())
            ->whereNull('archived')
            ->firstOrFail();
    }

    /**
     * Mengambil tipe kamar aktif milik hotel tertentu.
     */
    private function getRoomType(Hotel $hotel, $roomTypeId): RoomType
    {
        return RoomType::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->findOrFail($roomTypeId);
    }

    /**
     * Menyiapkan aturan validasi tipe kamar.
     */
    private function validationRules(
        Hotel $hotel,
        ?RoomType $roomType = null
    ): array {
        $roomTypeNameRule = Rule::unique(
            'tbl_room_types',
            'room_type_name'
        )->where(function ($query) use ($hotel) {
            return $query->where('hotel_id', $hotel->id)
                ->whereNull('archived');
        });

        // Abaikan nama tipe kamar yang sedang diedit.
        if ($roomType) {
            $roomTypeNameRule->ignore($roomType->id);
        }

        return [
            'room_type_name' => [
                'required',
                'string',
                'max:100',
                $roomTypeNameRule,
            ],
            'description' => [
                'nullable',
                'string',
            ],
            'base_price' => [
                'required',
                'numeric',
                'min:0',
            ],
            'max_adults' => [
                'required',
                'integer',
                'min:1',
                'max:255',
            ],
            'max_children' => [
                'required',
                'integer',
                'min:0',
                'max:255',
            ],
            'room_size' => [
                'nullable',
                'numeric',
                'gt:0',
            ],
            'bed_type' => [
                'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    /**
     * Menyiapkan pesan validasi tipe kamar.
     */
    private function validationMessages(): array
    {
        return [
            'room_type_name.required' => 'Nama tipe kamar wajib diisi.',
            'room_type_name.unique' => 'Nama tipe kamar tersebut sudah digunakan di hotel ini.',
            'base_price.required' => 'Harga dasar kamar wajib diisi.',
            'base_price.numeric' => 'Harga dasar kamar harus berupa angka.',
            'base_price.min' => 'Harga dasar kamar tidak boleh negatif.',
            'max_adults.required' => 'Kapasitas orang dewasa wajib diisi.',
            'max_adults.min' => 'Kapasitas orang dewasa minimal 1.',
            'max_children.required' => 'Kapasitas anak-anak wajib diisi.',
            'max_children.min' => 'Kapasitas anak-anak tidak boleh negatif.',
            'room_size.gt' => 'Luas kamar harus lebih besar dari 0.',
        ];
    }

    /**
     * Menampilkan seluruh tipe kamar milik hotel.
     */
    public function index($hotelId)
    {
        $hotel = $this->getHotel($hotelId);

        $roomTypes = RoomType::where('hotel_id', $hotel->id)
            ->whereNull('archived')
            ->withCount([
                'rooms' => function ($query) {
                    $query->whereNull('archived');
                },
            ])
            ->latest()
            ->paginate(10);

        return view('hotel-admin.room-types.index', compact(
            'hotel',
            'roomTypes'
        ));
    }

    /**
     * Menampilkan form tambah tipe kamar.
     */
    public function create($hotelId)
    {
        $hotel = $this->getHotel($hotelId);

        return view('hotel-admin.room-types.create', compact('hotel'));
    }

    /**
     * Menyimpan tipe kamar baru.
     */
    public function store(Request $request, $hotelId)
    {
        $hotel = $this->getHotel($hotelId);

        $validated = $request->validate(
            $this->validationRules($hotel),
            $this->validationMessages()
        );

        RoomType::create([
            'hotel_id' => $hotel->id,
            'room_type_name' => $validated['room_type_name'],
            'description' => $validated['description'] ?? null,
            'base_price' => $validated['base_price'],
            'max_adults' => $validated['max_adults'],
            'max_children' => $validated['max_children'],
            'room_size' => $validated['room_size'] ?? null,
            'bed_type' => $validated['bed_type'] ?? null,
        ]);

        return redirect()
            ->route('hotel-admin.room-types.index', $hotel->id)
            ->with('success', 'Tipe kamar berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit tipe kamar.
     */
    public function edit($hotelId, $roomTypeId)
    {
        $hotel = $this->getHotel($hotelId);
        $roomType = $this->getRoomType($hotel, $roomTypeId);

        return view('hotel-admin.room-types.edit', compact(
            'hotel',
            'roomType'
        ));
    }

    /**
     * Memperbarui tipe kamar.
     */
    public function update(Request $request, $hotelId, $roomTypeId)
    {
        $hotel = $this->getHotel($hotelId);
        $roomType = $this->getRoomType($hotel, $roomTypeId);

        $validated = $request->validate(
            $this->validationRules($hotel, $roomType),
            $this->validationMessages()
        );

        $roomType->update([
            'room_type_name' => $validated['room_type_name'],
            'description' => $validated['description'] ?? null,
            'base_price' => $validated['base_price'],
            'max_adults' => $validated['max_adults'],
            'max_children' => $validated['max_children'],
            'room_size' => $validated['room_size'] ?? null,
            'bed_type' => $validated['bed_type'] ?? null,
        ]);

        return redirect()
            ->route('hotel-admin.room-types.index', $hotel->id)
            ->with('success', 'Tipe kamar berhasil diperbarui.');
    }

    /**
     * Mengarsipkan tipe kamar.
     */
    public function archive($hotelId, $roomTypeId)
    {
        $hotel = $this->getHotel($hotelId);
        $roomType = $this->getRoomType($hotel, $roomTypeId);

        // Periksa apakah masih ada kamar fisik aktif.
        $hasActiveRooms = $roomType->rooms()
            ->whereNull('archived')
            ->exists();

        if ($hasActiveRooms) {
            return redirect()
                ->route('hotel-admin.room-types.index', $hotel->id)
                ->with(
                    'error',
                    'Tipe kamar tidak dapat diarsipkan karena masih memiliki kamar fisik aktif. Arsipkan atau nonaktifkan kamar tersebut terlebih dahulu.'
                );
        }

        $roomType->update([
            'archived' => now(),
        ]);

        return redirect()
            ->route('hotel-admin.room-types.index', $hotel->id)
            ->with('success', 'Tipe kamar berhasil diarsipkan.');
    }
}
