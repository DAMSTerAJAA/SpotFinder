@extends('admin.layouts.app')

@section('title', 'Tempat')
@section('heading', 'Tempat')

@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form class="d-flex gap-2" method="GET" action="{{ route('admin.places.index') }}">
        <input class="form-control" name="q" value="{{ $q }}" placeholder="Cari nama atau alamat">
        <select class="form-select" name="status" style="width:auto">
            <option value="">Semua status</option>
            <option value="active" @selected($status === 'active')>Aktif</option>
            <option value="inactive" @selected($status === 'inactive')>Nonaktif</option>
        </select>
        <button class="btn btn-outline-secondary">Filter</button>
    </form>
    <a class="btn btn-primary" href="{{ route('admin.places.create') }}">Tambah tempat</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>Nama</th><th>Kategori</th><th>Harga</th><th>Rating</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($places as $place)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $place->name }}</div>
                        <div class="text-muted small">{{ $place->address }}</div>
                    </td>
                    <td>{{ $place->category?->name }}</td>
                    <td class="small">
                        @if ($place->price_min !== null)
                            Rp{{ number_format($place->price_min, 0, ',', '.') }} – Rp{{ number_format($place->price_max ?? $place->price_min, 0, ',', '.') }}
                        @else
                            <span class="text-muted">Belum tersedia</span>
                        @endif
                    </td>
                    <td class="small">
                        @if ($place->rating_average !== null)
                            {{ number_format($place->rating_average, 2) }} ({{ $place->reviews_count }})
                        @else
                            <span class="text-muted">Belum ada rating</span>
                        @endif
                    </td>
                    <td>
                        @if ($place->status === 'active')
                            <span class="badge badge-active">Aktif</span>
                        @else
                            <span class="badge badge-unknown">Nonaktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.places.edit', $place) }}">Ubah</a>
                        @if ($place->status === 'active')
                            <form class="d-inline" method="POST" action="{{ route('admin.places.deactivate', $place) }}"
                                  onsubmit="return confirm('Nonaktifkan {{ $place->name }}? Tempat tidak akan muncul di aplikasi.')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Nonaktifkan</button>
                            </form>
                        @else
                            <form class="d-inline" method="POST" action="{{ route('admin.places.activate', $place) }}">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-success">Aktifkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-muted">Belum ada tempat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $places->links() }}</div>
</div>
@endsection
