/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        night: '#18233f',
        champagne: '#edebe9',
        forest: '#122b15',
        saddle: '#2b2112',
        sage: '#71837C',
      },
      fontFamily: {
        sans: ['Lato', 'Helvetica Neue', 'Arial', 'sans-serif'],
        display: ['Prata', 'Georgia', 'serif'],
      },
    },
  },
  plugins: [],
}
