@php
    $rupiah = fn (float|int $nilai): string => ((float) $nilai < 0 ? '-Rp ' : 'Rp ')
        .number_format(abs((float) $nilai), 0, ',', '.');
    $persen = fn (float|int $nilai): string => number_format((float) $nilai, 1, ',', '.').'%';
    $warnaBar = fn (string $status): string => match ($status) {
        'merah' => 'bg-danger',
        'oranye' => 'bg-warning',
        default => 'bg-success',
    };
@endphp

<section class="report-panel">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <div class="report-panel-title">Realisasi Budget</div>
            <p class="report-panel-subtitle">Perbandingan pengeluaran dengan alokasi dompet.</p>
        </div>

        <span class="small text-muted">{{ $labelPeriode }}</span>
    </div>

    @forelse ($realisasiBudget as $budget)
        <div class="mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-baseline">
                <span class="font-weight-bold">{{ $budget['nama'] }}</span>
                <span class="small {{ $budget['status'] === 'merah' ? 'font-weight-bold text-danger' : 'text-muted' }}">
                    {{ $rupiah($budget['terpakai']) }} / {{ $rupiah($budget['batas']) }}
                </span>
            </div>

            <div class="progress report-progress mt-2">
                <div class="progress-bar {{ $warnaBar($budget['status']) }}"
                     role="progressbar"
                     style="width: {{ min(100, $budget['persen']) }}%"
                     aria-valuenow="{{ min(100, $budget['persen']) }}"
                     aria-valuemin="0"
                     aria-valuemax="100"></div>
            </div>

            <div class="d-flex flex-wrap justify-content-between mt-1">
                <small class="text-muted">{{ $persen($budget['persen']) }} terpakai</small>

                @if ($budget['lebih'] > 0)
                    <small class="text-danger">Melebihi budget {{ $rupiah($budget['lebih']) }}</small>
                @endif
            </div>
        </div>
    @empty
        <div class="report-empty">
            Belum ada budget untuk periode ini.
            <br>
            <a href="{{ route('allocations.index') }}">Buat alokasi bulanan</a>
        </div>
    @endforelse
</section>
