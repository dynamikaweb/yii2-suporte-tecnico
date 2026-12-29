<?php

namespace dynamikasolucoesweb\suporte\models;

use yii\base\Model;

class Filtro extends Model
{
    public $q;
    public $categoria;

    public function formName()
    {
        return '';
    }

    public function rules()
    {
        return [
            [['q'], 'string', 'max' => 150],
            [['categoria'], 'integer'],
        ];
    }
}
