@extends('Admin.layouts.app')

@php
    use Modules\Product\Enum\ProductImage;
    use Modules\Auth\Enum\UserPhoto;
@endphp

@section('content')
    @if (session()->has('edit'))
        <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
            <strong>{{ session()->get('edit') }}</strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <script>
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 3000);
    </script>

    <div class="container mt-4">
        <h4 class="text-white text-center mb-4">{{ __('menu.One Product', ['id' => $product->id]) }}</h4>

        <div class="card p-4">
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>ID</th>
                        <td class="text-white">{{ $product->id }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('menu.Name') }}</th>
                        <td class="text-white">{{ $product->getTranslation('name', app()->getLocale()) }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('menu.Description') }}</th>
                        <td style="white-space: pre-wrap; max-width: 300px;" class="text-white">
                            {{ $product->getTranslation('description', app()->getLocale()) }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('menu.Price') }}</th>
                        <td class="text-white">{{ $product->price }}</td>
                    </tr>
                    <tr>
                        <th>{{ __('menu.Quantity') }}</th>
                        <td class="text-white">{{ $product->quantity }}</td>
                    </tr>

                    <tr>
                        <th>{{ __('menu.Type') }}</th>
                        <td>
                            <form action="{{ route('products.changeType', $product->id) }}" method="POST">
                                @csrf
                                @method('PUT')
                                <select name="type_id" class="form-control text-dark" onchange="this.form.submit()">
                                    <option value="">{{ __('menu.Select') }}</option>
                                    @foreach ($types as $type)
                                        <option value="{{ $type->id }}"
                                            {{ $product->type_id == $type->id ? 'selected' : '' }}>
                                            {{ $type->getTranslation('name', app()->getLocale()) }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                    </tr>

                    <tr>
                        <th>{{ __('menu.Status') }}</th>
                        <td class="text-white">
                            <span
                                class="badge 
                                @if ($product->status == \Modules\Product\Enum\StatusProductEnum::APPROVED) bg-success
                                @elseif($product->status == \Modules\Product\Enum\StatusProductEnum::REJECTED) bg-danger
                                @else bg-warning text-white @endif">
                                {{ \Modules\Product\Enum\StatusProductEnum::getLabel($product->status) }}
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>

            {{-- مجموعة الصور (المعرض) --}}
            @if ($product->getMedia(ProductImage::IMAGES)->count())
                <div class="mb-4">
                    <h5 class="text-white">{{ __('menu.Gallery') }}</h5>
                    <div class="d-flex flex-wrap gap-3">
                        @foreach ($product->getMedia(ProductImage::IMAGES) as $image)
                            <img src="{{ $image->getUrl() }}" alt="Gallery Image" class="img-thumbnail"
                                style="width: 150px; height: auto; object-fit: cover;">
                        @endforeach
                    </div>
                </div>
            @else
                <div class="mb-4 text-muted">
                    {{ __('menu.No Gallery Images') }}
                </div>
            @endif


            {{-- زر العودة --}}
        </div>
<br>
<hr class="text-white">
<br>
<hr class="text-white">
<br>

        <h4 class="text-white text-center mb-4">{{ __('menu.Merchant details') }}</h4>
          <div class="card p-4">

        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>{{ __('menu.Name') }}</th>
                    <td class="text-white">{{ $product->user->name ?? 'غير معروف' }}</td>
                </tr>
                <tr>
                    <th>{{ __('menu.Email') }}</th>
                    <td class="text-white">{{ $product->user->email ?? 'غير معروف' }}</td>
                </tr>
                <tr>
                    <th>{{ __('menu.Phone') }}</th>
                    <td class="text-white">{{ $product->user->phone ?? 'غير معروف' }}</td>
                </tr>
                <tr>
                    <th>{{ __('menu.Country') }}</th>
                    <td class="text-white">{{ $product->user->country?->getTranslation('name', app()->getLocale()) ?? 'غير معروف' }}</td>
                </tr>
                <tr>
                    <th>{{ __('menu.City') }}</th>
                    <td class="text-white">{{ $product->user->city?->getTranslation('name', app()->getLocale()) ?? 'غير معروف' }}</td>
                </tr>
                @if ($product->user && $product->user->getFirstMediaUrl(UserPhoto::IMAGE))
                    <tr>
                        <th>{{ __('menu.Image') }}</th>
                        <td>
                            <img src="{{ $product->user->getFirstMediaUrl(UserPhoto::IMAGE) }}" style="max-width: 200px;"
                                class="img-thumbnail">
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>

   </div>
        <a href="{{ route('products.index') }}" class="btn btn-secondary mt-3">{{ __('menu.Back') }}</a>
    </div>
@endsection
