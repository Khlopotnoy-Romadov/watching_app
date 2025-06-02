<template>
    <div class="app-title">
        <h1>Мой кинотрекер 🎬</h1>
    </div>
    <div class="test-laravel">
        <div v-if="loading">Загрузка...</div>
        <div v-else-if="error" class="error">{{ error }}</div>
        <div v-else>
            <h2>Данные тестового запроса</h2>
            <ul>
                <li v-for="item in mediaItems" :key="item.id">
                    {{ item.title }} ({{ item.type }})
                </li>
            </ul>
        </div>
    </div>
</template>
<script>
import axios from 'axios'

export default {

    name: "App",

    data() {
        return {
            mediaItems: [],
            loading: true,
            error: null
        }
    },

    async created() {
        try {
            const response = await axios.get('/media');
            this.mediaItems = response.data;
        } catch (err) {
            this.error = 'Ошибка загрузки данных';
            console.error(err);
        } finally {
            this.loading = false;
        }

    },

}
</script>

<style>
.app-title {
    text-align: center;
}

</style>