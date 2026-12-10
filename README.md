# Yii2 date widgets

Date picker and date range picker widgets for the Yii 2 framework (Bootstrap 3):

- `xpbl4\date\DatePicker` wraps [bootstrap-datepicker](https://bootstrap-datepicker.readthedocs.io/);
- `xpbl4\date\DateRangePicker` wraps [bootstrap-daterangepicker](https://www.daterangepicker.com/) and moment.js.

Formats are given the Yii way: ICU (`MMM d, yyyy`) or PHP with the `php:` prefix (`php:M d, Y`); the default is
the application formatter's `dateFormat` (`datetimeFormat` for a range with time).

## Installation

```
php composer.phar require xpbl4/yii2-date-widget "^1.0"
```

The JavaScript libraries come from [asset-packagist](https://asset-packagist.org/) (`bower-asset/*`).

## Usage

```php
use xpbl4\date\DatePicker;
use xpbl4\date\DateRangePicker;

echo $form->field($model, 'start_date')->widget(DatePicker::class, [
    'format' => 'php:M d, Y',
    'minDate' => 'Jan 01, 2020',
]);

// The input holds "<start> - <end>"; the dates also go into two attributes as Y-m-d
echo $form->field($model, 'created_range')->widget(DateRangePicker::class, [
    'startAttribute' => 'created_from',
    'endAttribute' => 'created_to',
    'timePicker' => false,
    'presetRanges' => true, // Today, Yesterday, Last 7 Days, Last 30 Days, This Month, Last Month
]);
```

As a grid filter (`xpbl4/yii2-grid`):

```php
[
    'attribute' => 'start_date',
    'filterWidget' => \xpbl4\grid\DataColumnFilter::FILTER_DATE_RANGE,
    'filterWidgetOptions' => ['format' => 'php:M d, Y'],
]
```

The filter value is `"<start> - <end>"` in the widget format; the search model splits it on `" - "`.

## License

The BSD License (BSD). Please see [License File](LICENSE.md) for more information.
