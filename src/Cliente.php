<?php

namespace dynamikasolucoesweb\suporte;

use Yii;
use yii\base\BaseObject;
use yii\httpclient\Client;
use yii\httpclient\CurlTransport;
use yii\httpclient\Response;
use yii\web\UploadedFile;

/**
 * Cliente da API da Dynamika: login, token em cache por conta e nova tentativa quando o token é recusado.
 */
class Cliente extends BaseObject
{
    public string $url = '';
    public string $login = '';
    public string $senha = '';
    public int $timeout = 15;
    public int $timeoutEnvio = 60;
    public int $timeoutConexao = 5;

    public function configurado(): bool
    {
        return $this->url !== '' && $this->login !== '' && $this->senha !== '';
    }

    public function conta(): string
    {
        return md5($this->url . '|' . $this->login . '|' . $this->senha);
    }

    public function get(string $caminho, array $parametros = []): array
    {
        $resposta = $this->enviar('GET', $caminho, $parametros);

        if ($resposta->getStatusCode() >= 500) {
            usleep(200000);
            $resposta = $this->enviar('GET', $caminho, $parametros);
        }

        return $this->dados($resposta, [404]);
    }

    /**
     * @param UploadedFile[] $arquivos
     */
    public function post(string $caminho, array $dados = [], array $arquivos = []): array
    {
        return $this->dados($this->enviar('POST', $caminho, $dados, $arquivos), [404, 422]);
    }

    public function autenticar(): string
    {
        if (!$this->configurado()) {
            throw new SuporteNaoConfigurado('Informe a URL, o usuário e a senha do suporte técnico.');
        }

        $resposta = $this->executar($this->requisicao('POST', 'auth/login', $this->timeout)
            ->setFormat(Client::FORMAT_JSON)
            ->setData(['username' => $this->login, 'password' => $this->senha]));

        $dados = $this->dados($resposta);

        if (empty($dados['access_token'])) {
            throw new FalhaNaApi('A API não devolveu o token de acesso.');
        }

        Yii::$app->cache->set($this->chaveToken(), $dados['access_token']);

        return $dados['access_token'];
    }

    private function enviar(string $metodo, string $caminho, array $dados, array $arquivos = []): Response
    {
        $tentar = function (string $token) use ($metodo, $caminho, $dados, $arquivos) {
            $requisicao = $this->requisicao($metodo, $caminho, $metodo === 'GET' ? $this->timeout : $this->timeoutEnvio)
                ->addHeaders(['Authorization' => 'Bearer ' . $token])
                ->setData($dados);

            foreach ($arquivos as $arquivo) {
                $requisicao->addFile('ChamadoMensagem[files][]', $arquivo->tempName, ['fileName' => $arquivo->name]);
            }

            if ($metodo !== 'GET' && !$arquivos) {
                $requisicao->setFormat(Client::FORMAT_JSON);
            }

            return $this->executar($requisicao);
        };

        $resposta = $tentar(Yii::$app->cache->get($this->chaveToken()) ?: $this->autenticar());

        return $resposta->getStatusCode() == 401 ? $tentar($this->autenticar()) : $resposta;
    }

    private function requisicao(string $metodo, string $caminho, int $timeout)
    {
        $cliente = new Client(['baseUrl' => rtrim($this->url, '/'), 'transport' => CurlTransport::class]);

        return $cliente->createRequest()->setMethod($metodo)->setUrl($caminho)->setOptions([
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_CONNECTTIMEOUT => $this->timeoutConexao,
        ]);
    }

    private function executar($requisicao): Response
    {
        try {
            return $requisicao->send();
        } catch (\Throwable $e) {
            throw new FalhaNaApi('Não foi possível conectar à API da Dynamika.', 0, $e);
        }
    }

    private function dados(Response $resposta, array $aceitos = []): array
    {
        try {
            $dados = $resposta->getData();
        } catch (\Throwable $e) {
            $dados = null;
        }

        if ($resposta->getIsOk() || in_array((int) $resposta->getStatusCode(), $aceitos, true)) {
            if (is_array($dados)) {
                return $dados;
            }

            throw new FalhaNaApi('A API da Dynamika devolveu uma resposta inválida.');
        }

        throw new FalhaNaApi($dados['message'] ?? "A API da Dynamika respondeu HTTP {$resposta->getStatusCode()}.");
    }

    private function chaveToken(): string
    {
        return 'suporte_tecnico.token.' . $this->conta();
    }
}
