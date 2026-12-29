import fr from "intl-tel-input/i18n/fr";
import intlTelInput from "intl-tel-input";
import "intl-tel-input/build/css/intlTelInput.css";
export default async function initPhone(input) {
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

    await iti.promise;
    return iti;
}
