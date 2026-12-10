<?php
/**
 * This file is part of yii2-date-widget.
 *
 * @see https://github.com/Xpbl4/yii2-date-widget
 */

namespace xpbl4\date;

use yii\web\AssetBundle;

/**
 * [moment.js](https://momentjs.com/), required by bootstrap-daterangepicker.
 */
class MomentAsset extends AssetBundle
{
	public $sourcePath = '@bower/moment/min';

	public $js = [
		'moment.min.js',
	];
}
