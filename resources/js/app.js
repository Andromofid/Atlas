import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();
const phoneInput = document.querySelector("#customer_phone");

if (phoneInput) {
    // A fast submit can arrive while either the widget or its formatter is loading.
    const form = phoneInput.form;
    let waiting = false;
    const formatter = import("./phone").then((m) => m.default(phoneInput)).catch(() => null);
    form.addEventListener("submit", async function prepare(event) {
        event.preventDefault();
        if (waiting) return;
        waiting = true;
        const widget = await formatter;
        const number = widget?.getNumber();
        if (number) phoneInput.value = number;
        if (!widget && !/^\+[1-9]\d{7,14}$/.test(phoneInput.value.replace(/[\s().-]/g, ""))) {
            phoneInput.setCustomValidity(phoneInput.dataset.formatHint);
            phoneInput.reportValidity();
            phoneInput.setCustomValidity("");
            waiting = false;
            return;
        }
        form.removeEventListener("submit", prepare);
        form.requestSubmit(event.submitter ?? undefined);
    });
}
