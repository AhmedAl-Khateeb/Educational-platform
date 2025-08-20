@extends('admin.layouts.app')

@section('grade_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit Grade') }} 
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Edit Grade') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('grade.update', $grade->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }} (AR)</label>
                                <input type="text" id="name_ar" name="name[ar]" class="form-control"
                                    value="{{ old('name.ar', $grade->getTranslation('name', 'ar')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }} (EN)</label>
                                <input type="text" id="name_en" name="name[en]" class="form-control"
                                    value="{{ old('name.en', $grade->getTranslation('name', 'en')) }}">
                            </div>


                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('grade.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
