@extends('layouts.app')

@section('title', 'Pengaturan')

@section('content')
    <h1 class="mb-4" style="color: var(--trashpoint-dark-green);">Pengaturan Sistem</h1>
    <p class="lead">Kelola akun, notifikasi, dan konfigurasi sistem TrashPoint.</p>
    
    <div class="card shadow-sm p-4">
        
        <form method="POST" action="{{ route('profile.update') }}">
            @csrf
            @method('patch') 
            
            @if (session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    Data profil berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            <div class="mb-3">
                <label for="name" class="form-label fw-bold">Nama Akun</label>
                <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', Auth::user()->name ?? '') }}" required autofocus>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email</label>
                <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', Auth::user()->email ?? '') }}" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="mb-3 form-check">
                <input type="checkbox" class="form-check-input" id="notifCheck" checked>
                <label class="form-check-label" for="notifCheck">Aktifkan Notifikasi Kritis (Sampah Penuh)</label>
            </div>
            
            <button type="submit" class="btn btn-success" style="background-color: var(--trashpoint-dark-green);">Simpan Perubahan</button>
        </form>
    </div>
@endsection