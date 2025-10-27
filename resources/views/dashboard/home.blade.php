@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .card-soft {
            background-color: var(--bs-tertiary-bg);
        }

        .card-soft .card-header {
            background-color: transparent;
            border-bottom: 0;
        }

        .card-accent-primary {
            border-left: .35rem solid var(--bs-primary);
        }

        .card-accent-success {
            border-left: .35rem solid var(--bs-success);
        }

        .card-accent-info {
            border-left: .35rem solid var(--bs-info);
        }

        .card-accent-warning {
            border-left: .35rem solid var(--bs-warning);
        }

        .stat-badge {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
    </style>
@endpush

@section('content')
    <div class="d-flex align-items-center justify-content-between mb-3">
        <h1 class="h4 mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i> Dashboard</h1>
    </div>

    {{-- Metric cards --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-md-6 col-lg-6 mb-3">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-primary">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-secondary small">Users</div>
                            <div class="fs-4 fw-semibold">{{ number_format($totalUsers) }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-primary stat-badge">
                            <i class="bi bi-people"></i>
                        </span>
                    </div>
                    <div class="mt-3">
                        <div class="text-secondary small mb-1">Verified ({{ $verifiedRate }}%)</div>
                        <div class="progress" role="progressbar" aria-valuenow="{{ $verifiedRate }}" aria-valuemin="0"
                            aria-valuemax="100">
                            <div class="progress-bar" style="width: {{ $verifiedRate }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-lg-6 mb-3">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-success">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-secondary small">Posts</div>
                            <div class="fs-4 fw-semibold">{{ number_format($totalPosts) }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-success stat-badge">
                            <i class="bi bi-card-text"></i>
                        </span>
                    </div>
                    <div class="text-secondary small mt-2">
                        Today: <span class="fw-semibold text-body">{{ number_format($postsToday) }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-lg-6 mb-3">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-info">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-secondary small">Verified users</div>
                            <div class="fs-4 fw-semibold">{{ number_format($verifiedUsers) }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-info stat-badge">
                            <i class="bi bi-patch-check"></i>
                        </span>
                    </div>
                    <div class="text-secondary small mt-2">Email confirmed</div>
                </div>
            </div>
        </div>

        <div class="col-6 col-md-6 col-lg-6 mb-3">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-warning">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <div class="text-secondary small">Queue (pending)</div>
                            <div class="fs-4 fw-semibold">{{ number_format($jobsPending) }}</div>
                        </div>
                        <span class="badge rounded-pill text-bg-warning stat-badge">
                            <i class="bi bi-rocket-takeoff"></i>
                        </span>
                    </div>
                    <div class="text-secondary small mt-2">Database queue jobs</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Charts + Top authors --}}
    <div class="row g-3 mb-4">
        <div class="col-12 col-lg-8">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-primary">
                <div class="card-header bg-transparent">
                    <div class="fw-semibold"><i class="bi bi-graph-up-arrow me-2"></i>Posts (last 7 days)</div>
                </div>
                <div class="card-body">
                    <canvas id="postsLineChart" height="120"></canvas>
                </div>
            </div>
        </div>

        <div class="col-12 col-lg-4">
            <div class="card card-soft border-0 shadow-sm h-100 card-accent-info">
                <div class="card-header bg-transparent">
                    <div class="fw-semibold"><i class="bi bi-trophy me-2"></i>Top authors</div>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        @forelse($topAuthors as $author)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <div class="fw-semibold">
                                        {{ trim($author->first_name . ' ' . $author->last_name) ?: $author->email }}</div>
                                    <div class="small text-secondary">{{ $author->email }}</div>
                                </div>
                                <span class="badge text-bg-secondary">{{ $author->posts_count }} posts</span>
                            </li>
                        @empty
                            <li class="list-group-item text-secondary">No authors yet.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Latest posts --}}
    <div class="card card-soft border-0 shadow-sm">
        <div class="card-header bg-transparent">
            <div class="fw-semibold"><i class="bi bi-clock-history me-2"></i>Latest posts</div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width:50%">Title</th>
                            <th>Author</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($latestPosts as $post)
                            <tr>
                                <td class="text-truncate" style="max-width: 420px;">
                                    <a href="{{ route('posts.show', $post) }}"
                                        class="text-decoration-none">{{ $post->title }}</a>
                                    <div class="small text-secondary">{{ $post->summary }}</div>
                                </td>
                                <td>{{ $post->author?->full_name ?? ($post->author?->email ?? '—') }}</td>
                                <td class="text-secondary small">{{ $post->created_at->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-secondary">No posts yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const postsCtx = document.getElementById('postsLineChart');
        const postsChart = new Chart(postsCtx, {
            type: 'line',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Posts',
                    data: @json($series),
                    fill: false,
                    tension: 0.35,
                    pointRadius: 3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0
                        }
                    }
                }
            }
        });
    </script>

    @auth
        <script type="module">
            window.Echo.private(`user.{{ auth()->id() }}`)
                .listen('.dev.ping', (e) => {
                    console.log('DevPing →', e);
                    // TODO: show toast / increment bell
                });
        </script>
    @endauth
@endsection
