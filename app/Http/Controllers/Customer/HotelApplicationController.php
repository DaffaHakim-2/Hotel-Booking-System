<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\HotelApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HotelApplicationController extends Controller
{
    /**
     * Menampilkan daftar pengajuan hotel milik Customer.
     */
    public function index(Request $request)
    {
        $applications = HotelApplication::where(
            'applicant_id',
            $request->user()->id
        )
            ->whereNull('archived')
            ->latest()
            ->paginate(10);

        return view(
            'customer.hotel-applications.index',
            compact('applications')
        );
    }

    /**
     * Menampilkan formulir pengajuan hotel baru.
     */
    public function create()
    {
        return view('customer.hotel-applications.create');
    }

    /**
     * Menyimpan pengajuan hotel baru beserta dokumennya.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'hotel_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'business_license' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'ownership_proof' => [
                'required',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ], [
            'business_license.required' => 'Dokumen NIB atau legalitas usaha wajib diunggah.',
            'business_license.mimes' => 'Dokumen legalitas harus berformat PDF, JPG, JPEG, atau PNG.',
            'business_license.max' => 'Ukuran dokumen legalitas maksimal 5 MB.',

            'ownership_proof.required' => 'Bukti kepemilikan atau pengelolaan hotel wajib diunggah.',
            'ownership_proof.mimes' => 'Bukti kepemilikan harus berformat PDF, JPG, JPEG, atau PNG.',
            'ownership_proof.max' => 'Ukuran bukti kepemilikan maksimal 5 MB.',
        ]);

        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $validated,
                &$storedFiles
            ) {
                $application = HotelApplication::create([
                    'applicant_id' => $request->user()->id,
                    'hotel_name' => $validated['hotel_name'],
                    'description' => $validated['description'] ?? null,
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                    'postal_code' => $validated['postal_code'] ?? null,
                    'country' => $validated['country'],
                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'status' => 'pending',
                ]);

                $this->saveNewDocuments(
                    $request,
                    $application,
                    $storedFiles,
                    true
                );
            });
        } catch (\Throwable $exception) {
            foreach ($storedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Pengajuan hotel gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('customer.hotel-applications.index')
            ->with(
                'success',
                'Pengajuan hotel berhasil dikirim dan sedang menunggu pemeriksaan Super Admin.'
            );
    }

    /**
     * Menampilkan formulir perbaikan pengajuan.
     */
    public function edit(Request $request, HotelApplication $application)
    {
        $this->authorizeApplication($request, $application);

        abort_unless(
            $application->status === 'revision',
            403,
            'Pengajuan ini tidak sedang membutuhkan revisi.'
        );

        $application->load([
            'documents' => function ($query) {
                $query->whereNull('archived')->latest();
            },
        ]);

        return view(
            'customer.hotel-applications.edit',
            compact('application')
        );
    }

    /**
     * Menyimpan perbaikan dan mengirim ulang pengajuan.
     */
    public function update(Request $request, HotelApplication $application)
    {
        $this->authorizeApplication($request, $application);

        abort_unless(
            $application->status === 'revision',
            403,
            'Pengajuan ini tidak sedang membutuhkan revisi.'
        );

        $validated = $request->validate([
            'hotel_name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'address' => ['required', 'string'],
            'city' => ['required', 'string', 'max:100'],
            'province' => ['required', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:10'],
            'country' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],

            'business_license' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],

            'ownership_proof' => [
                'nullable',
                'file',
                'mimes:pdf,jpg,jpeg,png',
                'max:5120',
            ],
        ], [
            'business_license.mimes' => 'Dokumen legalitas harus berformat PDF, JPG, JPEG, atau PNG.',
            'business_license.max' => 'Ukuran dokumen legalitas maksimal 5 MB.',

            'ownership_proof.mimes' => 'Bukti kepemilikan harus berformat PDF, JPG, JPEG, atau PNG.',
            'ownership_proof.max' => 'Ukuran bukti kepemilikan maksimal 5 MB.',
        ]);

        $storedFiles = [];

        try {
            DB::transaction(function () use (
                $request,
                $application,
                $validated,
                &$storedFiles
            ) {
                $application->update([
                    'hotel_name' => $validated['hotel_name'],
                    'description' => $validated['description'] ?? null,
                    'address' => $validated['address'],
                    'city' => $validated['city'],
                    'province' => $validated['province'],
                    'postal_code' => $validated['postal_code'] ?? null,
                    'country' => $validated['country'],
                    'phone' => $validated['phone'] ?? null,
                    'email' => $validated['email'] ?? null,
                    'status' => 'pending',
                    'revision_notes' => null,
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ]);

                $this->saveNewDocuments(
                    $request,
                    $application,
                    $storedFiles
                );
            });
        } catch (\Throwable $exception) {
            foreach ($storedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput()
                ->with('error', 'Perbaikan pengajuan gagal disimpan. Silakan coba kembali.');
        }

        return redirect()
            ->route('customer.hotel-applications.index')
            ->with(
                'success',
                'Perbaikan pengajuan berhasil dikirim. Pengajuan kembali menunggu pemeriksaan Super Admin.'
            );
    }

    /**
     * Memastikan pengajuan merupakan milik Customer yang sedang login.
     */
    private function authorizeApplication(
        Request $request,
        HotelApplication $application
    ): void {
        abort_unless(
            $application->applicant_id === $request->user()->id
            && $application->archived === null,
            404
        );
    }

    /**
     * Menyimpan dokumen baru dan mengarsipkan dokumen aktif sebelumnya.
     */
    private function saveNewDocuments(
        Request $request,
        HotelApplication $application,
        array &$storedFiles,
        bool $required = false
    ): void {
        $documents = [
            'business_license' => 'business_license',
            'ownership_proof' => 'ownership_proof',
        ];

        foreach ($documents as $field => $documentType) {
            if (!$request->hasFile($field)) {
                continue;
            }

            $file = $request->file($field);

            $path = $file->store(
                'hotel-applications/' . $application->id,
                'local'
            );

            if (!$path) {
                throw new \RuntimeException('Dokumen gagal disimpan.');
            }

            $storedFiles[] = $path;

            // Arsipkan dokumen aktif sebelumnya.
            $application->documents()
                ->where('document_type', $documentType)
                ->whereNull('archived')
                ->update([
                    'archived' => now(),
                ]);

            // Simpan dokumen baru sebagai dokumen aktif.
            $application->documents()->create([
                'document_type' => $documentType,
                'original_filename' => $file->getClientOriginalName(),
                'document_path' => $path,
                'uploaded_at' => now(),
            ]);
        }
    }
}
