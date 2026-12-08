export default function formValidation(messages = {}) {
    return {
        messages,
        errors: {},

        getRules(input) {
            try {
                return JSON.parse(input.dataset.rules || "{}");
            } catch {
                return {};
            }
        },

        validateField(input) {
            const name = input.name;
            const value = input.value.trim();
            const rules = this.getRules(input);

            let message = "";

            if (rules.required && !value) {
                message = this.messages.required;
            } else if (
                value &&
                rules.email &&
                !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)
            ) {
                message = this.messages.email;
            } else if (value && rules.min && value.length < rules.min) {
                message = this.messages.min?.replace(":min", rules.min);
            } else if (
                value &&
                rules.max !== undefined &&
                value.length > rules.max
            ) {
                message = this.messages.max?.replace(":max", rules.max);
            } else if (value && rules.numeric && !/^\d+(\.\d+)?$/.test(value)) {
                message = this.messages.numeric;
            } else if (value && rules.integer && !/^\d+$/.test(value)) {
                message = this.messages.integer;
            } else if (
                value &&
                rules.min_value !== undefined &&
                Number(value) < rules.min_value
            ) {
                message = this.messages.min_value?.replace(
                    ":min",
                    rules.min_value,
                );
            } else if (
                value &&
                rules.max_value !== undefined &&
                Number(value) > rules.max_value
            ) {
                message = this.messages.max_value?.replace(
                    ":max",
                    rules.max_value,
                );
            } else if (value && rules.confirmed) {
                const confirmation = this.$el.querySelector(
                    `[name="${name}_confirmation"]`,
                );

                if (confirmation && value !== confirmation.value) {
                    message = this.messages.confirmed;
                }
            } else if (value && rules.different) {
                const otherInput = this.$el.querySelector(
                    `[name="${rules.different}"]`,
                );

                if (otherInput && value === otherInput.value) {
                    message = this.messages.different;
                }
            } else if (
                value &&
                rules.phone_format &&
                !/^[0-9+\-\s()]+$/.test(value)
            ) {
                message = this.messages.phone_format;
            }

            this.errors[name] = message;

            return !message;
        },

        validateForm(container = this.$el) {
            let valid = true;

            const inputs = container.querySelectorAll("[data-rules]");

            inputs.forEach((input) => {
                if (!this.validateField(input)) {
                    valid = false;
                }
            });

            return valid;
        },

        clearField(name) {
            this.errors[name] = "";
        },
    };
}
