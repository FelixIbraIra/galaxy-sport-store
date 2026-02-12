import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif], // Untuk Judul Besar
            },
            colors: {
                // Palet Warna sesuai Desain Figma (Galaxy Sport)
                galaxy: {
                    black: '#0D0D0D',   // Hitam pekat
                    dark: '#1A1A1A',    // Hitam agak terang (untuk card)
                    gold: '#FFD700',    // Emas terang (tombol)
                    bronze: '#C5A059',  // Emas gelap (teks/border)
                    gray: '#F3F4F6',    // Abu-abu background
                    white: '#FFFFFF',   // Putih bersih
                }
            }
        },
    },

    plugins: [forms],
};