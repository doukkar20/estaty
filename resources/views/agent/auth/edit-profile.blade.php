@extends('agent.layout')

@section('content')
    @php($profileLocale = $language->id)
    <div class="page-header">
        <h4 class="page-title">{{ __('Edit Profile') }}</h4>
        <ul class="breadcrumbs">
            <li class="nav-home">
                <a href="{{ route('agent.dashboard') }}">
                    <i class="flaticon-home"></i>
                </a>
            </li>
            <li class="separator">
                <i class="flaticon-right-arrow"></i>
            </li>
            <li class="nav-item">
                <a href="#">{{ __('Edit Profile') }}</a>
            </li>
        </ul>
    </div>

    <div dir="{{ $language->direction == 1 ? 'rtl' : 'ltr' }}" style="text-align: start">
        <form action="{{ route('change_language') }}" method="get" class="form-inline mb-3">
            <label for="agent-profile-language" class="mx-2">{{ __('Language') }}</label>
            <select id="agent-profile-language" name="lang_code" class="form-control mx-2">
                @foreach ($languages as $profileLanguage)
                    <option value="{{ $profileLanguage->code }}" {{ $profileLanguage->id == $language->id ? 'selected' : '' }}>
                        {{ $profileLanguage->name }}
                    </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-outline-primary">{{ __('Apply language') }}</button>
        </form>
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="card-title">{{ __('Edit Profile') }}</div>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-8 mx-auto">
                            <div class="alert alert-danger pb-1 dis-none" id="agent-profile-errors" role="alert" tabindex="-1">
                                <ul></ul>
                            </div>
                            <form id="agent-profile-form" enctype="multipart/form-data" action="{{ route('agent.update_profile') }}" method="post">
                                @csrf
                                <h2>{{ __('Details') }}</h2>
                                <hr>
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label for="agent-photo">{{ __('Photo') }}</label>
                                            <div class="mb-3">
                                                <img id="agent-photo-preview" width="112" height="112"
                                                    class="rounded-circle" style="object-fit: cover"
                                                    src="{{ $agent->image ? asset('assets/img/agents/' . $agent->image) : asset('assets/img/noimage.jpg') }}"
                                                    alt="{{ __('Photo') }}">
                                            </div>
                                            <input type="file" class="form-control-file" id="agent-photo" name="photo"
                                                accept="image/jpeg,image/png,image/webp"
                                                aria-describedby="agent-photo-formats editErr_photo">
                                            <small class="form-text text-muted" id="agent-photo-formats">JPG, PNG, WebP ? 2 MB</small>
                                            <button type="submit" name="intent" value="photo" id="agent-photo-save"
                                                class="btn btn-outline-primary btn-sm mt-2" formnovalidate>
                                                {{ __('Update Profile Photo') }}
                                            </button>
                                            <p id="editErr_photo" class="mt-1 mb-0 text-danger em" aria-live="polite"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('Username*') }}</label>
                                            <input type="text" value="{{ $agent->username }}" class="form-control"
                                                name="username">
                                            <p id="editErr_username" class="mt-1 mb-0 text-danger em"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('Email*') }}</label>
                                            <input type="email" dir="ltr" value="{{ $agent->email }}" class="form-control"
                                                name="email">
                                            <p id="editErr_email" class="mt-1 mb-0 text-danger em"></p>
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="form-group">
                                            <label>{{ __('Phone') }}</label>
                                            <input type="tel" dir="ltr" value="{{ $agent->phone }}" class="form-control"
                                                name="phone">
                                            <p id="editErr_phone" class="mt-1 mb-0 text-danger em"></p>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div class="row">
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox"
                                                            {{ $agent->show_email_addresss == 1 ? 'checked' : '' }}
                                                            name="show_email_addresss" class="custom-control-input"
                                                            id="show_email_addresss">
                                                        <label class="custom-control-label"
                                                            for="show_email_addresss">{{ __('Show Email Address') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox"
                                                            {{ $agent->show_phone_number == 1 ? 'checked' : '' }}
                                                            name="show_phone_number" class="custom-control-input"
                                                            id="show_phone_number">
                                                        <label class="custom-control-label"
                                                            for="show_phone_number">{{ __('Show Phone Number') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-4">
                                                <div class="form-group">
                                                    <div class="custom-control custom-checkbox">
                                                        <input type="checkbox"
                                                            {{ $agent->show_contact_form == 1 ? 'checked' : '' }}
                                                            name="show_contact_form" class="custom-control-input"
                                                            id="show_contact_form">
                                                        <label class="custom-control-label"
                                                            for="show_contact_form">{{ __('Show Contact Form') }}</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-lg-12">
                                        <div id="accordion" class="mt-5">
                                            @foreach ($languages as $language)
                                                <div class="version">
                                                    <div class="version-header" id="heading{{ $language->id }}">
                                                        <h5 class="mb-0">
                                                            <button type="button"
                                                                class="btn btn-link {{ $language->direction == 1 ? 'rtl text-right' : '' }}"
                                                                data-toggle="collapse"
                                                                data-target="#collapse{{ $language->id }}"
                                                                aria-expanded="{{ $language->id == $profileLocale ? 'true' : 'false' }}"
                                                                aria-controls="collapse{{ $language->id }}">
                                                                {{ $language->name }}
                                                                {{ $language->is_default == 1 ? '(' . __('Default') . ')' : '' }}
                                                            </button>
                                                        </h5>
                                                    </div>

                                                    @php($agent_info = $agent->agent_infos->firstWhere('language_id', $language->id))

                                                    <div id="collapse{{ $language->id }}"
                                                        class="collapse {{ $language->id == $profileLocale ? 'show' : '' }}"
                                                        aria-labelledby="heading{{ $language->id }}"
                                                        data-parent="#accordion">
                                                        <div class="version-body" lang="{{ $language->code }}" dir="{{ $language->direction == 1 ? 'rtl' : 'ltr' }}">
                                                            <div class="row">
                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('First Name*') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->first_name : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_first_name"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_first_name"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('Last Name*') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->last_name : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_last_name"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_last_name"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>

                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('Country') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->country : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_country"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_country"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('City') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->city : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_city"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_city"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('State') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->state : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_state"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_state"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-4">
                                                                    <div class="form-group">
                                                                        <label>{{ __('Zip Code') }}</label>
                                                                        <input type="text"
                                                                            value="{{ !empty($agent_info) ? $agent_info->zip_code : '' }}"
                                                                            class="form-control"
                                                                            name="{{ $language->code }}_zip_code"
                                                                           >
                                                                        <p id="editErr_{{ $language->code }}_zip_code"
                                                                            class="mt-1 mb-0 text-danger em">
                                                                        </p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <label>{{ __('Address') }}</label>
                                                                        <textarea name="{{ $language->code }}_address" class="form-control">{{ !empty($agent_info) ? $agent_info->address : '' }}</textarea>
                                                                        <p id="editErr_{{ $language->code }}_address"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>
                                                                <div class="col-lg-12">
                                                                    <div class="form-group">
                                                                        <label>{{ __('Details') }}</label>
                                                                        <textarea name="{{ $language->code }}_details" class="form-control" rows="5">{{ !empty($agent_info) ? $agent_info->details : '' }}</textarea>
                                                                        <p id="editErr_{{ $language->code }}_details"
                                                                            class="mt-1 mb-0 text-danger em"></p>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>

                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-12 text-center">
                            <button type="submit" id="agent-profile-save" form="agent-profile-form" class="btn btn-success">
                                {{ __('Save profile') }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection

@section('script')
    <script>
        (() => {
            const form = document.getElementById('agent-profile-form');
            const photo = document.getElementById('agent-photo');
            const preview = document.getElementById('agent-photo-preview');
            const save = document.getElementById('agent-profile-save');
            const savePhoto = document.getElementById('agent-photo-save');
            const summary = document.getElementById('agent-profile-errors');
            const original = preview.src;
            let previewUrl;

            photo.addEventListener('change', () => {
                if (previewUrl) URL.revokeObjectURL(previewUrl);
                previewUrl = photo.files[0] ? URL.createObjectURL(photo.files[0]) : null;
                preview.src = previewUrl || original;
            });

            form.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (save.disabled) return;
                const data = new FormData(form);
                if (event.submitter === savePhoto) data.set('intent', 'photo');
                save.disabled = true;
                savePhoto.disabled = true;
                summary.classList.add('dis-none');
                const list = summary.querySelector('ul');
                list.replaceChildren();
                form.querySelectorAll('.em').forEach((field) => { field.textContent = ''; });

                function showError(message) {
                    const item = document.createElement('li');
                    item.textContent = message;
                    list.append(item);
                    summary.classList.remove('dis-none');
                }

                const controller = new AbortController();
                const timeout = window.setTimeout(() => controller.abort(), 30000);

                try {
                    const response = await fetch(form.action, {
                        signal: controller.signal,
                        method: 'POST',
                        body: data,
                        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const result = response.headers.get('content-type')?.includes('application/json')
                        ? await response.json() : {};
                    if (response.ok && result.status === 'success') {
                        window.location.reload();
                        return;
                    }

                    for (const [name, messages] of Object.entries(result.errors || {})) {
                        const field = document.getElementById('editErr_' + name);
                        if (field) field.textContent = messages[0];
                        showError(messages[0]);
                    }
                    if (!list.children.length) showError(result.message || @json(__('Something went wrong.')));
                } catch {
                    showError(@json(__('Something went wrong.')));
                } finally {
                    window.clearTimeout(timeout);
                    if (list.children.length) summary.focus();
                    save.disabled = false;
                    savePhoto.disabled = false;
                }
            });
        })();
    </script>
@endsection
