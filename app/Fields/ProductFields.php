<?php

namespace App\Fields;

use App\Support\EventRegistration;
use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

class ProductFields extends Field
{
	public function fields(): array
	{
		$product = new FieldsBuilder('product_fields', [
			'title'    => 'Strona wydarzenia',
			'position' => 'normal',
		]);

		$product
			->setLocation('post_type', '==', 'product')
			->addTab('Rejestracja', ['placement' => 'top'])
			->addSelect('registration', [
				'label'         => 'Status rejestracji',
				'instructions'  => '„Rejestracja otwarta” pokazuje przycisk „Zarejestruj się” (produkt musi mieć cenę i być dostępny w magazynie). Pozostałe statusy wyświetlają tylko napis.',
				'choices'       => EventRegistration::choices(),
				'default_value' => EventRegistration::SOON,
				'allow_null'    => 0,
				'ui'            => 0,
			])
			->addTab('Nagłówek', ['placement' => 'top'])
			->addGroup('g_product', ['label' => ''])
				->addText('subtitle', [
					'label'         => 'Nadtytuł',
					'instructions'  => 'Linia nad nazwą wydarzenia, np. „FPA lokalnie”.',
					'default_value' => 'FPA lokalnie',
				])
				->addImage('image', [
					'label'         => 'Zdjęcie tła',
					'instructions'  => 'Gdy puste, użyty zostanie obrazek wyróżniający produktu.',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				])
				->addRepeater('certificates', [
					'label'        => 'Certyfikaty / logotypy w nagłówku',
					'layout'       => 'table',
					'button_label' => 'Dodaj logotyp',
				])
					->addImage('image', [
						'label'         => 'Logo',
						'return_format' => 'array',
						'preview_size'  => 'thumbnail',
					])
					->addLink('link', [
						'label'         => 'Link',
						'return_format' => 'array',
					])
				->endRepeater()
				->addText('place_name', ['label' => 'Miejsce — nazwa'])
				->addText('place_address', ['label' => 'Miejsce — adres'])
				->addText('date', ['label' => 'Data'])
				->addText('time', ['label' => 'Dzień i godziny', 'instructions' => 'np. Piątek, 9:00-16:30'])
				->addText('includes_header', [
					'label'         => 'Nagłówek listy',
					'default_value' => 'Udział w wydarzeniu obejmuje:',
				])
				->addRepeater('r_includes', [
					'label'        => 'Co obejmuje udział',
					'layout'       => 'table',
					'button_label' => 'Dodaj punkt',
				])
					->addText('text', ['label' => 'Punkt'])
				->endRepeater()
				->addFile('program', [
					'label'         => 'Program wydarzenia (PDF)',
					'instructions'  => 'Gdy puste, przyciski i linki do programu są ukryte (na stronie wydarzenia i w kalendarzu).',
					'return_format' => 'array',
					'library'       => 'all',
					'mime_types'    => 'pdf',
				])
			->endGroup()

			->addTab('Partnerzy', ['placement' => 'top'])
			->addMessage('Partnerzy', 'Logotypy wspólne dla wszystkich wydarzeń są w menu „Logotypy partnerów”. Tutaj dodajesz logotypy tylko dla tego wydarzenia. Jeśli nazwa grupy jest taka sama jak w opcjach globalnych (np. „Organizatorzy”), logotypy dopiszą się do tej grupy; inna nazwa tworzy nową grupę.')
			->addRepeater('r_partners', [
				'label'        => 'Dodatkowe grupy logotypów',
				'layout'       => 'block',
				'button_label' => 'Dodaj grupę',
			])
				->addText('title', ['label' => 'Nazwa grupy'])
				->addRepeater('logos', [
					'label'        => 'Logotypy',
					'layout'       => 'table',
					'button_label' => 'Dodaj logotyp',
				])
					->addImage('image', [
						'label'         => 'Logo',
						'return_format' => 'array',
						'preview_size'  => 'thumbnail',
					])
					->addLink('link', [
						'label'         => 'Link',
						'return_format' => 'array',
					])
				->endRepeater()
			->endRepeater();

		return [$product];
	}
}
