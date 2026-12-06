@extends('admin.layouts.app')

@section('title', 'Fasilitas')
@section('heading', 'Fasilitas')

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th>Slug</th><th>Dipakai di</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($facilities as $facility)
                        <tr>
                            <td class="fw-semibold">{{ $facility->name }}</td>
                            <td class="text-muted small">{{ $facility->slug }}</td>
                            <td>{{ $facility->place_facilities_count }} tempat</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.facilities.edit', $facility) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.facilities.destroy', $facility) }}"
                                      onsubmit="return confirm('Hapus fasilitas {{ $facility->name }}? Data fasilitas pada tempat ikut terhapus.')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-white fw-semibold">{{ $editing ? 'Ubah fasilitas' : 'Tambah fasilitas' }}</div>
            <div class="card-body">
                <form method="POST" action="{{ $editing ? route('admin.facilities.update', $editing) : route('admin.facilities.store') }}">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="mb-2">
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required maxlength="80">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="icon">Ikon (opsional)</label>
                        <input class="form-control" id="icon" name="icon" value="{{ old('icon', $editing->icon ?? '') }}" maxlength="40" placeholder="wifi">
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                    @if ($editing)
                        <a class="btn btn-outline-secondary" href="{{ route('admin.facilities.index') }}">Batal</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
