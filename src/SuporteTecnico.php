<?php

namespace dynamikasolucoesweb\suporte;

use Yii;
use yii\data\ArrayDataProvider;

class SuporteTecnico
{
    public function __construct(private Cliente $api)
    {
    }

    public function configurado(): bool
    {
        return $this->api->configurado();
    }

    public function inicio(): array
    {
        $r = $this->api->get('suporte/inicio');

        return [
            'banners' => $r['banners'] ?? [],
            'avisos' => $r['avisos'] ?? [],
            'chamados' => $r['chamados'] ?? [],
            'produtos' => $r['produtos'] ?? [],
        ];
    }

    public function opcoes(): array
    {
        return Yii::$app->cache->getOrSet($this->chave('opcoes'), function () {
            $r = $this->api->get('chamado/meus-chamados-abertos-em-andamento');

            return ['categorias' => $r['categorias'] ?? [], 'prioridades' => $r['prioridades'] ?? []];
        }, 600);
    }

    public function chamados(array $filtros = []): array
    {
        return $this->listar('chamado/index', 'ChamadoSearch', 'id_chamado_categoria', $filtros);
    }

    public function manuais(array $filtros = []): array
    {
        return $this->listar('manual/index', 'TreinamentoSearch', 'id_treinamento_categoria', $filtros);
    }

    public function videoAulas(array $filtros = []): array
    {
        return $this->listar('video-aula/index', 'VideoAulaSearch', 'id_video_aula_categoria', $filtros);
    }

    public function manual(int $id): ?array
    {
        return $this->buscar('manual/index', 'TreinamentoSearch', $id);
    }

    public function videoAula(int $id): ?array
    {
        return $this->buscar('video-aula/index', 'VideoAulaSearch', $id);
    }

    public function chamado(int $id): ?array
    {
        return $this->api->get('chamado/view', ['id' => $id])['chamado'] ?? null;
    }

    public function abrir(array $dados, array $arquivos = []): array
    {
        return $this->api->post('chamado/create', $dados, $arquivos);
    }

    public function responder(int $id, string $descricao, array $arquivos = []): array
    {
        return $this->api->post("chamado/update?id={$id}", ['descricao' => $descricao], $arquivos);
    }

    public function produtos(): array
    {
        if (!$this->configurado()) {
            return [];
        }

        $chave = $this->chave('produtos');
        $produtos = Yii::$app->cache->get($chave);

        if (is_array($produtos)) {
            return $produtos;
        }

        $api = clone $this->api;
        $api->timeout = 3;
        $api->timeoutConexao = 2;

        try {
            $produtos = $api->get('produto/index')['data'] ?? [];
            Yii::$app->cache->set($chave, $produtos, 3600);
        } catch (FalhaNaApi $e) {
            Yii::warning($e->getMessage(), __METHOD__);
            $produtos = [];
            Yii::$app->cache->set($chave, $produtos, 300);
        }

        return $produtos;
    }

    private function buscar(string $caminho, string $modelo, int $id): ?array
    {
        foreach ($this->api->get($caminho, [$modelo => ['id' => $id]])['data'] ?? [] as $item) {
            if ((int) ($item['id'] ?? 0) === $id) {
                return $item;
            }
        }

        return null;
    }

    private function listar(string $caminho, string $modelo, string $campoCategoria, array $filtros): array
    {
        $pagina = max(1, (int) ($filtros['page'] ?? 1));

        $r = $this->api->get($caminho, array_filter([
            'page' => $pagina,
            $modelo => array_filter(['q' => $filtros['q'] ?? null, $campoCategoria => $filtros['categoria'] ?? null]),
        ]));

        $itens = array_values($r['data'] ?? []);
        $total = (int) ($r['pagination']['totalCount'] ?? count($itens));
        $porPagina = max(1, (int) ($r['pagination']['perPage'] ?? 20));
        $inicio = ((int) ($r['pagination']['currentPage'] ?? 1) - 1) * $porPagina;

        $todos = $total > 0 ? array_fill(0, $total, null) : [];
        foreach ($itens as $i => $item) {
            $todos[$inicio + $i] = $item;
        }

        return [
            'dataProvider' => new ArrayDataProvider([
                'key' => 'id',
                'allModels' => $todos,
                'pagination' => ['pageSize' => $porPagina, 'pageParam' => 'page'],
            ]),
            'categorias' => $r['categorias'] ?? [],
        ];
    }

    private function chave(string $nome): string
    {
        return "suporte_tecnico.{$nome}." . $this->api->conta();
    }
}
