<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $mensagem */
/** @var bool $configurar */

$this->title = 'Suporte Técnico';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <h4 class="font-weight-bold">Suporte técnico indisponível</h4>
        <p class="text-muted"><?= Html::encode($mensagem) ?></p>
        <?php if ($configurar): ?>
            <?= Html::a('Configurar acesso', ['configuracao/index'], ['class' => 'btn btn-info']) ?>
        <?php else: ?>
            <?= Html::a('Tentar novamente', '', ['class' => 'btn btn-info']) ?>
        <?php endif; ?>
    </div>
</div>
