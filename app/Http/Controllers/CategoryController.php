<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan halaman kategori dan daftar kategori
    public function index()
    {
        $categories = Category::where(function ($query) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', auth()->id());
            })
            ->orderBy('nama')
            ->get();

        return view('categories.index', compact('categories'));
    }

    // Menampilkan form tambah kategori
    public function create()
    {
        return view('categories.create');
    }

    // Menambahkan kategori baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama')
                    ->where(fn ($query) => $query->where('user_id', auth()->id())),
            ],
            'icon' => 'nullable|string|max:100',
            'warna' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'nama.required' => 'Nama kategori harus diisi.',
            'nama.unique' => 'Kategori dengan nama tersebut sudah ada.',
            'warna.regex' => 'Format warna harus berupa kode HEX.',
        ]);

        Category::create([
            'user_id' => auth()->id(),
            'nama' => $validated['nama'],
            'icon' => $validated['icon'] ?: 'fas fa-wallet',
            'warna' => $validated['warna'] ?: '#2878D0',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori baru berhasil ditambahkan.');
    }

    // Mengubah kategori milik pengguna
    public function update(Request $request, $id)
    {
        $category = Category::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('categories', 'nama')
                    ->where(fn ($query) => $query->where('user_id', auth()->id()))
                    ->ignore($category->id),
            ],
            'icon' => 'nullable|string|max:100',
            'warna' => 'nullable|regex:/^#[0-9A-Fa-f]{6}$/',
        ], [
            'nama.required' => 'Nama kategori harus diisi.',
            'nama.unique' => 'Kategori dengan nama tersebut sudah ada.',
            'warna.regex' => 'Format warna harus berupa kode HEX.',
        ]);

        $category->update([
            'nama' => $validated['nama'],
            'icon' => $validated['icon'] ?: 'fas fa-wallet',
            'warna' => $validated['warna'] ?: '#2878D0',
        ]);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus kategori milik pengguna
    public function destroy($id)
    {
        $category = Category::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        // Kategori yang sudah digunakan tidak boleh dihapus
        if ($category->allocations()->exists()) {
            return redirect()
                ->route('categories.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan dalam alokasi dompet.');
        }

        $category->delete();

        return redirect()
            ->route('categories.index')
            ->with('success', 'Kategori berhasil dihapus.');
    }
}
