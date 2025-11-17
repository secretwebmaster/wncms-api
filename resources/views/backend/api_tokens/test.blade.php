@extends('wncms::layouts.backend')

@push('head_css')
<style>
    /* pre {
        background: #222;
        color: #fff;
        padding: 12px;
        border-radius: 5px;
        min-height: 120px;
        overflow-x: auto;
    } */
</style>
@endphp

@endpush

@section('content')

<div class="row justify-content-center">
    <div class="col-12 col-md-6">
        <div class="card p-0">
            <div class="card-body">

                <div class="mb-1">
                    <label for="api_token" class="form-label fw-bold">@lang('wncms-api::word.api_token')</label>
                </div>

                <div class="input-group input-group-sm mb-3">
                    <input id="api_token" type="text" class="form-control" placeholder="@lang('wncms-api::word.api_token_placeholder')">
                    <button id="call_api" class="btn btn-primary fw-bold">@lang('wncms-api::word.call_api')</button>
                </div>

                <h4 class="fw-bold mt-10">@lang('wncms-api::word.response')</h4>

                <pre id="response_box" class="bg-dark text-white p-3 rounded" style="min-height:150px;">@lang('wncms-api::word.waiting')</pre>

            </div>
        </div>
    </div>
</div>

@endsection

@push('foot_js')
<script>
    document.getElementById("call_api").addEventListener("click", function () {

    let token = document.getElementById("api_token").value.trim();

    if (!token) {
        document.getElementById("response_box").textContent = "{{ __('wncms-api::word.api_token_placeholder') }}";
        return;
    }

    let url = "{{ route('api.v1.test.fetch') }}?api_token=" + encodeURIComponent(token);

    document.getElementById("response_box").textContent = "{{ __('wncms-api::word.loading') }}";

    fetch(url, {
        method: "GET",
        mode: "cors",
        credentials: "omit"
    })
    .then(res => res.json().then(data => ({
        status: res.status,
        body: data
    })))
    .then(obj => {
        document.getElementById("response_box").textContent = JSON.stringify(obj, null, 4);
    })
    .catch(err => {
        document.getElementById("response_box").textContent = "Error: " + err;
    });

});
</script>
@endpush