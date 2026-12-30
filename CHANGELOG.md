# Changelog

## 1.1.4

- 4 produtos por linha no computador, no início do painel e no início do suporte; 2 no tablet e na janela, 1 no celular.

## 1.1.3

- Sempre 3 produtos por linha no computador, em qualquer largura de tela; 2 no tablet e na janela, 1 no celular.

## 1.1.2

- Thumbs maiores: 3 por linha no computador, 2 na janela e 1 no celular.

## 1.1.1

- Lista e janela de produtos sem título e sem nome: só as thumbs. O título continua disponível em `titulo`.
- Thumbs menores, com mais produtos por linha.

## 1.1.0

- Lista de produtos só com a thumb do vídeo; o nome, o resumo e o link aparecem ao abrir o vídeo.
- Produtos no topo do início do suporte.
- Widget `Produtos` com `popup`: janela com os produtos ao abrir o painel, a cada 15 dias (`popupIntervalo`), com a opção "Não quero mais visualizar".

## 1.0.0

- Módulo `chamado` registrado sozinho no painel (`app-backend`) ao instalar pelo Composer: início, chamados, manuais e vídeo-aulas.
- Manuais e vídeo-aulas com página própria (`view`).
- Telas para Bootstrap 4 e 5, sem depender do AdminLTE nem de configuração.
- Tela própria de configuração, que testa a conexão antes de salvar.
- Widget `Produtos`, com os vídeos de apresentação dos produtos da Dynamika.
- Cliente da API com token em cache por conta, novo login quando o token é recusado e página de aviso quando a API está fora do ar.
- Migration com o mesmo nome da usada no módulo copiado nos projetos: quem já a aplicou não aplica de novo.
