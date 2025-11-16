import preset from '../../../../vendor/filament/filament/tailwind.config.preset'

export default {
    presets: [preset],
    content: [
        './app/Filament/**/*.php',
        './resources/views/filament/**/*.blade.php',
        './vendor/filament/**/*.blade.php',
        './resources/css/filament/admin/**/*.css',
    ],
    theme: {
      extend: {
          // colors: {
          //     primary: {
          //         50: '#e3f2fd',
          //         100: '#bbdefb',
          //         200: '#90caf9',
          //         300: '#64b5f6',
          //         400: '#42a5f5',
          //         500: '#2196f3',
          //         600: '#1e88e5',
          //         700: '#1976d2',
          //         800: '#1565c0',
          //         900: '#0d47a1',
          //         950: '#072a60',
          //     },
          //     secondary: {
          //         50: '#fce4ec',
          //         100: '#f8bbd0',
          //         200: '#f48fb1',
          //         300: '#f06292',
          //         400: '#ec407a',
          //         500: '#e91e63',
          //         600: '#d81b60',
          //         700: '#c2185b',
          //         800: '#ad1457',
          //         900: '#880e4f',
          //         950: '#560832',
          //     },
          // },
          borderRadius: {
              'sm': '4px',
              'md': '4px',
              'lg': '8px',
              'xl': '12px',
          },
          fontFamily: {
              // sans: ['Roboto', 'sans-serif'],
          },
      },
    },
    plugins: [
        require('@tailwindcss/forms'),
        require('@tailwindcss/typography'),
      ],
}
