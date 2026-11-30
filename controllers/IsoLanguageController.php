<?php

namespace p2m\iso\controllers;

use models\IsoLanguage;
use models\IsoLanguageSearch;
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
	 * Creates a new IsoLanguage model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoLanguage();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'iso639_3' => $model->iso639_3]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoLanguage model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $iso639_3 Iso639 3
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($iso639_3)
	{
		$model = $this->findModel($iso639_3);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'iso639_3' => $model->iso639_3]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoLanguage model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $iso639_3 Iso639 3
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($iso639_3)
	{
		$this->findModel($iso639_3)->delete();

		return $this->redirect(['index']);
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

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
