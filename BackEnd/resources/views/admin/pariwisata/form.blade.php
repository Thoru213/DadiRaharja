@extends('admin.layout')

@section('content')
<div style="padding: 2rem;">
    <h2>{{ isset($pariwisata) ? 'Edit' : 'Tambah' }} Data Pariwisata</h2>
    
    <form action="{{ isset($pariwisata) ? route('admin.pariwisata.update', $pariwisata) : route('admin.pariwisata.store') }}" method="POST" enctype="multipart/form-data" style="background: white; padding: 2rem; border-radius: 10px; max-width: 800px; margin-top: 2rem;">
        @csrf
        @if(isset($pariwisata))
            @method('PUT')
        @endif

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Judul</label>
            <input type="text" name="judul" value="{{ old('judul', $pariwisata->judul ?? '') }}" required
                style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">
            @error('judul')
                <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Deskripsi</label>
            <textarea name="deskripsi" rows="5" required
                style="width: 100%; padding: 0.7rem; border: 1px solid #ddd; border-radius: 5px; font-size: 1rem;">{{ old('deskripsi', $pariwisata->deskripsi ?? '') }}</textarea>
            @error('deskripsi')
                <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="margin-bottom: 1.5rem;">
            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Gambar</label>
            @if(isset($pariwisata) && $pariwisata->gambar)
                <div style="margin-bottom: 1rem;">
                    <img src="{{ asset($pariwisata->gambar) }}" alt="{{ $pariwisata->judul }}" style="max-width: 200px; border-radius: 5px;">
                </div>
            @endif
            <input type="file" name="gambar" accept="image/*"
                style="padding: 0.5rem; border: 1px solid #ddd; border-radius: 5px;">
            @error('gambar')
                <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
            @enderror
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" style="background: #2d6a4f; color: white; padding: 0.7rem 2rem; border: none; border-radius: 5px; cursor: pointer; font-size: 1rem;">
                {{ isset($pariwisata) ? 'Update' : 'Simpan' }}
            </button>
            <a href="{{ route('admin.pariwisata.index') }}" style="background: #6c757d; color: white; padding: 0.7rem 2rem; text-decoration: none; border-radius: 5px; display: inline-block;">Batal</a>
        </div>
    </form>
</div>
@endsection
