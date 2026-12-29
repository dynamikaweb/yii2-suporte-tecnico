<?php

use yii\helpers\Html;
use yii\helpers\Url;

$protocolo = Html::encode($chamado['protocolo']);
$titulo = Html::encode($chamado['titulo']);
$corStatus = Html::encode($chamado['cor_status']);
$iconStatus = Html::encode($chamado['icon_status'] ?? 'fas fa-headset');
$statusLabel = Html::encode($chamado['status']);
$dataAtualizacao = !empty($chamado['data_modificacao']) ? Yii::$app->formatter->asDatetime($chamado['data_modificacao'], 'php:d/m/Y à\s H:i') : '-';

$this->title = 'Chamado Técnico n° ' . $protocolo;
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = ['label' => 'Chamados Técnicos', 'url' => ['chamado/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="chamado-view">
    <div class="row">
        <div class="col-lg-8 col-md-7 mb-4">
            <div class="card card-outline card-info shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <span class="text-uppercase text-muted font-weight-bold fw-bold small d-block mb-1">
                        Assunto da Solicitação
                    </span>
                    <h4 class="card-title font-weight-bold fw-bold text-dark mb-0">
                        <?= $titulo ?>
                    </h4>
                </div>
            </div>
            <?= $this->render('/commons/_chat_box', [
                'chamado' => $chamado,
                'mensagens' => $chamado['mensagens'] ?? [],
            ]) ?>
        </div>
        <div class="col-lg-4 col-md-5">
            <div id="status-badge-container" class="mb-4">
                <div class="alert text-white mb-0 border-0 shadow-sm d-flex align-items-center justify-content-between p-3" style="background-color: <?= $corStatus ?> !important;">
                    <div>
                        <span class="text-uppercase opacity-75 font-weight-bold fw-bold small d-block mb-1">Status Atual</span>
                        <h4 class="alert-heading mb-0 font-weight-bold fw-bold"><?= $statusLabel ?></h4>
                    </div>
                    <div class="p-3 bg-white rounded-circle text-white d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                        <i class="<?= $iconStatus ?> fa-2x text-dark"></i>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white border-bottom">
                    <h5 class="card-title font-weight-bold fw-bold mb-0 text-dark">
                        <i class="fas fa-info-circle mr-2 me-2 text-info"></i> Informações do Chamado
                    </h5>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush small">
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-hashtag mr-2 me-2"></i> Protocolo</span>
                            <strong class="text-dark"><?= $protocolo ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-user-shield mr-2 me-2"></i> Atendido por</span>
                            <strong class="text-dark"><?= Html::encode($chamado['atendido_por'] ?? 'Não atribuído') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-envelope mr-2 me-2"></i> E-mail de contato</span>
                            <strong class="text-dark"><?= Html::encode($chamado['email_contato'] ?? 'Não informado') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-folder mr-2 me-2"></i> Categoria</span>
                            <span class="badge badge-light bg-light border text-muted"><?= Html::encode($chamado['nome_categoria'] ?? 'Suporte Geral') ?></span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-hourglass-half mr-2 me-2"></i> Prazo de Resposta</span>
                            <strong class="text-dark"><?= Html::encode($chamado['prazo_resposta'] ?? 'Aguarde, retorno em breve!') ?></strong>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center p-3">
                            <span class="text-muted"><i class="fas fa-history mr-2 me-2"></i> Última Atualização</span>
                            <strong class="text-dark"><?= $dataAtualizacao ?></strong>
                        </li>
                    </ul>
                </div>
                <div class="card-footer bg-light border-top p-3">
                    <a href="<?= Url::to(['chamado/index']) ?>" class="btn btn-outline-secondary w-100 font-weight-bold fw-bold">
                        <i class="fas fa-arrow-left mr-1 me-1"></i> Voltar para Chamados
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
