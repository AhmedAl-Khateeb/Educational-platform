@extends('admin.layouts.app')
@section('contactUs_active', 'active')
@section('content')

    <div class="content-wrapper">
        <div class="container-xxl flex-grow-1 container-p-y">
            <h4 class="fw-bold py-3 mb-4 text-center">{{ __('dashboard.Contact Us') }}</h4>
            <div class="card p-4">
                <h5 class="mb-3 text-center">{{ __('dashboard.Message Details') }}</h5>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" dir="rtl">
                        <tbody>
                            <tr>
                                <th>{{ __('dashboard.Name') }}</th>
                                <td>{{ $contact->name }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('dashboard.Email') }}</th>
                                <td>{{ $contact->email }}</td>
                            </tr>
                            <tr>
                                <th>{{ __('dashboard.Message') }}</th>
                                <td class="text-start">{{ $contact->message }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

            </div>

            <a href="{{ route('Admin.contact_us') }}" class="btn btn-secondary mt-3">{{ __('dashboard.Back') }}</a>
        </div>
    </div>
@endsection
