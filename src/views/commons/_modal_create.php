<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\ActiveForm;
use kartik\file\FileInput;

/** @var yii\web\View $this */
/** @var dynamikasolucoesweb\suporte\models\Chamado $model */
/** @var array $categorias */
/** @var array $prioridades */

$editor = $this->context->module->editor;
?>

<div class="modal fade" id="modalNovoChamado" tabindex="-1" role="dialog" aria-labelledby="modalNovoChamadoLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title font-weight-bold" id="modalNovoChamadoLabel">
                    <i class="fas fa-headset mr-1"></i> Abrir Chamado Técnico
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Fechar">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?php $form = ActiveForm::begin([
                'id' => 'formNovoChamado',
                'action' => Url::to(['chamado/create']),
                'method' => 'post',
                'options' => ['enctype' => 'multipart/form-data'],
            ]); ?>
                <div class="modal-body">
                    <div class="callout callout-info bg-light mb-3" style="background-color: #f8f9fa !important;">
                        <h6 class="font-weight-bold text-dark mb-1">
                            <i class="fas fa-info-circle text-info mr-1"></i> Canal Oficial de Atendimento
                        </h6>
                        <p class="mb-1 text-secondary small">
                            Solicitações por e-mail ou Telefone/WhatsApp não são recebidas pelo suporte.
                        </p>
                        <p class="mb-0 text-muted small">
                            Prazo de resposta: até <strong>3 (três) dias úteis</strong>.
                        </p>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-1">
                            <?= $form->field($model, 'titulo')->textInput([
                                'placeholder' => 'Informe o título da solicitação'
                            ]) ?>
                        </div>

                        <div class="col-md-6 mb-1">
                            <?= $form->field($model, 'email_contato')->input('email', [
                                'placeholder' => 'seu@email.com'
                            ]) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-1">
                            <?= $form->field($model, 'id_chamado_categoria')->dropDownList($categorias, [
                                'prompt' => 'Selecione uma categoria',
                                'class' => 'form-control custom-select'
                            ]) ?>
                        </div>
                        <div class="col-md-6 mb-1">
                            <?= $form->field($model, 'prioridade')->dropDownList($prioridades, [
                                'prompt' => 'Selecione a prioridade',
                                'class' => 'form-control custom-select'
                            ]) ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <?php if ($editor && is_file(Yii::getAlias($editor))): ?>
                                <?= $this->render($editor, [
                                    'attribute' => 'descricao',
                                    'model' => $model,
                                    'form' => $form,
                                ]) ?>
                            <?php else: ?>
                                <?= $form->field($model, 'descricao')->textarea(['rows' => 8]) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <?php if (class_exists('\kartik\file\FileInput')): ?>
                                <?= $form->field($model, 'files[]')->widget(FileInput::class, [
                                    'options' => [
                                        'multiple' => true,
                                        'accept' => 'image/*, application/pdf, .zip, .rar',
                                    ],
                                    'pluginOptions' => [
                                        'showPreview' => false,
                                        'showCaption' => true,
                                        'showRemove' => false,
                                        'showUpload' => false,
                                    ],
                                ]) ?>
                            <?php else: ?>
                                <?= $form->field($model, 'files[]')->fileInput([
                                    'multiple' => true,
                                    'accept' => 'image/*, application/pdf, .zip, .rar'
                                ]) ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <?= Html::submitButton('<i class="fas fa-paper-plane mr-1"></i> Abrir Chamado', [
                        'class' => 'btn btn-info px-4 font-weight-bold'
                    ]) ?>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
