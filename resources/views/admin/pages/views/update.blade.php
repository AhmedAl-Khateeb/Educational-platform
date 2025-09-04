@extends('admin.layouts.app')

@section('view_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit View') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Edit View Details') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('view.update', $view->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Title') }} (AR)</label>
                                <input type="text" id="title_ar" name="title[ar]" class="form-control"
                                    value="{{ old('title.ar', $view->getTranslation('title', 'ar')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Title') }} (EN)</label>
                                <input type="text" id="title_en" name="title[en]" class="form-control"
                                    value="{{ old('title.en', $view->getTranslation('title', 'en')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Description') }} (AR)</label>
                                <input type="text" id="description_ar" name="description[ar]" class="form-control"
                                    value="{{ old('description.ar', $view->getTranslation('description', 'ar')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Description') }} (AR)</label>
                                <input type="text" id="description_en" name="description[en]" class="form-control"
                                    value="{{ old('description.en', $view->getTranslation('description', 'en')) }}">
                            </div>


                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('view.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
