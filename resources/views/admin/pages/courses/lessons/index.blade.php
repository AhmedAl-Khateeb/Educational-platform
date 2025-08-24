@extends('admin.layouts.app')

@section('lesson_active', 'active')


@section('content')


    @if (session()->has('Add'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Add') }} </strong>
        </div>
    @endif

    {{-- General Error Message --}}
    @if (session()->has('Error'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('Error') }} </strong>
        </div>
    @endif

    {{-- Edit (Update) Message --}}
    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('edit') }} </strong>
        </div>
    @endif

    {{-- Delete Message --}}
    @if (session()->has('delete'))
        <div class="alert alert-danger alert-dismissible fade show text-center" role="alert">
            <strong> {{ session()->get('delete') }} </strong>
        </div>
    @endif


    <script>
        // الانتظار لمدة 3 ثواني (3000 مللي ثانية) قبل إخفاء الرسالة
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <br>


    <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center"><span class="text-muted fw-light"></span>
                {{ __('dashboard.Lessons') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-end align-items-center mb-3">


                        <!-- Right: Add Button -->
                        <div>
                            <a href="{{ route('lesson.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Lesson+') }}
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Title') }}</th>
                                    <th>{{ __('dashboard.Course') }}</th>
                                    <th>{{ __('dashboard.Video') }}</th>
                                    <th>{{ __('dashboard.Image') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $lesson)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $lesson->title }}</td>
                                        <td>{{ $lesson->course->name ?? '-' }}</td>
                                        <td>
                                            @if ($lesson->video_url)
                                                <a href="{{ $lesson->video_url }}" target="_blank"
                                                    class="btn btn-sm btn-success">
                                                    عرض الفيديو
                                                </a>
                                            @else
                                                لا يوجد فيديو
                                            @endif
                                        </td>
                                        <td>
                                            @if ($lesson->image)
                                                <img src="{{ asset('storage/' . $lesson->image) }}" alt="lesson image"
                                                    style="max-width: 100px;">
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{ $lesson->status ? __('dashboard.Active') : __('dashboard.Inactive') }}</td>
                                        <td>
                                            <form action="{{ route('lesson.toggleStatus', $lesson->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-sm {{ $lesson->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $lesson->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                </button>
                                            </form>
                                        </td>

                                        <td>
                                            <a href="{{ route('lesson.show', $lesson->id) }}"
                                                class="btn btn-info btn-sm">عرض</a>
                                            <a href="{{ route('lesson.edit', $lesson->id) }}"
                                                class="btn btn-sm btn-primary">تعديل</a>
                                            <form action="{{ route('lesson.delete', $lesson->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('هل تريد الحذف؟')"
                                                    class="btn btn-sm btn-danger">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">لا توجد بيانات</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-3">
                        {{ $lessons->links('pagination::bootstrap-4') }}
                    </div>

                    <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
