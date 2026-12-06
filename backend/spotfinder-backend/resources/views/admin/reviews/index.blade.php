@extends('admin.layouts.app')

@section('title', 'Moderasi Review')
@section('heading', 'Moderasi Review')

@section('content')
<form class="d-flex flex-wrap gap-2 mb-3" method="GET" action="{{ route('admin.reviews.index') }}">
    <input class="form-control" style="max-width:320px" name="q" value="{{ $q }}" placeholder="Cari komentar, tempat, atau pengguna">
    <select class="form-select" name="status" style="width:auto">
        <option value="">Semua</option>
        <option value="active" @selected($status === 'active')>Aktif</option>
        <option value="hidden" @selected($status === 'hidden')>Disembunyikan</option>
        <option value="deleted" @selected($status === 'deleted')>Dihapus</option>
    </select>
    <button class="btn btn-outline-secondary">Filter</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>Tempat</th><th>Pengguna</th><th>Rating</th><th>Komentar</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($reviews as $review)
                <tr>
                    <td class="fw-semibold">{{ $review->place?->name }}</td>
                    <td>{{ $review->user?->name }}</td>
                    <td>{{ $review->ratings->avg('score') ? number_format($review->ratings->avg('score'), 2) : '—' }}</td>
                    <td class="small text-truncate" style="max-width:320px">{{ $review->comment }}</td>
                    <td>
                        @if ($review->trashed())
                            <span class="badge badge-hidden">Dihapus</span>
                        @elseif ($review->status === 'hidden')
                            <span class="badge badge-hidden">Disembunyikan</span>
                        @else
                            <span class="badge badge-active">Aktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.reviews.show', $review) }}">Tinjau</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Tidak ada review pada filter ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $reviews->links() }}</div>
</div>
@endsection
