<?php
/**
 * controllers/IsoBrowserController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use Yii;
use p2m\iso\internal\models\sql\IsoContinent;
use p2m\iso\internal\models\sql\IsoCountry;
use p2m\iso\internal\models\sql\IsoCurrency;
use p2m\iso\internal\models\sql\IsoLanguage;
use p2m\iso\internal\models\sql\IsoRegion;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/** Optional read-only SQL browser, independent of the unfinished public facades. */
class IsoBrowserController extends Controller
{
	private const DATASETS = [
		'country' => ['class' => IsoCountry::class, 'label' => 'Countries'],
		'language' => ['class' => IsoLanguage::class, 'label' => 'Languages'],
		'currency' => ['class' => IsoCurrency::class, 'label' => 'Currencies'],
		'continent' => ['class' => IsoContinent::class, 'label' => 'Continents'],
		'region' => ['class' => IsoRegion::class, 'label' => 'Regions'],
	];

	public function behaviors()
	{
		return [
			'verbs' => [
				'class' => VerbFilter::class,
				'actions' => ['index' => ['GET', 'HEAD'], 'table' => ['GET', 'HEAD'], 'view' => ['GET', 'HEAD']],
			],
		];
	}

	public function getViewPath()
	{
		return dirname(__DIR__) . '/views/site';
	}

	public function findLayoutFile($view)
	{
		return dirname(__DIR__) . '/views/layouts/main.php';
	}

	public function actions()
	{
		return ['error' => ['class' => \yii\web\ErrorAction::class]];
	}

	public function actionIndex()
	{
		return $this->render('index', ['datasets' => self::DATASETS]);
	}

	public function actionTable(string $table, string $q = '')
	{
		$dataset = $this->dataset($table);
		$class = $dataset['class'];
		$model = new $class();
		$attributes = $model->attributes();
		$query = $class::find()->asArray();
		if (trim($q) !== '') {
			$condition = ['or'];
			foreach ($attributes as $attribute) {
				$condition[] = ['like', $attribute, trim($q)];
			}
			$query->andWhere($condition);
		}
		$provider = new ActiveDataProvider([
			'query' => $query,
			'key' => $class::primaryKey()[0],
			'pagination' => ['pageSize' => 50],
			'sort' => [
				'attributes' => $attributes,
				'defaultOrder' => [$class::primaryKey()[0] => SORT_ASC],
			],
		]);
		return $this->render('table', [
			'table' => $table, 'dataset' => $dataset, 'model' => $model,
			'dataProvider' => $provider, 'q' => $q,
		]);
	}

	public function actionView(string $table, string $id)
	{
		$dataset = $this->dataset($table);
		$class = $dataset['class'];
		$model = $class::findOne([$class::primaryKey()[0] => $id]);
		if ($model === null) {
			throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested record does not exist.'));
		}
		return $this->render('record', ['table' => $table, 'dataset' => $dataset, 'model' => $model]);
	}

	private function dataset(string $table): array
	{
		if (!isset(self::DATASETS[$table])) {
			throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested dataset does not exist.'));
		}
		$dataset = self::DATASETS[$table];
		$class = $dataset['class'];
		if ($class::getDb()->getTableSchema($class::tableName()) === null) {
			throw new NotFoundHttpException(Yii::t('p2m/iso', 'Import the ISO data before browsing this dataset.'));
		}
		return $dataset;
	}
}
