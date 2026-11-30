<?php
/**
 * views/language/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\IsoLanguage $model */

$this->title = $model->iso639_3;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Languages'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-language-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/iso', 'Update'), ['update', 'iso639_3' => $model->iso639_3], ['class' => 'btn btn-primary']) ?>
		<?= Html::a(Yii::t('p2m/iso', 'Delete'), ['delete', 'iso639_3' => $model->iso639_3], [
			'class' => 'btn btn-danger',
			'data' => [
				'confirm' => Yii::t('p2m/iso', 'Are you sure you want to delete this item?'),
				'method' => 'post',
			],
		]) ?>
	</p>

	<?= DetailView::widget([
		'model' => $model,
		'attributes' => [
			'iso639_3',
			'part2b',
			'part2t',
			'part1',
			'ref_name',
			'scope',
			'language_type',
			'level',
		],
	]) ?>

</div>
