<?php

use yii\helpers\Html;

$this->title = $manual['nome'] ?? 'Manual';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = ['label' => 'Manuais e Guias', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h4 class="card-title font-weight-bold fw-bold text-dark mb-0"><?= Html::encode($this->title) ?></h4>
    </div>
    <div class="card-body">
        <?php if (!empty($manual['nome_categoria'])): ?>
            <p class="mb-2">
                <span class="badge badge-warning bg-warning text-dark px-2 py-1">
                    <i class="fas fa-folder mr-1 me-1"></i> <?= Html::encode($manual['nome_categoria']) ?>
                </span>
            </p>
        <?php endif; ?>
        <?php if (!empty($manual['descricao'])): ?>
            <p class="text-secondary"><?= nl2br(Html::encode($manual['descricao'])) ?></p>
        <?php endif; ?>
        <?php if (!empty($manual['documento_url'])): ?>
            <object data="<?= Html::encode($manual['documento_url']) ?>" type="application/pdf" class="st-documento">
                <p class="text-muted mb-0">
                    Este navegador não exibe PDF na página.
                    <?= Html::a('Abrir o manual', $manual['documento_url'], ['target' => '_blank', 'rel' => 'noopener']) ?>
                </p>
            </object>
        <?php else: ?>
            <p class="text-muted mb-0">Documento indisponível.</p>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-light d-flex flex-wrap justify-content-between st-acoes">
        <?= Html::a('<i class="fas fa-arrow-left mr-1 me-1"></i> Voltar para Manuais', ['index'], ['class' => 'btn btn-outline-secondary font-weight-bold fw-bold']) ?>
        <?php if (!empty($manual['documento_url'])): ?>
            <?= Html::a('<i class="fas fa-download mr-1 me-1"></i> Baixar PDF', $manual['documento_url'], ['class' => 'btn btn-warning text-dark font-weight-bold fw-bold', 'target' => '_blank', 'rel' => 'noopener', 'download' => true]) ?>
        <?php endif; ?>
    </div>
</div>
