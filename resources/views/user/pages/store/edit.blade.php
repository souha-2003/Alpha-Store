@extends('layouts.dashboard.user')

@section('title', 'Edit Store')

@section('content')
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('user.dashboard') }}">User Dashboard</a>


        <form method="post" action="{{ route('user.store.update', $store->id) }}">
            @csrf
            @method('PUT')

            @include('user.pages.store._form')

            <button type="submit" class="btn btn-primary">Update</button>
        </form>
    </div>

@endsection

@push('styles')
@endpush
