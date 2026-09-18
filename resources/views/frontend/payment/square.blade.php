@extends('layouts.main')

@section('content')

<div class="payment-wrapper">

    <div class="payment-card">

        <!-- ==========================================
             HEADER
        =========================================== -->

        <div class="payment-header">

            <div class="secure-icon">
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M7 10V8a5 5 0 0 1 10 0v2"></path>
                    <rect x="5" y="10" width="14" height="11" rx="2"></rect>
                    <path d="M12 14v3"></path>
                </svg>
            </div>

            <h2>Secure Checkout</h2>

            <p>
                Pay securely with Apple Pay, Google Pay, or your card.
            </p>

        </div>


        <!-- ==========================================
             AMOUNT
        =========================================== -->

        <div class="amount-box">

            <div class="amount-info">

                <span class="amount-label">
                    Amount to Pay
                </span>

                <span class="amount-subtitle">
                    Secure online payment
                </span>

            </div>

            <strong>
                ${{ number_format($order->total_amount, 2) }}
            </strong>

        </div>


        <!-- ==========================================
             EXPRESS CHECKOUT
        =========================================== -->

        <div
            id="wallet-section"
            class="wallet-section"
        >

            <div class="section-heading">

                <div class="heading-left">
                    <span class="heading-title">
                        Express Checkout
                    </span>

                    <span class="heading-subtitle">
                        Fast & secure
                    </span>
                </div>

                <span class="recommended-badge">
                    RECOMMENDED
                </span>

            </div>


            <div class="wallet-box">

                <!-- APPLE PAY -->

                <div
                    id="apple-pay-wrapper"
                    class="wallet-option apple-wallet"
                >

                    <button
                        type="button"
                        id="apple-pay-button"
                        class="apple-pay-button"
                        aria-label="Pay with Apple Pay"
                    ></button>

                </div>


                <!-- GOOGLE PAY -->

                <div
                    id="google-pay-wrapper"
                    class="wallet-option google-wallet"
                >

                    <div id="google-pay-button"></div>

                </div>

            </div>

        </div>


        <!-- ==========================================
             DIVIDER
        =========================================== -->

        <div
            id="wallet-divider"
            class="payment-divider"
        >
            <span>OR PAY WITH CARD</span>
        </div>


        <!-- ==========================================
             CARD PAYMENT
        =========================================== -->

        <div class="card-section">

            <div class="card-heading-row">

                <label
                    for="card-container"
                    class="payment-label"
                >
                    Card Details
                </label>

                <span class="card-secure-label">
                    🔒 Secure
                </span>

            </div>


            <div class="card-secure-note">
                Your card information is encrypted and securely processed.
            </div>


            <div id="card-container"></div>

        </div>


        <!-- ==========================================
             PAY BUTTON
        =========================================== -->

        <button
            id="pay-btn"
            type="button"
        >

            <span class="pay-button-text">
                Pay Now
            </span>

            <span class="pay-button-arrow">
                →
            </span>

        </button>


        <!-- ==========================================
             TRUST AREA
        =========================================== -->

        <div class="payment-trust">

            <div class="trust-item">
                <span class="trust-icon">🔒</span>
                <span>Secure Payment</span>
            </div>

            <div class="trust-item">
                <span class="trust-check">✓</span>
                <span>Encrypted Checkout</span>
            </div>

            <div class="trust-item">
                <span class="trust-check">✓</span>
                <span>Powered by Square</span>
            </div>

        </div>

    </div>

</div>

@endsection


@push('css')

<style>

/* =========================================================
   PAYMENT PAGE
========================================================= */

.payment-wrapper {

    width: 100%;
    min-height: 80vh;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 55px 20px;

    background:
        radial-gradient(
            circle at 10% 10%,
            rgba(37, 99, 235, 0.055),
            transparent 30%
        ),
        radial-gradient(
            circle at 90% 90%,
            rgba(15, 23, 42, 0.035),
            transparent 30%
        ),
        #f5f7fb;

    box-sizing: border-box;
}


/* =========================================================
   PAYMENT CARD
========================================================= */

.payment-card {

    width: 100%;
    max-width: 520px;

    padding: 34px;

    background: #ffffff;

    border: 1px solid #e5e7eb;

    border-radius: 20px;

    box-shadow:
        0 24px 70px rgba(15, 23, 42, 0.09),
        0 4px 15px rgba(15, 23, 42, 0.04);

    box-sizing: border-box;

}


/* =========================================================
   HEADER
========================================================= */

.payment-header {

    text-align: center;

    margin-bottom: 27px;

}


.secure-icon {

    width: 50px;
    height: 50px;

    margin: 0 auto 14px;

    display: flex;
    align-items: center;
    justify-content: center;

    background: #eff6ff;

    border: 1px solid #dbeafe;

    border-radius: 50%;

}


.secure-icon svg {

    width: 24px;
    height: 24px;

    fill: none;

    stroke: #2563eb;

    stroke-width: 1.8;

    stroke-linecap: round;
    stroke-linejoin: round;

}


.payment-header h2 {

    margin: 0;

    color: #111827;

    font-size: 28px;

    line-height: 1.2;

    font-weight: 700;

}


.payment-header p {

    max-width: 390px;

    margin: 9px auto 0;

    color: #6b7280;

    font-size: 13px;

    line-height: 1.6;

}


/* =========================================================
   AMOUNT BOX
========================================================= */

.amount-box {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    padding: 17px 18px;

    margin-bottom: 28px;

    background: #f8fafc;

    border: 1px solid #e5e7eb;

    border-radius: 13px;

    box-sizing: border-box;

}


.amount-info {

    display: flex;

    flex-direction: column;

    gap: 3px;

}


.amount-label {

    color: #374151;

    font-size: 14px;

    font-weight: 600;

}


.amount-subtitle {

    color: #9ca3af;

    font-size: 11px;

}


.amount-box strong {

    color: #1d4ed8;

    font-size: 21px;

    font-weight: 700;

}


/* =========================================================
   EXPRESS CHECKOUT
========================================================= */

.wallet-section {

    width: 100%;

    margin-bottom: 0;

}


.section-heading {

    width: 100%;

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 12px;

}


.heading-left {

    display: flex;

    align-items: center;

    gap: 9px;

}


.heading-title {

    color: #1f2937;

    font-size: 15px;

    font-weight: 700;

}


.heading-subtitle {

    color: #16a34a;

    font-size: 11px;

    font-weight: 500;

}


.recommended-badge {

    display: inline-flex;

    align-items: center;

    justify-content: center;

    padding: 5px 8px;

    color: #15803d;

    background: #f0fdf4;

    border: 1px solid #dcfce7;

    border-radius: 20px;

    font-size: 9px;

    font-weight: 700;

    letter-spacing: .3px;

}


/* =========================================================
   WALLET CONTAINER
========================================================= */

.wallet-box {

    width: 100%;

    display: flex;

    flex-direction: column;

    gap: 10px;

}


.wallet-option {

    width: 100%;

    box-sizing: border-box;

}


.apple-wallet {

    display: block;

}


.google-wallet {

    display: flex;

    align-items: center;

    justify-content: center;

    min-height: 48px;

}


/* =========================================================
   APPLE PAY BUTTON
========================================================= */

.apple-pay-button {
    width: 100%;
    height: 48px;

    display: block;

    border: none;
    border-radius: 7px;

    background: #000;

    cursor: pointer;

    -webkit-appearance: -apple-pay-button;
    -apple-pay-button-type: plain;
    -apple-pay-button-style: black;
}

.apple-pay-button:hover {
    opacity: .92;
}

.apple-pay-button:active {
    opacity: .8;
}

.apple-pay-button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

/* =========================================================
   GOOGLE PAY
========================================================= */

#google-pay-button {

    width: 100%;

    min-height: 48px;

}


#google-pay-button iframe {

    max-width: 100% !important;

}


#google-pay-button > div {

    max-width: 100% !important;

}


/* =========================================================
   DIVIDER
========================================================= */

.payment-divider {

    width: 100%;

    display: flex;

    align-items: center;

    gap: 13px;

    margin: 25px 0 23px;

    color: #9ca3af;

    font-size: 10px;

    font-weight: 700;

    letter-spacing: .5px;

}


.payment-divider::before,
.payment-divider::after {

    content: "";

    flex: 1;

    height: 1px;

    background: #e5e7eb;

}


.payment-divider span {

    white-space: nowrap;

}


/* =========================================================
   CARD SECTION
========================================================= */

.card-section {

    width: 100%;

    margin-bottom: 20px;

}


.card-heading-row {

    display: flex;

    align-items: center;

    justify-content: space-between;

    margin-bottom: 6px;

}


.payment-label {

    display: block;

    margin: 0;

    color: #1f2937;

    font-size: 15px;

    font-weight: 700;

}


.card-secure-label {

    color: #16a34a;

    font-size: 10px;

    font-weight: 600;

}


.card-secure-note {

    margin-bottom: 10px;

    color: #9ca3af;

    font-size: 11px;

    line-height: 1.5;

}


/* =========================================================
   SQUARE CARD CONTAINER
========================================================= */

#card-container {

    width: 100%;

    min-height: 90px;

    padding: 9px;

    background: #ffffff;

    border: 1px solid #d9dee7;

    border-radius: 12px;

    box-sizing: border-box;

    transition:
        border-color .2s ease,
        box-shadow .2s ease;

}


#card-container:focus-within {

    border-color: #93c5fd;

    box-shadow:
        0 0 0 3px rgba(37, 99, 235, .08);

}


/* =========================================================
   PAY BUTTON
========================================================= */

#pay-btn {

    width: 100%;

    height: 54px;

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 10px;

    padding: 0 20px;

    border: none;

    border-radius: 11px;

    background: #2563eb;

    color: #ffffff;

    font-size: 16px;

    font-weight: 700;

    cursor: pointer;

    box-shadow:
        0 6px 16px rgba(37, 99, 235, .20);

    transition:
        background .2s ease,
        transform .15s ease,
        box-shadow .2s ease;

}


#pay-btn:hover {

    background: #1d4ed8;

    box-shadow:
        0 8px 20px rgba(37, 99, 235, .25);

}


#pay-btn:active {

    transform: scale(.985);

}


.pay-button-arrow {

    font-size: 19px;

    line-height: 1;

}


/* =========================================================
   TRUST FOOTER
========================================================= */

.payment-trust {

    display: flex;

    align-items: center;

    justify-content: center;

    flex-wrap: wrap;

    gap: 10px 17px;

    margin-top: 19px;

    padding-top: 17px;

    border-top: 1px solid #f0f1f3;

}


.trust-item {

    display: flex;

    align-items: center;

    gap: 5px;

    color: #9ca3af;

    font-size: 10px;

    font-weight: 500;

}


.trust-icon {

    font-size: 9px;

}


.trust-check {

    width: 14px;
    height: 14px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    color: #16a34a;

    background: #f0fdf4;

    border-radius: 50%;

    font-size: 9px;

    font-weight: 700;

}


/* =========================================================
   HIDDEN WALLET STATES
========================================================= */

#apple-pay-wrapper.wallet-hidden,
#google-pay-wrapper.wallet-hidden {

    display: none !important;

}


#wallet-section.wallet-hidden {

    display: none !important;

}


#wallet-divider.wallet-hidden {

    display: none !important;

}


/* =========================================================
   MOBILE
========================================================= */

@media (max-width: 600px) {

    .payment-wrapper {

        min-height: auto;

        align-items: flex-start;

        padding: 25px 14px 40px;

    }


    .payment-card {

        padding: 25px 18px;

        border-radius: 17px;

    }


    .payment-header {

        margin-bottom: 23px;

    }


    .secure-icon {

        width: 46px;
        height: 46px;

    }


    .payment-header h2 {

        font-size: 24px;

    }


    .payment-header p {

        font-size: 12px;

    }


    .amount-box {

        padding: 15px;

        margin-bottom: 24px;

    }


    .amount-box strong {

        font-size: 19px;

    }


    .heading-left {

        gap: 6px;

    }


    .heading-title {

        font-size: 14px;

    }


    .heading-subtitle {

        display: none;

    }


    .recommended-badge {

        font-size: 8px;

    }


    .payment-trust {

        gap: 9px 12px;

    }


    .trust-item {

        font-size: 9px;

    }

}

</style>

@endpush


@push('js')

<script src="https://web.squarecdn.com/v1/square.js"></script>

<script>

async function initPayment() {

    console.log("=================================");
    console.log("SQUARE PAYMENT INITIALIZATION");
    console.log("=================================");

    try {

        const appId = "{{ env('SQUARE_APP_ID') }}";
        const locationId = "{{ env('SQUARE_LOCATION_ID') }}";

        const orderId = {{ $order->id }};

        const amount =
            "{{ number_format($order->total_amount, 2, '.', '') }}";


        console.log("App ID:", appId);
        console.log("Location ID:", locationId);
        console.log("Order ID:", orderId);
        console.log("Amount:", amount);


        /* ==========================================
           CHECK SQUARE
        ========================================== */

        if (!window.Square) {

            throw new Error(
                "Square Web Payments SDK failed to load."
            );

        }


        /* ==========================================
           CREATE PAYMENTS
        ========================================== */

        const payments =
            window.Square.payments(
                appId,
                locationId
            );


        /* ==========================================
           PAYMENT REQUEST
        ========================================== */

        const paymentRequest =
            payments.paymentRequest({

                countryCode: "US",

                currencyCode: "USD",

                total: {

                    amount: amount,

                    label: "Total"

                }

            });


        /* ==========================================
           CARD
        ========================================== */

        const card =
            await payments.card();

        await card.attach(
            "#card-container"
        );

        console.log(
            "CARD: initialized successfully"
        );


        /* ==========================================
           APPLE PAY
        ========================================== */

        let applePay = null;


        try {

            console.log(
                "APPLE PAY: initializing..."
            );


            applePay =
                await payments.applePay(
                    paymentRequest
                );


            console.log(
                "APPLE PAY: initialized successfully",
                applePay
            );


            /*
             * IMPORTANT:
             *
             * DO NOT call:
             *
             * applePay.attach()
             *
             * Apple Pay does not use attach().
             */


            const appleButton =
                document.getElementById(
                    "apple-pay-button"
                );


            if (!appleButton) {

                console.error(
                    "APPLE PAY: button not found"
                );

            } else {

                /*
                 * Keep the button visible.
                 */

                appleButton.style.display =
                    "block";


                /*
                 * Apple Pay click.
                 */

                appleButton.addEventListener(
                    "click",
                    async function(event) {

                        event.preventDefault();


                        console.log(
                            "APPLE PAY: button clicked"
                        );


                        try {

                            /*
                             * VERY IMPORTANT:
                             *
                             * tokenize() is called
                             * immediately from the
                             * click handler.
                             */

                            const result =
                                await applePay.tokenize();


                            console.log(
                                "APPLE PAY TOKEN RESULT:",
                                result
                            );


                            if (
                                result.status === "OK"
                            ) {

                                console.log(
                                    "APPLE PAY TOKEN:",
                                    result.token
                                );


                                await sendPaymentToServer(
                                    result.token
                                );

                            } else {

                                console.error(
                                    "APPLE PAY TOKENIZATION FAILED:",
                                    result.errors
                                );


                                alert(
                                    result.errors?.[0]?.message ||
                                    "Apple Pay payment could not be completed."
                                );

                            }

                        } catch(error) {

                            console.error(
                                "APPLE PAY ERROR:",
                                error
                            );


                            alert(
                                error.message ||
                                "Apple Pay payment failed."
                            );

                        }

                    }
                );

            }


        } catch(error) {

            /*
             * Apple Pay is genuinely unavailable.
             *
             * We hide ONLY the Apple Pay wrapper.
             */

            console.error(
                "APPLE PAY INITIALIZATION FAILED:",
                error
            );


            const appleWrapper =
                document.getElementById(
                    "apple-pay-wrapper"
                );


            if (appleWrapper) {

                appleWrapper.classList.add(
                    "wallet-unavailable"
                );

            }

        }


        /* ==========================================
           GOOGLE PAY
        ========================================== */

        let googlePay = null;


        try {

            console.log(
                "GOOGLE PAY: initializing..."
            );


            googlePay =
                await payments.googlePay(
                    paymentRequest
                );


            const googleContainer =
                document.getElementById(
                    "google-pay-button"
                );


            if (!googleContainer) {

                throw new Error(
                    "Google Pay container not found."
                );

            }


            await googlePay.attach(
                "#google-pay-button",
                {
                    buttonType: "long",
                    buttonColor: "black"
                }
            );


            console.log(
                "GOOGLE PAY: initialized successfully"
            );


            googleContainer.addEventListener(
                "click",
                async function() {

                    console.log(
                        "GOOGLE PAY: button clicked"
                    );


                    try {

                        const result =
                            await googlePay.tokenize();


                        console.log(
                            "GOOGLE PAY TOKEN RESULT:",
                            result
                        );


                        if (
                            result.status === "OK"
                        ) {

                            await sendPaymentToServer(
                                result.token
                            );

                        } else {

                            console.error(
                                "GOOGLE PAY TOKENIZATION FAILED:",
                                result.errors
                            );


                            alert(
                                result.errors?.[0]?.message ||
                                "Google Pay payment failed."
                            );

                        }

                    } catch(error) {

                        console.error(
                            "GOOGLE PAY ERROR:",
                            error
                        );


                        alert(
                            error.message ||
                            "Google Pay payment failed."
                        );

                    }

                }
            );


        } catch(error) {

            console.error(
                "GOOGLE PAY INITIALIZATION FAILED:",
                error
            );


            const googleWrapper =
                document.getElementById(
                    "google-pay-wrapper"
                );


            if (googleWrapper) {

                googleWrapper.classList.add(
                    "wallet-unavailable"
                );

            }

        }


        /* ==========================================
           CARD PAYMENT
        ========================================== */

        const payButton =
            document.getElementById(
                "pay-btn"
            );


        payButton.addEventListener(
            "click",
            async function() {

                try {

                    console.log(
                        "CARD: tokenize started"
                    );


                    payButton.disabled = true;


                    const result =
                        await card.tokenize();


                    console.log(
                        "CARD TOKEN RESULT:",
                        result
                    );


                    if (
                        result.status === "OK"
                    ) {

                        await sendPaymentToServer(
                            result.token
                        );

                    } else {

                        console.error(
                            "CARD TOKENIZATION FAILED:",
                            result.errors
                        );


                        alert(
                            result.errors?.[0]?.message ||
                            "Card information is invalid."
                        );


                        payButton.disabled = false;

                    }

                } catch(error) {

                    console.error(
                        "CARD ERROR:",
                        error
                    );


                    alert(
                        error.message ||
                        "Card payment failed."
                    );


                    payButton.disabled = false;

                }

            }
        );


        /* ==========================================
           SEND PAYMENT TO LARAVEL
        ========================================== */

        async function sendPaymentToServer(token) {

            console.log(
                "Sending payment token to Laravel..."
            );


            try {

                const response =
                    await fetch(
                        "{{ route('square.process') }}",
                        {

                            method: "POST",

                            headers: {

                                "Content-Type":
                                    "application/json",

                                "Accept":
                                    "application/json",

                                "X-CSRF-TOKEN":
                                    "{{ csrf_token() }}"

                            },

                            body: JSON.stringify({

                                token: token,

                                order_id: orderId

                            })

                        }
                    );


                console.log(
                    "Server HTTP status:",
                    response.status
                );


                const data =
                    await response.json();


                console.log(
                    "Laravel payment response:",
                    data
                );


                if (data.success) {

                    window.location.href =
                        data.redirect;

                } else {

                    throw new Error(
                        data.message ||
                        "Payment failed."
                    );

                }

            } catch(error) {

                console.error(
                    "SERVER PAYMENT ERROR:",
                    error
                );


                alert(
                    error.message ||
                    "Unable to complete payment."
                );

            }

        }


        console.log(
            "================================="
        );

        console.log(
            "PAYMENT METHODS INITIALIZED"
        );

        console.log(
            "================================="
        );


    } catch(error) {

        console.error(
            "SQUARE INITIALIZATION ERROR:",
            error
        );


        alert(
            error.message ||
            "Unable to initialize payment system."
        );

    }

}


/* ==========================================
   START
========================================== */

document.addEventListener(
    "DOMContentLoaded",
    initPayment
);

</script>

@endpush