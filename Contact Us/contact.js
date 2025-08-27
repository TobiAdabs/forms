const quote = document.getElementById('gq');
const display = document.getElementById('dn');
const hi = document.getElementById('form');
const button = document.getElementById('dnb');

let quotes = {
    1: "Be yourself always",
    2: "Remember that someone is always there to guide you",
    3: "Your greatest mistake might be your greatest achievement",
    4: "Anyone who can't accept you for who you are doesn't deserve you"
}

quote.onclick = function () {
    let num = Math.ceil(Math.random() * 4);
    if (num == 1) {
        alert(quotes[num])
    }
    else if (num == 2) {
       alert(quotes[num])
    }
    else if (num == 3) {
        alert(quotes[num])
    }
    else if(num == 4) {
        alert(quotes[4])
    }
}

hi.onclick = function () {
    display.style.display = "block";
    button.style.display = "block";
}