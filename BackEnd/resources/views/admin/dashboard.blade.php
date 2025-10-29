@extends('admin.layout')

@section('content')
    <div style="margin-bottom: 20px;">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    </div>

    <div class="stat-box">
        <div class="card">
            <h3>Total Fasilitas</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ (\App\Models\Pertanian::count() + \App\Models\Pariwisata::count() + \App\Models\UMKM::count()) }}
            </p>
        </div>
        
        <div class="card">
            <h3>Total Galeri</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ \App\Models\Galeri::count() ?? 0 }}
            </p>
        </div>
        
        <div class="card">
            <h3>Total Users</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ \App\Models\User::count() ?? 0 }}
            </p>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h2>Informasi Sistem</h2>
        <p>Email: {{ Auth::user()->email }}</p>
        <p>Role: <span style="background: #2e7d32; color: white; padding: 4px 8px; border-radius: 3px;">{{ Auth::user()->role }}</span></p>
    </div>
@endsection
