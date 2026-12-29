<?php

namespace dynamikasolucoesweb\suporte;

use Yii;
use yii\db\Query;

/**
 * @property-read SuporteTecnico $suporte
 */
class Module extends \yii\base\Module
{
    const ID = 'chamado';

    public $controllerNamespace = 'dynamikasolucoesweb\suporte\controllers';

    public $defaultRoute = 'inicio';

    /**
     * @var array|callable|null ['url' => ..., 'login' => ..., 'senha' => ...]. Nulo usa a tabela configuracao.
     */
    public $credenciais;

    /**
     * @var string view com o editor de texto do projeto; recebe $form, $model e $attribute
     */
    public $editor = '@app/views/commons/_textEditor.php';

    /**
     * @var callable|null function ($identity): bool. Nulo libera a configuração para quem tem is_admin.
     */
    public $podeConfigurar;

    public $timeout = 15;
    public $timeoutEnvio = 60;
    public $timeoutConexao = 5;

    private $_suporte;

    public function getSuporte(): SuporteTecnico
    {
        return $this->_suporte ??= new SuporteTecnico($this->criarCliente($this->lerCredenciais()));
    }

    public function criarCliente(array $credenciais): Cliente
    {
        return new Cliente([
            'url' => (string) ($credenciais['url'] ?? ''),
            'login' => (string) ($credenciais['login'] ?? ''),
            'senha' => (string) ($credenciais['senha'] ?? ''),
            'timeout' => $this->timeout,
            'timeoutEnvio' => $this->timeoutEnvio,
            'timeoutConexao' => $this->timeoutConexao,
        ]);
    }

    public function lerCredenciais(): array
    {
        if ($this->credenciais !== null) {
            return is_callable($this->credenciais) ? call_user_func($this->credenciais) : $this->credenciais;
        }

        $linha = (new Query())->from('{{%configuracao}}')->orderBy(['id' => SORT_ASC])->one() ?: [];

        return [
            'url' => $linha['chamado_url_base'] ?? '',
            'login' => $linha['chamado_login'] ?? '',
            'senha' => $linha['chamado_senha'] ?? '',
        ];
    }

    public function usuarioPodeConfigurar(): bool
    {
        $usuario = Yii::$app->user->identity;

        if ($usuario === null || $this->credenciais !== null) {
            return false;
        }

        return $this->podeConfigurar !== null
            ? (bool) call_user_func($this->podeConfigurar, $usuario)
            : !empty($usuario->is_admin);
    }
}
