@extends('layouts.dashboard')

@section('title', 'Categories')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('categories.index') }}">Categories</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('categories.create') }}">Create</a>
    </li>
@endsection

@section('content')
    <a href="{{ route('categories.create') }}" class="btn btn-primary">Create Categories</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categories as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('categories.edit', $item->id) }}">
                            Edit
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('categories.destroy', $item->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection

@push('styles')
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            padding: 1.2rem;
        }

        .btn,
        .btn-primary {
            display: inline-block;
            padding: 0.5rem 1rem;
            background-color: teal;
            color: white;
            margin-bottom: 2rem;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }

        table {
            width: 100%;
            margin-bottom: 1rem;
            border-collapse: collapse;
        }

        /* thead {
                                        background-color: teal;
                                        color: white;
                                        font-weight: 600;
                                    } */

        th,
        td {
            border: 1px solid #ddd;
            padding: 1rem
        }

        tbody {
            text-align: left
        }

        .btn-danger {
            background-color: #dc3545
        }
    </style>
@endpush
