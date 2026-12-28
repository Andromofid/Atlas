import fr from "intl-tel-input/i18n/fr";
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";
export default function initPhone(input) {
    // Guess the country from the browser language (en-US gives US). No IP lookup, no third party.
    const region = (
        (navigator.language || "").split("-")[1] || ""
    ).toLowerCase();

    const iti = intlTelInput(input, {
        initialCountry: region || "gb",
        i18n: document.documentElement.lang === "fr" ? fr : {},
        separateDialCode: true,
        strictMode: true,
        loadUtils: () => import("intl-tel-input/utils"),
    });

    // On submit, send ONE clean international number (+447700900123) in the same field
    input.form.addEventListener("submit", () => {
        let full = iti.getNumber(); // needs the utils script to be loaded

        if (!full) {
            // fallback if utils isn't ready yet
            const digits = input.value.replace(/\D/g, "").replace(/^0+/, "");
            full = digits
                ? "+" + iti.getSelectedCountryData().dialCode + digits
                : "";
        }

        if (full) input.value = full;
    });
}
