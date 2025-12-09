import { ref } from 'vue';

type Theme = 'light' | 'dark' | 'system';

export function useAppearance() {
    const theme = ref<Theme>('system');

    const setTheme = (value: Theme) => {
        theme.value = value;
        
        if (value === 'system') {
            const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
            document.documentElement.classList.toggle('dark', systemTheme === 'dark');
        } else {
            document.documentElement.classList.toggle('dark', value === 'dark');
        }
    };

    // Initialize theme
    const initTheme = () => {
        const savedTheme = localStorage.getItem('theme') as Theme | null;
        if (savedTheme) {
            setTheme(savedTheme);
        } else {
            setTheme('system');
        }
    };

    // Watch for system theme changes
    if (typeof window !== 'undefined') {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (theme.value === 'system') {
                document.documentElement.classList.toggle('dark', e.matches);
            }
        });

        // Initialize on mount
        initTheme();
    }

    return {
        theme,
        setTheme,
    };
}

// Export the initialize function
export function initializeTheme() {
    const { setTheme } = useAppearance();
    const savedTheme = localStorage.getItem('theme') as Theme | null;
    if (savedTheme) {
        setTheme(savedTheme);
    } else {
        setTheme('system');
    }
}
