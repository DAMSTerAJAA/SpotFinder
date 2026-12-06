@extends('admin.layouts.app')

@section('title', $place->exists ? 'Ubah Tempat' : 'Tambah Tempat')
@section('heading', $place->exists ? 'Ubah Tempat' : 'Tambah Tempat')

@section('content')
<form method="POST" action="{{ $place->exists ? route('admin.places.update', $place) : route('admin.places.store') }}">
    @csrf
    @if ($place->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label" for="name">Nama tempat</label>
                        <input class="form-control" id="name" name="name" value="{{ old('name', $place->name) }}" required maxlength="120">
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="category_id">Kategori</label>
                            <select class="form-select" id="category_id" name="category_id" required>
                                <option value="">Pilih kategori</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((int) old('category_id', $place->category_id) === $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="status">Status publikasi</label>
                            <select class="form-select" id="status" name="status">
                                <option value="active" @selected(old('status', $place->status) === 'active')>Aktif (tampil di aplikasi)</option>
                                <option value="inactive" @selected(old('status', $place->status) === 'inactive')>Nonaktif</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label class="form-label" for="description">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="4" maxlength="2000">{{ old('description', $place->description) }}</textarea>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-8">
                            <label class="form-label" for="address">Alamat</label>
                            <input class="form-control" id="address" name="address" value="{{ old('address', $place->address) }}" required maxlength="255">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="area">Area</label>
                            <input class="form-control" id="area" name="area" value="{{ old('area', $place->area) }}" maxlength="120">
                        </div>
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-3">
                            <label class="form-label" for="price_min">Harga minimum (Rp)</label>
                            <input class="form-control" id="price_min" type="number" min="0" step="500" name="price_min" value="{{ old('price_min', $place->price_min) }}">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label" for="price_max">Harga maksimum (Rp)</label>
                            <input class="form-control" id="price_max" type="number" min="0" step="500" name="price_max" value="{{ old('price_max', $place->price_max) }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="opening_hours">Jam operasional</label>
                            <input class="form-control" id="opening_hours" name="opening_hours" value="{{ old('opening_hours', $place->opening_hours) }}" placeholder="08.00 - 22.00" maxlength="120">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-header bg-white fw-semibold">Fasilitas</div>
                <div class="card-body">
                    @php
                        $current = $place->facilities->keyBy('id');
                    @endphp
                    @foreach ($facilities as $facility)
                        @php
                            $value = old("facilities.{$facility->id}", $current[$facility->id]->pivot->status ?? 'unknown');
                        @endphp
                        <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                            <span class="small">{{ $facility->name }}</span>
                            <select class="form-select form-select-sm" style="width:60%" name="facilities[{{ $facility->id }}]">
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($value === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <p class="text-muted small mb-0">"Belum diketahui" ditampilkan berbeda dari "Tidak tersedia" di aplikasi.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">{{ $place->exists ? 'Simpan perubahan' : 'Tambah tempat' }}</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.places.index') }}">Batal</a>
    </div>
</form>
@endsection
