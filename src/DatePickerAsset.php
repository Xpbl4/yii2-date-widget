<?php
/**
 * This file is part of yii2-date-widget.
 *
 * @see https://github.com/Xpbl4/yii2-date-widget
 */

namespace xpbl4\date;

use yii\web\AssetBundle;

/**
 * [bootstrap-datepicker](https://github.com/uxsolutions/bootstrap-datepicker).
 */
class DatePickerAsset extends AssetBundle
{
	public $sourcePath = '@bower/bootstrap-datepicker/dist';

	public $js = [
		'js/bootstrap-datepicker.min.js',
	];

	public $css = [
		'css/bootstrap-datepicker3.min.css',
	];

	public $depends = [
		'yii\web\JqueryAsset',
		'yii\bootstrap\BootstrapAsset',
	];
}
