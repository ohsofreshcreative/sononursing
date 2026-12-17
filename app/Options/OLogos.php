<?php

namespace App\Options;

use Log1x\AcfComposer\Options;
use StoutLogic\AcfBuilder\FieldsBuilder;

class OLogos extends Options
{
    public $name = 'Logotypy partnerów';
    public $slug = 'ologos';
    public $title = 'Logotypy partnerów';
    public $position = 102;
    public $capability = 'edit_posts';
    public $redirect = false;

    public function fields(): FieldsBuilder
    {
        $logos = new FieldsBuilder('ologos');

        $logos
            ->addGroup('g_logos', ['label' => ''])
            ->addText('header', ['label' => 'Tytuł'])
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
            ->addRepeater('r_logos', [
                'label'        => 'Grupy logotypów',
                'instructions' => 'Gdy grupy są uzupełnione, blok pokazuje je zamiast przewijanego paska logotypów.',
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
            ->endRepeater()
            ->endGroup();

        return $logos;
    }
}