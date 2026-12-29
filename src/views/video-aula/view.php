<?php

use yii\helpers\Html;

$this->title = $video['modulo'] ?? 'Vídeo Aula';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = ['label' => 'Vídeo Aulas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-white py-3">
        <h4 class="card-title font-weight-bold fw-bold text-dark mb-0"><?= Html::encode($this->title) ?></h4>
    </div>
    <div class="card-body">
        <?php if (!empty($video['nome_categoria'])): ?>
            <p class="mb-2">
                <span class="badge badge-dark bg-dark px-2 py-1">
                    <i class="fas fa-folder mr-1 me-1"></i> <?= Html::encode($video['nome_categoria']) ?>
                </span>
            </p>
        <?php endif; ?>
        <?php if (!empty($video['video_url'])): ?>
            <?= Html::tag('video', '', [
                'class' => 'st-video',
                'controls' => true,
                'preload' => 'metadata',
                'src' => $video['video_url'],
                'poster' => $video['imagem_capa_url'] ?? null,
            ]) ?>
        <?php else: ?>
            <p class="text-muted mb-0">Vídeo indisponível.</p>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-light">
        <?= Html::a('<i class="fas fa-arrow-left mr-1 me-1"></i> Voltar para Vídeo Aulas', ['index'], ['class' => 'btn btn-outline-secondary font-weight-bold fw-bold']) ?>
    </div>
</div>
