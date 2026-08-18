@extends('layouts.dashboard.user')

@section('title', 'Edit Product')
@section('breadcrumb')

    <li class="breadcrumb-item"><a href="{{ route('user.products.index') }}">Products</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('user.products.edit', $product->id) }}">{{ $product->name }}</a>
    </li>
@endsection

@section('content')
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('user.products.index') }}">Products</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Product</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('user.products.update', $product->id) }}">
                        @csrf
                        @method('PUT')

                        @include('user.pages.products._form')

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
