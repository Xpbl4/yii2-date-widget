<?php
/**
 * This file is part of yii2-date-widget.
 *
 * @see https://github.com/Xpbl4/yii2-date-widget
 */

namespace xpbl4\date;

/**
 * Converts Yii date formats (ICU, or PHP with the `php:` prefix) into the formats of
 * bootstrap-datepicker and moment.js (used by bootstrap-daterangepicker).
 */
class FormatConverter
{
	/** @var array PHP date() token => bootstrap-datepicker token */
	private static $_datepicker = [
		'd' => 'dd', 'j' => 'd', 'D' => 'D', 'l' => 'DD',
		'm' => 'mm', 'n' => 'm', 'M' => 'M', 'F' => 'MM',
		'y' => 'yy', 'Y' => 'yyyy',
	];

	/** @var array PHP date() token => moment.js token */
	private static $_moment = [
		'd' => 'DD', 'j' => 'D', 'D' => 'ddd', 'l' => 'dddd', 'S' => 'Do',
		'm' => 'MM', 'n' => 'M', 'M' => 'MMM', 'F' => 'MMMM',
		'y' => 'YY', 'Y' => 'YYYY',
		'a' => 'a', 'A' => 'A',
		'g' => 'h', 'G' => 'H', 'h' => 'hh', 'H' => 'HH',
		'i' => 'mm', 's' => 'ss',
	];

	/**
	 * @param string $format Yii date format: ICU (e.g. `MMM d, yyyy`) or PHP with the `php:` prefix
	 * @return string PHP date() format
	 */
	public static function toPhp($format)
	{
		if (strncmp($format, 'php:', 4) === 0) {
			return substr($format, 4);
		}

		return \yii\helpers\FormatConverter::convertDateIcuToPhp($format, 'date');
	}

	/**
	 * @param string $format Yii date format
	 * @return string bootstrap-datepicker format
	 */
	public static function toDatepicker($format)
	{
		return self::convert(self::toPhp($format), self::$_datepicker, function ($char) {
			return $char;
		});
	}

	/**
	 * @param string $format Yii date or datetime format
	 * @return string moment.js format
	 */
	public static function toMoment($format)
	{
		return self::convert(self::toPhp($format), self::$_moment, function ($char) {
			return ctype_alpha($char) ? '['.$char.']' : $char;
		});
	}

	/**
	 * @param string $php PHP date() format
	 * @param array $tokens PHP token => target token
	 * @param callable $literal escapes a literal character for the target format
	 * @return string
	 */
	private static function convert($php, $tokens, $literal)
	{
		$result = '';
		$length = strlen($php);
		for ($i = 0; $i < $length; $i++) {
			$char = $php[$i];
			if ($char === '\\' && $i + 1 < $length) {
				$result .= $literal($php[++$i]);
			} elseif (isset($tokens[$char])) {
				$result .= $tokens[$char];
			} else {
				$result .= $literal($char);
			}
		}

		return $result;
	}
}
