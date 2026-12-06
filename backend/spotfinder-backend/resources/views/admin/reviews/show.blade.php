@extends('admin.layouts.app')

@section('title', 'Detail Review')
@section('heading', 'Detail Review')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <div class="fw-semibold fs-5">{{ $review->place?->name }}</div>
                        <div class="text-muted small">{{ $review->user?->name }} · {{ $review->created_at?->translatedFormat('d M Y H:i') }}</div>
                    </div>
                    <div>
                        @if ($review->trashed())
                            <span class="badge badge-hidden">Dihapus</span>
                        @elseif ($review->status === 'hidden')
                            <span class="badge badge-hidden">Disembunyikan</span>
                        @else
                            <span class="badge badge-active">Aktif</span>
                        @endif
                    </div>
                </div>
                <hr>
                <p class="mb-3" style="white-space:pre-line">{{ $review->comment ?: 'Tanpa komentar.' }}</p>

                @if ($review->hasPhoto())
                    <div class="mb-3">
                        <div class="fw-semibold mb-2">Foto review</div>
                        <a href="{{ $review->photoUrl(request()->getSchemeAndHttpHost()) }}" target="_blank" rel="noopener">
                            <img src="{{ $review->photoUrl(request()->getSchemeAndHttpHost()) }}"
                                 alt="Foto review" class="img-fluid rounded border" style="max-height:280px">
                        </a>
                        <div class="small text-muted mt-1">
                            {{ $review->photo_path }} • {{ number_format(($review->photo_size ?? 0) / 1024, 0) }} KB
                        </div>
                    </div>
                @endif

                <div class="mb-3">
                    <div class="fw-semibold mb-2">Rating per aspek</div>
                    @foreach ($review->ratings as $rating)
                        <div class="d-flex justify-content-between small border-bottom py-1">
                            <span>{{ $rating->aspect?->name }}</span>
                            <span class="fw-semibold">{{ $rating->score }} / 5</span>
                        </div>
                    @endforeach
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="fw-semibold mb-1">Kelebihan</div>
                        <ul class="small">
                            @forelse ($review->points->where('type', 'pro') as $point)
                                <li>{{ $point->content }}</li>
                            @empty
                                <li class="text-muted">Tidak ada.</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <div class="fw-semibold mb-1">Kekurangan</div>
                        <ul class="small">
                            @forelse ($review->points->where('type', 'con') as $point)
                                <li>{{ $point->content }}</li>
                            @empty
                                <li class="text-muted">Tidak ada.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white fw-semibold">Riwayat moderasi</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Waktu</th><th>Admin</th><th>Aksi</th><th>Alasan</th></tr></thead>
                    <tbody>
                    @forelse ($logs as $log)
                        <tr>
                            <td class="small">{{ $log->created_at?->translatedFormat('d M Y H:i') }}</td>
                            <td class="small">{{ $log->admin?->name }}</td>
                            <td class="small">{{ $log->action }}</td>
                            <td class="small">{{ $log->reason }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted small">Belum ada tindakan moderasi.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header bg-white fw-semibold">Tindakan moderasi</div>
            <div class="card-body">
                <form method="POST" action="{{ route('admin.reviews.moderate', $review) }}">
                    @csrf @method('PATCH')
                    <div class="mb-2">
                        <label class="form-label" for="reason">Alasan (wajib, tercatat untuk audit)</label>
                        <textarea class="form-control" id="reason" name="reason" rows="3" maxlength="255" required>{{ $review->moderation_reason }}</textarea>
                    </div>
                    @if (! $review->trashed() && $review->status === 'active')
                        <button class="btn btn-outline-danger w-100 mb-2" name="action" value="hide">Sembunyikan review</button>
                        <button class="btn btn-outline-danger w-100" name="action" value="delete"
                                onclick="return confirm('Hapus review ini? Data tetap tersimpan untuk audit.')">Hapus review</button>
                    @elseif (! $review->trashed() && $review->status === 'hidden')
                        <button class="btn btn-outline-success w-100 mb-2" name="action" value="restore">Pulihkan review</button>
                        <button class="btn btn-outline-danger w-100" name="action" value="delete"
                                onclick="return confirm('Hapus review ini?')">Hapus review</button>
                    @else
                        <p class="text-muted small mb-0">Review sudah dihapus. Data historis tetap tersimpan.</p>
                    @endif
                </form>
            </div>
        </div>

        @if ($review->reports->isNotEmpty())
            <div class="card">
                <div class="card-header bg-white fw-semibold">Laporan pengguna</div>
                <div class="card-body p-0">
                    <table class="table mb-0">
                        <tbody>
                        @foreach ($review->reports as $report)
                            <tr>
                                <td class="small">
                                    <div class="fw-semibold">{{ $report->reason }}</div>
                                    <div class="text-muted">{{ $report->details }}</div>
                                    <div class="text-muted">{{ $report->reporter?->name }} · {{ $report->status }}</div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
