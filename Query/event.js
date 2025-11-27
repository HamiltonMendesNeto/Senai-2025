
// const c1 =  document.querySelector("#curso1");

// c1.addEventListener("dblclick" , () => {
//     alert("Clicou")
// })

// c1.addEventListener("click" , (evt) => {
//     console.log(evt.target)
// })

// c1.addEventListener("click" , (evt) => {
//     const elemento = evt.target
//     elemento.classList.add("selecionar");

// })

const c1 = [...document.querySelectorAll(".curso")];

c1.map((elemento) => {
    elemento.addEventListener("click", (evt) => {
        const elemento = evt.target
        elemento.classList.add("selecionar");
    })
})
