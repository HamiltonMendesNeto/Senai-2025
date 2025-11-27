function adicionarParagrafo( ) {
    try{
        let conteiner = document.getElementsByTagName("div")[0];

        let novoParagrafo = document.createElement("p");
        novoParagrafo.textContent = "Novo parágrafo adicionado.";


        conteiner.appendChild(novoParagrafo)
    }catch{
        console.error("Erro ao carregar parágrafo")
    }
}