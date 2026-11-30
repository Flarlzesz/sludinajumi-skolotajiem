/** Mācītava dizaina sistēma — tokeni no _stitch/warm_editorial_academe/DESIGN.md */
module.exports = {
  content: ['./app/Views/**/*.php', './public/assets/js/**/*.js', './app/Core/helpers.php'],
  theme: {
    container: { center: true, padding: { DEFAULT: '1.25rem', md: '2rem', lg: '2.5rem' }, screens: { xl: '1280px' } },
    extend: {
      colors: {
        cream: '#FAF7F2',
        ink: { DEFAULT: '#1E2A4A', deep: '#081534', soft: '#3A4667', 50: '#EEF1F8', 100: '#DAE2FF', 200: '#BAC5EE' },
        sand: { DEFAULT: '#ECE6DC', 50: '#F6F3EE', 100: '#F0EDE9', 200: '#EBE8E3', 300: '#E5E2DD' },
        coral: { DEFAULT: '#E8674A', dark: '#D6563A', soft: '#FFDAD2', ink: '#87210A' },
        sage: { DEFAULT: '#6E9E80', dark: '#39684D', soft: '#E3F1E7', 200: '#BBEECC', ink: '#2D543C' },
        mustard: { DEFAULT: '#F2C14E', soft: '#FBEFCF', ink: '#5C4400' },
        muted: '#6B7280',
        body: '#45464E',
      },
      fontFamily: {
        serif: ['Lora', 'Georgia', 'serif'],
        sans: ['Inter', 'system-ui', '-apple-system', 'Segoe UI', 'sans-serif'],
      },
      fontSize: {
        'display': ['3.5rem', { lineHeight: '1.05', letterSpacing: '-0.025em', fontWeight: '600' }],
        'h1': ['3rem', { lineHeight: '3.5rem', letterSpacing: '-0.02em', fontWeight: '600' }],
        'h2': ['2.25rem', { lineHeight: '2.75rem', letterSpacing: '-0.015em', fontWeight: '600' }],
        'h3': ['1.5rem', { lineHeight: '2rem', fontWeight: '600' }],
        'h4': ['1.25rem', { lineHeight: '1.75rem', fontWeight: '600' }],
      },
      borderRadius: { card: '1rem', '4xl': '2rem' },
      boxShadow: {
        card: '0 2px 8px -2px rgba(30,42,74,0.05), 0 1px 3px 0 rgba(30,42,74,0.03)',
        lift: '0 8px 24px -4px rgba(30,42,74,0.08), 0 2px 6px -1px rgba(30,42,74,0.04)',
        pop: '0 16px 36px -8px rgba(30,42,74,0.14)',
        soft: '0 8px 30px rgba(30,42,74,0.08)',
      },
      keyframes: {
        'fade-up': { '0%': { opacity: 0, transform: 'translateY(16px)' }, '100%': { opacity: 1, transform: 'none' } },
        'draw': { '0%': { strokeDashoffset: 300 }, '100%': { strokeDashoffset: 0 } },
        'pulse-soft': { '0%,100%': { opacity: 1 }, '50%': { opacity: .55 } },
      },
      animation: {
        'fade-up': 'fade-up .7s cubic-bezier(.2,.7,.2,1) both',
        'draw': 'draw 1.1s .5s cubic-bezier(.6,0,.2,1) both',
        'pulse-soft': 'pulse-soft 2s ease-in-out infinite',
      },
    },
  },
  plugins: [],
};
