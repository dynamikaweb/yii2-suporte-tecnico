<?php

namespace dynamikasolucoesweb\suporte\controllers;

use dynamikasolucoesweb\suporte\FalhaNaApi;
use dynamikasolucoesweb\suporte\models\Filtro;
use dynamikasolucoesweb\suporte\SuporteNaoConfigurado;
use dynamikasolucoesweb\suporte\SuporteTecnico;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\Html;
use yii\web\Controller;

abstract class BaseController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
        ];
    }

    public function runAction($id, $params = [])
    {
        try {
            return parent::runAction($id, $params);
        } catch (FalhaNaApi $e) {
            Yii::warning((string) $e, __METHOD__);
            Yii::$app->response->statusCode = 503;

            if (Yii::$app->request->isAjax) {
                return $this->asJson(['success' => false, 'errors' => [$e->getMessage()]]);
            }

            return $this->render('/commons/_indisponivel', [
                'mensagem' => $e->getMessage(),
                'configurar' => $e instanceof SuporteNaoConfigurado && $this->module->usuarioPodeConfigurar(),
            ]);
        }
    }

    public function render($view, $params = [])
    {
        $this->view->registerCss(file_get_contents(dirname(__DIR__) . '/assets/suporte.css'), [], 'st-suporte');

        return parent::render($view, $params);
    }

    protected function suporte(): SuporteTecnico
    {
        return $this->module->getSuporte();
    }

    protected function filtro(): Filtro
    {
        $filtro = new Filtro();
        $filtro->load(Yii::$app->request->get(), '');

        if (!$filtro->validate()) {
            $filtro->setAttributes(['q' => null, 'categoria' => null]);
        }

        return $filtro;
    }

    protected function listagem(string $metodo): array
    {
        $filtro = $this->filtro();

        return $this->suporte()->$metodo($filtro->attributes + ['page' => Yii::$app->request->get('page')]) + ['filtro' => $filtro];
    }

    protected function erros(array $r, string $padrao): array
    {
        $erros = [];
        $lista = (array) ($r['errors'] ?? []);
        array_walk_recursive($lista, function ($erro) use (&$erros) {
            $erros[] = (string) $erro;
        });

        return $erros ?: [$r['message'] ?? $padrao];
    }

    protected function flashErros(array $erros): void
    {
        Yii::$app->session->setFlash('error', implode('<br>', array_map([Html::class, 'encode'], $erros)));
    }
}
