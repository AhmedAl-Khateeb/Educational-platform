@extends('Admin.layouts.app')
@section('title', __('Edit User'))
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

            <h5 class="mb-4 text-center">{{ __('dashboard.Update Assistants') }}</h5>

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

                      <form method="post" action="{{ route('admin.pages.users.update', $user) }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="name" class="form-label">{{ __('dashboard.Name') }}</label>
                                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="email" class="form-label">{{ __('dashboard.Email') }}</label>
                                    <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">{{ __('dashboard.Password') }}(اتركها فارغة إذا لم تريد التغيير)</label>
                                    <input type="password" name="password" class="form-control">
                                    @error('password')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                                
                                <div class="col-md-6">
                                    <label for="role_id" class="form-label">{{ __('dashboard.Role') }}</label>
                                    <select class="form-select" name="role_id" id="role_id">
                                        <option value="">اختر دور المستخدم</option>
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                            {{ $role->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('role_id')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <label for="image" class="form-label">{{ __('dashboard.Image') }}</label>
                                    <input type="file" name="image" id="image" class="form-control" accept="image/*">
                                    @error('image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                    @enderror
                                    
                                    <div class="mt-3">
                                        @if($user->image)
                                        <div class="image-preview">
                                            <img src="{{ asset($user->image) }}" alt="صورة المستخدم" class="preview-image">
                                            <div class="remove-image" onclick="document.getElementById('remove-image').value = '1'; this.parentElement.style.display = 'none';">
                                                <i class="fas fa-times"></i>
                                            </div>
                                        </div>
                                        <input type="hidden" name="remove_image" id="remove-image" value="0">
                                        @endif
                                    </div>
                                </div>
                                
                            </div>
                            
                            <div class="d-flex justify-content-between align-items-center mt-4">
                                <a href="{{ route('admin.pages.users.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-right me-1"></i> {{ __('dashboard.Back') }}
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save me-1"></i> {{ __('dashboard.Update') }}
                                </button>
                            </div>
                        </form>
                </div>
            </div>
        </div>
   
        </div>
    </div>

@endsection
