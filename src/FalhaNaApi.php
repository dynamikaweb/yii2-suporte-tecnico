<?php

namespace dynamikasolucoesweb\suporte;

class FalhaNaApi extends \yii\base\Exception
{
    public function getName()
    {
        return 'Suporte técnico indisponível';
    }
}
