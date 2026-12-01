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

use p2m\iso\models\IsoCountry;
use p2m\iso\models\IsoCountrySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoCountryController implements the CRUD actions for IsoCountry model.
 */
class IsoCountryController extends Controller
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
	 * @param string $alpha_2 Alpha 2
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($alpha_2)
	{
		return $this->render('view', [
			'model' => $this->findModel($alpha_2),
		]);
	}

	/**
	 * Finds the IsoCountry model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $alpha_2 Alpha 2
	 * @return IsoCountry the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($alpha_2)
	{
		if (($model = IsoCountry::findOne(['alpha_2' => $alpha_2])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested page does not exist.'));
	}
}
