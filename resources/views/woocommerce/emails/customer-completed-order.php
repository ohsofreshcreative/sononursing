<?php
/**
 * Customer completed order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-completed-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates\Emails
 * @version 3.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php
// Inicjalizacja zmiennych na dane wydarzenia

$event_name = '';
$event_date = '';
$event_place = '';

// Pobierz produkty z zamówienia
$items = $order->get_items();

// Sprawdź, czy są produkty w zamówieniu
if ( ! empty( $items ) ) {
    // Pobierz pierwszy produkt z zamówienia
    $item = array_shift( $items );
    $product = $item->get_product();

    if ( $product ) {
        $event_name = $product->get_name();

        // Data i miejsce z grupy „Nagłówek” produktu (App\Fields\ProductFields) — pola tekstowe
        $g_product = get_field( 'g_product', $product->get_id() ) ?: [];
        $event_date = $g_product['date'] ?? '';
        $event_place = implode( ', ', array_filter( [ $g_product['place_name'] ?? '', $g_product['place_address'] ?? '' ] ) );
    }
}
?>

<p>Ta wiadomość jest generowana automatycznie, prosimy na nią nie odpowiadać</p>

<p>Dzień dobry,</p>

<p>potwierdzamy rejestrację na <?php echo esc_html( $event_name ?: 'warsztaty' ); ?><?php if ( $event_date ) : ?>, które odbędą się w dniu <?php echo esc_html( $event_date ); ?><?php endif; ?><?php if ( $event_place ) : ?> w <?php echo esc_html( $event_place ); ?><?php endif; ?>.</p>


<p>Status Twojej rejestracji na warsztaty został zmieniony na:

<span style="color:#36d100;">OPŁACONY</span></p>

<b>Dziękujemy, że będziesz z nami podczas warsztatów!</b><br>

<p>Więcej informacji o warsztatach znajdziesz tutaj:<br>
sononursing.pl<br><br>
Serdecznie pozdrawiamy<br>
Organizatorzy warsztatów</p>

<?php

/*
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additional content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email );
