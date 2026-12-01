<?php
/**
 * controllers/IsoLanguageController.php
 *
 * @author Pedro Plowman
 * @copyright Copyright &copy; Pedro Plowman, 2026
 * @link https://github.com/p2made
 * @license MIT
 */

namespace p2m\iso\controllers;

use p2m\iso\models\IsoLanguage;
use p2m\iso\models\IsoLanguageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoLanguageController implements the CRUD actions for IsoLanguage model.
 */
class IsoLanguageController extends Controller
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
	 * Lists all IsoLanguage models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoLanguageSearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoLanguage model.
	 * @param string $iso639_3 Iso639 3
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($iso639_3)
	{
		return $this->render('view', [
			'model' => $this->findModel($iso639_3),
		]);
	}

	/**
	 * Finds the IsoLanguage model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $iso639_3 Iso639 3
	 * @return IsoLanguage the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($iso639_3)
	{
		if (($model = IsoLanguage::findOne(['iso639_3' => $iso639_3])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('p2m/iso', 'The requested page does not exist.'));
	}
}
