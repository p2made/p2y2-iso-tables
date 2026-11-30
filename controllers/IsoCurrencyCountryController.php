<?php

namespace p2m\iso\controllers;

use models\IsoCurrencyCountry;
use models\IsoCurrencyCountrySearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * IsoCurrencyCountryController implements the CRUD actions for IsoCurrencyCountry model.
 */
class IsoCurrencyCountryController extends Controller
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
	 * Lists all IsoCurrencyCountry models.
	 *
	 * @return string
	 */
	public function actionIndex()
	{
		$searchModel = new IsoCurrencyCountrySearch();
		$dataProvider = $searchModel->search($this->request->queryParams);

		return $this->render('index', [
			'searchModel' => $searchModel,
			'dataProvider' => $dataProvider,
		]);
	}

	/**
	 * Displays a single IsoCurrencyCountry model.
	 * @param string $iso4217 Iso4217
	 * @param string $country_id Country ID
	 * @return string
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionView($iso4217, $country_id)
	{
		return $this->render('view', [
			'model' => $this->findModel($iso4217, $country_id),
		]);
	}

	/**
	 * Creates a new IsoCurrencyCountry model.
	 * If creation is successful, the browser will be redirected to the 'view' page.
	 * @return string|\yii\web\Response
	 */
	public function actionCreate()
	{
		$model = new IsoCurrencyCountry();

		if ($this->request->isPost) {
			if ($model->load($this->request->post()) && $model->save()) {
				return $this->redirect(['view', 'iso4217' => $model->iso4217, 'country_id' => $model->country_id]);
			}
		} else {
			$model->loadDefaultValues();
		}

		return $this->render('create', [
			'model' => $model,
		]);
	}

	/**
	 * Updates an existing IsoCurrencyCountry model.
	 * If update is successful, the browser will be redirected to the 'view' page.
	 * @param string $iso4217 Iso4217
	 * @param string $country_id Country ID
	 * @return string|\yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionUpdate($iso4217, $country_id)
	{
		$model = $this->findModel($iso4217, $country_id);

		if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
			return $this->redirect(['view', 'iso4217' => $model->iso4217, 'country_id' => $model->country_id]);
		}

		return $this->render('update', [
			'model' => $model,
		]);
	}

	/**
	 * Deletes an existing IsoCurrencyCountry model.
	 * If deletion is successful, the browser will be redirected to the 'index' page.
	 * @param string $iso4217 Iso4217
	 * @param string $country_id Country ID
	 * @return \yii\web\Response
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	public function actionDelete($iso4217, $country_id)
	{
		$this->findModel($iso4217, $country_id)->delete();

		return $this->redirect(['index']);
	}

	/**
	 * Finds the IsoCurrencyCountry model based on its primary key value.
	 * If the model is not found, a 404 HTTP exception will be thrown.
	 * @param string $iso4217 Iso4217
	 * @param string $country_id Country ID
	 * @return IsoCurrencyCountry the loaded model
	 * @throws NotFoundHttpException if the model cannot be found
	 */
	protected function findModel($iso4217, $country_id)
	{
		if (($model = IsoCurrencyCountry::findOne(['iso4217' => $iso4217, 'country_id' => $country_id])) !== null) {
			return $model;
		}

		throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
	}
}
