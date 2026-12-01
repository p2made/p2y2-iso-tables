<?php
/**
 * controllers/IsoRegionController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use Yii;
use p2m\iso\models\IsoRegion;
use p2m\iso\models\IsoRegionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * IsoRegionController implements the CRUD actions for IsoRegion model.
 */
class IsoRegionController extends Controller
{
	/**
	 * Lists all IsoRegion models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoRegionSearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoRegion model.
	 * @param string $id Region Code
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
	 * Finds the IsoRegion model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $id Region Code
	 * @return IsoRegion the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($id)
	{
		if (($model = IsoRegion::findOne($id)) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(
			Yii::t('p2m/iso', 'The requested page does not exist.')
		);
	}

	public function getViewPath()
	{
		return dirname(__DIR__) . '/views/region';
	}
}
