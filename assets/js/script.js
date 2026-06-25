function commander(nom, prix) {
    let numero = "22898052457";
    let message = `Bonjour, je veux commander : ${nom} - ${prix} FCFA`;

    let url = `https://wa.me/${numero}?text=${encodeURIComponent(message)}`;

    window.open(url, "_blank");
}



