<?php
// Zabezpieczenie przed bezpośrednim dostępem
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Checkout_Fields {

    public function __construct() {
        add_action( 'woocommerce_before_checkout_billing_form', [ $this, 'add_participant_fields' ], 5 );
        add_action( 'woocommerce_before_checkout_billing_form', [ $this, 'add_customer_type_selector' ], 15 );
        add_filter( 'woocommerce_billing_fields', [ $this, 'modify_billing_fields' ], 999 );
        add_action( 'woocommerce_checkout_create_order', [ $this, 'save_custom_fields' ], 10, 2 );
        add_action( 'woocommerce_after_checkout_billing_form', [ $this, 'add_hidden_business_field' ] );
        add_action( 'woocommerce_admin_order_data_after_billing_address', [ $this, 'display_nip_in_admin' ], 10, 1 );

        // NOWOŚĆ: Dodajemy skrypt JS do obsługi pola warunkowego
        add_action( 'wp_footer', [ $this, 'add_conditional_fields_script' ] );
    }

    // ... reszta funkcji aż do display_nip_in_admin bez zmian ...
    public function add_participant_fields( $checkout ) {
        echo '<div id="participant_details_wrapper" class="mb-8">';
        echo '<h5 class="text-white -mt-4">Dane uczestnika</h5>';
        echo '<div id="participant_fields">';

        $fields = [
            'participant_name'       => [ 'type' => 'text', 'class' => ['form-row-first'], 'label' => __('Imię'), 'required' => true ],
            'participant_surname'    => [ 'type' => 'text', 'class' => ['form-row-last'], 'label' => __('Nazwisko'), 'required' => true ],
            'participant_address'    => [ 'type' => 'text', 'class' => ['form-row-wide'], 'label' => __('Ulica'), 'required' => true ],
            'participant_postcode'   => [ 'type' => 'text', 'class' => ['form-row-first'], 'label' => __('Kod pocztowy'), 'required' => true, 'custom_attributes' => ['pattern' => '^\d{2}-\d{3}$', 'oninput' => "this.value = this.value.replace(/[^0-9-]/g, '').replace(/(\d{2})(\d{3})/, '$1-$2').substring(0, 6)", 'maxlength' => 6, 'placeholder' => 'XX-XXX'] ],
            'participant_city'       => [ 'type' => 'text', 'class' => ['form-row-last'], 'label' => __('Miejscowość'), 'required' => true ],
            'participant_phone'      => [ 'type' => 'tel', 'class' => ['form-row-wide'], 'label' => __('Numer telefonu'), 'required' => true, 'custom_attributes' => ['pattern' => '^\d{9}$', 'oninput' => "this.value = this.value.replace(/[^0-9]/g, '').substring(0, 9)", 'maxlength' => 9] ],
            'participant_mail'       => [ 'type' => 'email', 'class' => ['form-row-wide'], 'label' => __('Email'), 'required' => true, 'placeholder' => __('na ten adres zostanie przesłany certyfikat'), 'validate' => ['email'] ],
            'participant_stanowisko' => [ 'type' => 'text', 'class' => ['form-row-wide'], 'label' => __('Stanowisko'), 'required' => true ],
            'participant_recepty'    => [ 'type' => 'select', 'class' => ['form-row-wide'], 'label' => __('Uprawnienia do wystawiania recept'), 'required' => true, 'options' => ['' => __('Wybierz opcję...'), 'tak' => __('Tak'), 'nie' => __('Nie')] ],
            'participant_option_one' => [ 'type' => 'select', 'class' => ['form-row-wide'], 'label' => __('Czy posiadasz nr prawa wykonywania zawodu?'), 'required' => true, 'options' => ['' => __('Wybierz opcję...'), 'yes' => __('Tak'), 'no' => __('Nie')] ],
            'participant_option_two' => [ 'type' => 'text', 'class' => ['form-row-wide', 'hidden'], 'label' => __('Nr prawa wykonywania zawodu'), 'required' => false ],
        ];

        foreach ( $fields as $key => $args ) {
            woocommerce_form_field( $key, $args, $checkout->get_value( $key ) );
        }
        
        echo '</div></div>';
    }

    public function add_customer_type_selector() {
        echo '<div id="customer-type-buttons" class="mb-4">';
         echo '<button type="button" id="individual-btn" class="button active-btn">Chcę dostać fakturę imienną</button>';
        echo '<button type="button" id="business-btn" class="button">Chcę dostać fakturę VAT</button>';
        echo '</div>';
        
        echo '<div id="billing_details_header_wrapper">';
        echo '<h5 id="billing_details_header" class="text-white mt-10">Dane do faktury</h5>';
        echo '</div>';
    }

    public function modify_billing_fields( $fields ) {
        $fields['billing_postcode']['class'] = ['form-row-first'];
        $fields['billing_postcode']['custom_attributes'] = [ 'pattern' => '^\d{2}-\d{3}$', 'oninput' => "this.value = this.value.replace(/[^0-9-]/g, '').replace(/(\d{2})(\d{3})/, '$1-$2').substring(0, 6)", 'maxlength' => 6 ];
        $fields['billing_city']['class'] = ['form-row-last'];
        $fields['billing_phone']['custom_attributes'] = [ 'pattern' => '^\d{9}$', 'oninput' => "this.value = this.value.replace(/[^0-9]/g, '').substring(0, 9)", 'maxlength' => 9 ];

        $fields['billing_first_name']['required'] = false;
        $fields['billing_last_name']['required'] = false;

        if (isset($fields['billing_company'])) {
            $fields['billing_company']['required'] = false;
            $fields['billing_company']['class'] = ['form-row-first'];
            $fields['billing_company']['priority'] = 10;
        }
        
        if (isset($fields['billing_nip'])) {
            $fields['billing_nip']['required'] = false;
            $fields['billing_nip']['class'] = ['form-row-last'];
            $fields['billing_nip']['priority'] = 20;
        }

        return $fields;
    }

    public function add_hidden_business_field() {
        echo '<input type="hidden" name="billing_is_business" id="billing_is_business" value="no" />';
    }

    public function save_custom_fields( $order, $data ) {
        $billing_type = ( isset($data['billing_is_business']) && $data['billing_is_business'] === 'yes' ) ? 'Firma' : 'Osoba prywatna';
        $order->update_meta_data('Typ faktury', $billing_type);

        if ( ! empty( $data['billing_nip'] ) ) {
            $order->update_meta_data( 'NIP', sanitize_text_field( $data['billing_nip'] ) );
        }

        $fields_to_save = [
            'participant_name'       => 'Imię uczestnika',
            'participant_surname'    => 'Nazwisko uczestnika',
            'participant_address'    => 'Adres uczestnika',
            'participant_postcode'   => 'Kod pocztowy uczestnika',
            'participant_city'       => 'Miejscowość uczestnika',
            'participant_phone'      => 'Numer telefonu uczestnika',
            'participant_mail'       => 'E-mail uczestnika (do certyfikatu)',
            'participant_stanowisko' => 'Stanowisko uczestnika',
            'participant_recepty'    => 'Uprawnienia do wystawiania recept',
            'participant_option_one' => 'Czy posiadasz nr prawa wykonywania zawodu?',
            'participant_option_two' => 'Nr prawa wykonywania zawodu',
        ];

       foreach ( $fields_to_save as $key => $label ) {
            if ( isset( $_POST[ $key ] ) && $_POST[ $key ] !== '' ) {
                // Dla pola "Nr prawa wykonywania zawodu", zapisz tylko jeśli odpowiedź na pierwsze pytanie to 'yes'
                if ($key === 'participant_option_two' && (!isset($_POST['participant_option_one']) || $_POST['participant_option_one'] !== 'yes')) {
                    continue;
                }
                $order->update_meta_data(
                    $label,
                    sanitize_text_field( wp_unslash( $_POST[ $key ] ) )
                );
            }
        }
    }

    public function display_nip_in_admin( $order ) {
        $nip = $order->get_meta( '_billing_nip', true );
        if ( empty($nip) ) {
             $nip = $order->get_meta( 'NIP', true );
        }

        if ( ! empty( $nip ) ) {
            echo '<p><strong>' . __('NIP', 'woocommerce') . ':</strong> ' . esc_html( $nip ) . '</p>';
        }
    }
    
    /**
     * NOWOŚĆ: Dodaje kod JavaScript do obsługi pola warunkowego.
     */
    public function add_conditional_fields_script() {
        // Uruchamiaj tylko na stronie zamówienia
        if ( ! is_checkout() ) {
            return;
        }
        ?>
        <script type="text/javascript">
            document.addEventListener('DOMContentLoaded', function() {
                
                // Definiujemy elementy, z którymi będziemy pracować
                const optionOneSelect = document.getElementById('participant_option_one');
                const optionTwoField = document.getElementById('participant_option_two_field'); // Pole <p> otaczające input

                // Sprawdzamy, czy oba elementy istnieją na stronie
                if (!optionOneSelect || !optionTwoField) {
                    return;
                }

                // Funkcja, która pokazuje lub ukrywa pole na podstawie wyboru
                function toggleOptionTwoField() {
                    if (optionOneSelect.value === 'yes') {
                        optionTwoField.style.display = 'block'; // Pokaż pole
                        optionTwoField.classList.remove('hidden');
                    } else {
                        optionTwoField.style.display = 'none'; // Ukryj pole
                        optionTwoField.classList.add('hidden');
                    }
                }

                // Uruchom funkcję przy załadowaniu strony, aby ustawić prawidłowy stan początkowy
                toggleOptionTwoField();

                // Dodaj nasłuchiwanie na zmianę wartości w polu select
                optionOneSelect.addEventListener('change', toggleOptionTwoField);
            });
        </script>
        <?php
    }
}