@extends('admin.layouts.app')

@section('title', 'Ringkasan')
@section('heading', 'Ringkasan')

@section('content')
<div class="row g-3 mb-4">
    @foreach ([
        ['Tempat aktif', $activePlaces, 'success'],
        ['Tempat nonaktif', $inactivePlaces, 'secondary'],
        ['Review aktif', $activeReviews, 'success'],
        ['Review tersembunyi', $hiddenReviews, 'danger'],
        ['Laporan terbuka', $openReports, 'warning'],
        ['Pengguna terdaftar', $users, 'secondary'],
    ] as [$label, $value, $tone])
        <div class="col-6 col-lg-2">
            <div class="card h-100">
                <div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="fs-3 fw-semibold">{{ $value }}</div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between">
                <span class="fw-semibold">Review terbaru</span>
                <a href="{{ route('admin.reviews.index') }}" class="small">Lihat semua</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Tempat</th><th>Reviewer</th><th>Status</th><th>Tanggal</th></tr></thead>
                    <tbody>
                    @forelse ($recentReviews as $review)
                        <tr>
                            <td><a href="{{ route('admin.reviews.show', $review) }}">{{ $review->place?->name }}</a></td>
                            <td>{{ $review->user?->name }}</td>
                            <td>
                                @if ($review->trashed())
                                    <span class="badge badge-hidden">Dihapus</span>
                                @elseif ($review->status === 'hidden')
                                    <span class="badge badge-hidden">Disembunyikan</span>
                                @else
                                    <span class="badge badge-active">Aktif</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $review->created_at?->translatedFormat('d M Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada review.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white fw-semibold">Aksi cepat</div>
            <div class="card-body d-grid gap-2">
                <a href="{{ route('admin.places.create') }}" class="btn btn-primary">Tambah tempat</a>
                <a href="{{ route('admin.reviews.index', ['status' => 'hidden']) }}" class="btn btn-outline-secondary">Review tersembunyi</a>
                <a href="{{ route('admin.reports.index', ['status' => 'open']) }}" class="btn btn-outline-secondary">Laporan terbuka</a>
            </div>
        </div>
    </div>
</div>
@endsection
