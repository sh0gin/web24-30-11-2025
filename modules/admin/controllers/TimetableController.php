<?php

namespace app\modules\admin\controllers;

use app\models\Direction;
use app\models\RouteStopPoint;
use app\models\RouteStopPoint0;
use app\models\Timetable;
use app\modules\admin\models\TimetableSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * TimetableController implements the CRUD actions for Timetable model.
 */
class TimetableController extends Controller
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
     * Lists all Timetable models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new TimetableSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Timetable model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Timetable model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        if ($this->request->isPost) {
            $last = Timetable::find()->where(['direction_id' => Direction::getIdAlias('mn')])->orderBy(["id" => SORT_DESC])->limit(1)->all();

            if ($last) {
                $days5 = new \Datetime($last[0]->date_end);
                $days5->modify("+6days");
            } else {
                $n_days = date('N');
                $n_days = ($n_days < 6 ? 5 : 12) - $n_days;
                $days5 = new \Datetime();
                $days5->modify("+$n_days days");
            }

            $next_days5 = $days5->format("Y-m-d");

            $model = new Timetable();
            $model->date_start = $next_days5 . " 23:59:00";
            $model->date_end = $days5->modify("+1days")->format("Y-m-d") . " 23:59:00";
            $model->direction_id = Direction::getIdAlias('mn');

            if ($model->save()) {
                $this->func($model->direction_id, $model->id, $next_days5);
            }

            $model = new Timetable();
            $model->date_start = $days5->modify("+1days")->format("Y-m-d") . " 20:00:00";
            $model->date_end = $days5->modify("+1days")->format("Y-m-d") . " 07:00:00";
            $model->direction_id = Direction::getIdAlias('ru');

            if ($model->save()) {
                $next_days5 = $days5->modify("-1days")->format('Y-m-d');
                $this->func($model->direction_id, $model->id, $next_days5);
            }
        }
        $this->redirect("/admin");
    }

    public function func($direction, $id, $date) {
        $data = RouteStopPoint0::find()->where(['direction_id' => $direction])->asArray()->all();

        $date = new \Datetime($date);
        $time = null;

        foreach($data as $value) {
            $model = new RouteStopPoint();

            $model->load($value, "");
            $model->timetable_id = $id;

            if ($time && $model->time_out) {
                if (strtotime($time) > strtotime($model->time_out)) {
                    $date->modify("+1days");
                }
            }

            $time = $model->time_out;

            if ($model->time_out) {
                $model->time_out = $date->format("Y-m-d") . " " . $model->time_out;
            }
            if ($model->time_in) {
                $model->time_in = $date->format("Y-m-d") . " " . $model->time_in;
            }

            $model->save();
        }
    }

    /**
     * Updates an existing Timetable model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Timetable model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Timetable model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Timetable the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Timetable::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
