<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var dynamikasolucoesweb\suporte\models\Filtro $filtro */
/** @var yii\data\ArrayDataProvider $dataProvider */
/** @var array $categorias */
/** @var array $prioridades */

$this->title = 'Chamados Técnicos';
$this->params['breadcrumbs'][] = ['label' => 'Suporte Técnico', 'url' => ['inicio/index']];
$this->params['breadcrumbs'][] = $this->title;

$this->registerCss("
    .table td, .table th {
        vertical-align: middle !important;
    }
    .badge-protocolo {
        font-size: 0.85rem;
        padding: 6px 10px;
    }
    .summary {
        background-color: transparent !important;
        font-size: 0.875rem;
        color: #6c757d;
    }

    .pagination {
        gap: 4px; /* Espaçamento entre os botões */
        margin-bottom: 0;
    }

    .pagination .page-item .page-link {
        color: #17a2b8;
        background-color: #ffffff;
        border: 1px solid #dee2e6;
        border-radius: 6px !important; /* Cantos levemente arredondados */
        padding: 6px 12px;
        font-weight: 600;
        font-size: 0.85rem;
        transition: all 0.2s ease-in-out;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
    }

    .pagination .page-item .page-link:hover {
        color:rgb(24, 95, 128);
        background-color: #f1f5f9;
        border-color: #cbd5e1;
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(0, 0, 0, 0.1);
    }

    .pagination .page-item.active .page-link {
        color: #ffffff !important;
        background-color: #00c0ef !important;
        border-color: #00c0ef !important;
        box-shadow: 0 2px 6px rgba(46, 191, 216, 0.35);
    }

    /* Estado Desabilitado (Primeira/Última quando indisponível) */
    .pagination .page-item.disabled .page-link {
        color: #94a3b8 !important;
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
        opacity: 0.7;
        box-shadow: none;
        cursor: not-allowed;
    }
");
?>

<div class="chamado-index">
    <div class="card card-outline card-info shadow-sm mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h5 class="card-title font-weight-bold text-dark mb-0">
                <i class="fas fa-filter mr-1 text-info"></i> Filtrar Chamados
            </h5>
            <button type="button" class="btn btn-info font-weight-bold shadow-sm" data-toggle="modal" data-target="#modalNovoChamado">
                <i class="fas fa-plus-circle mr-1"></i> Novo Chamado
            </button>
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
                                'placeholder' => 'Buscar por protocolo, título...',
                            ]) ?>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <?= Html::activeDropDownList($filtro, 'categoria', $categorias, [
                            'prompt' => 'Todas as Categorias',
                            'class' => 'form-control custom-select',
                        ]) ?>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <div class="btn-group w-100">
                            <?= Html::submitButton('<i class="fas fa-filter mr-1"></i> Filtrar', [
                                'class' => 'btn btn-info font-weight-bold text-nowrap px-2',
                            ]) ?>
                            <?= Html::a('<i class="fas fa-times text-muted"></i>', ['index'], [
                                'class' => 'btn btn-default',
                                'title' => 'Limpar Filtros',
                            ]) ?>
                        </div>
                    </div>
                </div>
            <?php ActiveForm::end(); ?>
        </div>
    </div>

    <div class="card shadow-sm border-0 overflow-hidden">
        <div class="card-body p-0 table-responsive">
        <?= GridView::widget([
            'dataProvider' => $dataProvider,
            'tableOptions' => ['class' => 'table table-hover table-striped mb-0'],
            'layout' => "{items}\n<div class=\"d-flex flex-column flex-md-row justify-content-between align-items-center bg-light px-3 \"><div>{summary}</div><div>{pager}</div></div>",
            'summary' => 'Exibindo <strong>{begin} - {end}</strong> de <strong>{totalCount}</strong> chamados',
            'pager' => [
                'class' => \yii\widgets\LinkPager::class,
                'options' => ['class' => 'pagination pagination-sm m-0'],
                'linkContainerOptions' => ['class' => 'page-item'],
                'linkOptions' => ['class' => 'page-link'],
                'disabledPageCssClass' => 'disabled',
                'prevPageLabel' => '«',
                'nextPageLabel' => '»',
            ],
            'columns' => [
                [
                    'attribute' => 'protocolo',
                    'label' => 'Protocolo',
                    'format' => 'raw',
                    'headerOptions' => ['style' => 'width: 120px;', 'class' => 'text-center'],
                    'contentOptions' => ['class' => 'text-center'],
                    'value' => function ($model) {
                        return '<span class="badge badge-light border text-dark badge-protocolo"><i class="fas fa-hashtag text-muted mr-1"></i>' . Html::encode($model['protocolo']) . '</span>';
                    },
                ],
                [
                    'attribute' => 'titulo',
                    'label' => 'Assunto',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $titulo = Html::encode($model['titulo']);
                        $hasNova = !empty($model['tem_nova_mensagem_dynamika']);

                        $badgeNova = '';
                        if ($hasNova) {
                            $badgeNova = ' <span class="badge badge-danger text-white font-weight-bold ml-2 pulse-badge" title="Há uma nova resposta no chamado!"><i class="fas fa-bell mr-1"></i> Nova mensagem</span>';
                        }

                        return '<div class="font-weight-bold text-dark d-inline-flex align-items-center">' . $titulo . $badgeNova . '</div>';
                    },
                ],
                [
                    'attribute' => 'nome_categoria',
                    'label' => 'Categoria',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $categoria = Html::encode($model['nome_categoria'] ?? 'Geral');
                        return '<span class="badge badge-light border text-secondary px-2 py-1"><i class="fas fa-folder mr-1"></i>' . $categoria . '</span>';
                    },
                ],
                [
                    'label' => 'Atendido Por',
                    'format' => 'raw',
                    'value' => function ($model) {
                        if (empty($model['atendido_por'])) {
                            return '<span class="text-muted small"><i class="fas fa-user-clock mr-2"></i>Aguardando</span>';
                        }

                        $nome = Html::encode($model['atendido_por']);
                        $avatarUrl = Html::encode($model['atendido_por_imagem_url']);

                        if ($avatarUrl) {
                            $avatar = Html::img($avatarUrl, [
                                'class' => 'rounded-circle mr-2 shadow-sm',
                                'style' => 'width: 24px; height: 24px; object-fit: cover;',
                                'alt' => $nome,
                            ]);
                            return '<div class="d-inline-flex align-items-center small font-weight-bold text-dark">' . $avatar . $nome . '</div>';
                        }

                        return '<span class="small font-weight-bold text-dark"><i class="fas fa-user-circle text-muted mr-1"></i>' . $nome . '</span>';
                    },
                ],
                [
                    'attribute' => 'status',
                    'label' => 'Status',
                    'format' => 'raw',
                    'value' => function ($model) {
                        $cor = Html::encode($model['cor_status']);
                        $status = Html::encode($model['status']);

                        return "<span class=\"badge text-white px-2 py-1 shadow-sm\" style=\"background-color: {$cor}; font-size: 0.82rem;\">{$status}</span>";
                    },
                ],
                [
                    'attribute' => 'data_modificacao',
                    'label' => 'Última Atualização',
                    'contentOptions' => ['class' => 'text-muted small'],
                    'value' => function ($model) {
                        return !empty($model['data_modificacao']) ? Yii::$app->formatter->asDatetime($model['data_modificacao'], 'php:d/m/Y H:i') : '-';
                    },
                ],
                [
                    'class' => 'yii\grid\ActionColumn',
                    'header' => '',
                    'headerOptions' => ['class' => 'text-center', 'style' => 'width: 100px;'],
                    'contentOptions' => ['class' => 'text-center'],
                    'template' => '{view}',
                    'buttons' => [
                        'view' => function ($url, $model) {
                            return Html::a('<i class="fas fa-eye mr-1"></i>', ['view', 'id' => $model['id']], [
                                'class' => 'btn btn-sm btn-info font-weight-bold shadow-sm rounded-pill px-3',
                                'title' => 'Visualizar Chamado',
                            ]);
                        },
                    ],
                ],
            ],
        ]); ?>
        </div>
    </div>
</div>

<?php if (isset($model)): ?>
    <?= $this->render('../commons/_modal_create', [
        'model' => $model,
        'categorias' => $categorias,
        'prioridades' => $prioridades,
    ]) ?>
<?php endif; ?>
