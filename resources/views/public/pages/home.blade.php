@extends('public.layout')

@section('title', 'Beranda')
@section('description', setting('meta_description') ?? setting('site_description', 'Portal resmi Desa Jeruk SokSok'))

@section('content')
    @include('public.sections.hero')
    @include('public.sections.sambutan')
    @include('public.sections.link-aplikasi')
    @include('public.sections.berita')
    @include('public.sections.galeri', ['galeriHome' => $galeriHome, 'galeriAll' => $galeriAll])
    @include('public.sections.modal-media', ['galeriAll' => $galeriAll])
@endsection