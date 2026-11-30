<?php

namespace p2m\iso\controllers;

use models\IsoCountry;
use models\IsoCountrySearch;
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
	 * Creates a new IsoCountry model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoCountry();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'alpha_2' => $model->alpha_2]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoCountry model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $alpha_2 Alpha 2
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($alpha_2)
	{
		$model = $this->findModel($alpha_2);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'alpha_2' => $model->alpha_2]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoCountry model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $alpha_2 Alpha 2
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($alpha_2)
	{
		$this->findModel($alpha_2)->delete();

		return $this->redirect(['index']);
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

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
