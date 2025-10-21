@extends('layouts.main')

@section('title', 'daftar mahasiswa')

@section('content')
<h2>Daftar Mahasiswa</h2>

{{--komponen alert--}}
<x-alert type="success" message="Data mahasiswa berhasil dimuat."/>

{{--looping dengan include--}}
@foreach ($students as $student)
    @include('partials.student-card', ['student' => $student])
@endforeach
@endsection