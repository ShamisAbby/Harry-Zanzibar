@extends('layouts.admin')

@section('title', 'Edit Tour')
@section('page-title', 'Edit Tour: '.$tour->title)

@section('content')
@include('admin.tours._form')
@endsection
