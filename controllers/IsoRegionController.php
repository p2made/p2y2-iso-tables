<?php

namespace p2m\iso\controllers;

use models\IsoRegion;
use models\IsoRegionSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoRegionController implements the CRUD actions for IsoRegion model.
 */
class IsoRegionController extends Controller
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
	 * @param string $region_code Region Code
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($region_code)
	{
		return $this->render('view', [
			'model' => $this->findModel($region_code),
		]);
	}

	/**
	 * Creates a new IsoRegion model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoRegion();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'region_code' => $model->region_code]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoRegion model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $region_code Region Code
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($region_code)
	{
		$model = $this->findModel($region_code);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'region_code' => $model->region_code]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoRegion model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $region_code Region Code
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($region_code)
	{
		$this->findModel($region_code)->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the IsoRegion model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $region_code Region Code
	 * @return IsoRegion the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($region_code)
	{
		if (($model = IsoRegion::findOne(['region_code' => $region_code])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
