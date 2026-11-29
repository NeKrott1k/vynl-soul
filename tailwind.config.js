import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: "class",

    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
    ],

    theme: {
        extend: {
            colors: {
                cream: "#F7F3EA",
                ink: "#161412",
                ember: "#E04E2A",
                flame: "#FF5A36",
                coal: "#141311",
                bone: "#F0EAE0",
                sand: "#B8A97F",
                line: "#E4DCC9",
                doline: "#2B2722",
            },
            fontFamily: {
                display: ['"Playfair Display"', "serif"],
                sans: ["Inter", ...defaultTheme.fontFamily.sans],
                mono: ['"JetBrains Mono"', ...defaultTheme.fontFamily.mono],
            },
            boxShadow: {
                card: "0 14px 34px -16px rgb(22 20 18 / 0.25)",
            },
        },
    },

    plugins: [forms],
};
