<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */
/** @var array $chamado */
/** @var array $mensagens */
/** @var string|int $id */

$id = $chamado['id'] ?? $id ?? null;
$mensagens = $chamado['mensagens'] ?? $mensagens ?? [];
$status = $chamado['status'] ?? 'Aberto';

$statusLower = mb_strtolower((string)$status, 'UTF-8');
$isFinalizado = in_array($statusLower, ['finalizado']);
$actionUrl = Url::to(['chamado/enviar-mensagem', 'id' => $id]);

$this->registerCss("
    .chamado-chat-body {
        background-color: #f8fafc;
        max-height: 450px;
        min-height: 250px;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .chamado-chat-item {
        display: flex;
        gap: 12px;
        margin-bottom: 12px;
        width: 100%;
    }

    .chat-item-left {
        flex-direction: row;
    }

    .chat-item-right {
        flex-direction: row-reverse;
    }

    .chat-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #ffffff;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    .chat-content-wrapper {
        display: flex;
        flex-direction: column;
        max-width: 75%;
    }

    .chat-item-left .chat-content-wrapper {
        align-items: flex-start;
    }

    .chat-item-right .chat-content-wrapper {
        align-items: flex-end;
    }

    .chat-meta {
        display: flex;
        flex-direction: column;
        margin-bottom: 6px;
    }

    .chat-item-left .chat-meta {
        align-items: flex-start;
    }

    .chat-item-right .chat-meta {
        align-items: flex-end;
    }

    .chat-author {
        font-weight: 700;
        font-size: 0.85rem;
        color: #334155;
        line-height: 1.2;
    }

    .chat-time {
        font-size: 0.70rem;
        color: #94a3b8;
        font-weight: 400;
        margin-top: 1px;
    }

    .chat-bubble {
        padding: 10px 14px;
        font-size: 0.92rem;
        border-radius: 12px;
        word-break: break-word;
        box-shadow: 0 1px 3px rgba(0,0,0,0.05);
    }

    .chat-item-left .chat-bubble {
        background-color: #ffffff;
        color: #1e293b;
        border: 1px solid #e2e8f0;
        border-top-left-radius: 2px;
    }

    .chat-item-right .chat-bubble {
        background-color: #17a2b8;
        color: #ffffff;
        border-top-right-radius: 2px;
    }

    .chat-item-right .chat-bubble p {
        color: #ffffff !important;
        margin-bottom: 0;
    }

    .chat-text p {
        margin-bottom: 0;
    }

    .chat-attachment-box {
        margin-top: 8px;
        padding-top: 8px;
        border-top: 1px solid rgba(0,0,0,0.08);
    }

    .chat-item-right .chat-attachment-box {
        border-top-color: rgba(255,255,255,0.2);
    }

    .chat-img-link img {
        max-width: 180px;
        border-radius: 8px;
        margin-bottom: 6px;
        display: block;
    }

    .chat-file-card {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        font-size: 0.8rem;
        font-weight: 600;
        padding: 4px 8px;
        border-radius: 6px;
    }

    .chat-item-left .chat-file-card {
        background: #f1f5f9;
        color: #17a2b8;
    }

    .chat-item-right .chat-file-card {
        background: rgba(255,255,255,0.2);
        color: #ffffff;
    }
");

$this->registerJs("
    (function() {
        const \$chatBody = $('#chamado-chat-body-{$id}');

        function scrollToBottom() {
            if (\$chatBody.length) {
                \$chatBody.scrollTop(\$chatBody[0].scrollHeight);
            }
        }

        scrollToBottom();

        setTimeout(scrollToBottom, 150);

        \$chatBody.find('img').on('load', scrollToBottom);

        $('#btn-attach-{$id}').on('click', function() {
            $('#file-input-{$id}').click();
        });

        $('#file-input-{$id}').on('change', function() {
            if (this.files && this.files.length > 0) {
                const fileNameText = this.files.length === 1 ? this.files[0].name : this.files.length + ' arquivos selecionados';

                $('#file-name-{$id}').text(fileNameText);
                $('#file-preview-{$id}').show();
            }
        });

        $('#btn-remove-file-{$id}').on('click', function() {
            $('#file-input-{$id}').val('');
            $('#file-preview-{$id}').hide();
        });

        $('#chamado-chat-form-{$id}').off('submit').on('submit', function(e) {
            e.preventDefault();

            const \$form = $(this);
            const \$btnSubmit = \$form.find('button[type=\"submit\"]');

            if (\$btnSubmit.is(':disabled')) {
                return false;
            }

            const formData = new FormData(this);
            const originalBtnHtml = \$btnSubmit.html();

            \$btnSubmit.prop('disabled', true).css('pointer-events', 'none').html('<i class=\"fas fa-spinner fa-spin mr-1\"></i> Enviando...');

            $.ajax({
                url: \$form.attr('action'),
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    if (response.success && response.html) {
                        \$chatBody.find('.text-center.py-4').remove();
                        \$chatBody.append(response.html);

                        \$form.find('input[name=\"descricao\"]').val('');
                        $('#file-input-{$id}').val('');
                        $('#file-preview-{$id}').hide();

                        \$chatBody.animate({ scrollTop: \$chatBody[0].scrollHeight }, 300);
                    }
                },
                error: function(xhr) {
                    let errorMsg = 'Erro ao enviar a mensagem.';

                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        errorMsg = Array.isArray(errors) ? errors.join('<br>') : Object.values(errors).flat().join('<br>');
                    }

                    if (typeof showToast === 'function') {
                        showToast('error', errorMsg, 'danger');
                    } else {
                        alert(errorMsg);
                    }
                },
                complete: function() {
                    \$btnSubmit.prop('disabled', false).css('pointer-events', 'auto').html(originalBtnHtml);
                }
            });
        });
    })();
", View::POS_READY);
?>

<div class="card card-outline card-info shadow-sm chamado-chat-card">
    <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
        <h6 class="card-title font-weight-bold text-dark mb-0">
            <i class="fas fa-comments text-info mr-2"></i> Histórico de Mensagens
        </h6>
    </div>
    <div id="chamado-chat-body-<?= $id ?>" class="card-body chamado-chat-body">
        <?php if (!empty($mensagens)): ?>
            <?php foreach ($mensagens as $mensagem): ?>
                <?= $this->render('_chat_item', ['mensagem' => $mensagem]) ?>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="text-center py-4 text-muted">
                <i class="far fa-comment-dots fa-2x mb-2 d-block opacity-50"></i>
                Nenhuma mensagem registrada neste chamado.
            </div>
        <?php endif; ?>
    </div>
    <div class="card-footer bg-white py-3">
        <?php if (!$isFinalizado): ?>
            <form action="<?= $actionUrl ?>" method="POST" enctype="multipart/form-data" id="chamado-chat-form-<?= $id ?>" class="chamado-chat-form">
                <?= Html::hiddenInput(Yii::$app->request->csrfParam, Yii::$app->request->csrfToken) ?>
                <input type="hidden" name="id_chamado" value="<?= $id ?>">
                <div id="file-preview-<?= $id ?>" class="mb-2" style="display: none;">
                    <span class="badge badge-light border text-info px-2 py-1">
                        <i class="fas fa-paperclip mr-1"></i> <span id="file-name-<?= $id ?>"></span>
                        <button type="button" class="btn btn-link btn-xs text-danger ml-1 p-0" id="btn-remove-file-<?= $id ?>">
                            <i class="fas fa-times"></i>
                        </button>
                    </span>
                </div>
                <div class="input-group">
                    <div class="input-group-prepend">
                        <input type="file" name="files[]" id="file-input-<?= $id ?>" class="d-none" multiple>
                        <button type="button" class="btn btn-outline-secondary h-100" id="btn-attach-<?= $id ?>" title="Anexar arquivo">
                            <i class="fas fa-paperclip"></i>
                        </button>
                    </div>
                    <input type="text" name="descricao" class="form-control" placeholder="Digite sua resposta..." required autocomplete="off">
                    <div class="input-group-append">
                        <button type="submit" class="btn btn-info font-weight-bold px-4">
                            <i class="fas fa-paper-plane mr-1"></i> Enviar
                        </button>
                    </div>
                </div>
            </form>
        <?php else: ?>
            <div class="text-center text-muted small py-1">
                <i class="fas fa-lock mr-1"></i> Este chamado foi finalizado e não aceita novas respostas.
            </div>
        <?php endif; ?>
    </div>
</div>
