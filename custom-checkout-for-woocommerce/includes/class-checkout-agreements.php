<?php
// Zabezpieczenie przed bezpośrednim dostępem
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Checkout_Agreements {

    public function __construct() {
        add_action( 'woocommerce_review_order_before_submit', [ $this, 'add_agreement_fields' ], 9 );
        add_action( 'woocommerce_checkout_terms_and_conditions', [ $this, 'add_select_all_checkbox' ], 25 );
        add_action( 'woocommerce_checkout_process', [ $this, 'validate_agreements' ], 30 );
        add_action( 'woocommerce_checkout_create_order', [ $this, 'save_agreements' ], 10, 1 );
        
        // ZMIANA: Dodajemy nową funkcję do stopki strony
        add_action( 'wp_footer', [ $this, 'add_robust_agreements_script' ] );
    }

    /**
     * Dodaje pola zgód.
     */
    public function add_agreement_fields() {
        woocommerce_form_field('agreement_1', [
            'type' => 'checkbox', 'class' => ['form-row', 'validate-required'], 'input_class' => ['agreement-checkbox'], 'required' => true,
            'label' => 'Akceptuję, że faktura VAT zostanie wystawiona na dane podane w formularzu rejestracyjnym, bez możliwości wystawienia korekty. Dlatego prosimy upewnić się, że wprowadzone dane są prawidłowe.&nbsp;<span class="required">*</span>',
        ]);
        woocommerce_form_field('agreement_2', [
            'type' => 'checkbox', 'class' => ['form-row'], 'input_class' => ['agreement-checkbox'],
            'label' => 'Wyrażam zgodę na przetwarzanie moich danych osobowych (imię, nazwisko, grupa zawodowa, adres e-mail) przez Evereth Publishing Sp. z o.o. w celu przesyłania informacji marketingowych dotyczących produktów wydawniczych i usług oferowanych przez Evereth Publishing Sp. z o.o. Zgoda może zostać przez Ciebie wycofana w każdej chwili.',
        ]);
        woocommerce_form_field('agreement_3', [
            'type' => 'checkbox', 'class' => ['form-row'], 'input_class' => ['agreement-checkbox'],
            'label' => 'Wyrażam zgodę na wykorzystanie mojego adresu e-mail w celu przesyłania informacji o produktach i usługach zaufanych partnerów Evereth Publishing Sp. z o.o., dzięki czemu będziemy mogli informować Cię o ofercie firm współpracujących z nami. Zgoda może zostać przez Ciebie wycofana w każdej chwili.',
        ]);
    }

    /**
     * Dodaje checkbox "Zaznacz wszystkie".
     */
    public function add_select_all_checkbox() {
        woocommerce_form_field('select_all_agreements', [
            'type' => 'checkbox', 'class' => ['form-row', 'select-all-agreements-row'], 'input_class' => ['select-all-agreements-checkbox'],
            'label' => 'Zaznacz wszystkie',
        ]);
    }

    /**
     * Waliduje wymagane zgody.
     */
    public function validate_agreements() {
        if (empty($_POST['agreement_1'])) {
            wc_add_notice('Musisz zaakceptować warunki dotyczące faktury VAT.', 'error');
        }
        if (empty($_POST['terms'])) {
            wc_add_notice('Proszę przeczytać i zaakceptować warunki i zasady, aby kontynuować zamówienie.', 'error');
        }
    }

    /**
     * Zapisuje status zgód do meta danych zamówienia.
     */
    public function save_agreements( $order ) {
        if (!empty($_POST['agreement_1'])) $order->update_meta_data('Zgoda (faktura VAT)', 'Tak');
        if (!empty($_POST['agreement_2'])) $order->update_meta_data('Zgoda (marketing Evereth)', 'Tak');
        if (!empty($_POST['agreement_3'])) $order->update_meta_data('Zgoda (marketing partnerzy)', 'Tak');
    }

    /**
     * ZMIANA: Dodaje odporny na AJAX skrypt JavaScript do obsługi zgód.
     */
    public function add_robust_agreements_script() {
        // Uruchamiamy skrypt tylko na stronie zamówienia
        if ( ! is_checkout() ) {
            return;
        }
        ?>
        <script type="text/javascript">
            jQuery(function($) {
                // Czekamy, aż cała strona, włącznie z AJAX, będzie gotowa
                $(document.body).on('init_checkout updated_checkout', function() {
                    const selectAllCheckbox = $('#select_all_agreements');
                    // Definiujemy, które checkboxy należą do grupy "wszystkie"
                    const agreementCheckboxes = $('input.agreement-checkbox, input[name="terms"]');

                    // Funkcja do synchronizacji stanu "Zaznacz wszystkie"
                    const syncSelectAllState = () => {
                        // Sprawdzamy, czy wszystkie checkboxy są zaznaczone
                        const allChecked = agreementCheckboxes.length === agreementCheckboxes.filter(':checked').length;
                        selectAllCheckbox.prop('checked', allChecked);
                    };

                    // 1. Logika dla kliknięcia w "Zaznacz wszystkie"
                    // Używamy .off().on() aby uniknąć wielokrotnego przypisywania zdarzenia
                    $(document.body).off('change', '#select_all_agreements').on('change', '#select_all_agreements', function() {
                        const isChecked = $(this).is(':checked');
                        agreementCheckboxes.prop('checked', isChecked).trigger('change');
                    });

                    // 2. Logika dla kliknięcia w pojedynczą zgodę
                    $(document.body).off('change', 'input.agreement-checkbox, input[name="terms"]').on('change', 'input.agreement-checkbox, input[name="terms"]', function() {
                        syncSelectAllState();
                    });

                    // 3. Ustaw stan początkowy
                    syncSelectAllState();
                });
            });
        </script>
        <?php
    }
}