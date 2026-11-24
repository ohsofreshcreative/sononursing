<?php

// charsi:block slug=intimate version=1 schema=1 sha=23b3f259a2031401

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Intimate extends Block
{
	public $name = 'Treść z akapitami i zdjęciem';
	public $description = 'Nagłówek, akapity w kolumnach z linią, przycisk i szerokie zdjęcie';
	public $slug = 'intimate';
	public $category = 'formatting';
	public $icon = 'format-image';
	public $keywords = ['intimate'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$intimate = new FieldsBuilder('intimate');

		$intimate
			->setLocation('block', '==', 'acf/intimate')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_intimate', ['label' => ''])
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
				->addImage('image', [
					'label' => 'Zdjęcie',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
			->endGroup()

			/*--- AKAPITY ---*/
			->addTab('Akapity', ['placement' => 'top'])
			->addRepeater('r_intimate', [
				'label' => 'Akapity',
				'layout' => 'block',
				'min' => 0,
				'max' => 4,
				'button_label' => 'Dodaj akapit',
			])
				->addWysiwyg('text', [
					'label' => 'Treść',
					'tabs' => 'all',
					'toolbar' => 'full',
					'media_upload' => false,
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
				'default_value' => 'section-brand',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $intimate;
	}

	public function with(): array
	{
		$fields = [
			'g_intimate' => get_field('g_intimate') ?: [],
			'r_intimate' => get_field('r_intimate') ?: [],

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
