import './assets/main.css';

import { createApp } from 'vue';
import { createPinia } from 'pinia';

import App from './App.vue';
import router from './router';
import i18n from './plugins/i18n';

// Importa o arquivo de componentes globais
import registerGlobalComponents from "./components/globalComponents.js";

// FontAwesome (opcional)
import { library } from "@fortawesome/fontawesome-svg-core";
import { FontAwesomeIcon } from "@fortawesome/vue-fontawesome";
import { fas } from "@fortawesome/free-solid-svg-icons";
library.add(fas);

const app = createApp(App);

app.use(createPinia());
app.use(router);
app.use(i18n);

// Registra os componentes globais
registerGlobalComponents(app);

// Registrar o FontAwesome como componente global
app.component("fa-icon", FontAwesomeIcon);

app.mount('#app');
