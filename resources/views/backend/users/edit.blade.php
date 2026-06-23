@extends('backend.layouts.main')
@section('title', 'User Create')

@section('main-container')

<div class="pcoded-content">
    <div class="pcoded-inner-content">
        <div class="main-body">
            <div class="page-wrapper">

                <!-- Page Header -->
                <div class="page-header">
                    <div class="row align-items-end">
                        <div class="col-lg-8">
                            <div class="page-header-title">
                                <h4>Create User</h4>
                                <span>You can create a new user from here</span>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <ul class="breadcrumb-title">
                                <li class="breadcrumb-item">
                                    <a href="{{ route('dashboard') }}">
                                        <i class="feather icon-home"></i>
                                    </a>
                                </li>
                                <li class="breadcrumb-item">
                                    <a href="{{ route('users.index') }}">Users</a>
                                </li>
                                <li class="breadcrumb-item active">Create</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Page Body -->
                <div class="page-body">
                    <div class="card">
                        <div class="card-header">
                            <h5>Create User</h5>
                        </div>

                        <div class="card-block">
                            <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf

                                <!-- Image Upload -->
                                <div class="row mb-3">
                                    <div class="col-md-3 text-center">
                                        <img id="db_user_image_upload"
                                             src="{{ asset('backend/assets/images/avatar.png') }}"
                                             class="img-fluid mb-2"
                                             style="max-height:150px;">
                                    </div>
                                    <div class="col-md-9">
                                        <input type="file" name="image" class="form-control" onchange="readURL(this)">
                                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Name & Email -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <input type="text" name="name" class="form-control"
                                               placeholder="Full Name" value="{{ old('name') }}">
                                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                    </div>

                                    <div class="col-md-6">
                                        <input type="email" name="email" class="form-control"
                                               placeholder="Email" value="{{ old('email') }}">
                                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Mobile & Password -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <input type="text" name="mobile" class="form-control"
                                               placeholder="Mobile" value="{{ old('mobile') }}">
                                        <x-input-error :messages="$errors->get('mobile')" class="mt-2" />
                                    </div>

                                    <div class="col-md-6">
                                        <input type="password" name="password" class="form-control"
                                               placeholder="Password">
                                        <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Gender & Role -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <select name="gender" class="form-control" required>
                                            <option value="">Select Gender</option>
                                            <option value="male" {{ old('gender')=='male'?'selected':'' }}>Male</option>
                                            <option value="female" {{ old('gender')=='female'?'selected':'' }}>Female</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <select name="role" class="form-control" required>
                                            <option value="">Select Role</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}"
                                                    {{ old('role')==$role->name?'selected':'' }}>
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <!-- Status & Commission -->
                                <div class="row mt-3">
                                    <div class="col-md-6">
                                        <select name="status" class="form-control" required>
                                            <option value="">Select Status</option>
                                            <option value="active" {{ old('status')=='active'?'selected':'' }}>Active</option>
                                            <option value="inactive" {{ old('status')=='inactive'?'selected':'' }}>Inactive</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="text" name="commission" class="form-control"
                                               placeholder="Commission e.g. 5$"
                                               value="{{ old('commission') }}">
                                        <x-input-error :messages="$errors->get('commission')" class="mt-2" />
                                    </div>
                                </div>

                                <!-- Buttons -->
                                <div class="text-center mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        Save
                                    </button>
                                    <a href="{{ route('users.index') }}" class="btn btn-warning">
                                        Cancel
                                    </a>
                                </div>

                            </form>
                        </div>
                    </div>
                </div>
                <!-- Page Body End -->

            </div>
        </div>
    </div>
</div>

<!-- Image Preview Script -->
<script>
function readURL(input) {
    if (input.files && input.files[0]) {
        let reader = new FileReader();
        reader.onload = function (e) {
            document.getElementById('db_user_image_upload').src = e.target.result;
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

@endsection
