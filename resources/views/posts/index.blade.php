@extends('layouts.app')

@section('title', 'Posts')

@push('styles')
    <style>
        /* Feed look */
        .feed-card {
            border: 1px solid var(--bs-border-color);
            border-radius: .75rem;
            background: var(--bs-body-bg);
        }

        .feed-card+.feed-card {
            margin-top: 1rem;
        }

        /* Author avatar fallback */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--bs-secondary-bg);
            color: var(--bs-secondary-color);
            font-weight: 600;
            text-transform: uppercase;
            user-select: none;
        }

        /* Title & body spacing */
        .post-title {
            margin: .25rem 0 .5rem;
        }

        .post-body {
            white-space: pre-wrap;
        }

        /* Search card (soft) */
        .card-soft {
            background-color: var(--bs-tertiary-bg);
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h5 mb-0"><i class="bi bi-card-text me-2 text-primary"></i> Posts</h1>
        @can('create', App\Models\Post::class)
            <a href="{{ route('posts.create') }}" class="btn btn-primary btn-sm">
                <i class="bi bi-plus-lg"></i> New Post
            </a>
        @endcan
    </div>

    {{-- Search --}}
    <div class="card card-soft border-0 shadow-sm mb-3">
        <div class="card-body">
            <form method="GET" class="row g-2">
                <div class="col-sm-8 col-md-6 col-lg-4">
                    <input type="text" class="form-control" name="q" placeholder="Search title or body…"
                        value="{{ $q }}">
                </div>
                <div class="col-auto">
                    <button class="btn btn-outline-primary"><i class="bi bi-search"></i> Search</button>
                </div>
                @if ($q)
                    <div class="col-auto">
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">Clear</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    {{-- Feed --}}
    @forelse($posts as $post)
        @php
            // Build initials for avatar when no photo is available
            $authorName = $post->author?->full_name ?? ($post->author?->email ?? 'User');
            $initials = collect(explode(' ', trim($authorName)))
                ->filter()
                ->map(fn($p) => mb_substr($p, 0, 1))
                ->take(2)
                ->implode('');

            // Image URL logic as requested
            $imageUrl =
                $post->image_url ??
                ($post->image_path ? \Illuminate\Support\Facades\Storage::url($post->image_path) : null);
        @endphp

        <article class="feed-card shadow-sm mb-3 bg-light">
            <div class="card-body">
                {{-- Header: author & time --}}
                <div class="d-flex align-items-center ms-3 mt-3">
                    <div class="avatar me-2">{{ $initials ?: 'U' }}</div>
                    <div class="flex-grow-1">
                        <div class="fw-semibold">{{ $authorName }}</div>
                        <div class="small text-muted">
                            {{ $post->created_at?->diffForHumans() }}
                        </div>
                    </div>

                    {{-- Actions (only if authorized) --}}
                    <div class="ms-2">
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                        @endcan
                        @can('delete', $post)
                            <form method="POST" action="{{ route('posts.destroy', $post) }}" class="d-inline"
                                onsubmit="return confirm('Delete this post?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                {{-- Title --}}
                <h2 class="h5 post-title text-center">
                    <a href="{{ route('posts.show', $post) }}" class="text-decoration-none">{{ $post->title }}</a>
                </h2>

                {{-- Body --}}
                <div class="post-body mb-3">
                    {!! nl2br(e($post->body ?? $post->summary)) !!}
                </div>

                {{-- Image (centered, constrained) --}}
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="Cover image for {{ $post->title }}"
                        class="card-img-top img-fluid w-50 d-block mx-auto mb-4 mt-3" style="height:auto; max-height:50vh;">
                @endif
            </div>
        </article>
    @empty
        <div class="text-secondary">No posts yet.</div>
    @endforelse

    {{-- Pagination --}}
    @if ($posts->hasPages())
        <div class="mt-3">
            {{ $posts->links() }}
        </div>
    @endif
@endsection
