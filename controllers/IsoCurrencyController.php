<?php
/**
 * controllers/IsoCurrencyController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use p2m\iso\models\IsoCurrency;
use p2m\iso\models\IsoCurrencySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoCurrencyController implements the CRUD actions for IsoCurrency model.
 */
class IsoCurrencyController extends Controller
{
	/**
	 * @inheritDoc
	 */
	public function behaviors()
	{
		return array_merge(
			parent::behaviors(),
			[
				'verbs' => [
					'class' => VerbFilter::className(),
					'actions' => [
						'delete' => ['POST'],
					],
				],
			]
		);
	}

	/**
	 * Lists all IsoCurrency models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoCurrencySearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoCurrency model.
	 * @param string $iso4217 Iso4217
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($iso4217)
	{
		return $this->render('view', [
			'model' => $this->findModel($iso4217),
		]);
	}

	/**
	 * Finds the IsoCurrency model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $iso4217 Iso4217
	 * @return IsoCurrency the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($iso4217)
	{
		if (($model = IsoCurrency::findOne(['iso4217' => $iso4217])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested page does not exist.'));
	}
}
