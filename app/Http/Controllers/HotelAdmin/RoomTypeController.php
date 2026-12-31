<?php

namespace App\Http\Controllers\HotelAdmin;

use App\Http\Controllers\Controller;
use App\Models\Hotel;
use App\Models\RoomType;
use App\Models\Facility;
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
            'facilities' => [
                'nullable',
                'array',
            ],

            'facilities.*' => [
                'integer',
                'distinct',
                Rule::exists('tbl_facilities', 'id')
                    ->whereNull('archived'),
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
            'facilities.array' => 'Format pilihan fasilitas tidak valid.',
            'facilities.*.integer' => 'Pilihan fasilitas tidak valid.',
            'facilities.*.distinct' => 'Fasilitas yang sama tidak boleh dipilih lebih dari satu kali.',
            'facilities.*.exists' => 'Salah satu fasilitas tidak tersedia atau sudah diarsipkan.',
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

        $facilities = Facility::whereNull('archived')
            ->orderBy('facility_name')
            ->get();

        return view(
            'hotel-admin.room-types.create',
            compact('hotel', 'facilities')
        );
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

            // Simpan data utama tipe kamar.
            $roomType = RoomType::create([
                'hotel_id' => $hotel->id,
                'room_type_name' => $validated['room_type_name'],
                'description' => $validated['description'] ?? null,
                'base_price' => $validated['base_price'],
                'max_adults' => $validated['max_adults'],
                'max_children' => $validated['max_children'],
                'room_size' => $validated['room_size'] ?? null,
                'bed_type' => $validated['bed_type'] ?? null,
            ]);

            // Simpan relasi fasilitas ke tabel pivot.
            $roomType->facilities()->sync(
                $validated['facilities'] ?? []
            );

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

            // Ambil seluruh fasilitas yang masih aktif.
            $facilities = Facility::whereNull('archived')
                ->orderBy('facility_name')
                ->get();

            // Ambil ID fasilitas yang sudah terhubung dengan tipe kamar.
            $selectedFacilities = $roomType->facilities()
                ->pluck('tbl_facilities.id')
                ->toArray();

            return view(
                'hotel-admin.room-types.edit',
                compact(
                    'hotel',
                    'roomType',
                    'facilities',
                    'selectedFacilities'
                )
            );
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

            // Perbarui data utama tipe kamar.
            $roomType->update([
                'room_type_name' => $validated['room_type_name'],
                'description' => $validated['description'] ?? null,
                'base_price' => $validated['base_price'],
                'max_adults' => $validated['max_adults'],
                'max_children' => $validated['max_children'],
                'room_size' => $validated['room_size'] ?? null,
                'bed_type' => $validated['bed_type'] ?? null,
            ]);

            // Sinkronkan fasilitas yang dipilih.
            $roomType->facilities()->sync(
                $validated['facilities'] ?? []
            );

            return redirect()
                ->route('hotel-admin.room-types.index', $hotel->id)
                ->with('success', 'Tipe kamar berhasil diperbarui.');
        }
}
