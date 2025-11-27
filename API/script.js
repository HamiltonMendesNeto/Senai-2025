// Função assíncrona para carregar os usuários da API
async function carregarUsuarios() {
    try {
        // Faz uma requisição à API para obter os usuários
        const resposta = await fetch('https://jsonplaceholder.typicode.com/users');

        // Converte a resposta para JSON
        const usuarios = await resposta.json(); // Removi o espaço extra antes de `.json()`

        // Seleciona a lista no DOM onde os usuários serão exibidos
        const lista = document.getElementById('listaUsuarios');

        // Limpa a lista antes de adicionar novos itens (evita duplicações)
        lista.innerHTML = '';

        // Percorre o array de usuários e adiciona cada um à lista
        usuarios.forEach(usuario => {
            const item = document.createElement('li'); // Cria um novo item de lista
            
            // Define o texto do item com informações do usuário
            item.textContent = `Nome: ${usuario.name} - Nome do Usuário: ${usuario.username} - 
            E-mail: ${usuario.email} - Rua: ${usuario.address.suite} - Cidade: ${usuario.address.city} - 
            Empresa: ${usuario.company.name}`;

            // Adiciona o item à lista
            lista.appendChild(item);
        });

    } catch (erro) {
        // Exibe um erro no console caso a requisição falhe
        console.error("Erro ao carregar os usuários", erro);
    }
}
