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

                    <div class="d-flex justify-content-between align-items-center mb-3">


                        <!-- Right: Add Button -->
                        <div>
                            {{-- <a href="{{ route('lesson.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Lesson+') }}
                            </a> --}}
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Course') }}</th>
                                    <th>{{ __('dashboard.Video URL') }}</th>
                                    <th>{{ __('dashboard.Video') }}</th>
                                    <th>{{ __('dashboard.Files') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($lessons as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->course->name ?? 'بدون كورس' }}</td>
                                        <td>{{ $item->video_url }}</td>
                                        <td>
                                            @if ($item->video_url)
                                                <a href="{{ $item->video_url }}" target="_blank"
                                                    class="btn btn-sm btn-success">عرض الفيديو</a>
                                            @else
                                                لا يوجد فيديو
                                            @endif

                                        </td>

                                        <td>
                                            @if ($item->files->count())
                                                <ul class="list-unstyled mb-0">
                                                    @foreach ($item->files as $file)
                                                        <li
                                                            style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                            <a href="{{ asset('storage/' . $file->file_path) }}"
                                                                target="_blank" title="{{ basename($file->file_path) }}">
                                                                {{ basename($file->file_path) }}
                                                            </a>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                لا توجد ملفات
                                            @endif
                                        </td>


                                        <td>
                                            <a href="{{ route('lesson.edit', $item->id) }}" class="btn btn-sm btn-primary">
                                                تعديل
                                            </a>
                                            <form action="{{ route('lesson.delete', $item->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button onclick="return confirm('هل تريد الحذف؟')"
                                                    class="btn btn-sm btn-danger">
                                                    حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">لا توجد بيانات</td>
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
