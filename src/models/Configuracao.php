<?php

namespace dynamikasolucoesweb\suporte\models;

use Yii;
use yii\base\Model;
use yii\db\Query;

/**
 * Credenciais da API, gravadas na tabela configuracao do projeto.
 */
class Configuracao extends Model
{
    public $url;
    public $login;
    public $senha;

    public $senhaAtual = '';

    public function rules()
    {
        return [
            [['url', 'login', 'senha'], 'trim'],
            [['url', 'login'], 'required'],
            [['senha'], 'required', 'when' => fn () => $this->senhaAtual === '', 'enableClientValidation' => false],
            [['url'], 'url'],
            [['url', 'senha'], 'string', 'max' => 255],
            [['login'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels()
    {
        return [
            'url' => 'URL da API',
            'login' => 'Usuário',
            'senha' => 'Senha',
        ];
    }

    public function attributeHints()
    {
        return [
            'senha' => $this->senhaAtual !== '' ? 'Deixe em branco para manter a atual.' : '',
        ];
    }

    public function credenciais(): array
    {
        return ['url' => $this->url, 'login' => $this->login, 'senha' => $this->senha ?: $this->senhaAtual];
    }

    public function salvar(): bool
    {
        $id = (new Query())->from('{{%configuracao}}')->orderBy(['id' => SORT_ASC])->select('id')->scalar();

        if (!$id) {
            $this->addError('url', 'Cadastre primeiro as configurações do site.');
            return false;
        }

        $c = $this->credenciais();
        Yii::$app->db->createCommand()->update('{{%configuracao}}', [
            'chamado_url_base' => $c['url'],
            'chamado_login' => $c['login'],
            'chamado_senha' => $c['senha'],
        ], ['id' => $id])->execute();

        return true;
    }
}
