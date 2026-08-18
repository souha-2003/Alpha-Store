@extends('layouts.dashboard')

@section('title', 'Roles')
@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('role-permession.roles.index') }}">Roles</a></li>
@endsection

@section('content')
    <x-flash-message />

    <div class="mb-3">
        @canAbility('roles.create')
            <a href="{{ route('role-permession.roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i> Create Role
            </a>
        @endcanAbility
    </div>

    @if ($roles->isEmpty())
        <div class="alert alert-info">
            No roles yet. Create the first role to assign abilities.
        </div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Role Name</th>
                    <th>Abilities Count</th>
                    <th colspan="2">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td><strong>{{ $role->name }}</strong></td>
                        <td>{{ $role->abilities_count }} set</td>
                        <td style="width: 80px;">
                            @canAbility('roles.update')
                                <a class="btn btn-primary"
                                   href="{{ route('role-permession.roles.edit', $role->id) }}">
                                    Edit
                                </a>
                            @endcanAbility
                        </td>
                        <td style="width: 80px;">
                            @canAbility('roles.delete')
                                <form method="POST"
                                      action="{{ route('role-permession.roles.destroy', $role->id) }}"
                                      onsubmit="return confirm('Are you sure you want to delete this role?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            @endcanAbility
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection

@push('styles')
    <style>
        .btn,
        .btn-primary {
            display: inline-block;
            padding: 0.5rem 1rem;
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
            background: #fff;
        }

        table th,
        table td {
            padding: 12px 15px;
            border: 1px solid #dee2e6;
            vertical-align: middle;
        }

        table thead {
            background-color: #f8f9fa;
        }
    </style>
@endpush

