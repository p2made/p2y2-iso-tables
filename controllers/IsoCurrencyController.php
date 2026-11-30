<?php

namespace p2m\iso\controllers;

use models\IsoCurrency;
use models\IsoCurrencySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoCurrencyController implements the CRUD actions for IsoCurrency model.
 */
class IsoCurrencyController extends Controller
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
	 * Lists all IsoCurrency models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoCurrencySearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoCurrency model.
	 * @param string $iso4217 Iso4217
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($iso4217)
	{
		return $this->render('view', [
			'model' => $this->findModel($iso4217),
		]);
	}

	/**
	 * Creates a new IsoCurrency model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoCurrency();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'iso4217' => $model->iso4217]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoCurrency model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $iso4217 Iso4217
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($iso4217)
	{
		$model = $this->findModel($iso4217);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'iso4217' => $model->iso4217]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoCurrency model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $iso4217 Iso4217
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($iso4217)
	{
		$this->findModel($iso4217)->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the IsoCurrency model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $iso4217 Iso4217
	 * @return IsoCurrency the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($iso4217)
	{
		if (($model = IsoCurrency::findOne(['iso4217' => $iso4217])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
