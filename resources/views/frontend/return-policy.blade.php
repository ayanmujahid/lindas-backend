@extends('layouts.main')

@section('content')

<section class="collection-banner text-center py-10 bg-black text-white">
    <h2 class="text-3xl font-bold tracking-widest">Return Policy</h2>
    <p class="text-sm text-gray-300 mt-2">Home / Return Policy</p>
</section>

<section class="bg-black text-white py-16 px-4">
    <div class="max-w-3xl mx-auto">

    <h1 class="text-3xl md:text-4xl font-bold tracking-wide text-center">
        Return Policy
    </h1>

    <div class="mt-10 text-gray-300 text-base md:text-lg leading-relaxed space-y-8">

        <!-- Return Eligibility -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                1. RETURN ELIGIBILITY
            </h2>

            <p>
                We accept returns within <span class="text-white font-semibold">15 DAYS OF DELIVERY</span>.
            </p>

            <p class="mt-3">
                To be eligible for a return, items must:
            </p>

            <ul class="list-disc pl-6 mt-2 space-y-1">
                <li>Be unused</li>
                <li>Be in original condition</li>
                <li>Include original packaging</li>
            </ul>

            <p class="mt-3">
                Proof of purchase is required for all return requests.
            </p>
        </div>

        <!-- Non-Returnable Items -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                2. NON-RETURNABLE ITEMS
            </h2>

            <p>
                The following items are <span class="text-white font-semibold">NOT ELIGIBLE FOR RETURN</span>:
            </p>

            <ul class="list-disc pl-6 mt-2 space-y-1">
                <li>Used or damaged items not caused by shipping</li>
                <li>Items without original packaging</li>
                <li>Final sale items</li>
            </ul>
        </div>

        <!-- Damaged or Incorrect Items -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                3. DAMAGED OR INCORRECT ITEMS
            </h2>

            <p>
                If your item arrives <span class="text-white font-semibold">DAMAGED, DEFECTIVE, OR INCORRECT</span>,
                please contact us within <span class="text-white font-semibold">3 DAYS OF DELIVERY</span>.
            </p>

            <p class="mt-3">
                Please provide:
            </p>

            <ul class="list-disc pl-6 mt-2 space-y-1">
                <li>Photos of the product</li>
                <li>Your order number</li>
                <li>A brief description of the issue</li>
            </ul>

            <p class="mt-3">
                After reviewing your request, we may offer a
                <span class="text-white font-semibold">REPLACEMENT OR REFUND</span>,
                depending on the situation.
            </p>
        </div>

        <!-- Return Process -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                4. RETURN PROCESS
            </h2>

            <p>
                To start a return request, please contact us at:
            </p>

            <p class="mt-3">
                <span class="text-white font-semibold">Email:</span>
                Loveoffashionny@gmail.com
            </p>

            <p class="mt-3">
                Please include the following information:
            </p>

            <ul class="list-disc pl-6 mt-2 space-y-1">
                <li>Order number</li>
                <li>Reason for return</li>
                <li>Photos, if applicable</li>
            </ul>

            <p class="mt-3">
                Return requests must be reviewed and approved before the item is sent back.
            </p>

            <p class="mt-3">
                Approved returns are handled by mail. Please do not send any item back before
                receiving return instructions from <span class="text-white font-semibold">Love of Fashion Boutique</span>.
            </p>
        </div>

        <!-- Return Shipping -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                5. RETURN SHIPPING
            </h2>

            <p>
                Customers are responsible for <span class="text-white font-semibold">RETURN SHIPPING COSTS</span>,
                unless the return is due to our error.
            </p>

            <p class="mt-3">
                Examples of our error include:
            </p>

            <ul class="list-disc pl-6 mt-2 space-y-1">
                <li>Wrong item sent</li>
            </ul>

            <p class="mt-3">
                If the return is approved, we will provide return instructions by email.
            </p>
        </div>

        <!-- Refunds -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                6. REFUNDS
            </h2>

            <p>
                Refunds are processed within
                <span class="text-white font-semibold">3-7 BUSINESS DAYS</span>
                after the return is approved and inspected.
            </p>

            <p class="mt-3">
                Refunds will be issued to the
                <span class="text-white font-semibold">ORIGINAL PAYMENT METHOD</span>
                used at checkout.
            </p>

            <p class="mt-3">
                Please note that your bank or payment provider may take additional time
                to post the refund to your account.
            </p>
        </div>

        <!-- Restocking Fee -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                7. RESTOCKING FEE
            </h2>

            <p>
                A <span class="text-white font-semibold">RESTOCKING FEE</span>
                is charged for approved returns.
            </p>
        </div>

        <!-- Exchanges -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                8. EXCHANGES
            </h2>

            <p>
                We do not process direct exchanges for preference-based returns.
            </p>

            <p class="mt-3">
                If you want a different item, please request a return first.
                After the return is approved, you may place a new order.
            </p>

            <p class="mt-3">
                If the item is damaged, defective, or incorrect, we may offer a
                replacement depending on the situation.
            </p>
        </div>

        <!-- Cancellations -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                9. CANCELLATIONS
            </h2>

            <p>
                Orders can be canceled within
                <span class="text-white font-semibold">12 HOURS OF PURCHASE</span>.
            </p>

            <p class="mt-3">
                After this period, the order may already be processed and may not be
                eligible for cancellation.
            </p>
        </div>

        <!-- Contact Information -->
        <div>
            <h2 class="text-xl md:text-2xl font-bold text-white mb-3">
                10. CONTACT INFORMATION
            </h2>

            <p>
                For questions about returns, refunds, or cancellations, please contact us:
            </p>

            <ul class="list-disc pl-6 mt-3 space-y-2">
                <li>
                    <span class="text-white font-semibold">Email:</span>
                    Loveoffashionny@gmail.com
                </li>

                <li>
                    <span class="text-white font-semibold">WhatsApp:</span>
                    <a href="https://wa.me/13479626014"
                       target="_blank"
                       rel="noopener"
                       class="" style="color:#D4AF37 !important;">
                        347-962-6014
                    </a>
                </li>

                <li>
                    <span class="text-white font-semibold">Business Hours:</span>
                    Monday – Saturday, 9:00 AM – 9:00 PM
                </li>
            </ul>
        </div>

    </div>

</div>

</section>

@endsection
