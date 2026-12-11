<div class="faq-list" style="max-width: 900px; margin: 0 auto;">
    @foreach($faqs as $faq)
    <div class="faq-item">
        <button class="faq-question" onclick="toggleFaq(this)">
            <span>{{ $faq['q'] }}</span>
            <span class="faq-icon">+</span>
        </button>
        <div class="faq-answer">
            <p>{{ $faq['a'] }}</p>
        </div>
    </div>
    @endforeach
</div>
