@extends('layouts.dashboard.user')

@section('title', 'Dashboard')

@section('content')
<x-flash-message/>
    @if(!$user->hasStore())
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Welcome, {{ $user->name }}!</h3>
            </div>
            <div class="card-body">
                <p>You don't have a store yet.</p>            
                <a href="{{ route('user.store.create') }}" class="btn btn-primary">Create One</a>
            </div>
        </div>

    @else
            
        <div class="container-fluid">
            <div class="row">

                <div class="col-12 mb-4">
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner">
                                    <h3 class="card-title">{{ $stats['products_count'] }}</h3>
                                    <p class="card-text display-6 mb-0">Products</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                                <a href="{{ route('dashboard.products.index') }}" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-danger">
                                <div class="inner">
                                    <h3 class="card-title">{{ $stats['teams_count'] }}</h3>
                                    <p class="card-text display-6 mb-0">Teams</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                                <a href="" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-warning">
                                <div class="inner">
                                    <h3 class="card-title">Status: {{ $stats['store_status'] }}</h3>
                                    <p class="card-text display-6 mb-0">Store Status</p>
                                </div>
                                <div class="icon">
                                    <i class="ion ion-bag"></i>
                                </div>
                                <a href="" class="small-box-footer">More info <i
                                        class="fas fa-arrow-circle-right"></i></a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
                    <!-- /.row -->
        </div><!-- /.container-fluid -->
    @endif
 

@endsection
