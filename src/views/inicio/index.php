<?php

use dynamikasolucoesweb\suporte\widgets\Produtos;
use yii\helpers\Html;
use yii\helpers\HtmlPurifier;
use yii\helpers\Url;

/** @var yii\web\View $this */
/** @var array $chamados */
/** @var array $categorias */
/** @var array $prioridades */
/** @var array $banners */
/** @var array $avisos */
/** @var array $produtos */
/** @var dynamikasolucoesweb\suporte\models\Chamado $model */

$this->title = 'Suporte Técnico';

$this->registerCss("
    .small-box .inner h3 { font-size: clamp(1.1rem, 5vw, 2.2rem); }
    .hover-shadow {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hover-shadow:hover {
        transform: translateY(-3px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
    }

    .style-ticket-card {
        transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
        border-radius: 8px;
        overflow: hidden;
        background-color: #ffffff;
    }
    .style-ticket-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0,0,0,0.1) !important;
    }

    .callout-alerta {
        border-left-width: 5px !important;
        border-radius: 8px;
        background-color: #ffffff !important;
        border-left: 5px solid #ffc107;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .callout-alerta:hover {
        box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.08) !important;
    }

    @keyframes pulse-subtle {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }
    .pulse-badge {
        animation: pulse-subtle 2s infinite ease-in-out;
    }
");
?>

<div class="container-fluid pl-0 pr-0" style="margin-top: -25px;">
    <?php if (!empty($avisos)): ?>
        <div class="row mb-3">
            <div class="col-12">
                <?php foreach ($avisos as $alerta): ?>
                    <?php
                    $titulo = Html::encode($alerta['nome'] ?? 'Aviso Importante');
                    $mensagem = HtmlPurifier::process($alerta['descricao'] ?? '');
                    ?>
                    <div class="callout bg-white shadow-sm mb-3 callout-alerta">
                        <div class="d-flex align-items-start">
                            <div class="mr-3 text-warning" style="font-size: 1.5rem; line-height: 1;">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <h5 class="font-weight-bold text-dark mb-0">
                                        <?= $titulo ?>
                                    </h5>
                                </div>
                                <div class="text-secondary small mb-0">
                                    <?= $mensagem ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="row mb-3">
        <div class="col-lg-3 col-6">
            <a href="#" class="text-decoration-none text-white" data-toggle="modal" data-target="#modalNovoChamado">
                <div class="small-box bg-maroon shadow-sm hover-shadow">
                    <div class="inner">
                        <h3>Novo</h3>
                        <p>Abrir Chamado</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <a href="<?= Url::to(['chamado/index']) ?>" class="text-decoration-none text-white">
                <div class="small-box bg-info shadow-sm hover-shadow">
                    <div class="inner">
                        <h3>Todos</h3>
                        <p>Listar Chamados</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <a href="<?= Url::to(['video-aula/index']) ?>" class="text-decoration-none text-white">
                <div class="small-box bg-success shadow-sm hover-shadow">
                    <div class="inner">
                        <h3>Aulas</h3>
                        <p>Vídeos Tutoriais</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-video"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-lg-3 col-6">
            <a href="<?= Url::to(['manual/index']) ?>" class="text-decoration-none text-white">
                <div class="small-box bg-warning shadow-sm hover-shadow">
                    <div class="inner">
                        <h3>Manuais</h3>
                        <p>Documentação e Guias</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-book"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <?php if (!empty($banners)): ?>
        <div class="row mb-4">
            <?php foreach ($banners as $banner): ?>
                <?php
                $hasLink = !empty($banner['link']);
                $linkUrl = $hasLink ? $banner['link'] : 'javascript:void(0)';
                $legenda = !empty($banner['legenda']) ? Html::encode($banner['legenda']) : '';
                ?>
                <div class="<?= count($banners) == 1 ? 'col-md-12' : 'col-md-6' ?> mb-3 mb-md-0">
                    <a href="<?= Html::encode($linkUrl) ?>" <?= $hasLink ? 'target="_blank" rel="noopener noreferrer"' : '' ?> class="d-block banner-promo-link">
                        <div class="card border-0 shadow-sm overflow-hidden mb-0 style-banner-card">
                            <img src="<?= Html::encode($banner['imagem_url']) ?>" alt="<?= $legenda ?>" title="<?= $legenda ?>" class="img-fluid w-100 banner-promo-img">
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
        <h4 class="font-weight-bold text-dark mb-0 d-flex align-items-center">
            <i class="fas fa-headset text-info mr-2"></i> Meus Chamados
        </h4>
        <span class="badge badge-secondary px-3 py-2 font-weight-normal">
            Total: <?= count($chamados) ?> chamados
        </span>
    </div>

    <div class="row">
        <?php if (!empty($chamados)): ?>
            <?php foreach ($chamados as $chamado): ?>
                <?php
                    $corHex = Html::encode($chamado['cor_status']);
                    $hasNovaMensagem = !empty($chamado['tem_nova_mensagem_dynamika']);
                    $dataFormatada = !empty($chamado['data_modificacao']) ? Yii::$app->formatter->asDatetime($chamado['data_modificacao'], 'php:d/m/Y à\s H:i') : '-';
                    $titulo = Html::encode($chamado['titulo']);
                    $protocolo = Html::encode($chamado['protocolo']);
                    $categoria = Html::encode($chamado['nome_categoria'] ?? '');
                    $status = Html::encode($chamado['status']);
                    $atendidoPor = Html::encode($chamado['atendido_por'] ?? '');
                    $prazo = Html::encode($chamado['prazo_resposta'] ?? 'N/A');
                ?>
                <div class="col-md-6 col-lg-6 mb-4">
                    <a href="<?= Url::to(['chamado/view', 'id' => $chamado['id']]) ?>" class="text-decoration-none d-block h-100">
                        <div class="card h-100 shadow-sm style-ticket-card" style="border-left: 5px solid <?= $corHex ?> !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div class="pr-2">
                                        <h5 class="card-title font-weight-bold text-dark mb-1">
                                            <?= $titulo ?>
                                        </h5>
                                        <?php if ($categoria): ?>
                                            <div>
                                                <span class="badge badge-light border text-muted px-2 py-1">
                                                    <i class="fas fa-folder mr-1"></i> <?= $categoria ?>
                                                </span>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex flex-column align-items-end" style="gap: 4px;">
                                        <span class="badge px-2 py-1 text-white shadow-sm" style="background-color: <?= $corHex ?>; font-size: 0.82rem;">
                                            <?= $status ?>
                                        </span>
                                        <?php if ($hasNovaMensagem): ?>
                                            <span class="badge badge-danger text-white font-weight-bold px-2 py-1 shadow-sm pulse-badge" title="Há uma nova resposta no chamado!">
                                                <i class="fas fa-bell mr-1 text-white"></i> Nova Mensagem
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <p class="text-muted small mb-3">
                                    <i class="fas fa-hashtag mr-1"></i> Protocolo: <strong><?= $protocolo ?></strong>
                                </p>
                                <hr class="my-2">
                                <ul class="list-unstyled text-sm text-secondary mb-0">
                                    <li class="mb-1">
                                        <i class="fas fa-history text-muted mr-2"></i>
                                        <strong>Última Atualização:</strong> <?= $dataFormatada ?>
                                    </li>
                                    <?php if ($atendidoPor): ?>
                                        <li class="mb-1 d-flex align-items-center">
                                            <i class="fas fa-user-shield text-muted mr-2"></i>
                                            <strong>Atendido por:</strong>
                                            <span class="ml-2 d-inline-flex align-items-center text-dark font-weight-bold">
                                                <?php if (!empty($chamado['atendido_por_imagem_url'])): ?>
                                                    <img src="<?= Html::encode($chamado['atendido_por_imagem_url']) ?>" alt="<?= $atendidoPor ?>" class="rounded-circle mr-1 shadow-sm" style="width: 20px; height: 20px; object-fit: cover;">
                                                <?php else: ?>
                                                    <i class="fas fa-user-circle text-muted mr-1"></i>
                                                <?php endif; ?>
                                                <?= $atendidoPor ?>
                                            </span>
                                        </li>
                                    <?php endif; ?>
                                    <li>
                                        <i class="fas fa-clock text-muted mr-2"></i>
                                        <strong>Prazo para Resposta:</strong>
                                        <span class="text-dark font-weight-bold"><?= $prazo ?></span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12 text-center py-5 d-flex align-items-center justify-content-center flex-column">
                <i class="fas fa-ticket-alt fa-3x text-muted mb-3 d-block"></i>
                <h5 class="text-muted">Nenhum chamado aberto ou em andamento encontrado.</h5>
            </div>
        <?php endif; ?>
    </div>

    <?= Produtos::widget(['produtos' => $produtos]) ?>
</div>

<?= $this->render('../commons/_modal_create', [
    'model' => $model,
    'categorias' => $categorias,
    'prioridades' => $prioridades,
]) ?>
