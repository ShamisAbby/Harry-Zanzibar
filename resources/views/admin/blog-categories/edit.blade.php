@extends('layouts.admin')
@section('title', 'Edit Blog Category')
@section('page-title', 'Edit Blog Category: '.$category->name)
@section('content')
@include('admin.blog-categories._form')
@endsection
