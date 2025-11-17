<div class="col-12 mb-3">
    <div class="card mb-5">
        <div class="card-header bg-dark">
            <h3 class="card-title text-gray-100 fw-bold">@lang('wncms-api::word.api_usage_summary')</h3>
        </div>

        <div class="card-body">

            <div class="mb-4">
                <strong>@lang('wncms-api::word.usage_last_hour'):</strong>
                {{ $recent }}
            </div>

            <div class="mb-4">
                <strong>@lang('wncms-api::word.usage_today'):</strong>
                {{ $today }}
            </div>

            <div class="mt-5">
                <h5>@lang('wncms-api::word.top_tokens')</h5>
                <ul class="mt-3">
                    @foreach($topTokens as $item)
                    <li>
                        @lang('wncms-api::word.api_token') #{{ $item->api_token_id }}
                        — {{ $item->total }} @lang('wncms-api::word.calls')
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>