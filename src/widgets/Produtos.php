<?php

namespace dynamikasolucoesweb\suporte\widgets;

use dynamikasolucoesweb\suporte\Module;
use Yii;
use yii\base\Widget;

/**
 * Produtos da Dynamika com vídeo de apresentação. Sem produtos ou com a API fora do ar, não mostra nada.
 */
class Produtos extends Widget
{
    public $titulo = 'Conheça nossos produtos';

    /**
     * @var array|null nulo consulta a API, com cache
     */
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
