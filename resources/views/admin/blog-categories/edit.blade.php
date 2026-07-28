@extends('layouts.admin')
@section('title', 'Blog-Kategorie bearbeiten')
@section('page-title', 'Blog-Kategorie bearbeiten: '.$category->name)
@section('content')
@include('admin.blog-categories._form')
@endsection
