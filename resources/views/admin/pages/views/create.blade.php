@extends('admin.layouts.app')

@section('country_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Add Country') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Add Country') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('countries.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(AR)</label>
                                <input type="text"  id="name_ar" name="name[ar]" class="form-control">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(EN)</label>
                                <input type="text"  id="name_en" name="name[en]" class="form-control">
                            </div>

                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                            <a href="{{ route('countries.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
