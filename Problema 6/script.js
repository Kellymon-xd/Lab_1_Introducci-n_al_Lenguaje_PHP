let pantalla = document.getElementById("pantalla");

let num1 = "";
let num2 = "";
let operador = "";
let resultadoMostrado = false;

function agregar(num) {

    if (resultadoMostrado) {
        pantalla.value = "";
        num1 = "";
        num2 = "";
        operador = "";
        resultadoMostrado = false;
    }

    pantalla.value += num;

    if (operador === "") {
        num1 += num;
    } else {
        num2 += num;
    }
}

function setOperador(op) {

    if (resultadoMostrado) {
        resultadoMostrado = false;
    }

    if (operador !== "" && num2 === "") return;

    operador = op;
    pantalla.value += " " + op + " ";
}

/* Limpiar todo */
function limpiar() {
    pantalla.value = "";
    num1 = "";
    num2 = "";
    operador = "";
    resultadoMostrado = false;
}

function calcular() {

    if (num1 === "" || num2 === "" || operador === "") return;

    fetch("calcular.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            num1: num1,
            num2: num2,
            operador: operador
        })
    })
    .then(res => res.json())
    .then(data => {
        pantalla.value = data.resultado;

        num1 = data.resultado;
        num2 = "";
        operador = "";
        resultadoMostrado = true;
    })
    .catch(() => {
        pantalla.value = "Error";
    });
}