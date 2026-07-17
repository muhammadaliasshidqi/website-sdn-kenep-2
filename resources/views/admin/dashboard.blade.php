@extends('layouts.admin')

@section('title', 'Dashboard - Admin Panel')
@section('page_title', 'Dashboard')

@section('content')
<div class="card">
    <div class="card-header">
        <div class="card-title">Selamat Datang di Admin Panel</div>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        
        <!-- Stats Card -->
        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Berita</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">{{ \App\Models\Post::count() }}</div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Guru</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">{{ \App\Models\Teacher::count() }}</div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Siswa</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">{{ \App\Models\Student::count() }}</div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Pesan Masuk</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);">{{ \App\Models\KritikSaran::count() }}</div>
        </div>

    </div>

    <p style="color: var(--text-light);">Anda login sebagai Administrator. Gunakan menu di sidebar kiri untuk mengelola konten website.</p>
</div>
@endsection
