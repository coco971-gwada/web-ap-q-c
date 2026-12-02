// Informations sur un joueur de l'équipe Silent Vipers
const pseudoJoueur = "Serpent";
const posteJoueur = "Duelliste";
const scoreSaison = 6140;
let tkt = document.getElementById("nom-joueur")
tkt.innerText = pseudoJoueur
tkt.classList.toggle("score-eleve", scoreSaison > 5000)
console.log(document.querySelector("#nom-joueur").outerHTML)
