<?php
/**
 * controllers/IsoCountryController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use Yii;
use p2m\iso\models\IsoCountry;
use p2m\iso\models\IsoCountrySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * IsoCountryController implements the CRUD actions for IsoCountry model.
 */
class IsoCountryController extends Controller
{
	/**
	 * Lists all IsoCountry models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoCountrySearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoCountry model.
	 * @param string $id Alpha 2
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
	 * Finds the IsoCountry model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $id Alpha 2
	 * @return IsoCountry the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = IsoCountry::findOne($id)) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(
			Yii::t('p2m/iso', 'The requested page does not exist.')
		);
	}

	public function getViewPath()
	{
		return dirname(__DIR__) . '/views/country';
	}
}
