/** @type {import('tailwindcss').Config} */
module.exports = {
  darkMode: 'class',
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'sans-serif'],
      },
      colors: {
        // Cor de acento = variável --brand-rgb injetada no layout (config/admin-ui.php).
        brand: {
          DEFAULT: 'rgb(var(--brand-rgb) / <alpha-value>)',
        },
      },
    },
  },
  plugins: [],
}
