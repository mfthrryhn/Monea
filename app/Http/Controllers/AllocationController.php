<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MonthlyBudget;
use App\Models\User;
use App\Services\MonthlyBudgetService;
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

    // Mengambil hanya kategori yang nominalnya lebih dari nol.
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

    // Menghitung total nominal alokasi.
    private function calculateTotal(array $allocations): float
    {
        return round(array_sum(array_map('floatval', $allocations)), 2);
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
    public function index(MonthlyBudgetService $budgetService)
    {
        $budgetService->closeExpiredBudgets(auth()->id());

        $budgets = MonthlyBudget::with('allocations.category')
            ->where('user_id', auth()->id())
            ->orderByDesc('tahun')
            ->orderByDesc('bulan')
            ->get();

        return view('allocations.index', compact('budgets'));
    }

    // Menampilkan halaman tambah alokasi.
    public function create(MonthlyBudgetService $budgetService)
    {
        $budgetService->closeExpiredBudgets(auth()->id());

        $categories = $this->getCategories();

        $saldoUtama = auth()->user()->fresh()->saldo_utama;

        return view('allocations.create', compact(
            'categories',
            'saldoUtama'
        ));
    }

    // Menyimpan alokasi bulanan baru.
    public function store(
        Request $request,
        MonthlyBudgetService $budgetService
    ) {
        $userId = auth()->id();

        // Tutup anggaran bulan sebelumnya terlebih dahulu.
        $budgetService->closeExpiredBudgets($userId);

        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2020,2100',
            'total_uang' => 'nullable|numeric|min:0',
            'allocations' => 'required|array',
            'allocations.*' => 'nullable|numeric|min:0',
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'bulan.integer' => 'Bulan tidak valid.',
            'bulan.between' => 'Bulan harus antara 1 sampai 12.',
            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.between' => 'Tahun harus antara 2020 sampai 2100.',
            'total_uang.numeric' => 'Total uang harus berupa angka.',
            'allocations.required' => 'Data alokasi wajib tersedia.',
            'allocations.array' => 'Format data alokasi tidak valid.',
            'allocations.*.numeric' => 'Nominal alokasi harus berupa angka.',
            'allocations.*.min' => 'Nominal alokasi tidak boleh negatif.',
        ]);

        // Anggaran baru hanya boleh dibuat untuk bulan berjalan.
        if (
            (int) $validated['bulan'] !== now()->month ||
            (int) $validated['tahun'] !== now()->year
        ) {
            return back()->withErrors([
                'bulan' => 'Anggaran hanya dapat dibuat untuk bulan berjalan.',
            ])->withInput();
        }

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

        $allocationData = $this->filterAllocations(
            $validated['allocations']
        );

        if (empty($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Isi minimal satu nominal alokasi yang lebih dari nol.',
            ])->withInput();
        }

        if (!$this->categoriesAreValid($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Kategori dompet tidak valid.',
            ])->withInput();
        }

        $totalAlokasi = $this->calculateTotal($allocationData);

        try {
            DB::transaction(function () use (
                $validated,
                $allocationData,
                $totalAlokasi,
                $userId
            ) {
                // Kunci saldo utama agar tidak digunakan bersamaan.
                $user = User::whereKey($userId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $saldoUtama = (float) $user->saldo_utama;

                if ($totalAlokasi > $saldoUtama) {
                    throw new \RuntimeException(
                        'Total alokasi melebihi saldo utama yang tersedia.'
                    );
                }

                // Simpan saldo utama sebelum pembagian dana.
                $budget = MonthlyBudget::create([
                    'user_id' => $userId,
                    'bulan' => $validated['bulan'],
                    'tahun' => $validated['tahun'],
                    'total_uang' => $saldoUtama,
                    'status' => 'aktif',
                ]);

                foreach ($allocationData as $categoryId => $nominal) {
                    $budget->allocations()->create([
                        'category_id' => $categoryId,
                        'jumlah_alokasi' => $nominal,
                        'saldo' => $nominal,
                    ]);
                }

                // Kurangi saldo utama sebesar dana yang dialokasikan.
                $user->saldo_utama = round(
                    $saldoUtama - $totalAlokasi,
                    2
                );

                $user->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'total_uang' => $e->getMessage(),
            ])->withInput();
        }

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

        if ($budget->status !== 'aktif') {
            return redirect()->route('allocations.index')
                ->with('error', 'Anggaran yang sudah selesai tidak dapat diedit.');
        }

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
        $userId = auth()->id();

        $validated = $request->validate([
            'bulan' => 'required|integer|between:1,12',
            'tahun' => 'required|integer|between:2020,2100',
            'total_uang' => 'nullable|numeric|min:0',
            'allocations' => 'required|array',
            'allocations.*' => 'nullable|numeric|min:0',
        ], [
            'bulan.required' => 'Bulan wajib dipilih.',
            'bulan.integer' => 'Bulan tidak valid.',
            'bulan.between' => 'Bulan harus antara 1 sampai 12.',
            'tahun.required' => 'Tahun wajib diisi.',
            'tahun.integer' => 'Tahun harus berupa angka.',
            'tahun.between' => 'Tahun harus antara 2020 sampai 2100.',
            'total_uang.numeric' => 'Total uang harus berupa angka.',
            'allocations.required' => 'Data alokasi wajib tersedia.',
            'allocations.array' => 'Format data alokasi tidak valid.',
            'allocations.*.numeric' => 'Nominal alokasi harus berupa angka.',
            'allocations.*.min' => 'Nominal alokasi tidak boleh negatif.',
        ]);

        $budget = MonthlyBudget::with('allocations')
            ->where('user_id', $userId)
            ->findOrFail($id);

        if ($budget->status !== 'aktif') {
            return redirect()->route('allocations.index')
                ->with('error', 'Anggaran yang sudah selesai tidak dapat diubah.');
        }

        if ($this->hasTransactions($budget)) {
            return redirect()->route('allocations.index')
                ->with('error', 'Alokasi tidak dapat diubah karena sudah digunakan dalam transaksi.');
        }

        // Anggaran aktif hanya dapat diedit selama periodenya berjalan.
        if (
            (int) $validated['bulan'] !== now()->month ||
            (int) $validated['tahun'] !== now()->year
        ) {
            return back()->withErrors([
                'bulan' => 'Anggaran hanya dapat diubah untuk bulan berjalan.',
            ])->withInput();
        }

        $request->validate([
            'bulan' => [
                Rule::unique('monthly_budgets', 'bulan')
                    ->where('user_id', $userId)
                    ->where('tahun', $validated['tahun'])
                    ->ignore($budget->id),
            ],
        ], [
            'bulan.unique' => 'Alokasi untuk bulan dan tahun tersebut sudah ada.',
        ]);

        $allocationData = $this->filterAllocations(
            $validated['allocations']
        );

        if (empty($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Isi minimal satu nominal alokasi yang lebih dari nol.',
            ])->withInput();
        }

        if (!$this->categoriesAreValid($allocationData)) {
            return back()->withErrors([
                'allocations' => 'Kategori dompet tidak valid.',
            ])->withInput();
        }

        $totalAlokasiBaru = $this->calculateTotal($allocationData);

        try {
            DB::transaction(function () use (
                $budget,
                $validated,
                $allocationData,
                $totalAlokasiBaru,
                $userId
            ) {
                $user = User::whereKey($userId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedBudget = MonthlyBudget::where('user_id', $userId)
                    ->whereKey($budget->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedBudget->status !== 'aktif') {
                    throw new \RuntimeException(
                        'Anggaran sudah selesai dan tidak dapat diubah.'
                    );
                }

                // Kembalikan dana alokasi lama ke Saldo Utama.
                $totalAlokasiLama = (float) $lockedBudget->allocations()
                    ->sum('saldo');

                $saldoSetelahPengembalian = round(
                    (float) $user->saldo_utama + $totalAlokasiLama,
                    2
                );

                if ($totalAlokasiBaru > $saldoSetelahPengembalian) {
                    throw new \RuntimeException(
                        'Saldo utama tidak mencukupi untuk alokasi baru.'
                    );
                }

                // Total uang menyimpan saldo sebelum pembagian terbaru.
                $lockedBudget->update([
                    'bulan' => $validated['bulan'],
                    'tahun' => $validated['tahun'],
                    'total_uang' => $saldoSetelahPengembalian,
                ]);

                $lockedBudget->allocations()->delete();

                foreach ($allocationData as $categoryId => $nominal) {
                    $lockedBudget->allocations()->create([
                        'category_id' => $categoryId,
                        'jumlah_alokasi' => $nominal,
                        'saldo' => $nominal,
                    ]);
                }

                // Potong kembali sesuai total alokasi terbaru.
                $user->saldo_utama = round(
                    $saldoSetelahPengembalian - $totalAlokasiBaru,
                    2
                );

                $user->save();
            });
        } catch (\RuntimeException $e) {
            return back()->withErrors([
                'total_uang' => $e->getMessage(),
            ])->withInput();
        }

        return redirect()->route('allocations.index')
            ->with('success', 'Alokasi bulanan berhasil diperbarui.');
    }

    // Menghapus alokasi bulanan.
    public function destroy($id)
    {
        $userId = auth()->id();

        $budget = MonthlyBudget::with('allocations')
            ->where('user_id', $userId)
            ->findOrFail($id);

        if ($budget->status !== 'aktif') {
            return redirect()->route('allocations.index')
                ->with('error', 'Anggaran yang sudah selesai tidak dapat dihapus.');
        }

        if ($this->hasTransactions($budget)) {
            return redirect()->route('allocations.index')
                ->with('error', 'Alokasi tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        DB::transaction(function () use ($budget, $userId) {
            $user = User::whereKey($userId)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedBudget = MonthlyBudget::where('user_id', $userId)
                ->whereKey($budget->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedBudget->status !== 'aktif') {
                throw new \RuntimeException(
                    'Anggaran sudah selesai dan tidak dapat dihapus.'
                );
            }

            // Kembalikan sisa dana dompet ke Saldo Utama.
            $totalSisa = (float) $lockedBudget->allocations()
                ->sum('saldo');

            $user->saldo_utama = round(
                (float) $user->saldo_utama + $totalSisa,
                2
            );

            $user->save();

            $lockedBudget->allocations()->delete();
            $lockedBudget->delete();
        });

        return redirect()->route('allocations.index')
            ->with('success', 'Alokasi bulanan berhasil dihapus dan dananya dikembalikan ke Saldo Utama.');
    }
}
