/* =====================================================
   script.js - JavaScript do GameVault
   Usa só o que foi visto na Aula 7: funções, DOM
   (getElementById, innerHTML) e eventos (onclick, onblur,
   onchange, onkeyup).
   ===================================================== */

/* 1) Validação do formulário de jogo (evento onclick do botão Salvar).
      Retorna false para impedir o envio quando há erro. */
function validarJogo() {
    let titulo = document.getElementById("titulo").value.trim();
    let plataforma = document.getElementById("plataforma_id").value;
    let ano = document.getElementById("ano").value;
    let nota = document.getElementById("nota").value;
    let horas = document.getElementById("horas_jogadas").value;
    let anoMax = new Date().getFullYear() + 2;
    let erros = [];

    if (titulo == "") {
        erros.push("Digite o título do jogo.");
    }
    if (plataforma == "") {
        erros.push("Escolha uma plataforma.");
    }
    if (ano != "" && (ano < 1970 || ano > anoMax)) {
        erros.push("O ano deve estar entre 1970 e " + anoMax + ".");
    }
    if (nota != "" && (nota < 0 || nota > 10)) {
        erros.push("A nota deve estar entre 0 e 10.");
    }
    if (horas != "" && horas < 0) {
        erros.push("As horas jogadas não podem ser negativas.");
    }

    let caixa = document.getElementById("erros-js");
    if (erros.length > 0) {
        caixa.innerHTML = erros.join("<br>");
        caixa.style.display = "block";
        window.scrollTo(0, 0);
        return false;
    }
    caixa.style.display = "none";
    return true;
}

/* 2) Prévia da capa (evento onblur do campo "Link da capa").
      Mostra a imagem logo abaixo do campo; se o link estiver
      quebrado, a prévia some. */
function previaCapa() {
    let campo = document.getElementById("capa_url");
    let img = document.getElementById("previa-capa");
    if (!campo || !img) {
        return;
    }
    let url = campo.value.trim();
    if (url == "") {
        img.style.display = "none";
        return;
    }
    img.onload = function () { img.style.display = "block"; };
    img.onerror = function () { img.style.display = "none"; };
    img.src = url;
}

/* 3) Filtro em tempo real na lista de jogos (evento onkeyup do campo de busca).
      Esconde os cards cujo título não contém o texto digitado. */
function filtrarCards() {
    let texto = document.getElementById("busca").value.toLowerCase();
    let cards = document.getElementsByClassName("jogo-item");
    let visiveis = 0;

    for (let i = 0; i < cards.length; i++) {
        let titulo = cards[i].getAttribute("data-titulo");
        if (titulo.indexOf(texto) > -1) {
            cards[i].style.display = "";
            visiveis++;
        } else {
            cards[i].style.display = "none";
        }
    }

    let aviso = document.getElementById("sem-resultado");
    if (aviso) {
        aviso.style.display = (visiveis == 0) ? "block" : "none";
    }
}

/* 4) Ao carregar a página (evento onload), mostra a prévia da capa
      quando o formulário de edição já vem com um link preenchido. */
window.onload = function () {
    previaCapa();
};
