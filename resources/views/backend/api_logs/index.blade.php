@extends('wncms::layouts.backend')

@section('content')

@include('wncms::backend.parts.message')

<div class="wncms-toolbar-filter mt-5">
    <form action="{{ route('api_logs.index') }}">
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
        @include('wncms::backend.common.default_toolbar_buttons', ['model_prefix' => 'api_logs'])
    </div>
</div>

@include('wncms::backend.common.showing_item_of_total', ['models' => $models])

<div class="card card-flush rounded overflow-hidden">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-xs table-hover table-bordered align-middle text-nowrap mb-0">

                <thead class="table-dark">
                    <tr class="text-start fw-bold gs-0">
                        <th>@lang('wncms-api::word.id')</th>
                        <th>@lang('wncms-api::word.host')</th>
                        <th>@lang('wncms-api::word.client')</th>
                        <th>@lang('wncms-api::word.api_token')</th>
                        <th>@lang('wncms-api::word.endpoint')</th>
                        <th>@lang('wncms-api::word.params')</th>
                        <th>@lang('wncms-api::word.method')</th>
                        <th>@lang('wncms-api::word.status_code')</th>
                        <th>@lang('wncms-api::word.response_time_ms')</th>
                        <th>@lang('wncms-api::word.ip')</th>
                        <th>@lang('wncms-api::word.created_at')</th>
                    </tr>
                </thead>

                <tbody class="fw-semibold text-gray-600">
                    @foreach($models as $log)
                    <tr>
                        <td>{{ $log->id }}</td>

                        {{-- host (requested domain) --}}
                        <td>{{ $log->host }}</td>

                        {{-- client (requesting domain) --}}
                        <td>{{ $log->client }}</td>

                        <td>{{ $log->api_token_id }}</td>

                        {{-- endpoint path only --}}
                        <td>{{ $log->endpoint }}</td>

                        {{-- params as JSON pretty --}}
                        <td>
                            @if($log->params)
                            <button type="button" class="btn btn-sm btn-dark fw-bold px-2 py-1" data-bs-toggle="modal" data-bs-target="#modal_params_{{ $log->id }}">@lang('wncms-api::word.view_params')</button>
                            <div class="modal fade" id="modal_params_{{ $log->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <div class="modal-header">
                                            <h5 class="modal-title">@lang('wncms-api::word.api_request_preview')</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <div class="modal-body">

                                            @php
                                            $query = json_decode($log->params, true) ?: [];
                                            $queryString = http_build_query($query);
                                            $fullUrl = rtrim($log->host, '/') . '/' . ltrim($log->endpoint, '/');
                                            if ($queryString) $fullUrl .= '?' . $queryString;
                                            @endphp

                                            {{-- URL + Copy --}}
                                            <div class="input-group input-group-sm mb-3">
                                                <input type="text" class="form-control form-control-sm" value="{{ $fullUrl }}" readonly>
                                                <button type="button" class="btn btn-sm btn-dark fw-bold" btn-copy-to-clipboard data-original-html="<i class='fas fa-copy'></i>" data-copied-html="<i class='fas fa-check'></i>" data-value="{{ $fullUrl }}"><i class="fas fa-copy"></i></button>
                                            </div>

                                            {{-- Terminal-style output --}}
                                            <pre class="bg-dark text-white p-3 rounded small mb-0" style="min-height:150px;white-space:pre;">{{ json_encode($query, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                                        </div>

                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light fw-bold" data-bs-dismiss="modal">@lang('wncms::word.close')</button>
                                        </div>

                                    </div>
                                </div>
                            </div>
                            @endif
                        </td>



                        <td>{{ $log->method }}</td>
                        <td>{{ $log->status_code }}</td>
                        <td>{{ $log->response_time_ms }}</td>
                        <td>{{ $log->ip }}</td>
                        <td>{{ $log->created_at }}</td>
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