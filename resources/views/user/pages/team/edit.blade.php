@extends('layouts.dashboard.user')

@section('title', 'Edit Team')
@section('breadcrumb')

    <li class="breadcrumb-item"><a href="{{ route('user.team.index') }}">Team</a>
    </li>
    <li class="breadcrumb-item">Edit</li>
@endsection

@section('content')
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('user.team.index') }}">Team Members</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Team Member</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('user.team.update', $member->id) }}">
                        @csrf
                        @method('PUT')

                        @include('user.pages.team._form')

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Update</button>
                        </div>
                    </form>
                </div>
                <!-- /.card -->


            </div>

        </div>
        <!-- /.row -->
    </div><!-- /.container-fluid -->
    </div>
@endsection

@push('styles')
@endpush
