<?php
/**
 * views/country/view.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\IsoCountry $model */

$this->title = $model->alpha_2;
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', 'Iso Countries'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="iso-country-view">

	<h1><?= Html::encode($this->title) ?></h1>

	<p>
		<?= Html::a(Yii::t('p2m/iso', 'Update'), ['update', 'alpha_2' => $model->alpha_2], ['class' => 'btn btn-primary']) ?>
		<?= Html::a(Yii::t('p2m/iso', 'Delete'), ['delete', 'alpha_2' => $model->alpha_2], [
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
			'alpha_3',
			'alpha_2',
			'numeric',
			'name_en',
			'name_fr',
			'name_es',
			'name_ru',
			'name_zh',
			'name_ar',
			'continent_code',
			'region_code',
			'sub_region_code',
			'intermediate_region_code',
		],
	]) ?>

</div>
