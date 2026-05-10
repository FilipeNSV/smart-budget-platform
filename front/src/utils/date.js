import i18n from '@/plugins/i18n';

/**
 * Resolve current application/user locale.
 *
 * Priority:
 * 1. Active i18n locale
 * 2. Browser locale
 * 3. Fallback locale
 */
export function getUserLocale() {
    return (
        i18n?.global?.locale?.value ||
        navigator.languages?.[0] ||
        navigator.language ||
        'pt-BR' // 'en-US'
    );
}

/**
 * Format date + time respecting current locale.
 */
export function formatDateTime(value, locale = null) {
    if (!value) return '—';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    const currentLocale = locale || getUserLocale();

    const formattedDate = date.toLocaleDateString(currentLocale);
    const formattedTime = date.toLocaleTimeString(currentLocale, {
        hour: '2-digit',
        minute: '2-digit',
    });

    return `${formattedDate} ${formattedTime}`;
}

/**
 * Format only date.
 */
export function formatDate(value, locale = null, options = {}) {
    if (!value) return '—';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return date.toLocaleDateString(
        locale || getUserLocale(),
        {
            dateStyle: 'short',
            ...options,
        }
    );
}

/**
 * Format only time.
 */
export function formatTime(value, locale = null, options = {}) {
    if (!value) return '—';

    const date = new Date(value);

    if (Number.isNaN(date.getTime())) {
        return String(value);
    }

    return date.toLocaleTimeString(
        locale || getUserLocale(),
        {
            timeStyle: 'short',
            ...options,
        }
    );
}