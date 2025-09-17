@extends('layouts.app')

@section('title', 'Edit Post')

@section('content')
<div class="container py-5">

    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-8">

            {{-- ✅ Stylish Card --}}
            <div class="card edit-card border-0 shadow-lg rounded-4 overflow-hidden">
                
                {{-- ✅ Header --}}
                <div class="card-header text-center header-black py-4">
                    <h3 class="mb-0 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i> Edit Post
                    </h3>
                </div>

                {{-- ✅ Body --}}
                <div class="card-body p-5 bg-white">
                    <form method="POST" action="{{ route('posts.update', $post->id) }}">
                        @csrf
                        @method('PUT')

                        {{-- Title --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2">Title</label>
                            <input type="text" 
                                   name="title" 
                                   value="{{ old('title', $post->title) }}" 
                                   class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 py-3" 
                                   placeholder="Enter your post title..."
                                   required>
                            @error('title') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        {{-- Category --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2">Category</label>
                            <select name="category" class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 py-3" required>
                                <option value="">-- Select Category --</option>
                                <option value="Technology" {{ old('category', $post->category) == 'Technology' ? 'selected' : '' }}>Technology</option>
                                <option value="Lifestyle" {{ old('category', $post->category) == 'Lifestyle' ? 'selected' : '' }}>Lifestyle</option>
                                <option value="Business" {{ old('category', $post->category) == 'Business' ? 'selected' : '' }}>Business</option>
                                <option value="Education" {{ old('category', $post->category) == 'Education' ? 'selected' : '' }}>Education</option>
                                <option value="Health" {{ old('category', $post->category) == 'Health' ? 'selected' : '' }}>Health</option>
                                <option value="Travel" {{ old('category', $post->category) == 'Travel' ? 'selected' : '' }}>Travel</option>
                            </select>
                            @error('category') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        {{-- Status --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2">Status</label>
                            <select name="status" class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 py-3" required>
                                <option value="draft" {{ old('status', $post->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                <option value="published" {{ old('status', $post->status) == 'published' ? 'selected' : '' }}>Published</option>
                            </select>
                            @error('status') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        {{-- Tags --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2">Tags</label>
                            <input type="text" 
                                   name="tags" 
                                   value="{{ old('tags', $post->tags) }}" 
                                   class="form-control form-control-lg rounded-pill shadow-sm border-0 px-4 py-3" 
                                   placeholder="Enter tags separated by commas">
                            <small class="text-muted">Separate tags with commas</small>
                            @error('tags') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        {{-- Body (CKEditor with Upload) --}}
                        <div class="form-group mb-4">
                            <label class="fw-semibold mb-2">Body</label>
                            <textarea name="body" id="editor" rows="6" class="form-control shadow-sm rounded-3" required>
                                {{ old('body', $post->body) }}
                            </textarea>
                            @error('body') 
                                <small class="text-danger">{{ $message }}</small> 
                            @enderror
                        </div>

                        {{-- Buttons --}}
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('dashboard') }}" 
                               class="btn btn-outline-dark rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-arrow-left me-1"></i> Cancel
                            </a>
                            <button type="submit" 
                                    class="btn btn-gradient rounded-pill px-4 py-2 shadow-sm">
                                <i class="bi bi-save me-1"></i> Update Post
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>

</div>

{{-- ✅ CKEditor Script with Upload Adapter --}}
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
                    if (data.url) resolve({ default: data.url });
                    else reject('Upload failed');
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

    document.addEventListener("DOMContentLoaded", function() {
        ClassicEditor
            .create(document.querySelector('#editor'), {
                extraPlugins: [ MyCustomUploadAdapterPlugin ],
            })
            .catch(error => { console.error(error); });
    });
</script>

{{-- ✅ Custom CSS --}}
@push('styles')
<style>
    /* Card Styling */
    .edit-card {
        backdrop-filter: blur(12px);
        background: rgba(255, 255, 255, 0.95);
        border-radius: 20px;
    }

    /* Header Black */
    .header-black {
        background: #f8f9fa;
        color: #000 !important;
        border-bottom: 1px solid #e0e0e0;
    }

    .header-black h3 {
        font-size: 1.6rem;
        color: #000 !important;
    }

    /* Gradient Button */
    .btn-gradient {
        background: linear-gradient(90deg, #667eea 0%, #764ba2 100%);
        color: #fff;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-gradient:hover {
        opacity: 0.9;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(118, 75, 162, 0.4);
    }

    /* Inputs */
    .form-control-lg {
        font-size: 1rem;
    }
    .form-control:focus {
        border: 2px solid #667eea !important;
        box-shadow: 0 0 8px rgba(102,126,234,0.4);
    }

    /* CKEditor Container */
    #editor {
        min-height: 250px;
        background: #fff;
        border-radius: 10px;
        padding: 12px;
    }
</style>
@endpush
@endsection
