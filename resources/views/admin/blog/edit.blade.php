@extends('layouts.admin')
@section('title', 'Edit Blog Post')
@section('page-title', 'Edit Blog Post: '.$post->title)
@section('content')
@include('admin.blog._form')
@endsection
