<?php

// charsi:block slug=about version=1 schema=1 sha=22d634ab0a9c4f07

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class About extends Block
{
	public $name = 'O projekcie';
	public $description = 'Treść z nadtytułem, dwa zdjęcia i informacje o miejscu/terminie';
	public $slug = 'about';
	public $category = 'formatting';
	public $icon = 'info-outline';
	public $keywords = ['about'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$about = new FieldsBuilder('about');

		$about
			->setLocation('block', '==', 'acf/about')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_about', ['label' => ''])
				->addText('subtitle', [
					'label' => 'Nadtytuł',
				])
				->addText('header', [
					'label' => 'Nagłówek',
				])
				->addWysiwyg('text', [
					'label' => 'Treść',
					'tabs' => 'all',
					'toolbar' => 'full',
					'media_upload' => false,
				])
				->addImage('image', [
					'label' => 'Zdjęcie #1',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
				->addImage('image2', [
					'label' => 'Zdjęcie #2',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
			->endGroup()

			/*--- INFORMACJE ---*/
			->addTab('Informacje', ['placement' => 'top'])
			->addRepeater('r_about', [
				'label' => 'Informacje',
				'layout' => 'block',
				'min' => 0,
				'max' => 4,
				'button_label' => 'Dodaj informację',
			])
				->addText('title', [
					'label' => 'Etykieta',
				])
				->addText('text', [
					'label' => 'Wartość',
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

		return $about;
	}

	public function with(): array
	{
		$fields = [
			'g_about' => get_field('g_about') ?: [],
			'r_about' => get_field('r_about') ?: [],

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
