@extends('layouts.dashboard.user')

@section('title', 'Team Member List')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.team.index') }}">Team</a>
    </li>
    <li class="breadcrumb-item">Create
    </li>
@endsection

@section('content')
    {{-- Component --}}
    <x-flash-message />
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header bg-primary text-white ">
                    <h3 class="card-title ml-1 mr-1 ">{{ __('dashboard.edit_profile') }}</h3>
                </div>
                <div class="card-body">
                    <form action="{{ route('user.profile.update') }}" method="post">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="name">{{ __('dashboard.name') }}</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $user->name }}" required>
                        </div>

                        <div class="form-group">
                            <label for="email">{{ __('dashboard.email') }}</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ $user->email }}" required>
                        </div>

                        <h5 class="mb-3 mt-4 text-primary font-weight-bold">{{ __('dashboard.change_password') }}</h5>

                        <div class="form-group">
                            <label for="current_password">{{ __('dashboard.current_password') }}</label>
                            <input type="password" id="current_password" class="form-control" name="current_password">
                        </div>

                        <hr>

                        <div class="form-group">
                            <label for="password">{{ __('dashboard.new_password') }}</label>
                            <input type="password" id="password" class="form-control" name="password">
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation"> {{ __('dashboard.confirm_password') }}</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">{{ __('dashboard.update') }}</button>
                            <a href="{{ route('user.dashboard') }}" class="btn btn-secondary">{{ __('dashboard.back') }}</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
  <style>
    .form-control{
        width: 80%;
    }
  </style>
@endpush

@push('scripts')
    <script>
    </script>
@endpush
