@extends('wncms::layouts.backend')

@section('content')

@include('wncms::backend.parts.message')

<div class="wncms-toolbar-filter mt-5">
    <form action="{{ route('api_tokens.index') }}">
        <div class="row gx-1 align-items-center position-relative my-1">
            @include('wncms::backend.common.default_toolbar_filters')
            <div class="col-6 col-md-auto mb-3 ms-0">
                <input type="submit" class="btn btn-sm btn-primary fw-bold" value="@lang('wncms::word.submit')">
            </div>
        </div>

        <div class="d-flex flex-wrap">
            @foreach(['show_detail'] as $show)
            <div class="mb-3 ms-0">
                <div class="form-check form-check-sm form-check-custom me-2">
                    <input class="form-check-input model_index_checkbox" name="{{ $show }}" type="checkbox" @if(request()->{$show}) checked @endif>
                    <label class="form-check-label fw-bold ms-1">@lang('wncms::word.' . $show)</label>
                </div>
            </div>
            @endforeach
        </div>
    </form>
</div>

<div class="wncms-toolbar-buttons mb-5">
    <div class="card-toolbar flex-row-fluid gap-1">
        @include('wncms::backend.common.default_toolbar_buttons', ['model_prefix' => 'api_tokens'])
    </div>
</div>

@include('wncms::backend.common.showing_item_of_total', ['models' => $models])

<div class="card card-flush rounded overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm table-hover table-bordered align-middle text-nowrap mb-0">

                <thead class="table-dark">
                    <tr class="text-start fw-bold gs-0">
                        <th class="w-10px pe-2">
                            <div class="form-check form-check-sm form-check-custom me-3">
                                <input class="form-check-input border border-2 border-white" type="checkbox" data-kt-check="true" data-kt-check-target="#table_with_checks .form-check-input" value="1">
                            </div>
                        </th>
                        <th>@lang('wncms::word.action')</th>
                        <th>@lang('wncms-api::word.id')</th>
                        <th>@lang('wncms-api::word.name')</th>
                        <th>@lang('wncms-api::word.token')</th>
                        <th>@lang('wncms-api::word.user')</th>
                        <th>@lang('wncms-api::word.status')</th>
                        <th>@lang('wncms-api::word.limit')</th>
                        <th>@lang('wncms-api::word.remaining')</th>
                        <th>@lang('wncms-api::word.allowed_ips')</th>
                        <th>@lang('wncms-api::word.created_at')</th>
                        @if(request()->show_detail)
                        <th>@lang('wncms-api::word.updated_at')</th>
                        @endif
                    </tr>
                </thead>

                <tbody id="table_with_checks" class="fw-semibold text-gray-600">
                    @foreach($models as $token)
                    <tr>
                        <td>
                            <div class="form-check form-check-sm form-check-custom form-check-solid">
                                <input class="form-check-input" type="checkbox" value="1" data-model-id="{{ $token->id }}">
                            </div>
                        </td>

                        <td>
                            <a class="btn btn-sm btn-dark fw-bold px-2 py-1" href="{{ route('api_tokens.edit', $token) }}">@lang('wncms::word.edit')</a>
                            @include('wncms::backend.parts.modal_delete', ['model' => $token, 'route' => route('api_tokens.destroy', $token), 'btn_class' => 'px-2 py-1'])
                        </td>

                        <td>{{ $token->id }}</td>
                        <td>{{ $token->name }}</td>

                        <td>
                            <input class="d-inline-block align-middle min-w-300px" value="{{ $token->token }}" disabled>

                            <div class="d-inline-flex align-middle ms-2" style="cursor:pointer;">
                                <div btn-copy-to-clipboard
                                    data-value="{{ $token->token }}"
                                    data-original-html="<i class='fa fa-copy'></i>"
                                    data-copied-html="<i class='fa fa-check'></i>">
                                    <i class='fa fa-copy'></i>
                                </div>
                            </div>
                        </td>


                        <td>{{ optional($token->user)->name ?? '-' }}</td>

                        <td>
                            @if($token->status == 'active')
                            <span class="badge bg-success">@lang('wncms-api::word.active')</span>
                            @else
                            <span class="badge bg-secondary">@lang('wncms-api::word.inactive')</span>
                            @endif
                        </td>

                        <td>{{ $token->limit ?? '-' }}</td>
                        <td>{{ $token->remaining ?? '-' }}</td>

                        <td>
                            @if(!empty($token->allowed_ips))
                            {{ implode(', ', $token->allowed_ips) }}
                            @else
                            -
                            @endif
                        </td>

                        <td>{{ $token->created_at }}</td>

                        @if(request()->show_detail)
                        <td>{{ $token->updated_at }}</td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
    </div>
</div>

@include('wncms::backend.common.showing_item_of_total', ['models' => $models])

@endsection

@push('foot_js')
<script>
    $('.model_index_checkbox').on('change', function(){
        $(this).val($(this).is(':checked') ? '1' : '0');
        $(this).closest('form').submit();
    });
</script>
@endpush