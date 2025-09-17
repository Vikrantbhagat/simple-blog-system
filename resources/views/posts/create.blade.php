@extends('layouts.app')

@section('title', 'Create Post')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                <div class="card-header text-white py-4"
                     style="background: linear-gradient(90deg, #4e73df, #1cc88a);">
                    <h3 class="mb-0 fw-bold"><i class="bi bi-pencil-square me-2"></i> Create New Post</h3>
                </div>

                <div class="card-body p-4 bg-light">
                    <form method="POST" action="{{ route('posts.store') }}">
                        @csrf

                        {{-- Title --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2"><i class="bi bi-type me-2"></i> Title</label>
                            <input type="text" name="title" class="form-control form-control-lg rounded-3 shadow-sm border-0"
                                   placeholder="Enter your post title..." required>
                            @error('title') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        {{-- Category Dropdown --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2"><i class="bi bi-tags me-2"></i> Category</label>
                            <select name="category" class="form-control form-control-lg rounded-3 shadow-sm border-0" required>
                                <option value="">-- Select Category --</option>
                                <option value="Technology">Technology</option>
                                <option value="Lifestyle">Lifestyle</option>
                                <option value="Business">Business</option>
                                <option value="Education">Education</option>
                                <option value="Health">Health</option>
                                <option value="Travel">Travel</option>
                            </select>
                            @error('category') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>


                        {{-- Status --}}
<div class="form-group mb-4">
    <label class="fw-semibold mb-2"><i class="bi bi-toggle2-on me-2"></i> Status</label>
    <select name="status" class="form-control form-control-lg rounded-3 shadow-sm border-0" required>
        <option value="draft">Draft</option>
        <option value="published">Published</option>
    </select>
    @error('status') <span class="text-danger small">{{ $message }}</span> @enderror
</div>


                        {{-- Tags Input --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2"><i class="bi bi-hash me-2"></i> Tags</label>
                            <input type="text" name="tags" class="form-control form-control-lg rounded-3 shadow-sm border-0"
                                   placeholder="Enter tags separated by commas (e.g. Laravel,PHP,Bootstrap)">
                            <small class="text-muted">Separate tags with commas</small>
                            @error('tags') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        {{-- Body with CKEditor --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2"><i class="bi bi-card-text me-2"></i> Body</label>
                            <textarea name="body" id="editor" class="form-control shadow-sm rounded-3 border-0"
                                      rows="6" placeholder="Write your post content..."></textarea>
                            @error('body') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="d-flex justify-content-between flex-wrap gap-2 mt-4">
                            <a href="{{ route('posts.index') }}" class="btn btn-outline-dark px-4 py-2 rounded-3 fw-semibold">
                                <i class="bi bi-arrow-left-circle me-2"></i> Cancel
                            </a>
                            <button type="submit" class="btn btn-success px-4 py-2 rounded-3 fw-semibold shadow-sm">
                                <i class="bi bi-check-circle me-2"></i> Publish Post
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ✅ CKEditor with Upload Adapter --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
    class MyUploadAdapter {
        constructor(loader) {
            this.loader = loader;
        }
        upload() {
            return this.loader.file.then(file => new Promise((resolve, reject) => {
                let formData = new FormData();
                formData.append('upload', file);
                formData.append('_token', '{{ csrf_token() }}');

                fetch('{{ route("ckeditor.upload") }}', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.url) {
                        resolve({ default: data.url });
                    } else {
                        reject('Upload failed');
                    }
                })
                .catch(error => reject(error));
            }));
        }
        abort() {}
    }
    function MyCustomUploadAdapterPlugin(editor) {
        editor.plugins.get('FileRepository').createUploadAdapter = (loader) => {
            return new MyUploadAdapter(loader);
        };
    }
    ClassicEditor
        .create(document.querySelector('#editor'), {
            extraPlugins: [ MyCustomUploadAdapterPlugin ],
        })
        .catch(error => { console.error(error); });
</script>

@endsection
