@props(['question', 'answer'])

<div class="faq-item" data-faq-item>
    <button class="faq-question" type="button" data-faq-toggle>
        {{ $question }}
        <i data-lucide="chevron-down" style="width:18px;height:18px"></i>
    </button>
    <div class="faq-answer">{{ $answer }}</div>
</div>
