@extends('layouts.dashboard.user')

@section('title', 'Profile')

@section('breadcrumb')
    <li class="breadcrumb-item active">Profile</li>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="icon fas fa-check"></i> {{ session('success') }}
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <h5><i class="icon fas fa-ban"></i> Error!</h5>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                @endif
            </div>

            <!-- Profile Summary Card (Left) -->
            <div class="col-md-4">
                <div class="card card-primary card-outline shadow-sm">
                    <div class="card-body box-profile">
                        <div class="text-center position-relative mb-3">
                            @if($profile->image)
                                <img class="profile-user-img img-fluid img-circle elevation-2"
                                     src="{{ asset('storage/' . $profile->image) }}"
                                     alt="User profile picture"
                                     style="width: 120px; height: 120px; object-fit: cover;">
                            @else
                                <div class="profile-user-img img-circle elevation-2 d-inline-flex align-items-center justify-content-center bg-gradient-primary text-white"
                                     style="width: 120px; height: 120px; font-size: 3rem; font-weight: bold;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                            @endif
                        </div>

                        <h3 class="profile-username text-center font-weight-bold">{{ $user->name }}</h3>
                        <p class="text-muted text-center">{{ $user->email }}</p>

                        <ul class="list-group list-group-unbordered mb-3">
                            <li class="list-group-item">
                                <b>Store</b> <a class="float-right text-primary font-weight-bold">{{ $user->store ? $user->store->name : 'No Store' }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>Gender</b> <a class="float-right text-secondary">{{ ucfirst($profile->gender ?? 'Not specified') }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>Age</b> <a class="float-right text-secondary">{{ $profile->age ?? 'Not specified' }}</a>
                            </li>
                            <li class="list-group-item">
                                <b>Phone</b> <a class="float-right text-secondary">{{ $profile->phone ?? 'Not specified' }}</a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- About Me Box -->
                <div class="card card-primary shadow-sm">
                    <div class="card-header bg-gradient-primary">
                        <h3 class="card-title mb-0">Location Info</h3>
                    </div>
                    <div class="card-body">
                        <strong><i class="fas fa-map-marker-alt mr-1 text-primary"></i> Address</strong>
                        <p class="text-muted">
                            {{ $profile->address ?? 'No address provided' }}
                        </p>
                        <hr>

                        <strong><i class="fas fa-city mr-1 text-primary"></i> City</strong>
                        <p class="text-muted">{{ $profile->city ?? 'Not specified' }}</p>
                        <hr>

                        <strong><i class="fas fa-globe mr-1 text-primary"></i> Country</strong>
                        <p class="text-muted">{{ $profile->country ?? 'Not specified' }}</p>
                    </div>
                </div>
            </div>

            <!-- Profile Edit Form (Right) -->
            <div class="col-md-8">
                <div class="card card-primary card-outline card-outline-tabs shadow-sm">
                    <div class="card-header p-0 border-bottom-0">
                        <ul class="nav nav-tabs" id="profileTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="edit-profile-tab" data-toggle="pill" href="#edit-profile" role="tab" aria-controls="edit-profile" aria-selected="true">
                                    <i class="fas fa-edit mr-1"></i> Edit Profile Information
                                </a>
                            </li>
                        </ul>
                    </div>
                    <div class="card-body">
                        <div class="tab-content" id="profileTabContent">
                            <div class="tab-pane fade show active" id="edit-profile" role="tabpanel" aria-labelledby="edit-profile-tab">
                                <form action="{{ route('user.profile.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')

                                    <h5 class="text-primary border-bottom pb-2 mb-3">Account Details</h5>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="name">Account Name <span class="text-danger">*</span></label>
                                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="email">Email Address <span class="text-danger">*</span></label>
                                            <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                        </div>
                                    </div>

                                    <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Personal Information</h5>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="first_name">First Name</label>
                                            <input type="text" name="first_name" id="first_name" class="form-control" value="{{ old('first_name', $profile->first_name) }}">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="last_name">Last Name</label>
                                            <input type="text" name="last_name" id="last_name" class="form-control" value="{{ old('last_name', $profile->last_name) }}">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4 form-group">
                                            <label for="age">Age</label>
                                            <input type="number" name="age" id="age" class="form-control" value="{{ old('age', $profile->age) }}" min="0" max="150">
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="gender">Gender</label>
                                            <select name="gender" id="gender" class="form-control">
                                                <option value="">Select Gender</option>
                                                <option value="male" {{ old('gender', $profile->gender) === 'male' ? 'selected' : '' }}>Male</option>
                                                <option value="female" {{ old('gender', $profile->gender) === 'female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4 form-group">
                                            <label for="birthday">Birthday</label>
                                            <input type="date" name="birthday" id="birthday" class="form-control" value="{{ old('birthday', $profile->birthday ? \Carbon\Carbon::parse($profile->birthday)->format('Y-m-d') : '') }}">
                                        </div>
                                    </div>

                                    <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Contact & Location</h5>
                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="phone">Phone Number</label>
                                            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $profile->phone) }}">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="address">Address</label>
                                            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $profile->address) }}">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6 form-group">
                                            <label for="city">City</label>
                                            <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $profile->city) }}">
                                        </div>
                                        <div class="col-md-6 form-group">
                                            <label for="country">Country Code (2 letters, e.g., US)</label>
                                            <input type="text" name="country" id="country" class="form-control" value="{{ old('country', $profile->country) }}" maxlength="2" placeholder="e.g. US">
                                        </div>
                                    </div>

                                    <h5 class="text-primary border-bottom pb-2 mb-3 mt-4">Profile Photo</h5>
                                    <div class="form-group">
                                        <label for="image">Choose Image File</label>
                                        <div class="input-group">
                                            <div class="custom-file">
                                                <input type="file" name="image" id="image" class="custom-file-input" accept="image/*">
                                                <label class="custom-file-label" for="image">Choose file</label>
                                            </div>
                                        </div>
                                        <small class="form-text text-muted">Allowed formats: jpeg, png, jpg, gif. Max size: 2MB.</small>
                                    </div>

                                    <div class="form-group mt-4 mb-0">
                                        <button type="submit" class="btn btn-primary px-4 font-weight-bold">
                                            <i class="fas fa-save mr-1"></i> Save Changes
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Update label text for custom-file-input when file is selected
        document.getElementById('image').addEventListener('change', function(e) {
            var fileName = e.target.files[0] ? e.target.files[0].name : "Choose file";
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>
@endpush
