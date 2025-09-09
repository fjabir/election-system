import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
       './resources/views/**/*.blade.php',
    ],

    /*theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },*/

    theme: {
    extend: {
      colors: {
        brand: {
          orange: "#F58220",
          green: "#7FA22D",
          yellow: "#D1A22B",
          brown: "#5A3A25",
          gray: "#6E6E6E"
        }
      }
    }
  },

    plugins: [forms],
};


module.exports = {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [
    require('tailwindcss-rtl')
  ],
}