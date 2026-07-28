@extends('layouts.admin')

@section('title', 'Tour bearbeiten')
@section('page-title', 'Tour bearbeiten: '.$tour->title)

@section('content')
@include('admin.tours._form')
@endsection
