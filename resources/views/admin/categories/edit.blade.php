@extends('layouts.admin')
@section('title', 'Kategorie bearbeiten')
@section('page-title', 'Kategorie bearbeiten: '.$category->name)
@section('content')
@include('admin.categories._form')
@endsection
