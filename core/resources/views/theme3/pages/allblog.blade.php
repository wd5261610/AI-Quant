@extends(template().'layout.master')
@push('name')
    <style>
        .card-footer {
            padding: 0.5rem, 0rem !important;
        }

        .blog-filter .btn {
            margin: 0 6px 10px 0;
        }
    </style>
@endpush
@section('content')
    <section class="page-banner">
        <div class="container">
            <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <h2 class="title text-white">{{ __($pageTitle) }}</h2>
                <ul class="page-breadcrumb justify-content-center mt-2">
                    <li><a href="{{ route('home') }}">{{ __('Home') }}</a></li>
                    <li>{{ __($pageTitle) }}</li>
                </ul>
            </div>
            </div>
        </div>
    </section>

    <section class="blog-section pt-100 pb-100">
        <div class="container">
            @if ($categories->count())
                <div class="blog-filter text-center mb-4">
                    <a href="{{ route('allblog') }}"
                        class="btn btn-sm {{ request('category') ? 'btn-border' : 'main-btn' }}">{{ __('All') }}</a>
                    @foreach ($categories as $category)
                        <a href="{{ route('allblog', ['category' => $category->slug]) }}"
                            class="btn btn-sm {{ request('category') == $category->slug ? 'main-btn' : 'btn-border' }}">
                            {{ $category->name }} ({{ $category->posts_count }})
                        </a>
                    @endforeach
                </div>
            @endif

            <div class="row gy-4">
                @forelse ($blogs as $blog)
                    @php
                        $comment = App\Models\Comment::where('blog_id', $blog->id)->count();
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <div class="blog-item">
                            <div class="blog-thumb">
                                <img src="{{ getFile('blog', @$blog->image) }}" alt="blog thumb">
                            </div>
                            <div class="blog-content">
                                <ul class="blog-meta mb-2">
                                    <li><i class="fas fa-clock"></i> {{ @$blog->created_at->diffforhumans() }}</li>
                                    <li><i class="fas fa-comment"></i> {{ $comment }} {{ __('comments') }}</li>
                                </ul>
                                <h4 class="blog-title"><a href="{{ route('blog', [$blog->id, $blog->slug]) }}">{{ $blog->title }}</a></h4>
                                <a href="{{ route('blog', [$blog->id, $blog->slug]) }}" class="blog-btn">
                                    <span>{{ __('Read More') }}</span>
                                    <i class="fas fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p>{{ __('No Data Found') }}</p>
                    </div>
                @endforelse
            </div>
            {{ $blogs->links('backend.partial.paginate') }}
        </div>
    </section>
@endsection
