@extends('layouts.public')

@section('title', 'Dinas Arsip dan Perpustakaan Kota Semarang')

@section('meta_description', 'Website resmi Dinas Arsip dan Perpustakaan Kota Semarang.')

@section('content')

    @foreach ($sections as $section)
        @if ($section['is_enabled'])
            @includeIf('public.home.sections.' . $section['key'])
        @endif
    @endforeach

@endsection
