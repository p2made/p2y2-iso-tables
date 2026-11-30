<?php
/**
 * views/language/_search.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\IsoLanguageSearch $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="iso-language-search">

	<?php $form = ActiveForm::begin([
		'action' => ['index'],
		'method' => 'get',
	]); ?>

	<?= $form->field($model, 'iso639_3') ?>

	<?= $form->field($model, 'part2b') ?>

	<?= $form->field($model, 'part2t') ?>

	<?= $form->field($model, 'part1') ?>

	<?= $form->field($model, 'ref_name') ?>

	<?php // echo $form->field($model, 'scope') ?>

	<?php // echo $form->field($model, 'language_type') ?>

	<?php // echo $form->field($model, 'level') ?>

	<div class="form-group">
		<?= Html::submitButton(Yii::t('p2m/iso', 'Search'), ['class' => 'btn btn-primary']) ?>
		<?= Html::resetButton(Yii::t('p2m/iso', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
	</div>

	<?php ActiveForm::end(); ?>

</div>
