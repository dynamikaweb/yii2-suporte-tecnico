<?php

namespace dynamikasolucoesweb\suporte\controllers;

use dynamikasolucoesweb\suporte\models\Chamado;

class InicioController extends BaseController
{
    public function actionIndex()
    {
        return $this->render('index', $this->suporte()->inicio() + $this->suporte()->opcoes() + ['model' => new Chamado()]);
    }
}
