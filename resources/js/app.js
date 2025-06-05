import './bootstrap';

import { createApp } from 'vue'
import App from './App.vue'
import { createVuetify } from 'vuetify'
import 'vuetify/styles'
import '../../assets/styles/main.scss';

const vuetify = createVuetify()
const app = createApp(App)
app.use(vuetify)
app.mount('#app')