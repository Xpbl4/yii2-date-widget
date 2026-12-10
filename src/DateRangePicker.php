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
use yii\web\JsExpression;
use yii\widgets\InputWidget;

/**
 * Date range input, a wrapper of [bootstrap-daterangepicker](https://www.daterangepicker.com/).
 *
 * The input holds both dates as text: `<start><separator><end>` in [[format]]. When [[startAttribute]] and
 * [[endAttribute]] are set, the dates also go into hidden inputs in [[valueFormat]].
 *
 * Usage, a grid filter:
 * ~~~
 * ['attribute' => 'start_date', 'filterWidget' => DateRangePicker::class]
 * ~~~
 *
 * Usage, a form field with two model attributes:
 * ~~~
 * echo $form->field($model, 'created_range')->widget(DateRangePicker::class, [
 *     'startAttribute' => 'created_from',
 *     'endAttribute' => 'created_to',
 * ]);
 * ~~~
 */
class DateRangePicker extends InputWidget
{
	/**
	 * @var string date format of the input: ICU or PHP with the `php:` prefix. Defaults to
	 * [[\yii\i18n\Formatter::dateFormat]], or [[\yii\i18n\Formatter::datetimeFormat]] with [[timePicker]].
	 */
	public $format;

	/**
	 * @var string text between the two dates in the input
	 */
	public $separator = ' - ';

	/**
	 * @var string|null model attribute (or input name without a model) for the start date
	 */
	public $startAttribute;

	/**
	 * @var string|null model attribute (or input name without a model) for the end date
	 */
	public $endAttribute;

	/**
	 * @var string format of the start and end hidden inputs: ICU or PHP with the `php:` prefix
	 */
	public $valueFormat;

	/**
	 * @var bool whether to pick the time as well
	 */
	public $timePicker = false;

	/**
	 * @var bool|array preset ranges: `true` for the default list, `false` for none, or label => [start, end]
	 * JavaScript expressions (moment.js)
	 */
	public $presetRanges = true;

	/**
	 * @var string label of the button that clears the input
	 */
	public $clearLabel = 'Clear';

	/**
	 * @var bool whether to show the calendar button next to the input
	 */
	public $addon = true;

	/**
	 * @var array [bootstrap-daterangepicker options](https://www.daterangepicker.com/#options)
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
			$this->format = $this->timePicker ? Yii::$app->formatter->datetimeFormat : Yii::$app->formatter->dateFormat;
		}
		if ($this->valueFormat === null) {
			$this->valueFormat = $this->timePicker ? 'php:Y-m-d H:i:s' : 'php:Y-m-d';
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
		$hidden = [
			'start' => $this->renderHiddenInput($this->startAttribute, $id.'-start'),
			'end' => $this->renderHiddenInput($this->endAttribute, $id.'-end'),
		];

		if ($this->addon) {
			$addon = Html::tag('span', Html::tag('i', '', ['class' => 'glyphicon glyphicon-calendar']), [
				'class' => 'input-group-addon',
				'onclick' => 'jQuery('.Json::htmlEncode('#'.$id).').trigger("click")',
			]);
			$input = Html::tag('div', $input.$addon, ['class' => 'input-group']);
		}

		$this->registerClientScript($id, array_filter($hidden) ? [$id.'-start', $id.'-end'] : null);

		return $input.implode('', $hidden);
	}

	/**
	 * @param string|null $attribute
	 * @param string $id
	 * @return string
	 */
	protected function renderHiddenInput($attribute, $id)
	{
		if ($attribute === null) {
			return '';
		}

		return $this->hasModel()
			? Html::activeHiddenInput($this->model, $attribute, ['id' => $id])
			: Html::hiddenInput($attribute, null, ['id' => $id]);
	}

	/**
	 * @return array label => [start, end]
	 */
	protected function getRanges()
	{
		if (is_array($this->presetRanges)) {
			return $this->presetRanges;
		}
		if (!$this->presetRanges) {
			return [];
		}

		return [
			Yii::t('yii', 'Today') => [new JsExpression('moment().startOf("day")'), new JsExpression('moment().endOf("day")')],
			Yii::t('yii', 'Yesterday') => [new JsExpression('moment().subtract(1, "days").startOf("day")'), new JsExpression('moment().subtract(1, "days").endOf("day")')],
			'Last 7 Days' => [new JsExpression('moment().subtract(6, "days").startOf("day")'), new JsExpression('moment().endOf("day")')],
			'Last 30 Days' => [new JsExpression('moment().subtract(29, "days").startOf("day")'), new JsExpression('moment().endOf("day")')],
			'This Month' => [new JsExpression('moment().startOf("month")'), new JsExpression('moment().endOf("month")')],
			'Last Month' => [new JsExpression('moment().subtract(1, "month").startOf("month")'), new JsExpression('moment().subtract(1, "month").endOf("month")')],
		];
	}

	/**
	 * @param string $id the text input
	 * @param array|null $hidden ids of the start and end hidden inputs
	 */
	protected function registerClientScript($id, $hidden)
	{
		$view = $this->getView();
		DateRangePickerAsset::register($view);

		$format = FormatConverter::toMoment($this->format);
		$options = ArrayHelper::merge([
			'autoUpdateInput' => false,
			'showDropdowns' => true,
			'timePicker' => $this->timePicker,
			'ranges' => $this->getRanges() ?: null,
			'locale' => [
				'format' => $format,
				'separator' => $this->separator,
				'cancelLabel' => $this->clearLabel,
			],
		], $this->pluginOptions);
		$options = array_filter($options, function ($value) {
			return $value !== null;
		});

		$config = Json::htmlEncode([
			'format' => $format,
			'separator' => $this->separator,
			'valueFormat' => FormatConverter::toMoment($this->valueFormat),
			'hidden' => $hidden,
		]);
		$js = <<<'JS'
(function ($input, options, config) {
	var value = $input.val(), parts = value ? value.split(config.separator) : [];
	if (parts.length === 2) {
		options.startDate = parts[0];
		options.endDate = parts[1];
	}
	var update = function (start, end) {
		$input.val(start ? start.format(config.format) + config.separator + end.format(config.format) : '');
		if (config.hidden) {
			jQuery('#' + config.hidden[0]).val(start ? start.format(config.valueFormat) : '');
			jQuery('#' + config.hidden[1]).val(end ? end.format(config.valueFormat) : '');
		}
		$input.trigger('change');
	};
	$input.daterangepicker(options)
		.on('apply.daterangepicker', function (e, picker) { update(picker.startDate, picker.endDate); })
		.on('cancel.daterangepicker', function () { update(null, null); });
	// The picker lives in <body>: remove it when Pjax replaces the input (e.g. a grid filter)
	jQuery(document).on('pjax:beforeReplace', function remove(e) {
		if (!jQuery.contains(e.target, $input[0])) return;
		var picker = $input.data('daterangepicker');
		if (picker) picker.remove();
		jQuery(document).off('pjax:beforeReplace', remove);
	});
})(jQuery({selector}), {options}, {config})
JS;
		$js = strtr($js, [
			'{selector}' => Json::htmlEncode('#'.$id),
			'{options}' => Json::htmlEncode($options),
			'{config}' => $config,
		]);
		foreach ($this->pluginEvents as $event => $handler) {
			$js .= ';jQuery('.Json::htmlEncode('#'.$id).').on('.Json::htmlEncode($event).', '.$handler.')';
		}
		$view->registerJs($js.';');
	}
}
