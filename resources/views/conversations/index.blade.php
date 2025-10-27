@extends('layouts.app')

@section('title', 'Messages')

@section('content')
    <div class="container-fluid py-3">
        <div class="row g-0">
            <!-- Left: conversations list -->
            <div class="col-12 col-md-5 col-lg-4 col-xl-3 border-end">
                <div class="p-3 border-bottom bg-body sticky-top" style="z-index: 1;">
                    <div class="d-flex align-items-center">
                        <h5 class="mb-0">Conversations</h5>
                        <a href="{{ route('conversations.create') }}" class="btn btn-primary btn-sm ms-auto">
                            New
                        </a>
                    </div>
                    <div class="mt-3">
                        <form method="get" action="{{ route('conversations.index') }}">
                            <div class="input-group">
                                <input type="text" name="q" value="{{ request('q') }}" class="form-control"
                                    placeholder="Search…" />
                                <button class="btn btn-outline-secondary" type="submit">Search</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="list-group list-group-flush">
                    @forelse ($conversations as $conversation)
                        @include('conversations.partials.conversation_item', [
                            'conversation' => $conversation,
                            'active' => false,
                        ])
                    @empty
                        <div class="p-4 text-muted">No conversations yet.</div>
                    @endforelse
                </div>
            </div>

            <!-- Right: empty state -->
            <div class="col-12 col-md-7 col-lg-8 col-xl-9">
                <div class="d-flex flex-column h-100 p-4">
                    <div class="text-center my-auto">
                        <div class="display-6 mb-2">Select a conversation</div>
                        <p class="text-muted mb-4">Choose a thread from the list or start a new one.</p>
                        <a href="{{ route('conversations.create') }}" class="btn btn-primary">Start a conversation</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
