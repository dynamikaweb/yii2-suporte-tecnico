<?php

namespace dynamikasolucoesweb\suporte\controllers;

use yii\web\NotFoundHttpException;

class VideoAulaController extends BaseController
{
    public function actionIndex()
    {
        return $this->render('index', $this->listagem('videoAulas'));
    }

    public function actionView($id)
    {
        $video = $this->suporte()->videoAula((int) $id);

        if ($video === null) {
            throw new NotFoundHttpException('Vídeo-aula não encontrada.');
        }

        return $this->render('view', ['video' => $video]);
    }
}
