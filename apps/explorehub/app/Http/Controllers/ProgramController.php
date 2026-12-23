<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/**
 * ExploreHub — Pertemuan 10–12 (Sprint 08–10)
 *
 * - Controller, Routing & Validation (Week 10)
 * - Protected RESTful API dengan JWT (Week 11)
 * - File Upload, File Storage & File Validation (Week 12)
 */
class ProgramController extends Controller
{
    /**
     * Aturan & pesan validasi terpusat untuk Create & Update.
     * - Create: image wajib (`required|image|max:2048`)
     * - Update: image opsional (`nullable|image|max:2048`) agar edit teks tetap jalan
     */
    private function validateProgram(Request $request, bool $requireImage = true): array
    {
        $imageRule = $requireImage
            ? 'required|image|max:2048'
            : 'nullable|image|max:2048';

        return $request->validate([
            'nama' => 'required|string|max:100',
            'deskripsi' => 'required|string',
            'image' => $imageRule,
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'nama.string' => 'Nama harus berupa teks.',
            'nama.max' => 'Nama maksimal 100 karakter.',
            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'image.required' => 'Gambar program wajib diunggah.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ]);
    }

    /**
     * Helper untuk mengecek apakah request datang dari endpoint REST API.
     */
    private function isApiRequest(Request $request): bool
    {
        return $request->is('api/*') || $request->expectsJson();
    }

    /**
     * READ — Menampilkan semua data program (HTML View atau JSON API).
     */
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        if ($q !== '') {
            $programs = Program::where('nama', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%")
                ->orderBy('id', 'asc')
                ->get();
        } else {
            $programs = Program::all();
        }

        if ($this->isApiRequest($request)) {
            return response()->json([
                'data' => $programs,
            ], 200);
        }

        $totalPrograms = Program::count();
        $latestUpdated = Program::max('updated_at');

        return view('program.index', compact('programs', 'q', 'totalPrograms', 'latestUpdated'));
    }

    /**
     * CREATE (Form) — Menampilkan form tambah program (Web).
     */
    public function create()
    {
        return view('program.create');
    }

    /**
     * CREATE (Store) — Validasi input + file gambar, simpan file ke storage, simpan path ke DB.
     */
    public function store(Request $request)
    {
        $validated = $this->validateProgram($request, requireImage: true);

        $file = $request->file('image');
        $imagePath = $file->store('programs', 'public');

        $program = Program::create([
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
            'image' => $imagePath,
        ]);

        if ($this->isApiRequest($request)) {
            return response()->json([
                'message' => 'Program berhasil dibuat.',
                'data' => $program,
            ], 201);
        }

        return redirect()
            ->route('program.index')
            ->with('success', 'Program "' . $program->nama . '" berhasil ditambahkan beserta gambarnya.');
    }

    /**
     * READ (Detail) — Menampilkan detail satu program berdasarkan ID.
     */
    public function show(Request $request, $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'message' => 'Program tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Program tidak ditemukan di database.');
        }

        if ($this->isApiRequest($request)) {
            return response()->json([
                'data' => $program,
            ], 200);
        }

        return view('program.show', compact('program'));
    }

    /**
     * UPDATE (Form) — Menampilkan form edit program (Web).
     */
    public function edit($id)
    {
        $program = Program::find($id);

        if (!$program) {
            abort(404, 'Program tidak ditemukan di database.');
        }

        return view('program.edit', compact('program'));
    }

    /**
     * UPDATE (Store) — Validasi & perbarui data program (serta ganti file jika ada upload baru).
     */
    public function update(Request $request, $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'message' => 'Program tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Program tidak ditemukan di database.');
        }

        $validated = $this->validateProgram($request, requireImage: false);

        $data = [
            'nama' => $validated['nama'],
            'deskripsi' => $validated['deskripsi'],
        ];

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }
            $data['image'] = $request->file('image')->store('programs', 'public');
        }

        $program->update($data);

        if ($this->isApiRequest($request)) {
            return response()->json([
                'message' => 'Program berhasil diperbarui.',
                'data' => $program,
            ], 200);
        }

        return redirect()
            ->route('program.index')
            ->with('success', 'Program "' . $program->nama . '" berhasil diperbarui.');
    }

    /**
     * DELETE — Menghapus data program dari database beserta file gambarnya di storage.
     */
    public function destroy(Request $request, $id)
    {
        $program = Program::find($id);

        if (!$program) {
            if ($this->isApiRequest($request)) {
                return response()->json([
                    'message' => 'Program tidak ditemukan.',
                ], 404);
            }

            abort(404, 'Program tidak ditemukan di database.');
        }

        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $nama = $program->nama;
        $program->delete();

        if ($this->isApiRequest($request)) {
            return response()->json([
                'message' => 'Program berhasil dihapus.',
            ], 200);
        }

        return redirect()
            ->route('program.index')
            ->with('success', 'Program "' . $nama . '" berhasil dihapus dari database.');
    }
}
