@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="container-fluid">
        <div class="row">
            @hasSection('sidebar')
                @yield('sidebar')
            @endif

            <div class="col-12 col-lg-10 col-xl-9 mx-auto">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item">
                                <a href="{{ route('posts.index') }}"><i class="bi bi-journals me-1"></i>Posts</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                {{ \Illuminate\Support\Str::limit($post->title, 50) }}</li>
                        </ol>
                    </nav>

                    <div class="d-flex gap-2">
                        <button class="btn btn-outline-secondary" id="copyLinkBtn" type="button">
                            <i class="bi bi-link-45deg me-1"></i>Copy link
                        </button>

                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-outline-primary">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                        @endcan

                        @can('delete', $post)
                            <form action="{{ route('posts.destroy', $post) }}" method="POST"
                                onsubmit="return confirm('Delete this post? This cannot be undone.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-1"></i>Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                    </div>
                @endif

                <article class="card shadow-sm bg-light">
                    @php
                        $imageUrl =
                            $post->image_url ??
                            ($post->image_path ? \Illuminate\Support\Facades\Storage::url($post->image_path) : null);
                    @endphp
                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="Cover image for {{ $post->title }}"
                            class="card-img-top img-fluid w-50 d-block mx-auto mb-4 mt-3"
                            style="height:auto; max-height:50vh;">
                    @endif

                    <div class="card-body p-4">
                        <h1 class="h3 mb-2">
                            <i class="bi bi-journal-text me-2"></i>{{ $post->title }}
                        </h1>

                        <div class="text-muted small mb-3 d-flex flex-wrap gap-3">
                            <span>
                                <i class="bi bi-person-circle me-1"></i>
                                {{ trim($post->author->first_name . ' ' . $post->author->last_name) }}
                            </span>

                            <span title="{{ $post->created_at->toDayDateTimeString() }}">
                                <i class="bi bi-calendar-event me-1"></i>
                                {{ $post->created_at->format('M j, Y') }}
                            </span>
                            @if ($post->updated_at && $post->updated_at->ne($post->created_at))
                                <span title="{{ $post->updated_at->toDayDateTimeString() }}">
                                    <i class="bi bi-clock-history me-1"></i>Updated
                                    {{ $post->updated_at->diffForHumans() }}
                                </span>
                            @endif
                        </div>

                        <hr class="text-muted">

                        <div class="post-body fs-5">
                            {!! nl2br(e($post->body)) !!}
                        </div>

                        <div class="mt-5 d-flex align-items-center gap-2">
                            @auth
                                <a href="{{ route('posts.create') }}" class="btn btn-primary">
                                    <i class="bi bi-plus-lg me-1"></i>New post
                                </a>
                            @endauth
                            <a href="{{ route('posts.index') }}" class="btn btn-secondary  ms-auto">
                                <i class="bi bi-arrow-left me-1"></i>Back to posts
                            </a>
                        </div>
                    </div>
                </article>

                @isset($relatedPosts)
                    @if ($relatedPosts->isNotEmpty())
                        <div class="mt-4">
                            <h2 class="h6 text-muted mb-3"><i class="bi bi-compass me-1"></i>More from the feed</h2>
                            <div class="row g-3">
                                @foreach ($relatedPosts as $item)
                                    <div class="col-12 col-md-6 col-xl-4">
                                        <a class="card h-100 text-decoration-none border-0 shadow-sm hover-shadow"
                                            href="{{ route('posts.show', $item) }}">
                                            <div class="card-body">
                                                <div class="fw-semibold text-dark">
                                                    {{ \Illuminate\Support\Str::limit($item->title, 80) }}</div>
                                                <div class="small text-muted mt-1">
                                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->body), 110) }}</div>
                                            </div>
                                            <div class="card-footer bg-transparent border-0 small text-muted">
                                                <i class="bi bi-calendar me-1"></i>{{ $item->created_at->format('M j, Y') }}
                                            </div>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                @endisset
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const btn = document.getElementById('copyLinkBtn');
            if (!btn) return;
            btn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    const prev = btn.innerHTML;
                    btn.innerHTML = '<i class="bi bi-clipboard-check me-1"></i>Copied';
                    btn.disabled = true;
                    setTimeout(() => {
                        btn.innerHTML = prev;
                        btn.disabled = false;
                    }, 1500);
                } catch (e) {
                    alert('Could not copy link.');
                }
            });
        })();
    </script>
@endpush
