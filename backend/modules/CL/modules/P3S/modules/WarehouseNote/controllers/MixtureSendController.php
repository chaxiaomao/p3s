<?php

namespace backend\modules\CL\modules\P3S\modules\WarehouseNote\controllers;

use common\models\c2\entity\InventoryReceiptNote;
use common\models\c2\entity\ProductionSchedule;
use common\models\c2\entity\WarehouseNoteItem;
use common\models\c2\statics\WarehouseNoteType;
use cza\base\models\statics\ResponseDatum;
use Yii;
use common\models\c2\entity\WarehouseNote;
use common\models\c2\search\WarehouseNoteSearch;

use cza\base\components\controllers\backend\ModelController as Controller;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * DefaultController implements the CRUD actions for WarehouseNote model.
 */
class MixtureSendController extends Controller
{
    public $modelClass = 'common\models\c2\entity\WarehouseNote';
    
    /**
     * Lists all WarehouseNote models.
     * @return mixed
     */
    public function actionIndex($id = null)
    {
        $searchModel = new WarehouseNoteSearch();

        $searchModel->ref_note_id = $id;
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        $dataProvider->query->andWhere([
            'type' => [
                WarehouseNoteType::MIXTURE_SEND,
                WarehouseNoteType::MIXTURE_BACK,
            ],
        ]);

        $note = ProductionSchedule::findOne($id);

        return $this->render('index', [
            'model' => $this->retrieveModel(),
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'note' => $note,
        ]);
    }

    /**
     * Displays a single WarehouseNote model.
     * @param string $id
     * @return mixed
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * create/update a WarehouseNote model.
     * fit to pajax call
     * @return mixed
     */
    public function actionEdit($id = null, $ref_note_id = null)
    {
        $model = $this->retrieveModel($id);
        $model->type = WarehouseNoteType::MIXTURE_SEND;
        $model->ref_note_id = $ref_note_id;
        $node = ProductionSchedule::findOne($ref_note_id);
        $model->ref_note_code = $node->code;
        
        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash($model->getMessageName(), [Yii::t('app.c2', 'Saved successful.')]);
            } else {
                Yii::$app->session->setFlash($model->getMessageName(), $model->errors);
            }
        }

        $model->loadItems();
        
        return (Yii::$app->request->isAjax) ? $this->renderAjax('edit', [ 'model' => $model,]) : $this->render('edit', [ 'model' => $model,]);
    }

    /**
     * create/update a WarehouseNote model.
     * fit to pajax call
     * @return mixed
     */
    public function actionEditV2($id = null, $ref_note_id = null)
    {
        $model = $this->retrieveModel($id);
        $model->type = WarehouseNoteType::MIXTURE_SEND;
        $model->ref_note_id = $ref_note_id;
        $node = ProductionSchedule::findOne($ref_note_id);
        $model->ref_note_code = $node->code;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash($model->getMessageName(), [Yii::t('app.c2', 'Saved successful.')]);
            } else {
                Yii::$app->session->setFlash($model->getMessageName(), $model->errors);
            }
        }

        $model->loadItems();

        return (Yii::$app->request->isAjax) ? $this->renderAjax('edit-v2', [ 'model' => $model,]) : $this->render('edit-v2', [ 'model' => $model,]);
    }

    /**
     * create/update a WarehouseNote model.
     * fit to pajax call
     * @return mixed
     */
    public function actionCustomerEdit($id = null, $ref_note_id = null)
    {
        $model = $this->retrieveModel($id);
        $model->type = WarehouseNoteType::MIXTURE_SEND;
        $model->ref_note_id = $ref_note_id;
        $node = ProductionSchedule::findOne($ref_note_id);
        $model->ref_note_code = $node->code;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash($model->getMessageName(), [Yii::t('app.c2', 'Saved successful.')]);
            } else {
                Yii::$app->session->setFlash($model->getMessageName(), $model->errors);
            }
        }

        $model->loadItems();

        return (Yii::$app->request->isAjax) ? $this->renderAjax('customer-edit', [ 'model' => $model,]) : $this->render('customer-edit', [ 'model' => $model,]);
    }
    
    /**
     * Finds the WarehouseNote model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return WarehouseNote the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = WarehouseNote::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionCommit($id)
    {
        try {
            $model = $this->retrieveModel($id);
            if ($model) {
                $model->setMixtureSendNoteToCommit();
                $responseData = ResponseDatum::getSuccessDatum(['message' => Yii::t('cza', 'Operation completed successfully!')], $id);
            } else {
                $responseData = ResponseDatum::getErrorDatum(['message' => Yii::t('cza', 'Error: operation can not finish!')], $id);
            }
        } catch (\Exception $ex) {
            $responseData = ResponseDatum::getErrorDatum(['message' => $ex->getMessage()], $id);
        }

        return $this->asJson($responseData);
    }

    public function actionAllSend($id)
    {
        try {
            $model = ProductionSchedule::findOne($id);
            if ($model) {
                $model->allMixtureSend();
                $responseData = ResponseDatum::getSuccessDatum(['message' => Yii::t('cza', 'Operation completed successfully!')], $id);
            } else {
                $responseData = ResponseDatum::getErrorDatum(['message' => Yii::t('cza', 'Error: operation can not finish!')], $id);
            }
        } catch (\Exception $ex) {
            $responseData = ResponseDatum::getErrorDatum(['message' => $ex->getMessage()], $id);
        }

        return $this->asJson($responseData);
    }


    public function actionCustomMixBack($id = null, $ref_note_id = null)
    {
        $model = $this->retrieveModel($id);
        $model->type = WarehouseNoteType::MIXTURE_BACK;
        $model->ref_note_id = $ref_note_id;
        $node = ProductionSchedule::findOne($ref_note_id);
        $model->ref_note_code = $node->code;

        if ($model->load(Yii::$app->request->post())) {
            if ($model->save()) {
                Yii::$app->session->setFlash($model->getMessageName(), [Yii::t('app.c2', 'Saved successful.')]);
            } else {
                Yii::$app->session->setFlash($model->getMessageName(), $model->errors);
            }
        }

        $model->loadItems();

        return (Yii::$app->request->isAjax) ? $this->renderAjax('custom-mix-back', [ 'model' => $model,]) : $this->render('custom-mix-back', [ 'model' => $model,]);
    }


    public function actionAllMixBack($id)
    {
        try {
            $model = ProductionSchedule::findOne($id);
            if ($model) {
                $model->allMixtureBack();
                $responseData = ResponseDatum::getSuccessDatum(['message' => Yii::t('cza', 'Operation completed successfully!')], $id);
            } else {
                $responseData = ResponseDatum::getErrorDatum(['message' => Yii::t('cza', 'Error: operation can not finish!')], $id);
            }
        } catch (\Exception $ex) {
            $responseData = ResponseDatum::getErrorDatum(['message' => $ex->getMessage()], $id);
        }

        return $this->asJson($responseData);
    }



    public function actionDeleteSubitem($id)
    {
        if (($model = WarehouseNoteItem::findOne($id)) !== null) {
            if ($model->delete()) {
                $responseData = ResponseDatum::getSuccessDatum(['message' => Yii::t('cza', 'Operation completed successfully!')], $id);
            } else {
                $responseData = ResponseDatum::getErrorDatum(['message' => Yii::t('cza', 'Error: operation can not finish!!')], $id);
            }
        }
        return $this->asJson($responseData);
    }

}
