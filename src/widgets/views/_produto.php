<?php

use yii\helpers\Html;

$imagem = $produto['imagem_url'] ?? '';
$video = $produto['video_url'] . '#t=2';
?>
<?= Html::beginTag('button', [
    'type' => 'button',
    'class' => 'st-produto',
    'title' => $produto['nome'],
    'aria-label' => 'Assistir ao vídeo: ' . $produto['nome'],
    'data-video' => $produto['video_url'],
    'data-nome' => $produto['nome'],
    'data-resumo' => $produto['resumo'] ?? '',
    'data-link' => $produto['link'] ?? '',
]) ?>
    <span class="st-produto-thumb">
        <?php if ($imagem): ?>
            <?= Html::img($imagem, ['alt' => '', 'loading' => 'lazy']) ?>
        <?php else: ?>
            <?= Html::tag('video', '', ['muted' => true, 'playsinline' => true, 'tabindex' => -1, 'preload' => $adiar ? 'none' : 'metadata', $adiar ? 'data-quadro' : 'src' => $video]) ?>
        <?php endif; ?>
        <span class="st-produto-play" aria-hidden="true">&#9654;</span>
    </span>
    <?php if ($adiar): ?>
        <span class="st-produto-nome"><?= Html::encode($produto['nome']) ?></span>
    <?php endif; ?>
<?= Html::endTag('button') ?>
