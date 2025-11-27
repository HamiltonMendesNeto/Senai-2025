// Seleciona os elementos das caixas onde os cursos estão e onde serão transferidos
const caixa1 = document.querySelector("#caixa1");
const caixa2 = document.querySelector("#caixa2");

// Seleciona o botão de transferência
const btn = document.querySelector("#btn_transfer");

// Seleciona todos os elementos com a classe "curso" e os transforma em um array
const meusCursos = [...document.querySelectorAll(".curso")];

// Adiciona um evento de clique a cada curso para alternar a seleção
meusCursos.map((elemento) => {
    elemento.addEventListener("click", (evt) => {
        const curso = evt.target; // Obtém o curso clicado
        elemento.classList.toggle("selecao"); // Adiciona ou remove a classe "selecao"
    });
});

// Adiciona um evento de clique ao botão para transferir os cursos selecionados
btn.addEventListener("click", () => {
    // Seleciona todos os cursos que possuem a classe "selecao" (selecionados)
    const cursosSelecionados = [...document.querySelectorAll(".selecao")];

    // Seleciona todos os cursos que **não** possuem a classe "selecao"
    const cursosNaoSelecionados = [...document.querySelectorAll(".curso:not(.selecao)")];

    // Move os cursos selecionados para a caixa2
    cursosSelecionados.map((elemento) => {
        caixa2.appendChild(elemento);
    });

    // Move os cursos não selecionados de volta para a caixa1
    cursosNaoSelecionados.map((elemento) => {
        caixa1.appendChild(elemento);
    });
});
