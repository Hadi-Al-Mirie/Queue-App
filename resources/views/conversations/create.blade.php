@extends('layouts.app')

@section('title', 'New Conversation')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-7">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="card-title mb-3">Start a conversation</h5>

                        <form method="post" action="{{ route('conversations.store') }}" id="create-conversation-form">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label d-block">Type</label>
                                <div class="btn-group" role="group" aria-label="Conversation type">
                                    <input type="radio" class="btn-check" name="is_group" id="type_dm" value="0"
                                        {{ old('is_group', 0) ? '' : 'checked' }}>
                                    <label class="btn btn-outline-primary" for="type_dm">1‑to‑1</label>

                                    <input type="radio" class="btn-check" name="is_group" id="type_group" value="1"
                                        {{ old('is_group') ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary" for="type_group">Group</label>
                                </div>
                                @error('is_group')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3" id="group-title-wrap"
                                style="display: {{ old('is_group') ? 'block' : 'none' }};">
                                <label for="title" class="form-label">Group title</label>
                                <input type="text" name="title" id="title" class="form-control"
                                    value="{{ old('title') }}" placeholder="Project chat, Team Alpha, …">
                                @error('title')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3" id="dm-select-wrap"
                                style="display: {{ old('is_group', 0) ? 'none' : 'block' }};">
                                <label for="participant_single" class="form-label">Select a user</label>
                                <select name="participants[]" id="participant_single" class="form-select">
                                    <option value="">— Choose —</option>
                                    @foreach ($users as $u)
                                        <option value="{{ $u->id }}" @selected(collect(old('participants', []))->contains($u->id))>
                                            {{ $u->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3" id="group-select-wrap"
                                style="display: {{ old('is_group') ? 'block' : 'none' }};">
                                <label for="participants_multi" class="form-label">Add participants</label>
                                <select name="participants[]" id="participants_multi" class="form-select" multiple
                                    size="8">
                                    @foreach ($users as $u)
                                        <option value="{{ $u->id }}" @selected(collect(old('participants', []))->contains($u->id))>
                                            {{ $u->full_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="form-text">Hold Ctrl/⌘ to select multiple.</div>
                            </div>

                            @error('participants')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                            @foreach ($errors->get('participants.*') as $msgs)
                                @foreach ($msgs as $msg)
                                    <div class="text-danger small">{{ $msg }}</div>
                                @endforeach
                            @endforeach

                            <div class="d-flex gap-2 mt-4">
                                <a href="{{ route('conversations.index') }}" class="btn btn-outline-secondary">Cancel</a>
                                <button type="submit" class="btn btn-primary">Create</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const dm = document.getElementById('type_dm');
                const group = document.getElementById('type_group');
                const dmWrap = document.getElementById('dm-select-wrap');
                const groupWrap = document.getElementById('group-select-wrap');
                const titleWrap = document.getElementById('group-title-wrap');

                function toggle() {
                    if (group.checked) {
                        dmWrap.style.display = 'none';
                        groupWrap.style.display = 'block';
                        titleWrap.style.display = 'block';
                    } else {
                        dmWrap.style.display = 'block';
                        groupWrap.style.display = 'none';
                        titleWrap.style.display = 'none';
                    }
                }
                [dm, group].forEach(el => el.addEventListener('change', toggle));
                toggle();
            });
        </script>
    @endpush
@endsection
