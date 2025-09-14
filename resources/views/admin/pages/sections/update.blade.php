@extends('admin.layouts.app')

@section('section_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit Section') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Edit Section') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('section.update', $section->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(AR)</label>
                                <input type="text" id="name_ar" name="name[ar]" class="form-control"
                                       value="{{ old('name.ar', $section->getTranslation('name','ar')) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(EN)</label>
                                <input type="text" id="name_en" name="name[en]" class="form-control"
                                       value="{{ old('name.en', $section->getTranslation('name','en')) }}">
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" class="form-control">
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}"
                                            {{ old('grade_id', $section->grade_id) == $grade->id ? 'selected' : '' }}>
                                            {{ $grade->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('section.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
