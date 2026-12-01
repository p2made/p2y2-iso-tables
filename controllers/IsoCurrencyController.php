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

use Yii;
use p2m\iso\models\IsoCurrency;
use p2m\iso\models\IsoCurrencySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * IsoCurrencyController implements the CRUD actions for IsoCurrency model.
 */
class IsoCurrencyController extends Controller
{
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
	 * @param string $id Iso4217
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($id)
	{
		return $this->render('view', [
			'model' => $this->findModel($id),
		]);
	}

	/**
	 * Finds the IsoCurrency model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $id Iso4217
	 * @return IsoCurrency the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = IsoCurrency::findOne($id)) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(
			Yii::t('p2m/iso', 'The requested page does not exist.')
		);
	}

	public function getViewPath()
	{
		return dirname(__DIR__) . '/views/currency';
	}
}
