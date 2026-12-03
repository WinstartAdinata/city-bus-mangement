export default function formValidation() {
    return {
        errors: {},
        touched: {},

        init() {
            this.$el.addEventListener("input", (event) => {
                const input = event.target;

                if (input.dataset.rules && this.touched[input.name]) {
                    this.validateField(input);
                }
            });

            // this.$el.addEventListener(
            //     "blur",
            //     (event) => {
            //         const input = event.target;

            //         if (input.dataset.rules) {
            //             this.touched[input.name] = true;
            //             this.validateField(input);
            //         }
            //     },
            //     true,
            // );
        },

        getRules(input) {
            try {
                return JSON.parse(input.dataset.rules || "{}");
            } catch {
                return {};
            }
        },

        validateField(input) {
            const name = input.name;
            const value = input.value;
            const rules = this.getRules(input);

            let message = "";

            if (rules.required && !value.trim()) {
                message = this.messages.required;
            } else if (
                value !== "" &&
                rules.email &&
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
            ) {
                message = this.messages.email;
            } else if (value !== "" && rules.min && value.length < rules.min) {
                message = this.messages.min.replace(":min", rules.min);
            } else if (value.length > (rules.max ?? Infinity)) {
                message = this.messages.max.replace(":max", rules.max);
            } else if (
                value !== "" &&
                rules.numeric &&
                !/^-?\d+(\.\d+)?$/.test(value)
            ) {
                message = this.messages.numeric;
            } else if (
                value !== "" &&
                rules.integer &&
                !/^-?\d+$/.test(value)
            ) {
                message = this.messages.integer;
            } else if (
                value !== "" &&
                rules.min_value !== undefined &&
                Number(value) < rules.min_value
            ) {
                message = this.messages.min_value.replace(
                    ":min",
                    rules.min_value,
                );
            } else if (
                value !== "" &&
                rules.max_value !== undefined &&
                Number(value) > rules.max_value
            ) {
                message = this.messages.max_value.replace(
                    ":max",
                    rules.max_value,
                );
            } else if (
                rules.confirmed &&
                value !== this.$refs[rules.confirmed]?.value
            ) {
                message = this.messages.confirmed;
            }

            this.errors[name] = message;

            return !message;
        },

        validateForm() {
            let valid = true;

            const inputs = this.$el.querySelectorAll("[data-rules]");

            inputs.forEach((input) => {
                this.touched[input.name] = true;

                if (!this.validateField(input)) {
                    valid = false;
                }
            });

            return valid;
        },
    };
}
