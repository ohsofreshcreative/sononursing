document.addEventListener('DOMContentLoaded', function() {
    // Pobieramy pola, którymi będziemy zarządzać.
    const individualFields = ['billing_first_name_field', 'billing_last_name_field'];
    const businessFields = ['billing_company_field', 'billing_nip_field'];
    
    // NOWOŚĆ: Lista ID wszystkich inputów w sekcji płatnika, które mają być czyszczone.
    const allBillingInputIds = [
        'billing_first_name', 'billing_last_name',
        'billing_company', 'billing_nip',
        'billing_address_1', 'billing_address_2',
        'billing_postcode', 'billing_city',
        'billing_phone', 'billing_email'
    ];

    const individualBtn = document.getElementById('individual-btn');
    const businessBtn = document.getElementById('business-btn');
    const isBusinessInput = document.getElementById('billing_is_business');
    const billingHeader = document.getElementById('billing_details_header');

    // Funkcja pomocnicza do ustawiania statusu pól (wymagane/opcjonalne)
    function setFieldsRequired(fieldIds, isRequired) {
        fieldIds.forEach(fieldId => {
            const fieldWrapper = document.getElementById(fieldId);
            if (fieldWrapper) {
                const label = fieldWrapper.querySelector('label');
                const abbr = label ? label.querySelector('abbr.required') : null;

                if (isRequired) {
                    fieldWrapper.classList.add('validate-required');
                    if (label && !abbr) {
                        const requiredSpan = document.createElement('abbr');
                        requiredSpan.className = 'required';
                        requiredSpan.title = 'wymagane';
                        requiredSpan.textContent = '*';
                        label.appendChild(requiredSpan);
                    }
                } else {
                    fieldWrapper.classList.remove('validate-required');
                    if (abbr) {
                        abbr.remove();
                    }
                }
            }
        });
    }

    /**
     * NOWOŚĆ: Funkcja czyszcząca wszystkie pola billingowe.
     */
    function clearAllBillingFields() {
        allBillingInputIds.forEach(id => {
            const input = document.getElementById(id);
            if (input) {
                input.value = '';
            }
        });
    }

    // Funkcja do przełączania widoczności pól
    function toggleFields(showBusiness) {
        // KROK 1: Zawsze czyść wszystkie pola billingowe przy przełączeniu.
        clearAllBillingFields();

        // KROK 2: Ukryj/pokaż i ustaw walidację dla pól osoby prywatnej
        individualFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) field.style.display = showBusiness ? 'none' : 'block';
        });
        setFieldsRequired(individualFields, !showBusiness);

        // KROK 3: Ukryj/pokaż i ustaw walidację dla pól firmy
        businessFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (field) field.style.display = showBusiness ? 'block' : 'none';
        });
        setFieldsRequired(businessFields, showBusiness);

        // KROK 4: Zaktualizuj ukryte pole, przyciski i nagłówek
        if (showBusiness) {
            isBusinessInput.value = 'yes';
            businessBtn.classList.add('active-btn');
            individualBtn.classList.remove('active-btn');
            billingHeader.textContent = 'Dane do faktury VAT';
        } else {
            isBusinessInput.value = 'no';
            individualBtn.classList.add('active-btn');
            businessBtn.classList.remove('active-btn');
            billingHeader.textContent = 'Dane do faktury imiennej';
            
            // KROK 5: Uzupełnij dane (po ich wyczyszczeniu), jeśli to faktura imienna
            updateBillingFromParticipant();
        }
    }
    
    // Funkcja do kopiowania danych z pól uczestnika do pól płatnika
    function updateBillingFromParticipant() {
        const participantName = document.getElementById('participant_name').value;
        const participantSurname = document.getElementById('participant_surname').value;
        document.getElementById('billing_first_name').value = participantName;
        document.getElementById('billing_last_name').value = participantSurname;
    }

    // Inicjalizacja - na starcie pokazujemy pola dla osoby prywatnej
    toggleFields(false);

    // Event Listeners dla przycisków
    individualBtn.addEventListener('click', () => toggleFields(false));
    businessBtn.addEventListener('click', () => toggleFields(true));
    
    // Dodajemy nasłuchiwanie na zmiany w polach uczestnika, aby aktualizować dane płatnika
    ['participant_name', 'participant_surname'].forEach(id => {
        const input = document.getElementById(id);
        if (input) {
            input.addEventListener('input', () => {
                // Aktualizuj tylko, gdy aktywny jest tryb "faktura imienna"
                if (isBusinessInput.value === 'no') {
                    updateBillingFromParticipant();
                }
            });
        }
    });
});