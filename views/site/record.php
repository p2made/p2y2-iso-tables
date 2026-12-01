<?php
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
$this->title = (string) $model->getPrimaryKey();
$this->params['breadcrumbs'][] = ['label' => Yii::t('p2m/iso', $dataset['label']), 'url' => ['/site/table', 'table' => $table]];
$this->params['breadcrumbs'][] = $this->title;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?= DetailView::widget([
	'model' => $model,
	'attributes' => array_map(static function ($attribute) {
		return ['attribute' => $attribute, 'format' => 'text'];
	}, $model->attributes()),
]) ?>
