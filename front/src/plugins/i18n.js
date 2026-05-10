import { createI18n } from 'vue-i18n'
import ptBRMenus from '../locales/pt-BR/menus.js'
import enMenus from '../locales/en/menus.js'

const messages = {
  'pt-BR': {
    menus: ptBRMenus,
  },
  en: {
    menus: enMenus,
  },
}

const i18n = createI18n({
  legacy: false,
  locale: 'pt-BR',
  fallbackLocale: 'en',
  messages,
})

export default i18n
