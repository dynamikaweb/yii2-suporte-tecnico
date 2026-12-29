<?php

namespace dynamikasolucoesweb\suporte\controllers;

use dynamikasolucoesweb\suporte\FalhaNaApi;
use dynamikasolucoesweb\suporte\models\Configuracao;
use Yii;
use yii\filters\AccessControl;

class ConfiguracaoController extends BaseController
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@'], 'matchCallback' => fn () => $this->module->usuarioPodeConfigurar()],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $atual = $this->module->lerCredenciais();
        $model = new Configuracao(['url' => $atual['url'], 'login' => $atual['login'], 'senhaAtual' => (string) $atual['senha']]);

        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            try {
                $this->module->criarCliente($model->credenciais())->autenticar();

                if ($model->salvar()) {
                    Yii::$app->session->setFlash('success', 'Conexão testada e configuração salva.');
                    return $this->redirect(['index']);
                }
            } catch (FalhaNaApi $e) {
                $model->addError('url', 'A configuração não foi salva. ' . $e->getMessage());
            }
        }

        $model->senha = '';

        return $this->render('index', ['model' => $model]);
    }
}
