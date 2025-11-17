<div class="card-body border-top p-3 p-md-9">

    {{-- name --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6" for="name">@lang('wncms-api::word.name')</label>
        <div class="col-lg-9 fv-row">
            <input id="name" type="text" name="name" class="form-control form-control-sm" value="{{ old('name', $model->name) }}" required>
        </div>
    </div>

    {{-- user --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6" for="user_id">@lang('wncms-api::word.user')</label>
        <div class="col-lg-9 fv-row">
            <select id="user_id" name="user_id" class="form-select form-select-sm" required>
                <option value="">@lang('wncms::word.please_select')</option>
                @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $user->id == old('user_id', $model->user_id) ? 'selected' : '' }}>
                    #{{ $user->id }} {{ $user->username }}
                </option>
                @endforeach
            </select>
        </div>
    </div>

    {{-- token --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6" for="token">@lang('wncms-api::word.token')</label>
        <div class="col-lg-9 fv-row">

            <div class="input-group">
                <input id="token" type="text" name="token" class="form-control form-control-sm"
                    value="{{ old('token', $model->token ?? Str::uuid()->toString()) }}" required>

                <button type="button" class="btn btn-sm btn-dark px-3 fw-bold" id="btn-reroll-token">
                    @lang('wncms-api::word.reroll')
                </button>
            </div>

            @if(gss('show_developer_hints'))
            <div class="form-text fs-xs text-muted">UUID format example: 7f036a73-0274-4eb8-89c8-c2d6996a4cbf</div>
            @endif
        </div>
    </div>

    @push('foot_js')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('btn-reroll-token').addEventListener('click', function() {
                const uuid = URL.createObjectURL(new Blob()).split('/').pop();
                const formatted = uuid.replace(/-/g, '').replace(/(.{8})(.{4})(.{4})(.{4})(.{12})/, '$1-$2-$3-$4-$5');
                document.getElementById('token').value = formatted;
            });
        });
    </script>
    @endpush

    {{-- allowed_ips --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6" for="allowed_ips">
            @lang('wncms-api::word.allowed_ips')
            @if(gss('show_developer_hints'))
            <span class="fs-xs text-muted">allowed_ips[] array (one per line)</span>
            @endif
        </label>

        <div class="col-lg-9 fv-row">

            @php
            // Convert array → multiline text
            $ipLines = old('allowed_ips')
            ?: implode("\n", $model->allowed_ips ?? []);
            @endphp

            <textarea id="allowed_ips"
                name="allowed_ips"
                class="form-control form-control-sm"
                rows="4">{{ $ipLines }}</textarea>

            <div class="form-text">@lang('wncms-api::word.allowed_ips_hint')</div>
        </div>
    </div>

    {{-- status --}}
    @if(!empty($statuses))
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label required fw-bold fs-6" for="status">@lang('wncms::word.status')</label>
        <div class="col-lg-9 fv-row">
            <select id="status" name="status" class="form-select form-select-sm" required>
                <option value="">@lang('wncms::word.please_select')</option>
                @foreach($statuses ?? [] as $status)
                <option value="{{ $status }}" {{ $status===old('status', $starter->status ?? 'active') ? 'selected' :'' }}>@lang('wncms::word.' . $status)</option>
                @endforeach
            </select>
        </div>
    </div>
    @endif
    {{-- limit --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6" for="limit">@lang('wncms-api::word.limit')</label>
        <div class="col-lg-9 fv-row">
            <input id="limit" type="number" name="limit" class="form-control form-control-sm" value="{{ old('limit', $model->limit) }}" placeholder="@lang('wncms-api::word.unlimited')">
        </div>
    </div>

    {{-- remaining --}}
    <div class="row mb-3">
        <label class="col-lg-3 col-form-label fw-bold fs-6" for="remaining">@lang('wncms-api::word.remaining')</label>
        <div class="col-lg-9 fv-row">
            <input id="remaining" type="number" name="remaining" class="form-control form-control-sm" value="{{ old('remaining', $model->remaining) }}" placeholder="@lang('wncms-api::word.unlimited')">
        </div>
    </div>

</div>