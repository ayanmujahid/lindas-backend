@extends('layouts.main')

@section('content')

<section class="collection-banner text-center py-10 bg-black text-white">
    <h2 class="text-3xl font-bold tracking-widest">FAQs</h2>
    <p class="text-sm text-gray-300 mt-2">Home / Faqs</p>
</section>

<section class="bg-black text-white py-16 px-4">
    <div class="max-w-3xl mx-auto space-y-4">

        <!-- FAQ Item 1 -->
        <div class="faq-item border border-gray-700 rounded-lg">
            <button class="faq-question w-full text-left px-4 py-4 font-semibold flex justify-between items-center">
                <span>WHAT IS THE DIFFERENCE BETWEEN HIGHEST-QUALITY &HIGH-QUALITY &MID-QUALITY ?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer hidden px-4 pb-4 text-gray-300">
                <p><strong>HIGHEST-QUALITY:</strong> Made of Authentic ,Quality appears to be virtually identical to original</p>
                <p><strong>HIGH-QUALITY:</strong> Made OF Genuine leather,  has correct logo ,hardware is accurate and has good weight.</p>
                <p class="mt-2"><strong>MID-QUALITY:</strong> Made Of Synthetic Leather</p>
            </div>
        </div>

        <!-- FAQ Item 2 -->
        <div class="faq-item border border-gray-700 rounded-lg">
            <button class="faq-question w-full text-left px-4 py-4 font-semibold flex justify-between items-center">
                <span>How long is the shipping?</span>
                <span class="faq-icon">+</span>
            </button>
            <div class="faq-answer hidden px-4 pb-4 text-gray-300">
                <p>All Sales items  are in stock: Delivery :3–7 days.</p>
                <p class="mt-2">Rest Items are Preorder : Delivery :12–15 days</p>
            </div>
        </div>

    </div>
</section>

@endsection


@push('js')
<script>
document.addEventListener("DOMContentLoaded", function () {
    const items = document.querySelectorAll(".faq-item");

    items.forEach(item => {
        const button = item.querySelector(".faq-question");
        const answer = item.querySelector(".faq-answer");
        const icon = item.querySelector(".faq-icon");

        button.addEventListener("click", () => {
            const isOpen = !answer.classList.contains("hidden");

            // close all
            document.querySelectorAll(".faq-answer").forEach(el => el.classList.add("hidden"));
            document.querySelectorAll(".faq-icon").forEach(el => el.textContent = "+");

            // toggle current
            if (!isOpen) {
                answer.classList.remove("hidden");
                icon.textContent = "−";
            }
        });
    });
});
</script>
@endpush