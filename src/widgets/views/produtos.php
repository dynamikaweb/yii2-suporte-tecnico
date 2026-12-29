<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var string $id */
/** @var string $titulo */
/** @var array $produtos */

$this->registerCss("
    .st-produtos { margin: 30px 0; }
    .st-produtos-lista { display: grid; grid-template-columns: repeat(auto-fill, minmax(min(100%, 260px), 1fr)); gap: 20px; }
    .st-produto { display: flex; flex-direction: column; overflow: hidden; background: #fff; border: 1px solid #dee2e6; border-radius: 10px; }
    .st-produto-capa { display: flex; align-items: center; justify-content: center; width: 100%; aspect-ratio: 16 / 9; padding: 0; border: 0; background: #1e293b center / cover no-repeat; cursor: pointer; }
    .st-produto-play { display: flex; align-items: center; justify-content: center; width: 52px; height: 52px; border-radius: 50%; background: rgba(0, 0, 0, .65); color: #fff; }
    .st-produto-capa:hover .st-produto-play { background: #000; }
    .st-produto-texto { display: flex; flex: 1; flex-direction: column; align-items: flex-start; gap: 6px; padding: 15px; }
    .st-produto-texto h5, .st-produto-texto p { margin: 0; }
    .st-produto-texto a { margin-top: auto; }
    .st-produto-video { width: min(960px, calc(100vw - 32px)); padding: 16px; border: 0; border-radius: 10px; }
    .st-produto-video::backdrop { background: rgba(0, 0, 0, .7); }
    .st-produto-video video { display: block; width: 100%; max-height: 70vh; background: #000; }
    .st-produto-video-topo { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
", [], 'st-produtos');

$this->registerJs("
    document.querySelectorAll('.st-produtos').forEach(function (secao) {
        var janela = secao.querySelector('dialog');
        var video = janela.querySelector('video');
        secao.addEventListener('click', function (e) {
            var capa = e.target.closest('[data-video]');
            if (capa) {
                janela.querySelector('strong').textContent = capa.dataset.nome;
                video.src = capa.dataset.video;
                janela.showModal();
                video.play().catch(function () {});
            } else if (e.target === janela || e.target.closest('[data-fechar]')) {
                janela.close();
            }
        });
        janela.addEventListener('close', function () {
            video.pause();
            video.removeAttribute('src');
            video.load();
        });
    });
", \yii\web\View::POS_END, 'st-produtos');
?>

<section class="st-produtos" id="<?= $id ?>">
    <h4 class="font-weight-bold mb-3"><?= Html::encode($titulo) ?></h4>
    <div class="st-produtos-lista">
        <?php foreach ($produtos as $produto): ?>
            <article class="st-produto">
                <?php if (!empty($produto['video_url'])): ?>
                    <?= Html::button('<span class="st-produto-play" aria-hidden="true">&#9654;</span>', [
                        'class' => 'st-produto-capa',
                        'aria-label' => 'Assistir ao vídeo: ' . $produto['nome'],
                        'data-video' => $produto['video_url'],
                        'data-nome' => $produto['nome'],
                        'style' => empty($produto['imagem_url']) ? null : 'background-image: url("' . str_replace(['"', '\\', "\n"], ['%22', '%5C', ''], $produto['imagem_url']) . '")',
                    ]) ?>
                <?php endif; ?>
                <div class="st-produto-texto">
                    <h5 class="font-weight-bold"><?= Html::encode($produto['nome']) ?></h5>
                    <?php if (!empty($produto['resumo'])): ?>
                        <p><?= Html::encode($produto['resumo']) ?></p>
                    <?php endif; ?>
                    <?php if (!empty($produto['link'])): ?>
                        <?= Html::a('Saiba mais', $produto['link'], ['target' => '_blank', 'rel' => 'noopener']) ?>
                    <?php endif; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
    <dialog class="st-produto-video" aria-label="Vídeo do produto">
        <div class="st-produto-video-topo">
            <strong></strong>
            <button type="button" class="btn btn-secondary btn-sm" data-fechar>Fechar</button>
        </div>
        <video controls preload="none"></video>
    </dialog>
</section>
