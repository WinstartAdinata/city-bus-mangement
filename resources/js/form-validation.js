const UNTRIMMED = ["password", "password_confirmation", "current_password"];

const RELATED_RULES = ["confirmed", "different", "after", "after_or_equal"];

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

const normalizePlate = (value) => {
    const plate = value.trim().toUpperCase();
    const parts = plate.match(
        /^([A-Z]{1,2})\s*([1-9][0-9]{0,3})\s*([A-Z]{0,3})$/,
    );

    return parts ? parts.slice(1).filter(Boolean).join(" ") : plate;
};

export default function formValidation(
    messages = {},
    serverErrors = {},
    confirmation = null,
) {
    return {
        messages,
        confirmation,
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
            let value = UNTRIMMED.includes(input.name)
                ? input.value
                : input.value.trim();
            if (rules.plate_number) value = normalizePlate(value);
            const other = (name) => this.findField(input, name)?.value ?? "";

            if (input.validity?.badInput) {
                return this.message(
                    input.type === "number" ? "numeric" : "date",
                );
            }

            if (rules.confirmed) {
                if (rules.required && value === "")
                    return this.message("required");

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
            if (rules.plate_number) {
                const parts = value.match(
                    /^([A-Z]{1,2}) [1-9][0-9]{0,3}( [A-Z]{1,3})?$/,
                );

                if (!parts || !rules.plate_number.includes(parts[1]))
                    return this.message("plate_number");
            }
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
            if (
                rules.after &&
                other(rules.after) &&
                value <= other(rules.after)
            )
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

        format(input) {
            if (this.getRules(input).plate_number) {
                input.value = normalizePlate(input.value);
            }
        },

        validateField(input) {
            if (!input.name || input.disabled) return true;

            const message = this.check(input);
            this.errors[input.name] = message;

            return !message;
        },

        validateForm(form) {
            return [...form.querySelectorAll("[data-rules]")]
                .map((input) => {
                    this.format(input);

                    return this.validateField(input);
                })
                .every(Boolean);
        },

        submit(event) {
            const form = event.target;
            const state = { valid: true };
            const fieldsValid = this.validateForm(form);

            this.$dispatch("form-validate", state);

            if (fieldsValid && state.valid) {
                this.askConfirmation(event, form);
                return;
            }

            event.preventDefault();

            this.$nextTick(() =>
                form
                    .querySelector(".input-error")
                    ?.scrollIntoView({ behavior: "smooth", block: "center" }),
            );
        },

        askConfirmation(event, form) {
            // Tanpa konfigurasi, atau halaman tanpa modal (mis. layout tamu): kirim langsung.
            if (
                !this.confirmation ||
                !document.querySelector("[data-confirm-modal]")
            )
                return;

            event.preventDefault();

            this.$dispatch("open-confirmation", {
                ...this.confirmation,
                // form.submit() tidak memicu event "submit" lagi, jadi tidak ada validasi/konfirmasi ganda.
                onConfirm: () => form.submit(),
            });
        },

        // onInput({ target }) {
        //     if (target.name && this.errors[target.name]) {
        //         this.validateField(target);
        //     }
        // },

        // onChange({ target }) {
        //     if (!target.name) return;

        //     this.format(target);
        //     this.validateField(target);

        //     target.form?.querySelectorAll("[data-rules]").forEach((input) => {
        //         const rules = this.getRules(input);
        //         const depends = RELATED_RULES.some(
        //             (rule) => rules[rule] === target.name,
        //         );

        //         if (depends && (input.value || this.errors[input.name])) {
        //             this.validateField(input);
        //         }
        //     });
        // },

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
