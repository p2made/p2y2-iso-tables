<?php
/**
 * views/country/_search.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoCountrySearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-country-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'alpha_3') ?>

	<?= $form->field($model, 'alpha_2') ?>

	<?= $form->field($model, 'numeric') ?>

	<?= $form->field($model, 'name_en') ?>

	<?= $form->field($model, 'name_fr') ?>

	<?php // echo $form->field($model, 'name_es') ?>

	<?php // echo $form->field($model, 'name_ru') ?>

	<?php // echo $form->field($model, 'name_zh') ?>

	<?php // echo $form->field($model, 'name_ar') ?>

	<?php // echo $form->field($model, 'continent_code') ?>

	<?php // echo $form->field($model, 'region_code') ?>

	<?php // echo $form->field($model, 'sub_region_code') ?>

	<?php // echo $form->field($model, 'intermediate_region_code') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/iso', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
