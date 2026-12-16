@extends('samples.layout')
@section('title', 'Edit Portfolio — Edent')

@section('content')
    <h1 class="mb-8 text-3xl font-bold">Edit Portfolio</h1>

    <form action="{{ route('sample.update', $sample->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('samples._form')
    </form>
@endsection