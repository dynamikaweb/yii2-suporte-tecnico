<?php

namespace dynamikasolucoesweb\suporte\controllers;

class VideoAulaController extends BaseController
{
    public function actionIndex()
    {
        return $this->render('index', $this->listagem('videoAulas'));
    }
}
