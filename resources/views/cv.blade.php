{{-- Menggunakan layout dari 'layouts/app.blade.php' --}}
@extends('layouts.app')

@section('title', 'CV - Siti Nur Holifa')

@section('content')
    
    {{-- 2. WAJIB FITUR: @include --}}
    
    {{-- Bagian Hero (Foto, Nama, Kontak) --}}
    @include('partials._hero')
    
    {{-- Bagian Profile (Tentang Saya) --}}
    @include('partials._about')

    {{-- Bagian Pengalaman & Aktivitas --}}
    @include('partials._experience')

    {{-- Bagian Edukasi & Keahlian --}}
    @include('partials._education_skills')
    
@endsection