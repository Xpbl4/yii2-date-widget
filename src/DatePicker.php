<?php
/**
 * This file is part of yii2-date-widget.
 *
 * @see https://github.com/Xpbl4/yii2-date-widget
 */

namespace xpbl4\date;

use Yii;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Json;
use yii\widgets\InputWidget;

/**
 * Date input with a calendar, a wrapper of [bootstrap-datepicker](https://bootstrap-datepicker.readthedocs.io/).
 *
 * Usage:
 * ~~~
 * echo $form->field($model, 'start_date')->widget(DatePicker::class, [
 *     'format' => 'php:M d, Y',
 *     'minDate' => 'Jan 01, 2020',
 *     'pluginOptions' => ['todayHighlight' => true],
 * ]);
 * ~~~
 */
class DatePicker extends InputWidget
{
	/**
	 * @var string date format: ICU (e.g. `MMM d, yyyy`) or PHP with the `php:` prefix (e.g. `php:M d, Y`).
	 * Defaults to [[\yii\i18n\Formatter::dateFormat]].
	 */
	public $format;

	/**
	 * @var string|null the earliest date that can be picked, in [[format]]
	 */
	public $minDate;

	/**
	 * @var string|null the latest date that can be picked, in [[format]]
	 */
	public $maxDate;

	/**
	 * @var bool whether to show the calendar button next to the input
	 */
	public $addon = true;

	/**
	 * @var array [bootstrap-datepicker options](https://bootstrap-datepicker.readthedocs.io/en/latest/options.html)
	 */
	public $pluginOptions = [];

	/**
	 * @var array plugin events: event name => JavaScript function (string or [[\yii\web\JsExpression]])
	 */
	public $pluginEvents = [];

	/**
	 * @inheritdoc
	 */
	public function init()
	{
		parent::init();

		if ($this->format === null) {
			$this->format = Yii::$app->formatter->dateFormat;
		}
		Html::addCssClass($this->options, 'form-control');
		if (!isset($this->options['autocomplete'])) {
			$this->options['autocomplete'] = 'off';
		}
	}

	/**
	 * @inheritdoc
	 */
	public function run()
	{
		$input = $this->hasModel()
			? Html::activeTextInput($this->model, $this->attribute, $this->options)
			: Html::textInput($this->name, $this->value, $this->options);

		$id = $this->options['id'];
		if ($this->addon) {
			$id .= '-container';
			$addon = Html::tag('span', Html::tag('i', '', ['class' => 'glyphicon glyphicon-calendar']), ['class' => 'input-group-addon']);
			$input = Html::tag('div', $input.$addon, ['id' => $id, 'class' => 'input-group date']);
		}

		$this->registerClientScript($id);

		return $input;
	}

	/**
	 * @param string $id the element the plugin is attached to
	 */
	protected function registerClientScript($id)
	{
		$view = $this->getView();
		DatePickerAsset::register($view);

		$options = ArrayHelper::merge([
			'format' => FormatConverter::toDatepicker($this->format),
			'autoclose' => true,
			'todayHighlight' => true,
			'startDate' => $this->minDate,
			'endDate' => $this->maxDate,
		], $this->pluginOptions);
		$options = array_filter($options, function ($value) {
			return $value !== null;
		});

		$js = 'jQuery('.Json::htmlEncode('#'.$id).').datepicker('.Json::htmlEncode($options).')';
		foreach ($this->pluginEvents as $event => $handler) {
			$js .= '.on('.Json::htmlEncode($event).', '.$handler.')';
		}
		$view->registerJs($js.';');
	}
}
