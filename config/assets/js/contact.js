function envoyerMessage() {
    let numero = "22898052457";

    let nom = document.getElementById("nom").value;
    let message = document.getElementById("message").value;

    let texte = `Bonjour, je suis ${nom}. ${message}`;

    let url = `https://wa.me/${numero}?text=${encodeURIComponent(texte)}`;

    window.open(url, "_blank");
}