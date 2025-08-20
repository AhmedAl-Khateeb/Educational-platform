@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h2 class="mb-4 text-center">{{ __('dashboard.Update Course') }}</h2>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Update Course') }}
                    </div>

                    <div class="card-body">

                        <form action="{{ route('course.update', $course->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }}(AR)</label>
                                <input type="text" name="name[ar]" class="form-control"
                                    value="{{ $course->getTranslation('name', 'ar') }}" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }}(EN)</label>
                                <input type="text" name="name[en]" class="form-control"
                                    value="{{ $course->getTranslation('name', 'en') }}" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }} (AR)</label>
                                <textarea name="description[ar]" class="form-control">{{ $course->getTranslation('description', 'ar') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }} (EN)</label>
                                <textarea name="description[en]" class="form-control">{{ $course->getTranslation('description', 'en') }}</textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Price') }}</label>
                                <input type="number" name="price" class="form-control" value="{{ $course->price }}">
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" class="form-control" required>
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}"
                                            {{ $course->grade_id == $grade->id ? 'selected' : '' }}>
                                            {{ $grade->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>


                            <div class="mb-3">
                                <label for="">{{ __('dashboard.Section') }}</label>
                                <select name="section_id" id="" class="form-control">
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}"
                                            {{ $course->section_id == $section->id ? 'selected' : '' }}>
                                            {{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Category') }}</label>
                                <select name="category_id" class="form-control" required>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}"
                                            {{ $course->category_id == $cat->id ? 'selected' : '' }}>{{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Image') }}</label>
                                <input type="file" name="image" class="form-control">
                                @if ($course->image)
                                    <img src="{{ asset('storage/' . $course->image) }}" width="120" class="mt-2">
                                @endif
                            </div>

                            {{-- الدروس الحالية --}}
                            <h5 class="mt-4">{{ __('dashboard.Video URL') }}</h5>
                            @foreach ($course->lessons as $index => $lesson)
                                <div class="mb-3 border p-2">
                                    <input type="hidden" name="lessons[{{ $index }}][id]"
                                        value="{{ $lesson->id }}">
                                    <label>{{ __('dashboard.Video URL') }}</label>
                                    <input type="url" name="lessons[{{ $index }}][video_url]"
                                        class="form-control" value="{{ $lesson->video_url }}">
                                    <label> {{ __('dashboard.Files') }}</label>
                                    <input type="file" name="lessons[{{ $index }}][files][]" multiple
                                        class="form-control">

                                    {{-- عرض الملفات القديمة --}}
                                    @if ($lesson->files->count())
                                        <ul>
                                            @foreach ($lesson->files as $file)
                                                <li>
                                                    <a href="{{ asset('storage/' . $file->file_path) }}"
                                                        target="_blank">{{ basename($file->file_path) }}</a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                </div>
                            @endforeach

                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Update') }}</button>
                                <a href="{{ route('course.index') }}"
                                    class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection
