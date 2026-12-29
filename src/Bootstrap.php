<?php

namespace dynamikasolucoesweb\suporte;

use Yii;
use yii\base\BootstrapInterface;
use yii\console\Application as ConsoleApplication;
use yii\console\controllers\MigrateController;

/**
 * Registra o módulo no painel e a migration no console, sem configuração no projeto.
 */
class Bootstrap implements BootstrapInterface
{
    public function bootstrap($app)
    {
        if ($app instanceof ConsoleApplication) {
            $this->registrarMigrations($app);
            return;
        }

        $paineis = $app->params['suporteTecnico']['apps'] ?? ['app-backend'];

        if (in_array($app->id, $paineis, true) && !$app->hasModule(Module::ID)) {
            $app->setModule(Module::ID, ['class' => Module::class]);
        }
    }

    private function registrarMigrations(ConsoleApplication $app): void
    {
        $migrate = $app->controllerMap['migrate'] ?? MigrateController::class;

        if (is_string($migrate)) {
            $migrate = ['class' => $migrate];
        }

        $migrate['migrationPath'] = array_merge(
            (array) ($migrate['migrationPath'] ?? '@app/migrations'),
            ['@dynamikasolucoesweb/suporte/migrations']
        );

        $app->controllerMap['migrate'] = $migrate;
    }
}
