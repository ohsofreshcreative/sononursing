<?php

// charsi:block slug=team version=1 schema=1 sha=3199ca25a5f5af20

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class Team extends Block
{
	public $name = 'Eksperci';
	public $description = 'Karty ekspertów pogrupowane w sekcje';
	public $slug = 'team';
	public $category = 'formatting';
	public $icon = 'groups';
	public $keywords = ['team'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$team = new FieldsBuilder('team');

		$team
			->setLocation('block', '==', 'acf/team')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_team', ['label' => ''])
				->addText('header', [
					'label' => 'Nagłówek',
				])
			->endGroup()

			/*--- EKSPERCI ---*/
			->addTab('Eksperci', ['placement' => 'top'])
			->addRepeater('r_team', [
				'label' => 'Eksperci',
				'layout' => 'block',
				'min' => 0,
				'max' => 24,
				'button_label' => 'Dodaj eksperta',
			])
				->addText('group', [
					'label' => 'Grupa',
					'instructions' => 'Wpisz tylko przy pierwszej osobie w grupie. Kolejne osoby z pustym polem trafią do tej samej grupy.',
				])
				->addImage('image', [
					'label' => 'Zdjęcie',
					'return_format' => 'array',
					'preview_size' => 'thumbnail',
				])
				->addText('header', [
					'label' => 'Imię i nazwisko',
				])
				->addWysiwyg('text', [
					'label' => 'Opis',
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

		return $team;
	}

	public function with(): array
	{
		$fields = [
			'g_team' => get_field('g_team') ?: [],
			'r_team' => get_field('r_team') ?: [],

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

		$fields['groups'] = $this->groups($fields['r_team']);

		return $fields;
	}

	/**
	 * Kolejne osoby z tą samą nazwą grupy trafiają do jednej sekcji.
	 * Osoba z pustym polem „Grupa” dołącza do poprzedniej grupy.
	 */
	protected function groups(array $people): array
	{
		$groups = [];

		foreach ($people as $person) {
			$title = trim($person['group'] ?? '');
			$last = array_key_last($groups);

			if ($last === null || ($title !== '' && $groups[$last]['title'] !== $title)) {
				$groups[] = ['title' => $title, 'items' => []];
				$last = array_key_last($groups);
			}

			$groups[$last]['items'][] = $person;
		}

		return $groups;
	}
}
