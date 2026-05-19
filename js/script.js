document.addEventListener('DOMContentLoaded', () => {

    // BOTÃO DO SUBMENU
    const btnCadastro = document.getElementById('btn-cadastro');
    const submenu = document.getElementById('submenu-cadastro');

    btnCadastro.addEventListener('click', (e) => {
        e.preventDefault();
        submenu.classList.toggle('open');

        const span = btnCadastro.querySelector('span');
        if (submenu.classList.contains('open')) {
            span.style.display = 'inline-block';
            span.style.transform = 'rotate(180deg)';
        } else {
            span.style.transform = 'rotate(0deg)';
        }
    });
    
    document.querySelectorAll(".link-menu").forEach(link => {
        link.addEventListener("click", function(e) {
            e.preventDefault();
            const pagina = this.getAttribute("data-pagina");
            carregarPagina(pagina);
        });
    });

});


// FUNÇÃO QUE APENAS CARREGA A PÁGINA
function carregarPagina(pagina) {
    console.log("Carregando página:", pagina);

    fetch(pagina)
        .then(resposta => resposta.text())
        .then(html => {
            document.getElementById("conteudo").innerHTML = html;
        })
        .catch(() => {
            document.getElementById("conteudo").innerHTML = "<h2>Erro ao carregar página</h2>";
        });
}