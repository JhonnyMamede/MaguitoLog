function validarJogo() { // lê valores, valida campos, intervalos. Se houver erro cancela o envio do formulário sem gastar requisição ao servidor
    let titulo = document.getElementById("titulo").value.trim();
    let ano = document.getElementById("ano").value.trim();
    let nota = document.getElementById("nota").value.trim().replace(",", ".");
    let horas = document.getElementById("horas_jogadas").value.trim();
    let capa = document.getElementById("capa_url").value.trim();
    let anoMax = new Date().getFullYear() + 2;
    let erros = [];

    if (titulo === "") {
        erros.push("Digite o título do jogo.");
    }
    if (ano !== "" && (isNaN(ano) || Number(ano) < 1970 || Number(ano) > anoMax)) {
        erros.push("O ano deve estar entre 1970 e " + anoMax + ".");
    }
    if (nota !== "" && (isNaN(nota) || Number(nota) < 0 || Number(nota) > 10)) {
        erros.push("A nota deve estar entre 0 e 10.");
    }
    if (horas !== "" && (isNaN(horas) || Number(horas) < 0 || !Number.isInteger(Number(horas)))) {
        erros.push("As horas jogadas devem ser um número inteiro (0 ou mais).");
    }
    if (capa !== "" && !/^https?:\/\//i.test(capa)) {
        erros.push("O link da capa deve começar com http:// ou https://.");
    }

    let caixa = document.getElementById("erros-js");
    if (caixa) {
        if (erros.length > 0) {
            caixa.innerHTML = erros.join("<br>");
            caixa.style.display = "block";
            window.scrollTo(0, 0);
            return false;
        }
        caixa.style.display = "none";
    }
    return erros.length === 0;
}

function previaCapa() { // mostra a mniatura e esconde se o link tiver quebrado
    let campo = document.getElementById("capa_url");
    let img = document.getElementById("previa-capa");
    if (!campo || !img) {
        return;
    }
    let url = campo.value.trim();
    if (url === "") {
        img.style.display = "none";
        return;
    }
    img.onload = function () { img.style.display = "block"; };
    img.onerror = function () { img.style.display = "none"; };
    img.src = url;
}

function filtrarCards() { // dispara o evento onkeyup (a cada tecla digitada no campo de busca em listar.php)
    let campoBusca = document.getElementById("busca");
    if (!campoBusca) {
        return;
    }
    let texto = campoBusca.value.toLowerCase();
    let cards = document.getElementsByClassName("jogo-item");
    let visiveis = 0;

    for (let i = 0; i < cards.length; i++) { //percorre todos os elementos com classe .jogo-item, lê o atributo data-titulo filtrando a estante
        let titulo = cards[i].getAttribute("data-titulo") || "";
        if (titulo.indexOf(texto) > -1) {
            cards[i].style.display = "";
            visiveis++;
        } else {
            cards[i].style.display = "none";
        }
    }

    let aviso = document.getElementById("sem-resultado");
    if (aviso) {
        aviso.style.display = (visiveis === 0) ? "block" : "none";
    }
}

window.onload = function () {
    previaCapa();
};
