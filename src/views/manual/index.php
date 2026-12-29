<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\widgets\LinkPager;

/** @var yii\web\View $this */
/** @var dynamikasolucoesweb\suporte\models\Filtro $filtro */
/** @var yii\data\ArrayDataProvider $dataProvider */
/** @var array $categorias */

$this->title = 'Manuais e Guias';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .manual-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        border-radius: 12px;
        overflow: hidden;
    }
    .manual-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.12) !important;
    }

    .manual-icon-box {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bg-warning-light {
        background-color: #fff8e1;
    }

    .card-description-text {
        line-height: 1.5;
        display: -webkit-box;
        -webkit-line-clamp: 3;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .btn-manual-view {
        background-color:rgb(255, 255, 255) !important;
        border: 1px solid #ffc107 !important;
        color: #212529 !important;
        font-weight: 700;
        transition: all 0.2s ease-in-out;
    }

    .btn-manual-view:hover {
        background-color: #ffc107 !important;
        color: #212529 !important;
        border-color: #e0a800 !important;
        box-shadow: 0 2px 6px rgba(255, 193, 7, 0.4);
    }

    .btn-manual-view:hover svg {
        color: #212529 !important;
    }

    .pagination {
        gap: 4px;
        margin-bottom: 0;
    }

    .pagination .page-item .page-link {
        color: #ffc107;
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
        color: #d39e00;
        background-color: #fffdf5;
        border-color: #ffeba8;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .pagination .page-item.active .page-link {
        color: #212529 !important;
        background-color: #ffc107 !important;
        border-color: #ffc107 !important;
        box-shadow: 0 2px 6px rgba(255, 193, 7, 0.35);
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

$manuais = $dataProvider->getModels();
?>

<div class="manual-index">
    <div class="card card-outline card-warning shadow-sm mb-4">
        <div class="card-header">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-filter mr-1 text-warning"></i> Filtrar Conteúdos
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
                                'placeholder' => 'Digite o nome do manual...',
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
                            <?= Html::submitButton('<i class="fas fa-filter mr-1"></i> Filtrar', [
                                'class' => 'btn btn-warning font-weight-bold text-dark'
                            ]) ?>
                            <?= Html::a('<i class="fas fa-times text-muted"></i>', ['index'], [
                                'class' => 'btn btn-default',
                                'title' => 'Limpar Filtros'
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="margin-top: 40px;">
        <h4 class="font-weight-bold text-dark mb-0 d-flex align-items-center">
            <i class="fas fa-book-open text-warning mr-2"></i> Documentação e Manuais Técnicos
        </h4>
        <span class="badge badge-secondary px-3 py-2 font-weight-normal">
            Total: <?= $dataProvider->getTotalCount() ?> manuais encontrados
        </span>
    </div>
    <div class="row">
        <?php if (!empty($manuais)): ?>
            <?php foreach ($manuais as $manual): ?>
                <?php
                    if ($manual === null) continue;
                    $nomeCategoria = $manual['nome_categoria'] ?? null;
                    $documentoUrl = !empty($manual['documento_url']) ? $manual['documento_url'] : null;
                    $modalId = 'modalManual' . $manual['id'];
                    $nomeManual = Html::encode($manual['nome']);
                    $descricaoManual = Html::encode($manual['descricao'] ?? 'Sem descrição informada.');
                ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm border-0 manual-card">
                        <div class="card-header bg-light border-0 pt-4 pb-2 px-4 d-flex align-items-center justify-content-between">
                            <div class="manual-icon-box bg-warning-light text-warning">
                                <i class="fas fa-file-pdf fa-2x"></i>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-dark font-weight-normal px-2 py-1">
                                    <i class="fas fa-file-alt mr-1"></i> PDF
                                </span>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column px-4">
                            <?php if ($nomeCategoria): ?>
                                <div class="mb-2">
                                    <span class="badge badge-warning text-dark px-2 py-1">
                                        <i class="fas fa-folder mr-1"></i> <?= Html::encode($nomeCategoria) ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <h5 class="card-title font-weight-bold text-dark mt-1 mb-2">
                                <?= $nomeManual ?>
                            </h5>
                            <p class="card-text text-muted small flex-grow-1 card-description-text">
                                <?= $descricaoManual ?>
                            </p>
                        </div>
                        <div class="card-footer bg-white border-top-0 pt-0 pb-4 px-4">
                            <div class="btn-group w-100">
                                <?php if ($documentoUrl): ?>
                                    <button type="button" class="btn btn-manual-view" data-toggle="modal" data-target="#<?= $modalId ?>">
                                        <i class="fas fa-eye mr-1 text-warning"></i> Visualizar
                                    </button>
                                    <a href="<?= Html::encode($documentoUrl) ?>" target="_blank" download class="btn btn-warning font-weight-bold text-dark" title="Baixar Arquivo">
                                        <i class="fas fa-download mr-1"></i> Baixar
                                    </a>
                                <?php else: ?>
                                    <button type="button" class="btn btn-block btn-secondary disabled" disabled>
                                        Documento indisponível
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if ($documentoUrl): ?>
                    <div class="modal fade" id="<?= $modalId ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-warning text-dark">
                                    <h5 class="modal-title font-weight-bold">
                                        <i class="fas fa-book-reader mr-1"></i> <?= $nomeManual ?>
                                    </h5>
                                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Fechar">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="embed-responsive embed-responsive-16by9 bg-dark rounded mb-3" style="min-height: 500px;">
                                        <embed src="<?= Html::encode($documentoUrl) ?>" type="application/pdf" class="embed-responsive-item" width="100%" height="100%" />
                                    </div>
                                    <?php if ($nomeCategoria): ?>
                                        <div class="d-flex justify-content-between align-items-center text-muted small">
                                            <span><i class="fas fa-folder mr-1"></i> <strong>Categoria:</strong> <?= Html::encode($nomeCategoria) ?></span>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="modal-footer">
                                    <a href="<?= Html::encode($documentoUrl) ?>" target="_blank" download class="btn btn-warning text-dark font-weight-bold">
                                        <i class="fas fa-download mr-1"></i> Baixar PDF
                                    </a>
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Fechar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 d-flex align-items-center justify-content-center flex-column">
                <i class="fas fa-folder-open fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">Nenhum manual técnico encontrado.</h5>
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
