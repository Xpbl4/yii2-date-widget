<?php
/**
 * This file is part of yii2-date-widget.
 *
 * @see https://github.com/Xpbl4/yii2-date-widget
 */

namespace xpbl4\date;

use yii\web\AssetBundle;

/**
 * [bootstrap-daterangepicker](https://github.com/dangrossman/daterangepicker).
 */
class DateRangePickerAsset extends AssetBundle
{
	public $sourcePath = '@bower/bootstrap-daterangepicker';

	public $js = [
		'daterangepicker.js',
	];

	public $css = [
		'daterangepicker.css',
	];

	public $depends = [
		'yii\web\JqueryAsset',
		'yii\bootstrap\BootstrapAsset',
		'xpbl4\date\MomentAsset',
	];
}
