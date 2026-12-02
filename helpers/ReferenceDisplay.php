<?php

namespace p2m\iso\helpers;

use yii\helpers\ArrayHelper;
use yii\helpers\Html;

/** @internal Shared attribute presentation for the optional data browsers. */
final class ReferenceDisplay
{
	public static function attribute(string $table, string $attribute, bool $browser = false): array
	{
		$config = ['attribute' => $attribute, 'format' => 'text'];
		if ($table === 'currency' && in_array($attribute, ['suffix', 'marked_as_fund'], true)) {
			$config['value'] = static function ($row) use ($attribute) {
				$value = ArrayHelper::getValue($row, $attribute);
				return $value === null ? null : ($value ? 'true' : 'false');
			};
		}
		if ($table === 'country' && in_array($attribute, [
			'continent_code', 'region_code', 'sub_region_code', 'intermediate_region_code',
		], true)) {
			$config['format'] = 'raw';
			$config['value'] = static function ($row) use ($attribute, $browser) {
				$code = ArrayHelper::getValue($row, $attribute);
				if ($code === null) {
					return null;
				}
				$table = $attribute === 'continent_code' ? 'continent' : 'region';
				$route = $browser
					? ['/site/view', 'table' => $table, 'id' => $code]
					: ['/iso-' . $table . '/view', 'id' => $code];
				return Html::a(Html::encode($code), $route);
			};
		}
		return $config;
	}
}
