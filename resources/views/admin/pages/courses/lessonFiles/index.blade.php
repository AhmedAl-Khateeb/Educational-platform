@extends('admin.layouts.app')

@section('lesson_file_active', 'active')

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
                {{ __('dashboard.Lesson Files') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-end align-items-center mb-3">

                        <div>
                            <a href="{{ route('lesson_file.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add File+') }}
                            </a>
                        </div>
                    </div>

                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Title') }}</th>
                                    <th>{{ __('dashboard.Lesson') }}</th>
                                    <th>{{ __('dashboard.File') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($lesson_files as $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>{{ $item->lesson->title }}</td>
                                        <td>
                                            @if ($item->file_path)
                                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank"
                                                    class="btn btn-sm btn-info">
                                                    عرض الملف
                                                </a>
                                            @else
                                                لا يوجد ملف
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge {{ $item->status ? 'bg-success' : 'bg-danger' }}">
                                                {{ $item->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                            </span>
                                        </td>
                                        <td>
                                            {{-- Toggle Status --}}
                                            <form action="{{ route('lesson_file.toggleStatus', $item->id) }}"
                                                method="POST" class="d-inline-block">
                                                @csrf
                                                <button type="submit"
                                                    class="btn btn-sm {{ $item->status ? 'btn-warning' : 'btn-success' }}">
                                                    {{ $item->status ? __('dashboard.Deactivate') : __('dashboard.Activate') }}
                                                </button>
                                            </form>

                                            {{-- Edit --}}
                                            <a href="{{ route('lesson_file.edit', $item->id) }}"
                                                class="btn btn-secondary btn-sm">
                                                تعديل
                                            </a>

                                            {{-- Delete --}}
                                            <form action="{{ route('lesson_file.delete', $item->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm"
                                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                                    حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        {{ $lesson_files->links() }}
                    </div>
                    <a href="{{ route('admin.home.index') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
                </div>
            </div>
        </div>
    </div>
@endsection
