@extends('admin.layouts.app')
@section('packages_active', 'active')
@section('title', __('dashboard.Edit Package'))

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="content-title mb-3 text-center">{{ __('dashboard.Edit Package') }}</h4>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('package.update', $package->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- اسم الباقة --}}
                <div class="mb-3">
                    <label for="name" class="form-label">{{ __('dashboard.Name') }}</label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $package->getTranslation('name', app()->getLocale())) }}">
                    @error('name')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- السعر --}}
                <div class="mb-3">
                    <label for="price" class="form-label">{{ __('dashboard.Price') }}</label>
                    <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror"
                        value="{{ old('price', $package->price) }}">
                    @error('price')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                {{-- النوع / المدة --}}
                <div class="mb-3">
                    <label for="duration" class="form-label">{{ __('dashboard.Duration') }}</label>
                    <select name="duration" id="duration" class="form-select @error('duration') is-invalid @enderror">
                        @foreach (\App\Enums\PackagesTypeEnum::getAvailable() as $type)
                            <option value="{{ $type }}" {{ old('duration', $package->duration) == $type ? 'selected' : '' }}>
                                {{ \App\Enums\PackagesTypeEnum::getLabel($type) }}
                            </option>
                        @endforeach
                    </select>
                    @error('duration')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="d-flex gap-2 mt-3">
                    <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                    <a href="{{ route('package.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
