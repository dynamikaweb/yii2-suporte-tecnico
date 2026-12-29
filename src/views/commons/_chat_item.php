<?php

use yii\helpers\Html;
use yii\helpers\HtmlPurifier;

/** @var yii\web\View $this */
/** @var array $mensagem */

$msg = (array) $mensagem;

$isSuporte = !empty($msg['is_suporte']);
$isRight = $isSuporte;

$autorLabel = Html::encode($msg['autor_nome'] ?? 'Atendimento');
$avatarUrl = Html::encode($msg['autor_avatar_url'] ?? '');

$dataCriacao = !empty($msg['data_criacao']) ? Yii::$app->formatter->asDatetime($msg['data_criacao'], 'php:d/m/Y à\s H:i') : '-';

$descricao = HtmlPurifier::process($msg['descricao'] ?? '');
$arquivos = $msg['arquivos'] ?? [];
?>

<div class="chamado-chat-item <?= $isRight ? 'chat-item-right' : 'chat-item-left' ?>">
    <img class="chat-avatar" src="<?= $avatarUrl ?>" alt="<?= $autorLabel ?>" title="<?= $autorLabel ?>">
    <div class="chat-content-wrapper">
        <div class="chat-meta">
            <span class="chat-author"><?= $autorLabel ?></span>
            <span class="chat-time"><?= $dataCriacao ?></span>
        </div>
        <div class="chat-bubble">
            <div class="chat-text">
                <?= $descricao ?>
            </div>
            <?php if (!empty($arquivos)): ?>
                <div class="chat-attachment-box">
                    <?php foreach ($arquivos as $arq): ?>
                        <?php
                            $url = Html::encode($arq['url'] ?? '#');
                            $nome = Html::encode($arq['nome_original'] ?? 'Anexo');
                            $isImagem = !empty($arq['is_imagem']);
                        ?>
                        <?php if ($isImagem): ?>
                            <a href="<?= $url ?>" target="_blank" class="chat-img-link" title="Visualizar Imagem">
                                <img src="<?= $url ?>" alt="<?= $nome ?>">
                            </a>
                        <?php endif; ?>
                        <a href="<?= $url ?>" target="_blank" class="chat-file-card" title="Baixar <?= $nome ?>">
                            <i class="fas fa-paperclip"></i>
                            <span><?= $nome ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
