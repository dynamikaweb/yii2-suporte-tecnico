<?php

namespace dynamikasolucoesweb\suporte\widgets;

use dynamikasolucoesweb\suporte\Module;
use Yii;
use yii\base\Widget;

class Produtos extends Widget
{
    public $titulo = 'Conheça nossos produtos';

    public $produtos;

    public function run()
    {
        if ($this->produtos === null) {
            $modulo = Yii::$app->getModule(Module::ID);
            $this->produtos = $modulo instanceof Module ? $modulo->getSuporte()->produtos() : [];
        }

        return $this->produtos ? $this->render('produtos', ['id' => $this->getId(), 'titulo' => $this->titulo, 'produtos' => $this->produtos]) : '';
    }
}
