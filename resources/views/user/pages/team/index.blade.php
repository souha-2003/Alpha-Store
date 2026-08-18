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

    {{-- Filter --}}
    <form action="{{ URL::current() }}" method="get" class="row g-3 mb-3">
        <div class="col-md-4">
            <input type="text" name="name" class="form-control" placeholder="Search by name"
                value="{{ request()->query('name') }}">
        </div>


        <div class="col-md-5 mt-2 mt-md-0">
            <button type="submit" class="btn btn-primary">Search</button>
            <button type="reset" id="resetBtn" class="btn btn-secondary mx-2">Reset</button>
        </div>
    </form>

    <a href="{{ route('user.team.create') }}" class="btn btn-primary">Create Team Member</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>email</th>
                <th colspan="2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($members as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->email }}</td>
                    <td>
                        <a class="btn btn-primary" href="{{ route('user.team.edit', $item->id) }}">
                            Edit
                        </a>
                    </td>

                    <td>
                        <form action="{{ route('user.team.destroy', $item->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{ $members->links() }}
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
            window.location.href = "{{ route('user.products.index') }}"
        })
    </script>
@endpush
