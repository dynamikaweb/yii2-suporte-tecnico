<?php

namespace dynamikasolucoesweb\suporte\widgets;

use dynamikasolucoesweb\suporte\Module;
use Yii;
use yii\base\Widget;

class Produtos extends Widget
{
    public $titulo = 'Conheça nossos produtos';

    public $produtos;

    public $popup = false;

    public $popupIntervalo = 15;

    public function run()
    {
        if ($this->produtos === null) {
            $modulo = Yii::$app->getModule(Module::ID);
            $this->produtos = $modulo instanceof Module ? $modulo->getSuporte()->produtos() : [];
        }

        $produtos = array_filter($this->produtos, fn ($produto) => !empty($produto['video_url']));

        return $produtos ? $this->render('produtos', [
            'id' => $this->getId(),
            'titulo' => $this->titulo,
            'produtos' => $produtos,
            'popup' => $this->popup,
            'intervalo' => max(0, (int) $this->popupIntervalo),
            'usuario' => Yii::$app->user->id,
        ]) : '';
    }
}
