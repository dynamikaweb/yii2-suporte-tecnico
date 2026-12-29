document.querySelectorAll('.st-produtos').forEach(function (secao) {
    var player = secao.querySelector('.st-produto-video');
    var video = player.querySelector('video');
    var popup = secao.querySelector('.st-produtos-popup');

    function assistir(produto) {
        var resumo = player.querySelector('[data-resumo]');
        var link = player.querySelector('[data-link]');
        player.querySelector('[data-nome]').textContent = produto.nome;
        resumo.textContent = produto.resumo;
        resumo.hidden = !produto.resumo;
        link.hidden = !produto.link;
        link.href = produto.link || '#';
        video.src = produto.video;
        player.showModal();
        video.play().catch(function () {});
    }

    secao.addEventListener('click', function (e) {
        var produto = e.target.closest('.st-produto');
        if (produto) {
            assistir(produto.dataset);
        } else if (e.target.closest('[data-fechar]') || e.target.matches('dialog')) {
            e.target.closest('dialog').close();
        }
    });

    player.addEventListener('close', function () {
        video.pause();
        video.removeAttribute('src');
        video.load();
    });

    if (!popup) {
        return;
    }

    var chave = popup.dataset.chave;

    function ler() {
        try {
            return JSON.parse(localStorage.getItem(chave)) || {};
        } catch (erro) {
            return {};
        }
    }

    function gravar(dados) {
        try {
            localStorage.setItem(chave, JSON.stringify(dados));
            return true;
        } catch (erro) {
            return false;
        }
    }

    popup.querySelector('[data-nunca]').addEventListener('change', function () {
        var dados = ler();
        dados.nunca = this.checked;
        gravar(dados);
    });

    setTimeout(function () {
        var dados = ler();
        if (dados.nunca || dados.proxima > Date.now() || document.querySelector('dialog[open], .modal.show, .swal2-container')) {
            return;
        }
        if (!gravar({ proxima: Date.now() + popup.dataset.intervalo * 86400000 })) {
            return;
        }
        popup.querySelectorAll('[data-quadro]').forEach(function (quadro) {
            quadro.preload = 'metadata';
            quadro.src = quadro.dataset.quadro;
        });
        popup.showModal();
    }, 1000);
});
