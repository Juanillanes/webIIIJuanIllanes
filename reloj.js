const readline = require("readline");

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

rl.question("Ingrese la hora vista en el espejo (HH:MM): ", function(hora){

    let [h, m] = hora.split(":").map(Number);

    let minEspejo = (h % 12) * 60 + m;

    let minReal = (720 - minEspejo) % 720;

    let realH = Math.floor(minReal / 60);
    let realM = minReal % 60;

    if (realH === 0) realH = 12;

    console.log(
        "Hora real:",
        String(realH).padStart(2,'0') + ":" + String(realM).padStart(2,'0')
    );

    rl.close();
});