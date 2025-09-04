@extends('admin.layouts.app')
@section('title', __('Add User'))
@section('users_active', 'active')

<style>
    select.form-control {
        color: #000 !important;
        background-color: #fff;
    }

    select.form-control option {
        color: #000 !important;
        background-color: #fff;
    }
</style>

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h5 class="mb-4 text-center">{{ __('dashboard.Add a new user') }}</h5>

            <div class="col">
                <div class="card shadow-lg">
                    <div class="card-body p-4">

                        {{-- Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form method="post" action="{{ route('admin.pages.users.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="row g-3">

                                <div class="col-md-6 mb-4">
                                    <label for="name" class="form-label">{{ __('dashboard.Name') }}</label>
                                    <input type="text" name="name" value="{{ old('name') }}" id="name"
                                        class="form-control" placeholder="{{ __('dashboard.Enter the user name') }}">
                                    @error('name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="email" class="form-label">{{ __('dashboard.Email') }}</label>
                                    <input type="email" name="email" value="{{ old('email') }}" id="email"
                                        class="form-control" placeholder="{{ __('dashboard.Enter the user email') }}">
                                    @error('email')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="image" class="form-label">{{ __('dashboard.Image') }}</label>
                                    <input type="file" name="image" id="image" class="form-control">
                                    @error('image')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="password" class="form-label">{{ __('dashboard.Password') }}</label>
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="{{ __('Enter the user password') }}">
                                    @error('password')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-4">
                                    <label for="role_id" class="form-label">{{ __('dashboard.Role') }}</label>
                                    <select class="form-select" name="role_id" id="role_id">
                                        <option value="" selected>{{ __('dashboard.Choose the user role') }}</option>
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->id }}"
                                                {{ old('role_id') == $role->id ? 'selected' : '' }}>{{ $role->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                            </div>

                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                                <a href="{{ route('admin.pages.users.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
