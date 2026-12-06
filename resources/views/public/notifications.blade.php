@extends('layouts.public')

@section('title', 'Notifikasi – UniBoard')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <div class="text-uppercase small fw-bold text-primary">Akun Mahasiswa</div>
            <h1 class="h3 fw-bold mb-0">Notifikasi Pengumuman</h1>
        </div>
        <form action="{{ route('notifications.readAll') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-primary">Tandai semua dibaca</button>
        </form>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse ($notifications as $notification)
            @php
                $notificationUrl = isset($notification->data['slug'])
                    ? route('posts.public.show', $notification->data['slug'])
                    : route('home');
            @endphp
            <article class="card border-0 shadow-sm {{ $notification->read_at ? '' : 'border-start border-primary border-4' }}">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-start gap-3">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h2 class="h6 fw-bold mb-0">{{ $notification->data['title'] ?? 'Pengumuman baru' }}</h2>
                            @unless ($notification->read_at)<span class="badge text-bg-primary">Baru</span>@endunless
                        </div>
                        <p class="text-muted mb-1">{{ $notification->data['excerpt'] ?? 'Ada pengumuman baru di UniBoard.' }}</p>
                        <div class="small text-muted">{{ $notification->created_at?->format('d/m/Y H:i') }}</div>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ $notificationUrl }}" class="btn btn-sm btn-outline-primary">Baca</a>
                        @unless ($notification->read_at)
                            <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                @csrf <button type="submit" class="btn btn-sm btn-outline-secondary">Tandai dibaca</button>
                            </form>
                        @endunless
                    </div>
                </div>
            </article>
        @empty
            <div class="ub-empty d-flex flex-column align-items-center justify-content-center text-center px-3 py-5">
                <i class="bi bi-bell text-secondary fs-2"></i>
                <h2 class="h5 fw-bold mt-3 mb-2">Belum ada notifikasi</h2>
                <p class="text-muted mb-0">Notifikasi pengumuman yang diterima akan tampil di sini.</p>
            </div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-4">{{ $notifications->links() }}</div>
@endsection
