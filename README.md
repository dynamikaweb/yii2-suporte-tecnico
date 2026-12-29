dynamikasolucoesweb/yii2-suporte-tecnico
========================================

Suporte Técnico da Dynamika para painéis Yii2 advanced: abrir e acompanhar chamados (com anexos), avisos, manuais, vídeo-aulas e produtos, tudo pela API da Dynamika.

Requer PHP 8.0+, Yii 2.0.14+ e um painel com Bootstrap 4 ou 5 e Font Awesome 5.

## Instalação

```bash
composer require dynamikasolucoesweb/yii2-suporte-tecnico
php yii migrate
```

A migration cria `chamado_url_base`, `chamado_login` e `chamado_senha` na tabela `configuracao`, se ainda não existirem.

Depois, entre no painel como administrador (`is_admin`), abra `/chamado/configuracao` e informe a URL, o usuário e a senha. O botão testa a conexão antes de salvar.

O módulo só é registrado no aplicativo de id `app-backend`. Para outro id, em `common/config/params.php`:

```php
'suporteTecnico' => ['apps' => ['app-admin']],
```

## Telas

| Rota | Tela |
| --- | --- |
| `/chamado/inicio/index` | Início: avisos, chamados em aberto e produtos |
| `/chamado/chamado/index` | Chamados |
| `/chamado/manual/index` | Manuais |
| `/chamado/manual/view?id=1` | Manual, com o PDF na página |
| `/chamado/video-aula/index` | Vídeo-aulas |
| `/chamado/video-aula/view?id=1` | Vídeo-aula, com o vídeo na página |
| `/chamado/configuracao/index` | Configuração |

O menu do painel é do projeto: inclua nele os links que quiser.

## Produtos na tela inicial do painel

Em `backend/views/site/index.php`, no lugar em que a lista deve aparecer:

```php
<?= \dynamikasolucoesweb\suporte\widgets\Produtos::widget(['popup' => true]) ?>
```

A lista mostra só a thumb de cada vídeo, e o clique abre o vídeo. Sem thumb cadastrada, aparece um quadro do próprio vídeo.

- `popup`: ao abrir a página, mostra os produtos numa janela. Padrão: `false`.
- `popupIntervalo`: dias até a janela aparecer de novo. Padrão: `15`.
- `titulo`: título da lista e da janela. Padrão: sem título, só as thumbs.

Quem marca "Não quero mais visualizar" não vê mais a janela. A escolha vale por usuário e fica guardada no navegador.

A lista fica em cache por 1 hora. Sem produtos, sem configuração ou com a API fora do ar, o widget não mostra nada.

## Trocar o módulo copiado pela biblioteca

Enquanto o projeto tiver um módulo `chamado` próprio, ele continua valendo e a biblioteca não registra o dela. Para trocar:

1. Apague `backend/modules/chamado`.
2. Em `backend/config/main.php`, retire `chamado` de `modules`.
3. Em `console/config/main.php`, retire `@backend/modules/chamado/migrations`.
4. No formulário de configuração do projeto, troque os campos `chamado_*` por um link para `/chamado/configuracao/index`.

As rotas e as credenciais gravadas continuam as mesmas.

## Opções

Para mudar algum padrão, declare o módulo em `backend/config/main.php`:

```php
'modules' => [
    'chamado' => [
        'class' => 'dynamikasolucoesweb\suporte\Module',
        'credenciais' => ['url' => '...', 'login' => '...', 'senha' => '...'],
        'editor' => '@app/views/commons/_textEditor.php',
        'podeConfigurar' => fn ($usuario) => $usuario->is_admin,
        'timeout' => 15,
    ],
],
```

- `credenciais`: array ou função. Sem ela, usa a tabela `configuracao`. Com ela, a tela de configuração fica desativada.
- `editor`: view que recebe `$form`, `$model` e `$attribute`. Se o arquivo não existir, a descrição usa um `textarea`.
- `timeout`, `timeoutEnvio` e `timeoutConexao`: limites em segundos (15, 60 e 5).

## Uso em código

```php
$suporte = Yii::$app->getModule('chamado')->suporte;

$suporte->inicio();
$suporte->chamados(['q' => 'erro', 'page' => 2]);
$suporte->chamado(123);                       // null se a conta não tem esse chamado
$suporte->manual(11);                          // null se não existe ou não é da conta
$suporte->videoAula(7);
$suporte->responder(123, '<p>Segue o print.</p>', $arquivos);
$suporte->produtos();
```

Falha de conexão ou resposta inválida lança `dynamikasolucoesweb\suporte\FalhaNaApi`. `produtos()` é a exceção: devolve uma lista vazia.
