/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",
    "./app/Controllers/**/*.php",
  ],
  safelist: [
    // Dynamic status / tone colors used in admin tables & forms
    { pattern: /bg-(red|rose|amber|emerald|orange|sky)-(400|500)\/(15|20)/ },
    { pattern: /ring-(red|rose|amber|emerald|orange|sky)-(300|400)\/(25|30)/ },
    { pattern: /text-(red|rose|amber|emerald|orange|sky)-(200|300|400)/ },
    { pattern: /bg-(red|rose|amber|emerald|orange|sky)-(400|500)/ },
  ],
  theme: {
    extend: {
      colors: {
        sky:             '#B8C7E5',
        'sky-soft':      '#D4DEEE',
        lavender:        '#C9B8D6',
        'lavender-soft': '#DCCFE3',
        pink:            '#E5BBC0',
        'pink-soft':     '#F1D6D8',
        peach:           '#F0C6A5',
        'peach-soft':    '#F8DEC6',
        orange:          '#F4A968',
        'orange-soft':   '#F8C99B',
        cream:           '#FBF7EF',
        'cream-deep':    '#F5EFE2',
        blush:           '#F1D6D8',
        'blush-soft':    '#FCE4E0',
        champagne:       '#F8DEC6',
        'champagne-soft':'#FAE9C5',
        rose:            '#E5BBC0',
        gold:            '#C9A961',
        ink:             '#1C1A17',
        'ink-soft':      '#5A4F46',
        maroon:          '#7E1D2C',
      },
      fontFamily: {
        display: ['"Playfair Display"', 'Georgia', 'serif'],
        sans:    ['Inter', '"Poppins"', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        'card': '0 20px 60px -10px rgba(126, 29, 44, 0.15), 0 8px 20px -8px rgba(28, 26, 23, 0.08)',
        'pill': '0 1px 3px rgba(28, 26, 23, 0.06)',
      },
      backgroundImage: {
        'page-gradient': 'linear-gradient(180deg, #B8C7E5 0%, #B8C7E5 14%, #C9B8D6 30%, #E5BBC0 52%, #F0C6A5 75%, #F4A968 100%)',
      },
      keyframes: {
        'fade-up': {
          '0%':   { opacity: '0', transform: 'translateY(12px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        'spin-slow': {
          '0%':   { transform: 'rotate(0deg)' },
          '100%': { transform: 'rotate(360deg)' },
        },
        'float': {
          '0%, 100%': { transform: 'translateY(0)' },
          '50%':      { transform: 'translateY(-8px)' },
        },
      },
      animation: {
        'fade-up':   'fade-up .6s ease-out both',
        'spin-slow': 'spin-slow 22s linear infinite',
        'float':     'float 4s ease-in-out infinite',
      },
    },
  },
  plugins: [],
};
