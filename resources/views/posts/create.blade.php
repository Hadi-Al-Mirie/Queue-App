@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
    <div class="container-fluid">
        <div class="row">
            @hasSection('sidebar')
                @yield('sidebar')
            @endif

            <div class="col-12 col-lg-10 col-xl-9 mx-auto">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h1 class="h3 mb-0">
                        <i class="bi bi-journal-plus me-2"></i>Create Post
                    </h1>
                    <a href="{{ route('posts.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i> Back to posts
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

                <div class="card shadow-sm bg-light">
                    <div class="card-body p-4">
                        <form action="{{ route('posts.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" id="title" name="title"
                                    class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}"
                                    required maxlength="150" placeholder="Enter a concise, descriptive title" autofocus>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @else
                                    <div class="form-text">Keep it short and clear. Max 150 characters.</div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="body" class="form-label">Body <span class="text-danger">*</span></label>
                                <textarea id="body" name="body" rows="8" class="form-control @error('body') is-invalid @enderror" required
                                    placeholder="Write your post content here...">{{ old('body') }}</textarea>
                                @error('body')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="mb-4">
                                <label for="image" class="form-label">Image (optional)</label>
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
                                <div class="mt-3 d-none" id="imagePreviewWrap">
                                    <img id="imagePreview" class="img-fluid w-50 d-block rounded border mx-auto mb-4 mt-3"
                                        style="height:auto; max-height:50vh;" alt="Selected image preview">
                                </div>
                            </div>

                            <div class="mt-5 d-flex align-items-center gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send me-1"></i> Publish
                                </button>
                                <a href="{{ route('posts.index') }}" class="btn btn-secondary ms-auto">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="small text-muted mt-3">
                    <i class="bi bi-shield-lock me-1"></i>
                    Only verified users can create posts (enforced in middleware / controller).
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('image')?.addEventListener('change', function(e) {
            const [file] = e.target.files || [];
            const wrap = document.getElementById('imagePreviewWrap');
            const img = document.getElementById('imagePreview');
            if (!file) {
                wrap?.classList.add('d-none');
                img.src = '';
                return;
            }
            const url = URL.createObjectURL(file);
            img.src = url;
            wrap?.classList.remove('d-none');
        });
    </script>
@endsection
