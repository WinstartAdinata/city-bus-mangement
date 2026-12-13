// Rule di sini harus selalu sejalan dengan FormRequest Laravel.
// unique, exists, dan current_password hanya bisa dicek di server.

// Laravel (TrimStrings) tidak men-trim field ini, jadi Alpine juga tidak.
const UNTRIMMED = ["password", "password_confirmation", "current_password"];

// Rule yang membandingkan dengan field lain.
const RELATED_RULES = ["confirmed", "different", "after", "after_or_equal"];

// "passengers.0.firstname" (Laravel) -> "passengers[0][firstname]" (name input)
const toInputName = (key) =>
    key
        .split(".")
        .map((part, index) => (index ? `[${part}]` : part))
        .join("");

const today = () => {
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());

    return now.toISOString().slice(0, 10);
};

export default function formValidation(messages = {}, serverErrors = {}) {
    return {
        messages,
        errors: Object.fromEntries(
            Object.entries(serverErrors).map(([key, message]) => [
                toInputName(key),
                message,
            ]),
        ),

        getRules(input) {
            try {
                return JSON.parse(input.dataset.rules || "{}");
            } catch {
                return {};
            }
        },

        findField(input, name) {
            return input.form?.querySelector(`[name="${name}"]`);
        },

        message(key, replace = {}) {
            return Object.entries(replace).reduce(
                (text, [search, value]) => text.replace(`:${search}`, value),
                this.messages[key] ?? "",
            );
        },

        check(input) {
            const rules = this.getRules(input);
            const value = UNTRIMMED.includes(input.name)
                ? input.value
                : input.value.trim();
            const other = (name) => this.findField(input, name)?.value ?? "";

            // Browser mengosongkan value jika isi number/date tidak lengkap.
            if (input.validity?.badInput) {
                return this.message(input.type === "number" ? "numeric" : "date");
            }

            // Konfirmasi tetap dicek walau kosong (sama seperti "confirmed").
            if (rules.confirmed) {
                if (rules.required && value === "") return this.message("required");

                return value === other(rules.confirmed)
                    ? ""
                    : this.message("confirmed");
            }

            if (value === "") {
                return rules.required ? this.message("required") : "";
            }

            const length = [...value].length;
            const number = Number(value);

            if (rules.email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value))
                return this.message("email");
            if (rules.alpha_dash && !/^[\p{L}\p{M}\p{N}_-]+$/u.test(value))
                return this.message("alpha_dash");
            if (rules.phone_format && !/^[0-9]+$/.test(value))
                return this.message("phone_format");
            if (rules.numeric && !/^-?\d+(\.\d+)?$/.test(value))
                return this.message("numeric");
            if (rules.integer && !/^-?\d+$/.test(value))
                return this.message("integer");
            if (rules.in && !rules.in.map(String).includes(value))
                return this.message("in");
            if (rules.min !== undefined && length < rules.min)
                return this.message("min", { min: rules.min });
            if (rules.max !== undefined && length > rules.max)
                return this.message("max", { max: rules.max });
            if (rules.min_value !== undefined && number < rules.min_value)
                return this.message("min_value", { min: rules.min_value });
            if (rules.max_value !== undefined && number > rules.max_value)
                return this.message("max_value", { max: rules.max_value });
            if (rules.different && value === other(rules.different))
                return this.message("different");
            if (rules.before_today && value >= today())
                return this.message("before_today");
            if (rules.after_now && new Date(value) <= new Date())
                return this.message("after_now");
            if (rules.after && other(rules.after) && value <= other(rules.after))
                return this.message("after");
            if (
                rules.after_or_equal &&
                other(rules.after_or_equal) &&
                value < other(rules.after_or_equal)
            )
                return this.message("after_or_equal");
            if (
                rules.max_minutes &&
                other(rules.after) &&
                (new Date(value) - new Date(other(rules.after))) / 60000 >
                    rules.max_minutes
            )
                return this.message("max_duration");

            if (rules.distinct) {
                // passengers[0][seat_id] dibandingkan dengan passengers[n][seat_id]
                const pattern = (name) => name.replace(/\[\d+\]/g, "[]");
                const duplicated = [...input.form.elements].some(
                    (field) =>
                        field !== input &&
                        field.name &&
                        pattern(field.name) === pattern(input.name) &&
                        field.value === input.value,
                );

                if (duplicated) return this.message("distinct");
            }

            return "";
        },

        validateField(input) {
            if (!input.name || input.disabled) return true;

            const message = this.check(input);
            this.errors[input.name] = message;

            return !message;
        },

        validateForm(form) {
            return [...form.querySelectorAll("[data-rules]")]
                .map((input) => this.validateField(input))
                .every(Boolean);
        },

        submit(event) {
            const form = event.target;
            // Komponen lain (seat layout, booking) bisa membatalkan lewat event ini.
            const state = { valid: true };
            const fieldsValid = this.validateForm(form);

            this.$dispatch("form-validate", state);

            if (fieldsValid && state.valid) return;

            event.preventDefault();

            this.$nextTick(() =>
                form
                    .querySelector(".input-error")
                    ?.scrollIntoView({ behavior: "smooth", block: "center" }),
            );
        },

        // Saat mengetik: perbarui hanya field yang sedang menampilkan error.
        onInput({ target }) {
            if (target.name && this.errors[target.name]) {
                this.validateField(target);
            }
        },

        onChange({ target }) {
            if (!target.name) return;

            this.validateField(target);

            // Validasi ulang field yang bergantung pada field ini.
            target.form?.querySelectorAll("[data-rules]").forEach((input) => {
                const rules = this.getRules(input);
                const depends = RELATED_RULES.some(
                    (rule) => rules[rule] === target.name,
                );

                if (depends && (input.value || this.errors[input.name])) {
                    this.validateField(input);
                }
            });
        },

        clearField(name) {
            this.errors[name] = "";
        },

        clearPrefix(prefix) {
            Object.keys(this.errors)
                .filter((name) => name.startsWith(prefix))
                .forEach((name) => (this.errors[name] = ""));
        },
    };
}
