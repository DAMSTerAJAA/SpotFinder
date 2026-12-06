@extends('admin.layouts.app')

@section('title', 'Pengguna')
@section('heading', 'Pengguna')

@section('content')
<form class="d-flex gap-2 mb-3" method="GET" action="{{ route('admin.users.index') }}">
    <input class="form-control" style="max-width:320px" name="q" value="{{ $q }}" placeholder="Cari nama atau email">
    <button class="btn btn-outline-secondary">Cari</button>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead class="table-light"><tr><th>Nama</th><th>Email</th><th>Role</th><th>Review</th><th>Favorit</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
            @foreach ($users as $user)
                <tr>
                    <td class="fw-semibold">{{ $user->name }}</td>
                    <td class="small">{{ $user->email }}</td>
                    <td class="small">{{ $user->role }}</td>
                    <td>{{ $user->reviews_count }}</td>
                    <td>{{ $user->favorites_count }}</td>
                    <td>
                        @if ($user->isBlocked())
                            <span class="badge badge-hidden">Diblokir</span>
                        @else
                            <span class="badge badge-active">Aktif</span>
                        @endif
                    </td>
                    <td class="text-end">
                        @if ($user->id !== $currentUserId)
                            <form method="POST" action="{{ route('admin.users.block', $user) }}"
                                  onsubmit="return confirm('{{ $user->isBlocked() ? 'Aktifkan' : 'Blokir' }} akun {{ $user->name }}?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm {{ $user->isBlocked() ? 'btn-outline-success' : 'btn-outline-danger' }}">
                                    {{ $user->isBlocked() ? 'Aktifkan' : 'Blokir' }}
                                </button>
                            </form>
                        @else
                            <span class="text-muted small">Akun kamu</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white">{{ $users->links() }}</div>
</div>
@endsection
