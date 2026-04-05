document.getElementById("form1").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("Problema 1/circulo.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("resultado1").innerHTML = data;
    });
});

document.getElementById("form2").addEventListener("submit", function(e) {
    e.preventDefault();

    let formData = new FormData(this);

    fetch("Problema 2/conversor.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(data => {
        document.getElementById("resultado2").innerHTML = data;
    });
});