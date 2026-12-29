<?php

use yii\helpers\Html;
use yii\web\View;

$pasta = dirname(__DIR__, 2) . '/assets';
$this->registerCss(file_get_contents($pasta . '/produtos.css'), [], 'st-produtos');
$this->registerJs(file_get_contents($pasta . '/produtos.js'), View::POS_END, 'st-produtos');
?>

<section class="st-produtos" id="<?= $id ?>" aria-label="<?= Html::encode($titulo ?: 'Produtos') ?>">
    <?php if ($titulo): ?>
        <h4 class="st-produtos-titulo"><?= Html::encode($titulo) ?></h4>
    <?php endif; ?>
    <div class="st-produtos-lista">
        <?php foreach ($produtos as $produto): ?>
            <?= $this->render('_produto', ['produto' => $produto, 'adiar' => false]) ?>
        <?php endforeach; ?>
    </div>

    <?php if ($popup): ?>
        <?= Html::beginTag('dialog', [
            'class' => 'st-janela st-produtos-popup',
            'aria-label' => $titulo ?: 'Produtos',
            'data-chave' => 'st-produtos-' . $usuario,
            'data-intervalo' => $intervalo,
        ]) ?>
            <div class="st-janela-corpo">
                <div class="st-janela-topo">
                    <strong><?= Html::encode($titulo) ?></strong>
                    <button type="button" class="st-janela-x" data-fechar aria-label="Fechar">&times;</button>
                </div>
                <div class="st-produtos-lista">
                    <?php foreach ($produtos as $produto): ?>
                        <?= $this->render('_produto', ['produto' => $produto, 'adiar' => true]) ?>
                    <?php endforeach; ?>
                </div>
                <div class="st-janela-rodape">
                    <label><input type="checkbox" data-nunca> Não quero mais visualizar</label>
                    <button type="button" class="btn btn-secondary btn-sm" data-fechar>Fechar</button>
                </div>
            </div>
        <?= Html::endTag('dialog') ?>
    <?php endif; ?>

    <dialog class="st-janela st-produto-video" aria-label="Vídeo do produto">
        <div class="st-janela-corpo">
            <div class="st-janela-topo">
                <strong data-nome></strong>
                <button type="button" class="st-janela-x" data-fechar aria-label="Fechar">&times;</button>
            </div>
            <video controls preload="none"></video>
            <p data-resumo></p>
            <a data-link target="_blank" rel="noopener">Saiba mais</a>
        </div>
    </dialog>
</section>
