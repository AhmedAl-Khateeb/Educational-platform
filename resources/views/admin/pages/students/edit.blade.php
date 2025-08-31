@extends('admin.layouts.app')

@section('student_active', 'active')

@section('content')
    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h4 class="text-center mb-4">
                {{ __('dashboard.Edit Student') }} - {{ $student->name }} (ID: {{ $student->id }})
            </h4>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Edit Student Details') }}
                    </div>

                    <div class="card-body">
                        <form action="{{ route('students.update', $student->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Name') }}</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $student->name) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Phone') }}</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $student->phone) }}">
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Country') }}</label>
                                <select name="country_id" class="form-control">
                                    <option value="" disabled>{{ __('dashboard.Select Country') }}</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ $student->country_id == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>{{ __('dashboard.Governorate') }}</label>
                                <select name="governorate_id" class="form-control">
                                    <option value="" disabled>{{ __('dashboard.Select Governorate') }}</option>
                                    @foreach ($governorates as $gov)
                                        <option value="{{ $gov->id }}"
                                            {{ $student->governorate_id == $gov->id ? 'selected' : '' }}>
                                            {{ $gov->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- <div class="form-group mb-3">
                                <label>{{ __('dashboard.Class') }}</label>
                                <select name="class" class="form-control">
                                    @foreach (\App\Enums\ClassEnum::labels() as $value => $label)
                                        <option value="{{ (string) $value }}"
                                            {{ $student->class == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <button type="submit" class="btn btn-primary">{{ __('dashboard.Update') }}</button>
                            <a href="{{ route('students.index') }}"
                                class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                        </form>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
