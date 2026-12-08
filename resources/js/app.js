import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();
const phoneInput = document.querySelector("#customer_phone");

if (phoneInput) {
    import("./phone").then((m) => m.default(phoneInput));
}
