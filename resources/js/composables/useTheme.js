import { ref, watchEffect } from 'vue'

const theme = ref(localStorage.getItem('smpos-theme') ?? 'light')

watchEffect(() => {
    document.documentElement.setAttribute('data-theme', theme.value)
    localStorage.setItem('smpos-theme', theme.value)
})

export function useTheme() {
    function toggle() {
        theme.value = theme.value === 'dark' ? 'light' : 'dark'
    }
    return { theme, toggle }
}
