@extends('admin.layouts.app')

@section('title', 'Kategori')
@section('heading', 'Kategori')

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Nama</th><th>Slug</th><th>Jumlah tempat</th><th class="text-end">Aksi</th></tr></thead>
                    <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="fw-semibold">{{ $category->name }}</td>
                            <td class="text-muted small">{{ $category->slug }}</td>
                            <td>{{ $category->places_count }}</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.categories.edit', $category) }}">Ubah</a>
                                <form class="d-inline" method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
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
            <div class="card-header bg-white fw-semibold">{{ $editing ? 'Ubah kategori' : 'Tambah kategori' }}</div>
            <div class="card-body">
                <form method="POST" action="{{ $editing ? route('admin.categories.update', $editing) : route('admin.categories.store') }}">
                    @csrf
                    @if ($editing) @method('PUT') @endif
                    <div class="mb-2">
                        <label class="form-label" for="name">Nama</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $editing->name ?? '') }}" required maxlength="80">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <input class="form-control" id="description" name="description" value="{{ old('description', $editing->description ?? '') }}" maxlength="255">
                    </div>
                    <button class="btn btn-primary">Simpan</button>
                    @if ($editing)
                        <a class="btn btn-outline-secondary" href="{{ route('admin.categories.index') }}">Batal</a>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
