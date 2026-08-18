@extends('layouts.dashboard')

@section('title', 'Edit Role')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('role-permession.roles.index') }}">Roles</a></li>
    <li class="breadcrumb-item active">{{ $role->name }}</li>
@endsection

@section('content')
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('role-permession.roles.index') }}">Roles</a>

        <div class="row">
            <div class="col-md-10">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Role: {{ $role->name }}</h3>
                    </div>

                    <form method="post" action="{{ route('role-permession.roles.update', $role->id) }}">
                        @csrf
                        @method('PUT')

                        @include('dashboard.pages.roles._form')

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

