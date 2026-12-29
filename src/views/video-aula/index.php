<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

/** @var yii\web\View $this */
/** @var dynamikasolucoesweb\suporte\models\Filtro $filtro */
/** @var yii\data\ArrayDataProvider $dataProvider */
/** @var array $categorias */

$this->title = 'Vídeo Aulas';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .video-card-modern {
        border-radius: 12px;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        background-color: #ffffff;
    }
    .video-card-modern:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15) !important;
    }

    .card-thumb-wrapper {
        aspect-ratio: 16 / 9;
        width: 100%;
        background-color: #0f172a;
    }

    .card-thumb-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.35s ease;
    }
    .video-card-modern:hover .card-thumb-img {
        transform: scale(1.08);
    }

    .card-thumb-fallback {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        position: relative;
    }
    .video-watermark-icon {
        font-size: 4rem;
        color: rgba(255, 255, 255, 0.08);
    }

    .thumb-overlay {
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.25);
        opacity: 0.9;
        transition: background 0.25s ease, opacity 0.25s ease;
        z-index: 2;
    }
    .video-card-modern:hover .thumb-overlay {
        background: rgba(0, 0, 0, 0.5);
        opacity: 1;
    }

    .play-btn-circle {
        width: 48px;
        height: 48px;
        background-color: #28a745;
        color: #ffffff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        padding-left: 3px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.4);
        transition: transform 0.25s ease, background-color 0.25s ease;
    }
    .video-card-modern:hover .play-btn-circle {
        transform: scale(1.15);
        background-color: #218838;
    }

    .style-cat-badge {
        top: 10px;
        left: 10px;
        z-index: 3;
        font-size: 0.72rem;
        padding: 5px 9px;
        border-radius: 6px;
        background: rgba(15, 23, 42, 0.85);
        backdrop-filter: blur(4px);
    }

    .card-title-text {
        line-height: 1.35;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .pagination {
        gap: 4px;
        margin-bottom: 0;
    }
    .pagination .page-item .page-link {
        color: #17a2b8;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px !important;
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }
    .pagination .page-item .page-link:hover {
        color: #117a8b;
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }
    .pagination .page-item.active .page-link {
        color: #ffffff !important;
        background-color: #17a2b8 !important;
        border-color: #17a2b8 !important;
        box-shadow: 0 2px 6px rgba(23, 162, 184, 0.35);
    }
    .pagination .page-item.disabled .page-link {
        color: #94a3b8 !important;
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
        opacity: 0.7;
        box-shadow: none;
        cursor: not-allowed;
    }
");

$this->registerJs("
    $('.modal').on('hidden.bs.modal', function () {
        let video = $(this).find('video.js-video-player')[0];
        if (video) {
            video.pause();
            video.currentTime = 0;
        }
    });
");

$videos = $dataProvider->getModels();
?>

<div class="video-aula-index">
    <div class="card card-outline card-info shadow-sm mb-4">
        <div class="card-header">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-filter mr-1 text-info"></i> Filtrar Conteúdos
            </h5>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'action' => ['index'],
                'method' => 'get',
                'options' => ['data-pjax' => 0],
            ]); ?>
                <div class="row">
                    <div class="col-md-6 mb-3 mb-md-0">
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                            </div>
                            <?= Html::activeTextInput($filtro, 'q', [
                                'class' => 'form-control',
                                'placeholder' => 'Digite o título ou palavra-chave...',
                                'id' => 'search',
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <?= Html::activeDropDownList($filtro, 'categoria', $categorias, [
                            'prompt' => 'Todas as Categorias',
                            'class' => 'form-control custom-select',
                            'id' => 'categoria',
                        ]) ?>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <?= Html::submitButton('<i class="fas fa-filter mr-1"></i> Filtrar', ['class' => 'btn btn-info']) ?>
                            <?= Html::a('<i class="fas fa-times text-muted"></i>', ['index'], ['class' => 'btn btn-default', 'title' => 'Limpar Filtros']) ?>
                        </div>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="margin-top: 40px;">
        <h4 class="font-weight-bold text-dark mb-0 d-flex align-items-center">
            <i class="fas fa-film text-success mr-2"></i> Biblioteca de Vídeo Aulas
        </h4>
        <span class="badge badge-secondary px-3 py-2 font-weight-normal">
            Total: <?= $dataProvider->getTotalCount() ?> vídeos encontrados
        </span>
    </div>
    <div class="row">
        <?php if (!empty($videos)): ?>
            <?php foreach ($videos as $video): ?>
                <?php
                    $nomeCategoria = $video['nome_categoria'] ?? null;
                    $capaUrl = !empty($video['imagem_capa_url']) ? $video['imagem_capa_url'] : null;
                    $modalId = 'modalVideo' . $video['id'];
                    $moduloNome = Html::encode($video['modulo'] ?? '');
                ?>
                <div class="col-md-6 col-lg-3 mb-4">
                    <div class="card h-100 border-0 shadow-sm video-card-modern">
                        <div class="card-thumb-wrapper position-relative overflow-hidden">
                            <?php if ($capaUrl): ?>
                                <img src="<?= Html::encode($capaUrl) ?>" class="card-thumb-img" alt="Capa - <?= $moduloNome ?>">
                            <?php else: ?>
                                <div class="card-thumb-fallback d-flex align-items-center justify-content-center">
                                    <i class="fas fa-play-circle video-watermark-icon"></i>
                                </div>
                            <?php endif; ?>
                            <?php if ($nomeCategoria): ?>
                                <span class="badge badge-dark position-absolute style-cat-badge shadow-sm">
                                    <i class="fas fa-folder text-warning mr-1"></i> <?= Html::encode($nomeCategoria) ?>
                                </span>
                            <?php endif; ?>
                            <a href="#" class="thumb-overlay d-flex align-items-center justify-content-center text-decoration-none" data-toggle="modal" data-target="#<?= $modalId ?>">
                                <div class="play-btn-circle">
                                    <i class="fas fa-play"></i>
                                </div>
                            </a>
                        </div>
                        <div class="card-body p-3 d-flex flex-column">
                            <div class="text-muted small font-weight-bold text-uppercase mb-1">
                                <i class="fas fa-cubes text-info mr-1"></i> Módulo: <?= $moduloNome ?>
                            </div>
                            <h6 class="font-weight-bold text-dark card-title-text mb-3">
                                Vídeo Aula: <?= $moduloNome ?>
                            </h6>
                            <button type="button" class="btn btn-success btn-sm btn-block rounded-pill font-weight-bold mt-auto" data-toggle="modal" data-target="#<?= $modalId ?>">
                                <i class="fas fa-play-circle mr-1"></i> Assistir Aula
                            </button>
                        </div>
                    </div>
                </div>
                <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" role="dialog" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-success text-white">
                                <h5 class="modal-title font-weight-bold">
                                    <i class="fas fa-video mr-1"></i> Vídeo Aula - <?= $moduloNome ?>
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="embed-responsive embed-responsive-16by9 bg-dark rounded mb-3 shadow">
                                    <video class="embed-responsive-item js-video-player" controls preload="metadata">
                                        <source src="<?= Html::encode($video['video_url'] ?? '') ?>" type="video/mp4">
                                        Seu navegador não suporta a exibição de vídeos HTML5.
                                    </video>
                                </div>
                                <div class="d-flex justify-content-between align-items-center text-muted small">
                                    <span><i class="fas fa-cubes mr-1"></i> <strong>Módulo:</strong> <?= $moduloNome ?></span>
                                    <?php if ($nomeCategoria): ?>
                                        <span><i class="fas fa-folder mr-1"></i> <strong>Categoria:</strong> <?= Html::encode($nomeCategoria) ?></span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 d-flex align-items-center justify-content-center flex-column">
                <i class="fas fa-video-slash fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">Nenhum vídeo aula encontrado.</h5>
            </div>
        <?php endif; ?>
    </div>
    <div class="d-flex justify-content-center align-items-center mt-3 mb-4">
        <?= LinkPager::widget([
            'pagination' => $dataProvider->getPagination(),
            'options' => ['class' => 'pagination pagination-sm m-0'],
            'linkContainerOptions' => ['class' => 'page-item'],
            'linkOptions' => ['class' => 'page-link'],
            'disabledPageCssClass' => 'disabled',
            'prevPageLabel' => '«',
            'nextPageLabel' => '»',
        ]) ?>
    </div>
</div>
