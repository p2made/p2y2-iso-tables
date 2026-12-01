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

use p2m\iso\models\IsoContinent;
use p2m\iso\models\IsoContinentSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoContinentController implements the CRUD actions for IsoContinent model.
 */
class IsoContinentController extends Controller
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
	 * @param string $continent_code Continent Code
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($continent_code)
	{
		return $this->render('view', [
			'model' => $this->findModel($continent_code),
		]);
	}

	/**
	 * Finds the IsoContinent model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $continent_code Continent Code
	 * @return IsoContinent the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($continent_code)
	{
		if (($model = IsoContinent::findOne(['continent_code' => $continent_code])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested page does not exist.'));
	}
}
