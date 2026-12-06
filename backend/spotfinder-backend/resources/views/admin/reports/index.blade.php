@extends('admin.layouts.app')

@section('title', 'Laporan')
@section('heading', 'Laporan Konten')

@section('content')
<form class="d-flex gap-2 mb-3" method="GET" action="{{ route('admin.reports.index') }}">
    <select class="form-select" name="status" style="width:auto">
        <option value="">Semua status</option>
        <option value="open" @selected($status === 'open')>Terbuka</option>
        <option value="reviewed" @selected($status === 'reviewed')>Selesai ditinjau</option>
        <option value="dismissed" @selected($status === 'dismissed')>Diabaikan</option>
    </select>
    <button class="btn btn-outline-secondary">Filter</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>Tempat</th><th>Review</th><th>Alasan</th><th>Pelapor</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @forelse ($reports as $report)
                <tr>
                    <td class="fw-semibold">{{ $report->review?->place?->name }}</td>
                    <td class="small text-truncate" style="max-width:240px">
                        <a href="{{ route('admin.reviews.show', $report->review_id) }}">{{ $report->review?->comment }}</a>
                    </td>
                    <td class="small">
                        <div>{{ $report->reason }}</div>
                        <div class="text-muted">{{ $report->details }}</div>
                    </td>
                    <td class="small">{{ $report->reporter?->name }}</td>
                    <td><span class="badge {{ $report->status === 'open' ? 'bg-warning text-dark' : 'badge-unknown' }}">{{ $report->status }}</span></td>
                    <td class="text-end">
                        <form class="d-flex gap-1 justify-content-end" method="POST" action="{{ route('admin.reports.handle', $report) }}">
                            @csrf @method('PATCH')
                            <select class="form-select form-select-sm" name="status" style="width:auto">
                                <option value="reviewed" @selected($report->status === 'reviewed')>Sudah ditinjau</option>
                                <option value="dismissed" @selected($report->status === 'dismissed')>Abaikan</option>
                                <option value="open" @selected($report->status === 'open')>Buka lagi</option>
                            </select>
                            <button class="btn btn-sm btn-outline-secondary">Simpan</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Belum ada laporan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $reports->links() }}</div>
</div>
@endsection
