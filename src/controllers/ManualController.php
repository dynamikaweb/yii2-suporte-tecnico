<?php

namespace dynamikasolucoesweb\suporte\controllers;

class ManualController extends BaseController
{
    public function actionIndex()
    {
        return $this->render('index', $this->listagem('manuais'));
    }
}
