import Alpine from "alpinejs";
import formValidation from "./form-validation";

window.Alpine = Alpine;

Alpine.data("formValidation", formValidation);

Alpine.start();
