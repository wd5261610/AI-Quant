@extends('backend.layout.master')

@section('content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __($pageTitle) }}</h1>
                <div class="section-header-button">
                    <a href="{{ route('admin.faq.create') }}" class="btn btn-primary">{{ __('Add New') }}</a>
                </div>
            </div>

            <div class="section-body">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <form action="" method="get" class="d-inline-flex">
                                    <select name="category" class="form-control mr-2" onchange="this.form.submit()">
                                        <option value="">{{ __('All') }}</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>{{ __('Sl') }}</th>
                                                <th>{{ __('Question') }}</th>
                                                <th>{{ __('Category') }}</th>
                                                <th>{{ __('Status') }}</th>
                                                <th>{{ __('Created At') }}</th>
                                                <th>{{ __('Action') }}</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($faqs as $key => $faq)
                                                <tr>
                                                    <td>{{ $key + $faqs->firstItem() }}</td>
                                                    <td>{{ $faq->question }}</td>
                                                    <td>{{ @$faq->category->name ?? __('N/A') }}</td>
                                                    <td>
                                                        @if ($faq->status)
                                                            <span class="badge badge-success">{{ __('Active') }}</span>
                                                        @else
                                                            <span class="badge badge-danger">{{ __('Inactive') }}</span>
                                                        @endif
                                                    </td>
                                                    <td>{{ $faq->created_at->format('d-m-Y') }}</td>
                                                    <td>
                                                        <a href="{{ route('admin.faq.edit', $faq) }}"
                                                            class="btn btn-primary btn-sm"><i class="fa fa-pen"></i></a>
                                                        <a href="" data-url="{{ route('admin.faq.delete', $faq) }}"
                                                            class="btn btn-danger btn-sm delete"><i
                                                                class="fa fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td class="text-center" colspan="100%">{{ __('No Data Found') }}
                                                    </td>
                                                </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @if ($faqs->hasPages())
                            {{ $faqs->links('backend.partial.paginate') }}
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </div>

    <div class="modal fade" tabindex="-1" role="dialog" id="delete">
        <div class="modal-dialog" role="document">
            <form action="" method="POST">
                @csrf
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('Delete') }}</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <p class="text-danger">{{ __('Are You Sure to Delete') }}?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary"
                            data-dismiss="modal">{{ __('Close') }}</button>
                        <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        $(function() {
            $('.delete').on('click', function(e) {
                e.preventDefault();
                const modal = $('#delete');
                modal.find('form').attr('action', $(this).data('url'));
                modal.modal('show');
            })
        })
    </script>
@endpush
