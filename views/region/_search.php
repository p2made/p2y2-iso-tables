<?php
/**
 * views/region/_search.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoRegionSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-region-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'region_code') ?>

	<?= $form->field($model, 'parent_region') ?>

	<?= $form->field($model, 'region_name_en') ?>

	<?= $form->field($model, 'region_name_fr') ?>

	<?= $form->field($model, 'region_name_es') ?>

	<?php // echo $form->field($model, 'region_name_ru') ?>

	<?php // echo $form->field($model, 'region_name_zh') ?>

	<?php // echo $form->field($model, 'region_name_ar') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/iso', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
