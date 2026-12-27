<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\HotelApplication;
use App\Models\HotelApplicationDocument;
use App\Models\Hotel;
use App\Models\Role;
use App\Models\User;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HotelApplicationController extends Controller
{
    /**
     * Menampilkan seluruh pengajuan hotel.
     */
    public function index()
    {
        $applications = HotelApplication::with('applicant')
            ->whereNull('archived')
            ->latest()
            ->paginate(10);

        return view(
            'super-admin.hotel-applications.index',
            compact('applications')
        );
    }

    /**
     * Menampilkan detail pengajuan hotel.
     */
    public function show(HotelApplication $application)
    {
        abort_if($application->archived !== null, 404);

        $application->load([
            'applicant',
            'documents' => function ($query) {
                $query->whereNull('archived')->latest();
            },
        ]);

        return view(
            'super-admin.hotel-applications.show',
            compact('application')
        );
    }

    /**
     * Menampilkan dokumen persyaratan hotel.
     */
    public function viewDocument(
        HotelApplication $application,
        HotelApplicationDocument $document
    ) {
        abort_unless(
            $document->application_id === $application->id,
            404
        );

        abort_if($application->archived !== null, 404);
        abort_if($document->archived !== null, 404);

        abort_unless(
            Storage::disk('local')->exists($document->document_path),
            404
        );

        return Storage::disk('local')->response(
            $document->document_path,
            $document->original_filename
        );
    }

    /**
     * Meminta Customer melakukan revisi pengajuan hotel.
     */
    public function requestRevision(
        Request $request,
        HotelApplication $application
    ) {
        abort_if($application->archived !== null, 404);

        abort_unless(
            in_array($application->status, ['pending', 'revision'], true),
            403,
            'Pengajuan ini tidak dapat diminta revisi.'
        );

        $validated = $request->validate([
            'revision_notes' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'revision_notes.required' => 'Catatan revisi wajib diisi.',
            'revision_notes.max' => 'Catatan revisi maksimal 2.000 karakter.',
        ]);

        $application->update([
            'status' => 'revision',
            'revision_notes' => $validated['revision_notes'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('hotel-applications.show', $application->id)
            ->with('success', 'Permintaan revisi berhasil dikirim.');
    }

    /**
     * Menyetujui pengajuan hotel.
     */
    public function approve(
        Request $request,
        HotelApplication $application
    ) {
        abort_if($application->archived !== null, 404);

        abort_unless(
            in_array($application->status, ['pending', 'revision'], true),
            403,
            'Pengajuan ini tidak dapat disetujui.'
        );

        $application->update([
            'status' => 'approved',
            'revision_notes' => null,
            'rejection_reason' => null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('hotel-applications.show', $application->id)
            ->with('success', 'Pengajuan hotel berhasil disetujui.');
    }
    /**
     * Menampilkan formulir pembuatan akun Hotel Admin.
     */
    public function createHotelAdmin(HotelApplication $application)
    {
        abort_if($application->archived !== null, 404);

        abort_unless(
            $application->status === 'approved',
            403,
            'Hanya pengajuan yang sudah disetujui yang dapat diproses.'
        );

        abort_if(
            $application->hotel()->exists(),
            403,
            'Hotel dari pengajuan ini sudah dibuat.'
        );

        $hotelAdminRole = Role::where('role_name', 'Hotel Admin')
            ->firstOrFail();

        $hotelAdmins = User::with('role')
            ->where('role_id', $hotelAdminRole->id)
            ->whereNull('archived')
            ->orderBy('first_name')
            ->get();

        return view(
            'super-admin.hotel-applications.create-hotel-admin',
            compact('application', 'hotelAdmins')
        );
    }
    /**
     * Menolak pengajuan hotel.
     */
    public function reject(
        Request $request,
        HotelApplication $application
    ) {
        abort_if($application->archived !== null, 404);

        abort_unless(
            in_array($application->status, ['pending', 'revision'], true),
            403,
            'Pengajuan ini tidak dapat ditolak.'
        );

        $validated = $request->validate([
            'rejection_reason' => [
                'required',
                'string',
                'max:2000',
            ],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 2.000 karakter.',
        ]);

        $application->update([
            'status' => 'rejected',
            'revision_notes' => null,
            'rejection_reason' => $validated['rejection_reason'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return redirect()
            ->route('hotel-applications.show', $application->id)
            ->with('success', 'Pengajuan hotel berhasil ditolak.');
    }
    /**
    * Membuat akun Hotel Admin dan data hotel dari pengajuan.
     */
    public function storeHotelAdmin(
        Request $request,
        HotelApplication $application
    ) {
        abort_if($application->archived !== null, 404);

        $validated = $request->validate([
            'assignment_type' => [
                'required',
                'in:new,existing',
            ],

            'first_name' => [
                'required_if:assignment_type,new',
                'nullable',
                'string',
                'max:100',
            ],

            'last_name' => [
                'required_if:assignment_type,new',
                'nullable',
                'string',
                'max:100',
            ],

            'email' => [
                'required_if:assignment_type,new',
                'nullable',
                'email',
                'max:255',
                'unique:tbl_users,email',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            'hotel_admin_id' => [
                'required_if:assignment_type,existing',
                'nullable',
                'integer',
                'exists:tbl_users,id',
            ],
        ], [
            'assignment_type.required' => 'Pilihan akun Hotel Admin wajib ditentukan.',
            'assignment_type.in' => 'Pilihan akun Hotel Admin tidak valid.',
            'first_name.required_if' => 'Nama depan wajib diisi.',
            'last_name.required_if' => 'Nama belakang wajib diisi.',
            'email.required_if' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'hotel_admin_id.required_if' => 'Akun Hotel Admin wajib dipilih.',
            'hotel_admin_id.exists' => 'Akun Hotel Admin tidak ditemukan.',
        ]);

        $temporaryPassword = null;

        $hotel = DB::transaction(function () use (
            $validated,
            $application,
            &$temporaryPassword
        ) {
            // Mengunci pengajuan agar tidak diproses bersamaan.
            $lockedApplication = HotelApplication::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $lockedApplication->status === 'approved',
                403,
                'Pengajuan belum disetujui.'
            );

            abort_if(
                $lockedApplication->hotel()->exists(),
                403,
                'Hotel dari pengajuan ini sudah dibuat.'
            );

            $hotelAdminRole = Role::where('role_name', 'Hotel Admin')
                ->firstOrFail();

            if ($validated['assignment_type'] === 'new') {
                $temporaryPassword = Str::random(12);

                $hotelAdmin = User::create([
                    'role_id' => $hotelAdminRole->id,
                    'first_name' => $validated['first_name'],
                    'last_name' => $validated['last_name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'] ?? null,
                    'password' => $temporaryPassword,
                    'must_change_password' => true,
                ]);
            } else {
                $hotelAdmin = User::where('id', $validated['hotel_admin_id'])
                    ->where('role_id', $hotelAdminRole->id)
                    ->whereNull('archived')
                    ->firstOrFail();
            }

            // Membuat slug unik berdasarkan nama hotel.
            $baseSlug = Str::slug($lockedApplication->hotel_name);
            $slug = $baseSlug;
            $counter = 1;

            while (Hotel::where('slug', $slug)->exists()) {
                $slug = $baseSlug . '-' . $counter;
                $counter++;
            }

            // Membuat data hotel berdasarkan pengajuan.
            return Hotel::create([
                'hotel_admin_id' => $hotelAdmin->id,
                'hotel_application_id' => $lockedApplication->id,
                'hotel_name' => $lockedApplication->hotel_name,
                'slug' => $slug,
                'description' => $lockedApplication->description,
                'address' => $lockedApplication->address,
                'city' => $lockedApplication->city,
                'province' => $lockedApplication->province,
                'postal_code' => $lockedApplication->postal_code,
                'country' => $lockedApplication->country,
                'phone' => $lockedApplication->phone,
                'email' => $lockedApplication->email,
            ]);
        });

        $redirect = redirect()
            ->route('hotel-applications.show', $application->id)
            ->with('success', 'Akun Hotel Admin dan data hotel berhasil dibuat.');

        if ($temporaryPassword !== null) {
            $redirect->with('temporary_password', $temporaryPassword);
        }

        return $redirect;
    }
}
