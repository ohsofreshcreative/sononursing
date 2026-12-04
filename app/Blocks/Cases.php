<?php

// charsi:block slug=cases version=1 schema=1 sha=7366c262d4609193

namespace App\Blocks;

use App\Support\EventRegistration;
use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Cases extends Block
{
	public $name = 'Terminy';
	public $description = 'Lista najbliższych konferencji (produkty WooCommerce)';
	public $slug = 'cases';
	public $category = 'formatting';
	public $icon = 'calendar-alt';
	public $keywords = ['cases'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$cases = new FieldsBuilder('cases');

		$cases
			->setLocation('block', '==', 'acf/cases')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_cases', ['label' => ''])
				->addText('subtitle', [
					'label' => 'Nadtytuł',
				])
				->addText('header', [
					'label' => 'Nagłówek',
				])
			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/
			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('nolist', [
				'label' => 'Bez stylu listy',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nopt', [
				'label' => 'Usunięcie paddingu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nopb', [
				'label' => 'Usunięcie paddingu dolnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'section-white',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $cases;
	}

	public function with(): array
	{
		$fields = [
			'g_cases' => get_field('g_cases') ?: [],
			'products' => $this->products(),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nolist' => (bool) get_field('nolist'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'nopt' => (bool) get_field('nopt'),
			'nopb' => (bool) get_field('nopb'),
			'gap' => (bool) get_field('gap'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nolist' => 'nolist',
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'nopt' => '!pt-0',
			'nopb' => '!pb-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}

	/**
	 * Terminy konferencji = produkty WooCommerce (data w tytule, miejsce z pól ACF „Strona wydarzenia”).
	 */
	protected function products(): array
	{
		if (! function_exists('wc_get_products')) {
			return [];
		}

		$products = wc_get_products([
			'status' => 'publish',
			'limit' => 4,
			'orderby' => 'menu_order',
			'order' => 'ASC',
		]);

		return array_map(function ($product) {
			$registration = EventRegistration::forProduct($product);
			$g_product = get_field('g_product', $product->get_id()) ?: [];

			return [
				'title' => $product->get_name(),
				'place_name' => $g_product['place_name'] ?? '',
				'place_address' => $g_product['place_address'] ?? '',
				'url' => $product->get_permalink(),
				'program' => $g_product['program']['url'] ?? '',
				'open' => $registration['open'],
				'status' => $registration['label'],
			];
		}, $products);
	}
}
