@extends('samples.layout')
@section('title', 'Tambah Portfolio — Edent')

@section('content')
    <h1 class="mb-8 text-3xl font-bold">Tambah Portfolio</h1>

    <form action="{{ route('sample.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('samples._form')
    </form>
@endsection