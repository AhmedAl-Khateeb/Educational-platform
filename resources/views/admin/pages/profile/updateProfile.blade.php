@extends('Admin.layouts.app')

@section('content')
    <style>
        .center-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: calc(100vh - 200px);
            padding: 2rem;
            width: 100%;
        }

        .profile-card {
            background: #fff;
            border-radius: 0.5rem;
            padding: 2rem;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 700px;
        }

        .form-text {
            font-size: 0.875em;
            color: #6c757d;
        }
    </style>

    <div class="center-wrapper">
        <div class="card profile-card">
            <div class="card-header text-center">
                <h5 class="mb-0">{{ Auth::user()->name }}</h5>
            </div>

            <div class="card-body">
                <form method="post" action="{{ route('admin.updateProfile') }}" enctype="multipart/form-data">
                    @csrf
                    @method('POST')

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.Name') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}"
                            placeholder="{{ __('Enter your name') }}">
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.Address') }}</label>
                        <input type="text" name="address" class="form-control"
                            value="{{ old('address', $user->address) }}" placeholder="{{ __('Enter your address') }}">
                        @error('address')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.Email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}"
                            placeholder="{{ __('Enter your email') }}">
                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.Phone') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}"
                            placeholder="{{ __('Enter your phone number') }}">
                        @error('phone')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">{{ __('dashboard.Image') }}</label>

                        <input type="file" name="image" class="form-control" id="imageInput">

                        <!-- مكان عرض الصورة المختارة -->
                        <div class="mt-2">
                            <img id="previewImage"
                                src="{{ $user->getFirstMediaUrl(\App\Enums\UserPhoto::IMAGE) ?: 'https://via.placeholder.com/120' }}"
                                alt="User Image" width="120" height="120" class="rounded" style="object-fit: cover;">
                        </div>

                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.home.index') }}" class="btn btn-warning">{{ __('dashboard.Back') }}</a>
                        <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                    </div>

                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        // معاينة الصورة فور اختيارها
        document.getElementById('imageInput').addEventListener('change', function(event) {
            const image = event.target.files[0];
            if (image) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImage').src = e.target.result;
                };
                reader.readAsDataURL(image);
            }
        });
    </script>
@endpush
