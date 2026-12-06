<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MonthlyBudget;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AllocationController extends Controller
{
    // Mengambil kategori bawaan dan kategori milik pengguna.
    private function getCategories()
    {
        $userId = auth()->id();

        return Category::where(function ($query) use ($userId) {
            $query->whereNull('user_id')
                ->orWhere('user_id', $userId);
        })->orderBy('nama')->get();
    }

    // Memastikan kategori yang dikirim memang boleh digunakan pengguna.
    private function categoriesAreValid(array $allocationData)
    {
        $categoryIds = array_keys($allocationData);

        if (empty($categoryIds)) {
            return true;
        }

        $validCount = Category::whereIn('id', $categoryIds)
            ->where(function ($query) {
                $query->whereNull('user_id')
                    ->orWhere('user_id', auth()->id());
            })
            ->count();

        return $validCount === count($categoryIds);
    }

    // Mengambil hanya kategori yang nominalnya diisi dan lebih dari nol.
    private function filterAllocations(array $allocations)
    {
        return collect($allocations)
            ->filter(function ($nominal) {
                return $nominal !== null
                    && $nominal !== ''
                    && (float) $nominal > 0;
            })
            ->toArray();
    }

    // Mengecek apakah dompet sudah pernah digunakan dalam transaksi.
    private function hasTransactions(MonthlyBudget $budget)
    {
        $allocationIds = $budget->allocations()->pluck('id');

        if ($allocationIds->isEmpty()) {
            return false;
        }

        return DB::table('transactions')
            ->where(function ($query) use ($allocationIds) {
                $query->whereIn('from_allocation_id', $allocationIds)
                    ->orWhereIn('to_allocation_id', $allocationIds);
            })
            ->exists();
    }

    // Menampilkan daftar alokasi bulanan.
    public function index()
    {
        $budgets = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        return view('allocations.index', compact('budgets'));
    }

    // Menampilkan halaman tambah alokasi.
    public function create()
    {
        $categories = $this->getCategories();

        return view('allocations.create', compact('categories'));
    }

    // Menyimpan alokasi bulanan baru.
    public function store(Request $request)
    {
        $userId = auth()->id();

        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2020,2100',

            // Menggunakan numeric agar angka desimal juga diterima.
            'total_uang' => 'required|numeric|min:1',

            'allocations' => 'required|array',
            'allocations.*' => 'nullable|numeric|min:0',
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'bulan.integer' => 'Bulan tidak valid.',
            'bulan.between' => 'Bulan harus antara 1 sampai 12.',

            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.between' => 'Tahun harus antara 2020 sampai 2100.',

            'total_uang.required' => 'Total uang wajib diisi.',
            'total_uang.numeric' => 'Total uang harus berupa angka.',
            'total_uang.min' => 'Total uang harus lebih dari nol.',

            'allocations.required' => 'Data alokasi wajib tersedia.',
            'allocations.array' => 'Format data alokasi tidak valid.',
            'allocations.*.numeric' => 'Nominal alokasi harus berupa angka.',
            'allocations.*.min' => 'Nominal alokasi tidak boleh negatif.',
        ]);

        // Periksa apakah periode sudah pernah dibuat.
        $request->validate([
            'bulan' => [
                Rule::unique('monthly_budgets', 'bulan')
                    ->where('user_id', $userId)
                    ->where('tahun', $validated['tahun']),
            ],
        ], [
            'bulan.unique' => 'Alokasi untuk bulan dan tahun tersebut sudah dibuat.',
        ]);

        // Abaikan kategori yang kosong atau nominalnya nol.
        $allocationData = $this->filterAllocations(
            $validated['allocations']
        );

        // Minimal harus ada satu kategori dengan nominal lebih dari nol.
        if (empty($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Isi minimal satu nominal alokasi yang lebih dari nol.',
            ])->withInput();
        }

        // Periksa kepemilikan kategori.
        if (!$this->categoriesAreValid($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Kategori dompet tidak valid.',
            ])->withInput();
        }

        // Hitung total seluruh alokasi yang diisi.
        $totalAlokasi = array_sum($allocationData);

        if ($totalAlokasi > $validated['total_uang']) {
            return back()->withErrors([
                'total_uang' => 'Total alokasi melebihi total uang bulanan.',
            ])->withInput();
        }

        DB::transaction(function () use ($validated, $allocationData, $userId) {
            $budget = MonthlyBudget::create([
                'user_id' => $userId,
                'bulan' => $validated['bulan'],
                'tahun' => $validated['tahun'],
                'total_uang' => $validated['total_uang'],
                'status' => 'aktif',
            ]);

            foreach ($allocationData as $categoryId => $nominal) {
                $budget->allocations()->create([
                    'category_id' => $categoryId,
                    'jumlah_alokasi' => $nominal,
                    'saldo' => $nominal,
                ]);
            }
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Alokasi bulanan berhasil ditambahkan.');
    }

    // Menampilkan detail alokasi bulanan.
    public function show($id)
    {
        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('allocations.show', compact('budget'));
    }

    // Menampilkan halaman edit alokasi.
    public function edit($id)
    {
        $budget = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($this->hasTransactions($budget)) {
            return redirect()->route('allocations.index')
                ->with('error', 'Alokasi tidak dapat diedit karena sudah digunakan dalam transaksi.');
        }

        $categories = $this->getCategories();

        return view('allocations.edit', compact('budget', 'categories'));
    }

    // Memperbarui alokasi bulanan.
    public function update(Request $request, $id)
    {
        $budget = MonthlyBudget::where('user_id', auth()->id())
            ->findOrFail($id);

        if ($this->hasTransactions($budget)) {
            return redirect()->route('allocations.index')
                ->with('error', 'Alokasi tidak dapat diubah karena sudah digunakan dalam transaksi.');
        }

        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2020,2100',

            // Menggunakan numeric agar angka desimal juga diterima.
            'total_uang' => 'required|numeric|min:1',

            'allocations' => 'required|array',
            'allocations.*' => 'nullable|numeric|min:0',
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'bulan.integer' => 'Bulan tidak valid.',
            'bulan.between' => 'Bulan harus antara 1 sampai 12.',

            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.between' => 'Tahun harus antara 2020 sampai 2100.',

            'total_uang.required' => 'Total uang wajib diisi.',
            'total_uang.numeric' => 'Total uang harus berupa angka.',
            'total_uang.min' => 'Total uang harus lebih dari nol.',

            'allocations.required' => 'Data alokasi wajib tersedia.',
            'allocations.array' => 'Format data alokasi tidak valid.',
            'allocations.*.numeric' => 'Nominal alokasi harus berupa angka.',
            'allocations.*.min' => 'Nominal alokasi tidak boleh negatif.',
        ]);

        // Periode boleh tetap sama, tetapi tidak boleh bentrok dengan anggaran lain.
        $request->validate([
            'bulan' => [
                Rule::unique('monthly_budgets', 'bulan')
                    ->where('user_id', auth()->id())
                    ->where('tahun', $validated['tahun'])
                    ->ignore($budget->id),
            ],
        ], [
            'bulan.unique' => 'Alokasi untuk bulan dan tahun tersebut sudah ada.',
        ]);

        // Abaikan kategori yang kosong atau nominalnya nol.
        $allocationData = $this->filterAllocations(
            $validated['allocations']
        );

        // Minimal harus ada satu kategori dengan nominal lebih dari nol.
        if (empty($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Isi minimal satu nominal alokasi yang lebih dari nol.',
            ])->withInput();
        }

        // Periksa kepemilikan kategori.
        if (!$this->categoriesAreValid($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Kategori dompet tidak valid.',
            ])->withInput();
        }

        // Hitung total seluruh alokasi yang diisi.
        $totalAlokasi = array_sum($allocationData);

        if ($totalAlokasi > $validated['total_uang']) {
            return back()->withErrors([
                'total_uang' => 'Total alokasi melebihi total uang bulanan.',
            ])->withInput();
        }

        DB::transaction(function () use ($budget, $validated, $allocationData) {
            $budget->update([
                'bulan' => $validated['bulan'],
                'tahun' => $validated['tahun'],
                'total_uang' => $validated['total_uang'],
            ]);

            // Hapus alokasi lama, lalu buat kembali sesuai data terbaru.
            $budget->allocations()->delete();

            foreach ($allocationData as $categoryId => $nominal) {
                $budget->allocations()->create([
                    'category_id' => $categoryId,
                    'jumlah_alokasi' => $nominal,
                    'saldo' => $nominal,
                ]);
            }
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Alokasi bulanan berhasil diperbarui.');
    }

    // Menghapus alokasi bulanan.
    public function destroy($id)
    {
        $budget = MonthlyBudget::with('allocations')
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        if ($this->hasTransactions($budget)) {
            return redirect()->route('allocations.index')
                ->with('error', 'Alokasi tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        DB::transaction(function () use ($budget) {
            $budget->allocations()->delete();
            $budget->delete();
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Alokasi bulanan berhasil dihapus.');
    }
}
