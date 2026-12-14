@extends('backend.layout.master')

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __($pageTitle) }}</h1>
                <div class="section-header-button">
                    <a href="{{ route('admin.faq.index') }}" class="btn btn-primary">{{ __('Back') }}</a>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.faq.store') }}" method="post">
                                    @csrf
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label>{{ __('Category') }}</label>
                                            <select name="faq_category_id" class="form-control">
                                                <option value="">{{ __('Select Category') }}</option>
                                                @foreach ($categories as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old('faq_category_id') == $category->id ? 'selected' : '' }}>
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
                                            <label>{{ __('Question') }} <span class="text-danger">*</span></label>
                                            <input type="text" name="question" class="form-control"
                                                value="{{ old('question') }}" required>
                                        </div>

                                        <div class="form-group col-md-12">
                                            <label>{{ __('Answer') }} <span class="text-danger">*</span></label>
                                            <textarea name="answer" rows="5" class="form-control" required>{{ old('answer') }}</textarea>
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
