@extends('layouts.app')

@section('title', 'Dashboard - Sistem Perpustakaan')

@section('content')
    @if(Auth::user()->role === 'admin')
        @include('dashboard.admin')
    @else
        @include('dashboard.user')
    @endif
@endsection
