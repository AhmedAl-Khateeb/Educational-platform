@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <div class="container-xxl flex-grow-1 container-p-y">

            <h2 class="mb-4 text-center">{{ __('dashboard.Add Course') }}</h2>

            <div class="col">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between">
                        {{ __('dashboard.Add Course') }}
                    </div>

                    <div class="card-body">

                        <form action="{{ route('course.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            {{-- بيانات الكورس --}}
                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }}(AR)</label>
                                <input type="text" name="name[ar]" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Name') }}(EN)</label>
                                <input type="text" name="name[en]" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }}(AR)</label>
                                <textarea name="description[ar]" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Description') }}(EN)</label>
                                <textarea name="description[en]" class="form-control"></textarea>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Price') }}</label>
                                <input type="number" name="price" class="form-control">
                            </div>

                            <div class="mb-3">
                                <label for="">{{ __('dashboard.Grade') }}</label>
                                <select name="grade_id" id="" class="form-control">
                                    @foreach ($grades as $grade)
                                        <option value="{{ $grade->id }}">{{ $grade->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="">{{ __('dashboard.Section') }}</label>
                                <select name="section_id" id="" class="form-control">
                                    @foreach ($sections as $section)
                                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Category') }}</label>
                                <select name="category_id" class="form-control" required>
                                    @foreach ($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3">
                                <label>{{ __('dashboard.Image') }}</label>
                                <input type="file" name="image" class="form-control">
                            </div>

                            {{-- إضافة درس واحد (ممكن تعمل multiple بعدين) --}}
                            <h5>{{ __('dashboard.Add Lesson') }}</h5>
                            <div class="lesson-group">
                                <div class="mb-3">
                                    <label>{{ __('dashboard.Video URL') }}(YouTube أو Vimeo)</label>
                                    <input type="url" name="lessons[0][video_url]" class="form-control" required>
                                </div>

                                <div class="mb-3">
                                    <label>{{ __('dashboard.Files') }} </label>
                                    <input type="file" name="lessons[0][files][]" multiple class="form-control">
                                </div>
                            </div>
                            <div class="d-flex gap-2 mt-3">
                                <button type="submit" class="btn btn-success">{{ __('dashboard.Save') }}</button>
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
