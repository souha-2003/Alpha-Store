@extends('layouts.dashboard.user')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('user.2fa') }}">Two Factor Authentication</a>
    </li>
@endsection

{{-- @section('title', 'Two Factor Auth') --}}

@section('content')
    <div class="container-fluid">
        <div class="row">
            <!-- left column -->
            <div class="col-md-8">
                <!-- general form elements -->
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Two-Factor Authentication</h3>
                    </div>
                    <!-- /.card-header -->
                    <!-- form start -->
                    <div class="card-body">
                        <p>Two-factor authentication (2fa) adds an extra layer 0f security to your account by requiring
                            from of verificationin adding to your password. This helps protect your account from access,
                            even if someone obtains your password.
                        </p>

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!$user->two_factor_secret)
                            <p>Two-factor authentication is not enabled for this account.</p>
                            <form method="POST" action="{{ route('two-factor.enable') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">Enable Two-Factor Authentication</button>
                            </form>
                        @else
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Two-factor authentication is enabled for this account.</h5>
                                    <h5>Scan the QR code bellow to set up your authenticator app.</h5>
                                    <div class="mb-3">
                                        {!! $user->twoFactorQrCodeSvg() !!}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h5>Recovery Codes</h5>
                                    <p>Keep these recoverv codes in a safe place. You can use them to access vour account if
                                        you
                                        lose access to your authenticator app.</p>
                                    <ul class="list-group mb-3">
                                        @foreach ($user->recoveryCodes() as $code)
                                            <li class="list-group-item">{{ $code }}</li>
                                        @endforeach
                                    </ul>

                                </div>
                            </div>
                            <hr>

                            <form method="POST" action="{{ route('two-factor.disable') }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Disable Two-Factor Authentication</button>
                            </form>
                        @endif
                        <!-- /.card-body -->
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
