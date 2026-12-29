<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var dynamikasolucoesweb\suporte\models\Configuracao $model */

$this->title = 'Configuração do Suporte';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card card-outline card-info shadow-sm">
    <div class="card-body">
        <?php $form = ActiveForm::begin(); ?>
            <?= $form->field($model, 'url')->textInput(['placeholder' => 'https://www.dynamika.com.br/api']) ?>
            <div class="row">
                <div class="col-md-6">
                    <?= $form->field($model, 'login')->textInput(['autocomplete' => 'off']) ?>
                </div>
                <div class="col-md-6">
                    <?= $form->field($model, 'senha')->passwordInput(['autocomplete' => 'new-password']) ?>
                </div>
            </div>
            <?= Html::submitButton('Testar e salvar', ['class' => 'btn btn-info']) ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
