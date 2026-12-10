<?php

// charsi:block slug=agenda version=1 schema=1 sha=8bd94293342c84e5

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Agenda extends Block
{
	public $name = 'Zagadnienia';
	public $description = 'Zdjęcie oraz numerowana lista zagadnień z przyciskiem';
	public $slug = 'agenda';
	public $category = 'formatting';
	public $icon = 'list-view';
	public $keywords = ['agenda'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$agenda = new FieldsBuilder('agenda');

		$agenda
			->setLocation('block', '==', 'acf/agenda')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_agenda', ['label' => ''])
				->addImage('image', [
					'label' => 'Zdjęcie',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
				->addText('subtitle', [
					'label' => 'Nadtytuł',
				])
				->addText('header', [
					'label' => 'Nagłówek',
				])
				->addLink('button', [
					'label' => 'Przycisk',
					'return_format' => 'array',
				])
				->addFile('pdf', [
					'label' => 'Program (PDF)',
					'instructions' => 'Gdy dodany, pod listą pojawi się przycisk „Sprawdź szczegóły” otwierający PDF.',
					'return_format' => 'array',
					'library' => 'all',
					'mime_types' => 'pdf',
				])
			->endGroup()

			/*--- ZAGADNIENIA ---*/
			->addTab('Zagadnienia', ['placement' => 'top'])
			->addRepeater('r_agenda', [
				'label' => 'Zagadnienia',
				'layout' => 'block',
				'min' => 0,
				'max' => 12,
				'button_label' => 'Dodaj zagadnienie',
			])
				->addText('text', [
					'label' => 'Treść',
				])
			->endRepeater()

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
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'section-dark',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $agenda;
	}

	public function with(): array
	{
		$fields = [
			'g_agenda' => get_field('g_agenda') ?: [],
			'r_agenda' => get_field('r_agenda') ?: [],

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nolist' => (bool) get_field('nolist'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nolist' => 'nolist',
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
		]);

		return $fields;
	}
}
