<?php

namespace App\Support;

class EventRegistration
{
	public const SOON = 'soon';
	public const OPEN = 'open';
	public const CLOSED = 'closed';

	public static function choices(): array
	{
		return [
			self::SOON => 'Rejestracja wkrótce',
			self::OPEN => 'Rejestracja otwarta',
			self::CLOSED => 'Rejestracja zakończona',
		];
	}

	/**
	 * Status rejestracji z pola ACF produktu. Brak wartości = „wkrótce”.
	 * Otwarta rejestracja wymaga też, by produkt dało się kupić (cena, stan magazynu).
	 */
	public static function forProduct(\WC_Product $product): array
	{
		$status = get_field('registration', $product->get_id()) ?: self::SOON;
		$open = $status === self::OPEN && $product->is_purchasable() && $product->is_in_stock();

		if ($status === self::OPEN && ! $open) {
			$status = self::CLOSED;
		}

		return [
			'open' => $open,
			'label' => self::choices()[$status] ?? self::choices()[self::SOON],
		];
	}
}
