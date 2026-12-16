<?php

namespace App\Http\Controllers;

use App\Models\Dessert;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DessertController extends Controller
{
    /**
     * Menampilkan daftar seluruh data menu dessert.
     */
    public function index(): View
    {
        $desserts = Dessert::orderBy('id_dessert')->get();

        $stats = [
            'total_menu' => $desserts->count(),
            'total_kategori' => $desserts->pluck('kategori')->unique()->count(),
            'rata_rata_harga' => $desserts->count() > 0 ? (int) round($desserts->avg('harga')) : 0,
            'harga_tertinggi' => (int) ($desserts->max('harga') ?? 0),
        ];

        return view('desserts.index', compact('desserts', 'stats'));
    }

    /**
     * Menampilkan form tambah data menu dessert.
     */
    public function create(): View
    {
        $categories = Dessert::KATEGORI;
        $suggestedId = $this->generateNextId();

        return view('desserts.create', compact('categories', 'suggestedId'));
    }

    /**
     * Menyimpan data menu dessert baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->merge([
            'id_dessert' => strtoupper(trim((string) $request->input('id_dessert'))),
        ]);

        $validated = $request->validate([
            'id_dessert' => ['required', 'string', 'max:10', 'unique:desserts,id_dessert'],
            'gambar' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_dessert' => ['required', 'string', 'max:100'],
            'komposisi' => ['required', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'kategori' => ['required', 'string', Rule::in(Dessert::KATEGORI)],
        ], $this->validationMessages());

        $validated['gambar'] = $request->file('gambar')->store('desserts', 'public');

        $dessert = Dessert::create($validated);

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Data menu dessert "' . $dessert->nama_dessert . '" berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu menu dessert.
     */
    public function show(Dessert $dessert): View
    {
        return view('desserts.show', compact('dessert'));
    }

    /**
     * Menampilkan form edit menu dessert.
     */
    public function edit(Dessert $dessert): View
    {
        $categories = Dessert::KATEGORI;

        return view('desserts.edit', compact('dessert', 'categories'));
    }

    /**
     * Memperbarui data menu dessert di database.
     */
    public function update(Request $request, Dessert $dessert): RedirectResponse
    {
        $request->merge([
            'id_dessert' => strtoupper(trim((string) $request->input('id_dessert'))),
        ]);

        $validated = $request->validate([
            'id_dessert' => [
                'required',
                'string',
                'max:10',
                Rule::unique('desserts', 'id_dessert')->ignore($dessert->id),
            ],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'nama_dessert' => ['required', 'string', 'max:100'],
            'komposisi' => ['required', 'string'],
            'harga' => ['required', 'integer', 'min:0'],
            'kategori' => ['required', 'string', Rule::in(Dessert::KATEGORI)],
        ], $this->validationMessages());

        if ($request->hasFile('gambar')) {
            if ($dessert->gambar && Storage::disk('public')->exists($dessert->gambar)) {
                Storage::disk('public')->delete($dessert->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('desserts', 'public');
        } else {
            unset($validated['gambar']);
        }

        $dessert->update($validated);

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Data menu dessert "' . $dessert->nama_dessert . '" berhasil diperbarui.');
    }

    /**
     * Menghapus data menu dessert beserta file gambarnya.
     */
    public function destroy(Dessert $dessert): RedirectResponse
    {
        $nama = $dessert->nama_dessert;

        if ($dessert->gambar && Storage::disk('public')->exists($dessert->gambar)) {
            Storage::disk('public')->delete($dessert->gambar);
        }

        $dessert->delete();

        return redirect()
            ->route('admin.desserts.index')
            ->with('success', 'Data menu dessert "' . $nama . '" berhasil dihapus.');
    }

    /**
     * Export laporan seluruh data menu dessert ke file PDF.
     */
    public function exportPdf(): Response
    {
        $desserts = Dessert::orderBy('id_dessert')->get()->map(function (Dessert $item) {
            $item->gambar_base64 = null;

            if ($item->gambar && Storage::disk('public')->exists($item->gambar)) {
                $fullPath = Storage::disk('public')->path($item->gambar);
                $mime = mime_content_type($fullPath) ?: 'image/jpeg';
                $data = file_get_contents($fullPath);
                if ($data !== false) {
                    $item->gambar_base64 = 'data:' . $mime . ';base64,' . base64_encode($data);
                }
            }

            return $item;
        });

        $totalHarga = (int) $desserts->sum('harga');
        $tanggalCetak = now()->locale('id')->translatedFormat('d F Y, H:i') . ' WIB';

        $pdf = Pdf::loadView('desserts.pdf', compact('desserts', 'totalHarga', 'tanggalCetak'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('laporan-menu-dessert-251011700790.pdf');
    }

    private function generateNextId(): string
    {
        $lastNumber = Dessert::pluck('id_dessert')
            ->map(function (string $code) {
                if (preg_match('/(\d+)$/', $code, $matches)) {
                    return (int) $matches[1];
                }

                return 0;
            })
            ->max() ?? 0;

        return 'DS' . str_pad((string) ($lastNumber + 1), 3, '0', STR_PAD_LEFT);
    }

    /**
     * @return array<string, string>
     */
    private function validationMessages(): array
    {
        return [
            'id_dessert.required' => 'ID Dessert wajib diisi.',
            'id_dessert.max' => 'ID Dessert maksimal 10 karakter.',
            'id_dessert.unique' => 'ID Dessert sudah digunakan, silakan gunakan kode lain.',
            'gambar.required' => 'Gambar dessert wajib diunggah.',
            'gambar.image' => 'File yang diunggah harus berupa gambar.',
            'gambar.mimes' => 'Format gambar harus JPG, JPEG, atau PNG.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'nama_dessert.required' => 'Nama dessert wajib diisi.',
            'nama_dessert.max' => 'Nama dessert maksimal 100 karakter.',
            'komposisi.required' => 'Komposisi dessert wajib diisi.',
            'harga.required' => 'Harga dessert wajib diisi.',
            'harga.integer' => 'Harga harus berupa angka bulat.',
            'harga.min' => 'Harga tidak boleh kurang dari 0.',
            'kategori.required' => 'Kategori dessert wajib dipilih.',
            'kategori.in' => 'Kategori yang dipilih tidak valid.',
        ];
    }
}
