<?php
/**
 * controllers/IsoContinentController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use Yii;
use p2m\iso\models\IsoContinent;
use p2m\iso\models\IsoContinentSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * IsoContinentController implements the CRUD actions for IsoContinent model.
 */
class IsoContinentController extends Controller
{
	/**
	 * Lists all IsoContinent models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoContinentSearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoContinent model.
	 * @param string $id Continent Code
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
	 * Finds the IsoContinent model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $id Continent Code
	 * @return IsoContinent the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = IsoContinent::findOne($id)) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(
			Yii::t('p2m/iso', 'The requested page does not exist.')
		);
	}

	public function getViewPath()
	{
		return dirname(__DIR__) . '/views/continent';
	}
}
