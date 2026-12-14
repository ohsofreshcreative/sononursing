{{--
Komunikat na stronie podziękowania. Nadpisuje woocommerce/checkout/order-received.php (v8.8.0)
przez generoi/sage-woocommerce. $order = false, gdy dane zamówienia są niedostępne.
--}}

<div class="thankyou-header">
	<h1 class="text-h3">Dziękujemy za rejestrację!</h1>
	@if ($order && $order->get_billing_email())
	<p class="woocommerce-notice woocommerce-notice--success woocommerce-thankyou-order-received">
		Potwierdzenie wysłaliśmy na adres <strong>{{ $order->get_billing_email() }}</strong>.
	</p>
	@endif
</div>
