@extends('layouts.app')
@section('page-title', 'Laporan')

@section('content')

<div class="page-header mb-4">
    <h1 class="page-title">Laporan Peminjaman</h1>
</div>

<div class="card">
<div class="card-body">

    <!-- ================= FILTER ================= -->
    <form method="GET" class="mb-4">
        <div class="row g-3 align-items-end">

            <!-- TIPE -->
            <div class="col-md-3">
                <label class="form-label">Tipe Laporan</label>
                <select name="tipe" id="tipeLaporan" class="form-select">
                    <option value="bulanan" {{ ($tipe ?? 'bulanan') == 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                    <option value="mingguan" {{ ($tipe ?? '') == 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                </select>
            </div>

            <!-- BULAN -->
            <div class="col-md-3">
                <label class="form-label">Bulan</label>
                <select name="bulan" class="form-select">
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ ($bulan ?? now()->month) == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- TAHUN -->
            <div class="col-md-3">
                <label class="form-label">Tahun</label>
                <select name="tahun" class="form-select">
                    @for ($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ ($tahun ?? now()->year) == $y ? 'selected' : '' }}>
                            {{ $y }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- MINGGU (HIDDEN DINAMIS) -->
            <div class="col-md-3" id="fieldMinggu">
                <label class="form-label">Minggu</label>
                <select name="minggu" class="form-select">
                    @for ($m = 1; $m <= 4; $m++)
                        <option value="{{ $m }}" {{ ($minggu ?? 1) == $m ? 'selected' : '' }}>
                            Minggu ke-{{ $m }}
                        </option>
                    @endfor
                </select>
            </div>

            <!-- BUTTON -->
            <div class="col-md-3 d-grid">
                <button class="btn btn-primary">
                    🔍 Filter Laporan
                </button>
            </div>

        </div>
    </form>

    <!-- ================= SUMMARY ================= -->
    <div class="row mb-3">
        <div class="col-md-6">
            <div class="card p-3">
                <h6>Total Peminjaman</h6>
                <h3>{{ $totalPeminjaman ?? 0 }}</h3>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-3">
                <h6>Total Denda</h6>
                <h3>Rp {{ number_format($totalDenda ?? 0, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- ================= TABLE ================= -->
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Durasi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $item)
                <tr>
                    <td>{{ $item->user->name }}</td>
                    <td>{{ $item->book->judul }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ $item->durasi }} hari</td>
                    <td>{{ $item->status }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ================= ACTION ================= -->
    <a href="{{ route('laporan.pdf', request()->all()) }}"
       class="btn btn-danger mb-3">
        Export PDF
    </a>

    <button onclick="window.print()" class="btn btn-secondary mb-3">
        Cetak
    </button>

</div>
</div>

<!-- ================= SCRIPT ================= -->
<script>
    const tipe = document.getElementById('tipeLaporan');
    const fieldMinggu = document.getElementById('fieldMinggu');

    function toggleMinggu() {
        if (tipe.value === 'mingguan') {
            fieldMinggu.style.display = 'block';
        } else {
            fieldMinggu.style.display = 'none';
        }
    }

    // run saat load
    toggleMinggu();

    // run saat berubah
    tipe.addEventListener('change', toggleMinggu);
</script>

@endsection