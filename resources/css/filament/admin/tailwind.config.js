import preset from '../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Poppins', 'sans-serif'],
                serif: ['Playfair Display', 'serif'],
            },
            colors: {
                galaxy: {
                    black: '#0D0D0D',   
                    dark: '#1A1A1A',    
                    gold: '#FFD700',    
                    bronze: '#C5A059',  
                    gray: '#F3F4F6',    
                    white: '#FFFFFF',   
                }
            }
        }
    }
}