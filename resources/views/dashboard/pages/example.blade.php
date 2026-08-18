@extends('layouts.dashboard')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.create') }}">Create</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a>
    </li>
@endsection

@section('title', '')


@section('content')

@endsection

@push('styles')
@endpush
