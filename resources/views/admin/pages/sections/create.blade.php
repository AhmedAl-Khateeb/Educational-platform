@extends('admin.layouts.app')

@section('section_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Add Section') }}
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Add Section') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('section.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(AR)</label>
                                <input type="text" id="name_ar" name="name[ar]" class="form-control">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}(EN)</label>
                                <input type="text" id="name_en" name="name[en]" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="">{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" id="" class="form-control">
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Save') }}</button>
                            <a href="{{ route('section.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
