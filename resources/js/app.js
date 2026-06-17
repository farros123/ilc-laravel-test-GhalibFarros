

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const registerButton = document.getElementById("register");
const loginButton = document.getElementById("login");
const container = document.getElementById("container");

if (registerButton) {
    registerButton.addEventListener("click", () => {
        container.classList.add("right-panel-active");
    });
}

if (loginButton) {
    loginButton.addEventListener("click", () => {
        container.classList.remove("right-panel-active");
    });
}
