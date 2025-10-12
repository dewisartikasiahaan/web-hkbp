@extends('layouts.app')

@section('title', 'Dashboard Jemaat')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-body text-center">
            <h1 class="fw-bold text-info">Selamat Datang, Jemaat!</h1>
            <p class="mt-3">Anda berhasil login sebagai <strong>Jemaat</strong>.</p>
            <hr>
            <a href="{{ route('logout') }}" 
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
               class="btn btn-danger mt-3">
                Logout
            </a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</div>
@endsection
