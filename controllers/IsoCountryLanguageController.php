<?php

namespace p2m\iso\controllers;

use models\IsoCountryLanguage;
use models\IsoCountryLanguageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoCountryLanguageController implements the CRUD actions for IsoCountryLanguage model.
 */
class IsoCountryLanguageController extends Controller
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
	 * Lists all IsoCountryLanguage models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoCountryLanguageSearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoCountryLanguage model.
	 * @param string $country_id Country ID
	 * @param string $iso639_3 Iso639 3
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($country_id, $iso639_3)
	{
		return $this->render('view', [
			'model' => $this->findModel($country_id, $iso639_3),
		]);
	}

	/**
	 * Creates a new IsoCountryLanguage model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoCountryLanguage();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'country_id' => $model->country_id, 'iso639_3' => $model->iso639_3]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoCountryLanguage model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $country_id Country ID
	 * @param string $iso639_3 Iso639 3
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($country_id, $iso639_3)
	{
		$model = $this->findModel($country_id, $iso639_3);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'country_id' => $model->country_id, 'iso639_3' => $model->iso639_3]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoCountryLanguage model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $country_id Country ID
	 * @param string $iso639_3 Iso639 3
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($country_id, $iso639_3)
	{
		$this->findModel($country_id, $iso639_3)->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the IsoCountryLanguage model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $country_id Country ID
	 * @param string $iso639_3 Iso639 3
	 * @return IsoCountryLanguage the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($country_id, $iso639_3)
	{
		if (($model = IsoCountryLanguage::findOne(['country_id' => $country_id, 'iso639_3' => $iso639_3])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
