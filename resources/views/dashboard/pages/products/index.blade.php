@extends('layouts.dashboard')

@section('title', 'Products')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard.products.index') }}">Products</a>
    </li>
    <li class="breadcrumb-item"><a href="{{ route('dashboard.products.create') }}">Create</a>
    </li>
@endsection

@section('content')
    {{-- Component --}}
    <x-flash-message />

    {{-- Filter --}}
    <form action="{{ URL::current() }}" method="get" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Search by name"
                value="{{ request()->query('name') }}">
        </div>

        <div class="col-md-3 mt-2 mt-md-0">
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option {{ request()->query('status') == 'active' ? 'selected' : '' }} value="active">Active</option>
                <option {{ request()->query('status') == 'inactive' ? 'selected' : '' }} value="inactive">Inactive</option>
            </select>
        </div>
        <div class="col-md-5 mt-2 mt-md-0">
            <button type="submit" class="btn btn-primary">Search</button>
            <button type="reset" id="resetBtn" class="btn btn-secondary mx-2">Reset</button>
        </div>
    </form>


    {{-- بلا كومبوننت --}}
    {{-- @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif --}}

    {{-- @if (session('danger'))
        <div class="alert alert-danger">
            {{ session('danger') }}
        </div>
    @endif

    @if (session('info'))
        <div class="alert alert-success">
            {{ session('info') }}
        </div>
    @endif --}}

    <a href="{{ route('dashboard.products.create') }}" class="btn btn-primary">Create Products</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Category</th>
                <th>Store</th>
                <th>Users Count</th>
                <th>Status</th>
                <th>Description</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->price }}</td>
                    <td>{{ $item->category->name ?? 'N/A' }}</td>
                    <td>{{ $item->store->name ?? 'N/A' }}</td>
                    <td>{{ $item->users_count }}</td>
                    <td>{{ $item->status }}</td>
                    <td>{{ $item->description }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('dashboard.products.edit', $item->id) }}">
                            Edit
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('dashboard.products.destroy', $item->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $products->links() }}
@endsection

@push('styles')
    <style>
        * {
            padding: 0;
            margin: 0;
        }

        body {
            /* padding: 1.2rem; */
        }

        .btn,
        .btn-primary {
            display: inline-block;
            padding: 0.5rem 1rem;
            /* background-color: teal;
                color: white; */
            margin-bottom: 0.5rem;
            border-radius: 6px;
            border: none;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            align-items: center;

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
            padding: 0.5rem 0.5rem;
        }

        tbody {
            text-align: left
        }

        .btn-danger {
            background-color: #dc3545
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.getElementById('resetBtn').addEventListener('click', function() {
            // document.querySelector('input[name="name"]').value = '';
            // document.querySelector('select[status="status"]').value = '';
            window.location.href = "{{ route('dashboard.products.index') }}"
        })
    </script>
@endpush
