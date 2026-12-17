<?php

namespace App\View\Composers;

use App\Support\EventRegistration;
use Roots\Acorn\View\Composer;

class Product extends Composer
{
	/**
	 * List of views served by this composer.
	 *
	 * @var array
	 */
	protected static $views = [
		'woocommerce.single-product',
	];

	/**
	 * Dane strony wydarzenia (produkt WooCommerce + pola ACF + partnerzy z opcji).
	 */
	public function with(): array
	{
		$product = function_exists('wc_get_product') ? wc_get_product(get_the_ID()) : null;
		$g_product = get_field('g_product') ?: [];

		if (empty($g_product['image']['ID']) && has_post_thumbnail()) {
			$g_product['image'] = ['ID' => get_post_thumbnail_id()];
		}

		$g_logos = get_field('g_logos', 'option') ?: [];
		$g_logos['r_logos'] = $this->mergePartners($g_logos['r_logos'] ?? [], get_field('r_partners') ?: []);

		$registration = $product ? EventRegistration::forProduct($product) : [];

		return [
			'g_product' => $g_product,
			'g_logos' => $g_logos,
			'event' => $product ? [
				'title' => $product->get_name(),
				'description' => wc_format_content($product->get_description()),
				'price' => $product->get_price_html(),
				'open' => $registration['open'],
				'status' => $registration['label'],
				'cart_url' => $product->add_to_cart_url(),
			] : [],
		];
	}

	/**
	 * Dokleja logotypy produktu do globalnych grup: ta sama nazwa grupy = dopisanie
	 * do istniejącej, inna nazwa = nowa grupa na końcu. Logotypy, które są już w opcjach
	 * globalnych (w dowolnej grupie), są pomijane, żeby nie pokazywać ich dwa razy.
	 */
	protected function mergePartners(array $global, array $local): array
	{
		$globalIds = [];
		foreach ($global as $existing) {
			foreach (($existing['logos'] ?? []) ?: [] as $logo) {
				$globalIds[] = $logo['image']['ID'] ?? null;
			}
		}

		foreach ($local as $group) {
			$group['logos'] = array_values(array_filter(
				($group['logos'] ?? []) ?: [],
				fn ($logo) => ! empty($logo['image']['ID']) && ! in_array($logo['image']['ID'], $globalIds, true)
			));

			if (empty($group['logos'])) {
				continue;
			}

			$title = trim((string) ($group['title'] ?? ''));
			$index = null;

			foreach ($global as $i => $existing) {
				if ($title !== '' && mb_strtolower(trim((string) ($existing['title'] ?? ''))) === mb_strtolower($title)) {
					$index = $i;
					break;
				}
			}

			if ($index === null) {
				$global[] = ['title' => $title, 'logos' => $group['logos']];
				continue;
			}

			$global[$index]['logos'] = array_merge(($global[$index]['logos'] ?? []) ?: [], $group['logos']);
		}

		return $global;
	}
}
