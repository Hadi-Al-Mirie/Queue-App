@extends('layouts.app')

@section('title', 'Edit: ' . $post->title)

@section('content')
    <div class="container-fluid">
        <div class="row">
            @hasSection('sidebar')
                @yield('sidebar')
            @endif

            <div class="col-12 col-lg-10 col-xl-9 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0">
                        <i class="bi bi-pencil-square me-2"></i>Edit Post
                    </h1>
                    <a href="{{ route('posts.show', $post) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back to post
                    </a>
                </div>

                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-1"></i>{{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <div class="d-flex">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            <div>
                                <strong>There were some problems with your input.</strong>
                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('posts.update', $post) }}" method="POST" enctype="multipart/form-data"
                            novalidate>
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" id="title" name="title"
                                    class="form-control @error('title') is-invalid @enderror"
                                    value="{{ old('title', $post->title) }}" required maxlength="180"
                                    placeholder="Enter a concise, descriptive title" autofocus>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">Keep it short and clear. Max 180 characters.</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="body" class="form-label">Body <span class="text-danger">*</span></label>
                                <textarea id="body" name="body" rows="8" class="form-control @error('body') is-invalid @enderror" required
                                    placeholder="Write your post content here...">{{ old('body', $post->body) }}</textarea>
                                @error('body')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">Markdown is allowed if you handle it in the show view.</div>
                                @enderror
                            </div>

                            @php
                                $imageUrl =
                                    $post->image_url ??
                                    ($post->image_path
                                        ? \Illuminate\Support\Facades\Storage::url($post->image_path)
                                        : null);
                            @endphp

                            @if ($imageUrl)
                                <div class="mb-4 mt-3">
                                    <label class="form-label">Current image</label>
                                    <img src="{{ $imageUrl }}" alt="Current image for {{ $post->title }}"
                                        class="img-fluid w-50 d-block mx-auto rounded border"
                                        style="height:auto; max-height:50vh;">
                                    <div class="form-check form-switch mt-2 d-flex justify-content-center">
                                        <input class="form-check-input" type="checkbox" id="remove_image"
                                            name="remove_image" value="1">
                                        <label class="form-check-label ms-2" for="remove_image">
                                            Remove current image
                                        </label>
                                    </div>
                                </div>
                            @endif

                            <div class="mb-4">
                                <label for="image" class="form-label">Replace image (optional)</label>
                                <input class="form-control @error('image') is-invalid @enderror" type="file"
                                    id="image" name="image" accept="image/*">
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">
                                        <i class="bi bi-info-circle me-1"></i>JPG, PNG, or WEBP. Consider limiting to ~2MB
                                        server-side.
                                    </div>
                                @enderror

                                <div class="mt-3 d-none" id="newImagePreviewWrap">
                                    <img id="newImagePreview" class="img-fluid w-50 d-block mx-auto rounded border"
                                        style="height:auto; max-height:50vh;" alt="New image preview">
                                </div>
                            </div>

                            <div class="mt-4 d-flex align-items-center gap-2">
                                <a href="{{ route('posts.show', $post) }}" class="btn btn-light">
                                    <i class="bi bi-arrow-left me-1"></i>Cancel
                                </a>

                                <button type="submit" class="btn btn-primary ms-auto">
                                    <i class="bi bi-check2-circle me-1"></i>Save changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    <i class="bi bi-clock-history me-1"></i>
                    Last updated {{ $post->updated_at?->diffForHumans() ?? '—' }}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const input = document.getElementById('image');
            const wrap = document.getElementById('newImagePreviewWrap');
            const img = document.getElementById('newImagePreview');
            const removeSwitch = document.getElementById('remove_image');
            if (!input) return;
            input.addEventListener('change', function(e) {
                const [file] = e.target.files || [];
                if (!file) {
                    wrap?.classList.add('d-none');
                    img.src = '';
                    return;
                }
                const url = URL.createObjectURL(file);
                img.src = url;
                wrap?.classList.remove('d-none');
                if (removeSwitch) removeSwitch.checked = false;
            });
            if (removeSwitch) {
                removeSwitch.addEventListener('change', function() {
                    if (this.checked && input) {
                        input.value = '';
                        wrap?.classList.add('d-none');
                        img.src = '';
                    }
                });
            }
        })();
    </script>
@endpush
