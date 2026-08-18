{{-- @extends('layouts.dashboard')

@section('title', 'Edit')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.edit') }}">Edit</a>
    </li>
@endsection

@section('content')
    <a href="{{ route('categories.index') }}" class="btn btn-primary">Categories</a>
    <div class="container">
        <form action={{ route('categories.update', $category->id) }} method="post" class="form">
            @csrf
            @method('PUT')
            <div class="form-control">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" value="{{ $category->name }}">
            </div>
            <div class="form-control">
                <label for="description">Description</label>
                <textarea name="description" id="description">
                    {{ $category->description }}
                </textarea>
            </div>
            <div class="form-control">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection

@push('styles')
    <style>
        .btn {
            display: inline-block;
            padding: 0.5rem 1.5rem;
            background-color: teal;
            color: white;
            margin-bottom: 2rem;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 1rem;
        }

        .form {
            display: flex;
            flex-direction: column
        }

        .form-control {
            margin-bottom: 15px;
        }

        .form-control label {
            margin-bottom: 1000000px;
            font-weight: bold;
        }

        .form-control input,
        .form-control textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>
@endpush --}}


@extends('layouts.dashboard')

@section('title', 'Edit Category')
@section('breadcrumb')

    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('categories.edit', $category->id) }}">{{ $category->name }}</a>
    </li>
@endsection

@section('content')
    <div class="container-fluid">
        <a class="btn btn-primary mb-3" href="{{ route('categories.index') }}">Categories</a>

        <div class="row">
            <!-- left column -->
            <div class="col-md-6">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Edit Category</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <form method="post" action="{{ route('categories.update', $category->id) }}">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="exampleInputEmail1">Category Name</label>
                                <input type="text" name="name" class="form-control" value="{{ $category->name }}"
                                    placeholder="Category Name">
                            </div>
                            <div class="form-group">
                                <label for="exampleInputEmail1">Description</label>
                                <textarea name="description" cols="30" rows="5" class="form-control" id="exampleInputPassword1">{{ $category->description }}</textarea>
                            </div>


                        </div>
                        <!-- /.card-body -->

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
