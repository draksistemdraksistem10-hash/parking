<!-- Bagian Akhir Footer / Payment Icons -->
<div class="container mx-auto px-4 py-6">
        <div class="flex flex-wrap items-center justify-between">
            <div class="w-full lg:w-1/4 text-center lg:text-right">
                <img src="{{ asset('temlanding/assets/images/social_icons/paypal.svg') }}" alt="PayPal" class="inline-block h-8 mr-2">
                <img src="{{ asset('temlanding/assets/images/social_icons/stripe.svg') }}" alt="Stripe" class="inline-block h-8 mr-2">
                <img src="{{ asset('temlanding/assets/images/social_icons/visa.svg') }}" alt="Visa" class="inline-block h-8">
            </div>
        </div>
    </div>
</footer>

<!-- Script JS dengan helper asset() dan awalan temlanding/ -->
<script src="{{ asset('temlanding/node_modules/swiper/swiper-bundle.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<script src="{{ asset('temlanding/assets/js/script.js') }}"></script>