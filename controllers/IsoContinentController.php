<?php

namespace p2m\iso\controllers;

use models\IsoContinent;
use models\IsoContinentSearch;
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
	 * Creates a new IsoContinent model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoContinent();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'continent_code' => $model->continent_code]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoContinent model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $continent_code Continent Code
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($continent_code)
	{
		$model = $this->findModel($continent_code);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'continent_code' => $model->continent_code]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoContinent model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $continent_code Continent Code
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($continent_code)
	{
		$this->findModel($continent_code)->delete();

		return $this->redirect(['index']);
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

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
