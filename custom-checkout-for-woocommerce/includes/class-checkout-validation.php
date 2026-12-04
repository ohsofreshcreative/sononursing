<?php
// Zabezpieczenie przed bezpośrednim dostępem
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Checkout_Validation {
    
    public function __construct() {
        add_action('woocommerce_checkout_process', [ $this, 'validate_all_fields' ], 20);
    }
    
    public function validate_all_fields() {
        // Usuwanie domyślnych błędów dla pól billingowych, które obsługujemy ręcznie
        if ( function_exists('wc_clear_notices') ) {
            $all_notices = wc_get_notices('error');
            wc_clear_notices();
            foreach ($all_notices as $notice) {
                $message = is_array($notice) ? $notice['notice'] : $notice;
                if (strpos($message, 'rozliczeniowy') === false && strpos($message, 'fakturowania') === false) {
                    wc_add_notice(is_array($notice) ? $notice['notice'] : $notice, 'error');
                }
            }
        }
        
        $this->validate_billing_fields();
        $this->validate_participant_fields();
    }
	
    
    /**
     * Walidacja pól płatnika w zależności od wybranego typu faktury.
     */
    private function validate_billing_fields() {
        $is_business = isset($_POST['billing_is_business']) && $_POST['billing_is_business'] === 'yes';

        if ($is_business) {
            // Walidacja dla firmy
            if (empty($_POST['billing_company'])) {
                wc_add_notice('<strong>Nazwa firmy</strong> jest polem wymaganym.', 'error');
            }
            // ZMIANA: Walidacja pola NIP z wtyczki (billing_nip)
             if (empty($_POST['billing_nip'])) {
                wc_add_notice('<strong>NIP</strong> jest polem wymaganym.', 'error');
            } elseif (strlen(preg_replace('/\D/', '', $_POST['billing_nip'])) !== 10) {
                wc_add_notice('<strong>NIP</strong> musi składać się z 10 cyfr.', 'error');
            }
        } else {
            // Walidacja dla osoby prywatnej
            if (empty($_POST['billing_first_name'])) {
                wc_add_notice('<strong>Imię</strong> (dane do faktury) jest polem wymaganym.', 'error');
            }
            if (empty($_POST['billing_last_name'])) {
                wc_add_notice('<strong>Nazwisko</strong> (dane do faktury) jest polem wymaganym.', 'error');
            }
        }
    }

    // ... funkcja validate_participant_fields bez zmian ...
    private function validate_participant_fields() {
        $participant_fields = [
            'participant_name'       => 'Imię uczestnika',
            'participant_surname'    => 'Nazwisko uczestnika',
            'participant_address'    => 'Ulica uczestnika',
            'participant_postcode'   => 'Kod pocztowy uczestnika',
            'participant_city'       => 'Miejscowość uczestnika',
            'participant_phone'      => 'Numer telefonu uczestnika',
            'participant_mail'       => 'Email uczestnika',
            'participant_stanowisko' => 'Stanowisko uczestnika',
            'participant_recepty'    => 'Uprawnienia do wystawiania recept',
            'participant_option_one' => 'Odpowiedź na pytanie o nr prawa wykonywania zawodu',
        ];

        foreach ($participant_fields as $key => $label) {
            if (empty($_POST[$key])) {
                wc_add_notice(sprintf('%s jest polem wymaganym.', '<strong>' . $label . '</strong>'), 'error');
            }
        }

        if (!empty($_POST['participant_option_one']) && $_POST['participant_option_one'] === 'yes') {
            if (empty($_POST['participant_option_two'])) {
                wc_add_notice('<strong>Nr prawa wykonywania zawodu</strong> jest polem wymaganym.', 'error');
            }
        }
    }
}