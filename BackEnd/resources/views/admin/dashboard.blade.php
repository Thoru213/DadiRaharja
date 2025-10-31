@extends('admin.layout')

@section('content')
    <div style="margin-bottom: 20px;">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, <strong>{{ Auth::user()->name }}</strong>!</p>
    </div>

    <div class="stat-box">
        <div class="card" style="position: relative; cursor: pointer;">
            <h3>Total Fasilitas</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ (\App\Models\Pertanian::count() + \App\Models\Pariwisata::count() + \App\Models\UMKM::count()) }}
            </p>
            <div class="facility-tooltip">
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                    <strong>Pertanian:</strong> {{ \App\Models\Pertanian::count() }}
                </div>
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                    <strong>Pariwisata:</strong> {{ \App\Models\Pariwisata::count() }}
                </div>
                <div style="padding: 0.5rem 0;">
                    <strong>UMKM:</strong> {{ \App\Models\UMKM::count() }}
                </div>
            </div>
        </div>
        
        <div class="card" style="position: relative; cursor: pointer;">
            <h3>Total Gambar Fasilitas</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ (\App\Models\Pertanian::whereNotNull('gambar')->count() + \App\Models\Pariwisata::whereNotNull('gambar')->count() + \App\Models\UMKM::whereNotNull('gambar')->count()) }}
            </p>
            <div class="facility-tooltip">
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                    <strong>Pertanian:</strong> {{ \App\Models\Pertanian::whereNotNull('gambar')->count() }} gambar
                </div>
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                    <strong>Pariwisata:</strong> {{ \App\Models\Pariwisata::whereNotNull('gambar')->count() }} gambar
                </div>
                <div style="padding: 0.5rem 0;">
                    <strong>UMKM:</strong> {{ \App\Models\UMKM::whereNotNull('gambar')->count() }} gambar
                </div>
            </div>
        </div>
        
        <div class="card" style="position: relative; cursor: pointer;">
            <h3>Total Users</h3>
            <p style="font-size: 32px; font-weight: bold; color: #2e7d32;">
                {{ \App\Models\User::count() ?? 0 }}
            </p>
            <div class="facility-tooltip">
                <div style="padding: 0.5rem 0; border-bottom: 1px solid #e0e0e0;">
                    <strong>Admin:</strong> {{ \App\Models\User::where('role', 'admin')->count() }}
                </div>
                <div style="padding: 0.5rem 0;">
                    <strong>Regular:</strong> {{ \App\Models\User::where('role', '!=', 'admin')->orWhereNull('role')->count() }}
                </div>
            </div>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <h2>Informasi Sistem</h2>
        <p>Email: {{ Auth::user()->email }}</p>
        <p>Role: <span style="background: #2e7d32; color: white; padding: 4px 8px; border-radius: 3px;">{{ Auth::user()->role }}</span></p>
    </div>
@endsection
