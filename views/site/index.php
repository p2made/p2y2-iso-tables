<?php
/**
 * views/site/index.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

/**
 * For test and demo browsing of p2y2-iso-tables data
 */

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var array $datasets */
$this->title = Yii::t('p2m/iso', 'p2y2 ISO Tables');
?>
<div class="site-index">
	<h1><?= Html::encode($this->title) ?></h1>
	<p class="lead"><?= Html::encode(Yii::t('p2m/iso', 'Browse countries, languages, currencies, continents, and regions.')) ?></p>
	<div class="row g-4">
		<?php foreach ($datasets as $table => $dataset): ?>
			<div class="col-md-6 col-lg-4">
				<div class="card h-100"><div class="card-body">
					<h2 class="h4"><?= Html::encode(Yii::t('p2m/iso', $dataset['label'])) ?></h2>
					<?= Html::a(Yii::t('p2m/iso', 'Browse'), ['/site/table', 'table' => $table], ['class' => 'btn btn-outline-primary']) ?>
				</div></div>
			</div>
		<?php endforeach; ?>
	</div>
</div>
