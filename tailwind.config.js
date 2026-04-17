export default {
    darkMode: false,
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    safelist: [
        {
            pattern: /text-(red|green)-(400|500|600)/,
        }
    ],
    theme: {
        extend: {},
    },
    plugins: [],
};
