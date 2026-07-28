@extends('layouts.admin')
@section('title', 'Blogartikel bearbeiten')
@section('page-title', 'Blogartikel bearbeiten: '.$post->title)
@section('content')
@include('admin.blog._form')
@endsection
