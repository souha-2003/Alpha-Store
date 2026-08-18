@extends('layouts.dashboard')

@section('title', 'Create Store')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.stores.create') }}">Create</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.stores.index') }}">Stores</a>
    </li>
@endsection

@section('content')
    @if ($errors->any())
        <ul class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    @endif
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('dashboard.stores.index') }}">Stores</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Create Store</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('dashboard.stores.store') }}">
                        @csrf

                        @include('dashboard.pages.stores._form')

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">Send</button>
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
