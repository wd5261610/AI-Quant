@php
$content = content('faq.content');
$faqs = \App\Models\Faq::where('status', 1)->orderBy('faq_category_id')->get();
if ($faqs->isEmpty()) {
    $faqs = element('faq.element')->map(function ($item) {
        return (object) [
            'question' => @$item->data->question,
            'answer' => @$item->data->answer,
        ];
    });
}
@endphp

<section class="faq-section pt-120 pb-120 section-bg" style="background-image: url('{{ asset('asset/theme3/images/bg/bg3.jpg') }}')">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="section-top">
                    <h2 class="section-title">{{ @$content->data->title }}</h2>
                </div>
            </div>
        </div>

        <div class="row justify-content-center g-3">
            <div class="col-md-10">
                <div class="accordion" id="accordionExample">
                    @foreach ($faqs as $item)
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="heading-{{$loop->iteration}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                    data-bs-target="#collapse{{ $loop->iteration }}" aria-expanded="false"
                                    aria-controls="collapseSix">
                                    {{ @$item->question }}
                                </button>
                            </h2>
                            <div id="collapse{{ $loop->iteration }}" class="accordion-collapse collapse"
                                aria-labelledby="heading-{{$loop->iteration}}" data-bs-parent="#accordionExample">
                                <div class="accordion-body">
                                    <p> {{ @$item->answer }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
