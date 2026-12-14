@extends('backend.layout.master')

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __($pageTitle) }}</h1>
                <div class="section-header-button">
                    <a href="{{ route('admin.blog.post.index') }}" class="btn btn-primary">{{ __('Back') }}</a>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.blog.post.store') }}" method="post"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Title') }} <span class="text-danger">*</span></label>
                                            <input type="text" name="title" class="form-control"
                                                value="{{ old('title') }}" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>{{ __('Slug') }} <span class="text-danger">*</span></label>
                                            <input type="text" name="slug" class="form-control"
                                                value="{{ old('slug') }}" required>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>{{ __('Category') }}</label>
                                            <select name="blog_category_id" class="form-control">
                                                <option value="">{{ __('Select Category') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old('blog_category_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label>{{ __('Status') }}</label>
                                            <select name="status" class="form-control">
                                                <option value="1">{{ __('Active') }}</option>
                                                <option value="0">{{ __('Inactive') }}</option>
                                            </select>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>{{ __('Image') }}</label>
                                            <input type="file" name="image" class="form-control">
                                            <small class="text-muted">{{ __('Image Must be') }} 1200x800
                                                {{ __('Pixel Only.') }}</small>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>{{ __('Short Description') }}</label>
                                            <textarea name="short_description" rows="3" class="form-control">{{ old('short_description') }}</textarea>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>{{ __('Description') }} <span class="text-danger">*</span></label>
                                            <textarea name="description" class="form-control summernote">{{ old('description') }}</textarea>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <button type="submit"
                                                class="btn btn-primary">{{ __('Submit') }}</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('.summernote').summernote();
        })
    </script>
@endpush
