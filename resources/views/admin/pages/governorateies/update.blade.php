@extends('admin.layouts.app')

@section('governorate_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit Governorate') }} - {{ $governorate->getTranslation('name', app()->getLocale()) }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Edit Governorate Details') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('governorates.update', $governorate->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }} (AR)</label>
                                <input type="text" id="name_ar" name="name[ar]" class="form-control"
                                    value="{{ old('name.ar', $governorate->getTranslation('name', 'ar')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }} (EN)</label>
                                <input type="text" id="name_en" name="name[en]" class="form-control"
                                    value="{{ old('name.en', $governorate->getTranslation('name', 'en')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Country') }}</label>
                                <select name="country_id" class="form-control">
                                    <option value="" disabled>{{ __('dashboard.Select Country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ old('country_id', $governorate->country_id) == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('governorates.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
