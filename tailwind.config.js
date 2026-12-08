module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                primary: '#16A34A',
                'primary-hover': '#15803D',
                secondary: '#64748B',
                tertiary: '#84CC16',
                neutral: '#F8FAFC',
                surface: '#FFFFFF',
                'text-primary': '#0F172A',
                'text-secondary': '#475569',
                border: '#E2E8F0',
                available: {
                    bg: '#DCFCE7',
                    text: '#15803D',
                },
                soldout: {
                    bg: '#F1F5F9',
                    text: '#64748B',
                },
                danger: '#DC2626',
            },
            fontFamily: {
                sans: ['Inter', 'Plus Jakarta Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                display: ['Plus Jakarta Sans', 'Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            borderRadius: {
                sm: '6px',
                md: '10px',
                lg: '14px',
            },
        },
    },
    plugins: [],
};
