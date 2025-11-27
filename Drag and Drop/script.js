
document.querySelectorAll('.kanban-card').forEach(card => {
    // Evento disparado quando começa a arrastar um card
    card.addEventListener('dragstart', e => {
        // Adiciona a classe 'dragging' ao card que está sendo arrastado
        e.currentTarget.classList.add('dragging');
    });

   
    card.addEventListener('dragend', e => {
        // Remove a classe 'dragging' quando o card é solto
        e.currentTarget.classList.remove('dragging');
    });
});


document.querySelectorAll('.kanban-cards').forEach(column => {
    
    column.addEventListener('dragover', e => {
        e.preventDefault();
        // Adiciona a classe 'cards-hover'
        e.currentTarget.classList.add('cards-hover');
    });

    
    column.addEventListener('dragleave', e => {
       
        e.currentTarget.classList.remove('cards-hover');
    });

    
    column.addEventListener('drop', e => {
        // Remove a classe cards-hover
        e.currentTarget.classList.remove('cards-hover');

        
        const dragCard = document.querySelector('.kanban-card.dragging');
        
        e.currentTarget.appendChild(dragCard);
    });
});

document.querySelectorAll('.card-titlo').forEach(titulo => {
    titulo.addEventListener("dblclick" , (evt) => {
        const novo_titulo = prompt("Digite o novo titlo do card selecionado");
        // O trim limpa os espaços do elemento
        if(novo_titulo.trim().length > 0){
            //A variavel novo_titulo é atribuida ao texto do elemento tutulo
            titulo.textContent = novo_titulo;
           
        }
        else{
            alert("Não foi adicionado nada no card"); 
        }
        

       
});

    
   

});

    

