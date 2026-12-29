<?php

namespace dynamikasolucoesweb\suporte\controllers;

use yii\web\NotFoundHttpException;

class ManualController extends BaseController
{
    public function actionIndex()
    {
        return $this->render('index', $this->listagem('manuais'));
    }

    public function actionView($id)
    {
        $manual = $this->suporte()->manual((int) $id);

        if ($manual === null) {
            throw new NotFoundHttpException('Manual não encontrado.');
        }

        return $this->render('view', ['manual' => $manual]);
    }
}
