@extends('admin.layouts.app')

@section('questions_active', 'active')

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
                {{ __('dashboard.Questions') }}</h4>

            <!-- Basic Bootstrap Table -->
            <div class="card">
                <div class="card-body">

                    <div class="d-flex justify-content-end align-items-center mb-3">
                        <div>
                            <a href="{{ route('question.create') }}" class="btn btn-primary">
                                <i class="bi bi-plus-circle"></i> {{ __('dashboard.Add Question+') }}
                            </a>
                        </div>
                    </div>



                    <div class="table-responsive text-nowrap">
                        <table class="table table-striped text-black text-center">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>{{ __('dashboard.Question') }}</th>
                                    <th>{{ __('dashboard.Format') }}</th>
                                    <th>{{ __('dashboard.Status') }}</th>
                                    <th>{{ __('dashboard.Bank') }}</th>
                                    <th>{{ __('dashboard.Action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($questions as $question)
                                    <tr>
                                        <td>{{ $question->id }}</td>
                                        <td>{{ $question->question }}</td>
                                        <td>
                                            @switch($question->format)
                                                @case(\App\Enums\FormatQuestionEnum::MCQ)
                                                    <span class="badge bg-info">{{ __('dashboard.Multiple Choice') }}</span>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::TEXT)
                                                    <span class="badge bg-secondary">{{ __('dashboard.TEXT') }}</span>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::TRUE_FALSE)
                                                    <span class="badge bg-warning">{{ __('dashboard.True / False') }}</span>
                                                @break

                                                @case(\App\Enums\FormatQuestionEnum::MATCHING)
                                                    <span class="badge bg-primary">{{ __('dashboard.MATCHING') }}</span>
                                                @break

                                                @default
                                                    <span class="badge bg-dark">{{ __('dashboard.Unknown') }}</span>
                                            @endswitch
                                        </td>

                                        <td>
                                            <form action="{{ route('question.toggleStatus', $question) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit"
                                                    class="badge {{ $question->status ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $question->status ? __('dashboard.Active') : __('dashboard.Inactive') }}
                                                </button>
                                            </form>
                                        </td>

                                        <td>
                                            <form action="{{ route('question.toggleBank', $question) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('POST')
                                                <button type="submit"
                                                    class="badge {{ $question->bank ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $question->bank ? __('dashboard.In Bank') : __('dashboard.One Time') }}
                                                </button>
                                            </form>
                                        </td>

                                        <td>
                                            <a href="{{ route('question.edit', $question) }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('question.delete', $question) }}" method="POST"
                                                class="d-inline">
                                                @csrf @method('DELETE')
                                                <button onclick="return confirm('Are you sure?')"
                                                    class="btn btn-sm btn-danger">
                                                    <i class="fa-solid fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6">{{ __('dashboard.No questions found.') }}</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>

                            <div class="d-flex justify-content-center mt-3">
                                {{ $questions->links('pagination::bootstrap-4') }}
                            </div>

                            <a href="{{ route('admin.home.index') }}" class="btn btn-secondary">{{ __('dashboard.Back') }}</a>

                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{ $questions->links() }}
        </div>
    @endsection
