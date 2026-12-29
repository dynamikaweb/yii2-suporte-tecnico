<?php

namespace dynamikasolucoesweb\suporte\controllers;

use dynamikasolucoesweb\suporte\models\Chamado;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\Html;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class ChamadoController extends BaseController
{
    public function behaviors()
    {
        return array_merge(parent::behaviors(), [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => ['create' => ['POST'], 'enviar-mensagem' => ['POST']],
            ],
        ]);
    }

    public function actionIndex()
    {
        return $this->render('index', $this->listagem('chamados') + $this->suporte()->opcoes() + ['model' => new Chamado()]);
    }

    public function actionCreate()
    {
        $model = new Chamado();
        $model->load(Yii::$app->request->post());
        $model->files = UploadedFile::getInstances($model, 'files');

        if (!$model->validate()) {
            $this->flashErros($model->getErrorSummary(true));
            return $this->redirect(['index']);
        }

        $r = $this->suporte()->abrir($model->getAttributes(null, ['files']), $model->files);

        if (empty($r['success'])) {
            $this->flashErros($this->erros($r, 'Não foi possível abrir o chamado.'));
            return $this->redirect(['index']);
        }

        Yii::$app->session->setFlash('success', Html::encode($r['message'] ?? 'Chamado aberto com sucesso.'));

        return $this->redirect(empty($r['chamado']['id']) ? ['index'] : ['view', 'id' => $r['chamado']['id']]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['chamado' => $this->findChamado($id)]);
    }

    public function actionEnviarMensagem($id)
    {
        $descricao = trim((string) Yii::$app->request->post('descricao'));
        $arquivos = UploadedFile::getInstancesByName('files');

        $model = new Chamado(['files' => $arquivos]);
        $erros = $model->validate(['files']) ? [] : $model->getErrorSummary(true);

        if ($descricao === '') {
            $erros[] = 'Digite a mensagem.';
        }

        if (!$erros) {
            $r = $this->suporte()->responder((int) $id, nl2br(Html::encode($descricao)), $arquivos);
            $erros = empty($r['success']) ? $this->erros($r, 'Não foi possível enviar a mensagem.') : [];
        }

        if (Yii::$app->request->isAjax) {
            if ($erros) {
                Yii::$app->response->statusCode = 422;
                return $this->asJson(['success' => false, 'errors' => array_map([Html::class, 'encode'], $erros)]);
            }

            return $this->asJson([
                'success' => true,
                'message' => $r['message'] ?? 'Mensagem enviada com sucesso.',
                'html' => $this->renderPartial('/commons/_chat_item', ['mensagem' => $r['mensagem'] ?? []]),
            ]);
        }

        if ($erros) {
            $this->flashErros($erros);
        } else {
            Yii::$app->session->setFlash('success', 'Mensagem enviada com sucesso.');
        }

        return $this->redirect(['view', 'id' => $id]);
    }

    private function findChamado($id): array
    {
        $chamado = $this->suporte()->chamado((int) $id);

        if ($chamado === null) {
            throw new NotFoundHttpException('Chamado não encontrado.');
        }

        return $chamado;
    }
}
