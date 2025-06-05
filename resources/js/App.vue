<template>
  <div class="app-container">

    <Header />

    <div class="filters-container">
      <button v-for="filter in filters" :key="filter" :class="['filter-btn', { active: activeFilter === filter }]"
        @click="activeFilter = filter">
        {{ filter }}
      </button>
    </div>

    <div v-if="loading" class="loading">Загрузка вашей коллекции...</div>
    <div v-else class="media-grid">
      <MediaCard v-for="item in filteredItems" :item="item" :key="item.id" @deleted="deleteMedia"
        @changed="changeMedia" />
    </div>


    <div class="pa-4 text-center">
      <v-dialog v-model="dialog" max-width="800">
        <template v-slot:activator="{ props: activatorProps }">
          <button class="add-btn" text="Добавить медиа" variant="tonal" v-bind="activatorProps"> + </button>
        </template>

        <v-card title="Добавить медиа">
          <v-card-text>
            <v-row dense>
              <v-col cols="3" sm="6">
                <v-text-field label="Введите название" v-model="newMedia.title" required></v-text-field>
              </v-col>

              <v-col cols="3" sm="6">
                <v-select v-model="newMedia.type" :items="['Фильм', 'Сериал', 'Аниме']" label="Выберите тип"
                  auto-select-first></v-select>
              </v-col>

              <v-col cols="3" sm="6">
                <v-select v-model="newMedia.status" :items="['Просмотрено', 'Смотрю', 'Запланировано', 'Брошено']"
                  label="Выберите статус просмотра" auto-select-first></v-select>
              </v-col>

              <v-col cols="3" sm="6">
                <v-text-field label="Введите количество просмотренных эпизодов" v-model="newMedia.episodes_watched"
                  required></v-text-field>
              </v-col>

              <v-col cols="3" sm="6">
                <v-text-field label="Введите количество эпизодов всего" v-model="newMedia.total_episodes"
                  required></v-text-field>
              </v-col>

            </v-row>

          </v-card-text>

          <v-divider></v-divider>

          <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn text="Отменить" variant="plain" @click="dialog = false"></v-btn>
            <v-btn color="primary" text="Сохранить" variant="tonal" @click="saveMedia"></v-btn>
          </v-card-actions>
        </v-card>
      </v-dialog>
    </div>

  </div>
</template>

<script>
import Header from './Header.vue';
import MediaCard from './MediaCard.vue';

export default {
  name: "App",

  components: {
    Header,
    MediaCard,
  },

  data() {
    return {
      mediaItems: [],
      loading: true,
      error: null,
      activeFilter: 'Все',
      filters: ['Все', 'Фильмы', 'Сериалы', 'Аниме'],
      searchQuery: '',
      statusLabels: {
        planned: 'Запланировано',
        watching: 'Смотрю',
        completed: 'Просмотрено',
        dropped: 'Брошено'
      },
      dialog: false,
      newMedia: {
        title: '',
        type: '',
        status: '',
        episodes_watched: 0,
        total_episodes: 1,
      }
    }
  },

  computed: {
    filteredItems() {
      return this.mediaItems.filter(item => {
        const matchesFilter = this.activeFilter === 'Все' ||
          (this.activeFilter === 'Фильмы' && item.type === 'movie') ||
          (this.activeFilter === 'Сериалы' && item.type === 'series') ||
          (this.activeFilter === 'Аниме' && item.type === 'anime');

        const matchesSearch = item.title.toLowerCase().includes(this.searchQuery.toLowerCase());

        return matchesFilter && matchesSearch;
      });
    }
  },

  async mounted() {
    await this.loadMedia()
  },

  methods: {
    async saveMedia() {
      try {
        // Преобразуем данные в формат, понятный серверу
        const mediaData = {
          title: this.newMedia.title,
          type: this.mapTypeToServer(this.newMedia.type),
          status: this.mapStatusToServer(this.newMedia.status),
          episodes_watched: parseInt(this.newMedia.episodes_watched),
          total_episodes: parseInt(this.newMedia.total_episodes)
        };

        const response = await axios.post('/media', mediaData);

        // Добавляем новое медиа в список
        this.mediaItems.push(response.data);

        // Закрываем диалог и сбрасываем форму
        this.dialog = false;
        this.resetForm();

      } catch (error) {
        console.error('Ошибка при сохранении:', error);
        alert('Не удалось сохранить медиа');
      }
    },

    async loadMedia() {
      try {
        const response = await axios.get('/media');
        this.mediaItems = response.data;
        console.log(this.mediaItems)
      } catch (err) {
        this.error = 'Ошибка загрузки данных';
        console.error(err);
      } finally {
        this.loading = false;
      }
    },

    resetForm() {
      this.newMedia = {
        title: '',
        type: '',
        status: '',
        episodes_watched: 0,
        total_episodes: 1,
      }
    },

    mapTypeToServer(type) {
      const types = {
        'Фильм': 'movie',
        'Сериал': 'series',
        'Аниме': 'anime'
      };
      return types[type];
    },

    mapStatusToServer(status) {
      const statuses = {
        'Запланировано': 'planned',
        'Смотрю': 'watching',
        'Просмотрено': 'completed',
        'Брошено': 'dropped'
      };
      return statuses[status];
    },

    async deleteMedia(mediaId) {
      try {
        await axios.delete(`media/${mediaId}`);
        this.mediaItems = this.mediaItems.filter(item => item.id !== mediaId);
      } catch (error) {
        console.error('Ошибка удаления:', error);
      }
    },

    async changeMedia(mediaItem) {
      console.log(mediaItem)
      try {
        await axios.patch(`media/${mediaItem.id}`, {
          title: mediaItem.title,
          type: mediaItem.type,
          status: mediaItem.status,
          episodes_watched: Number(mediaItem.episodes_watched),
          total_episodes: Number(mediaItem.total_episodes),
          rating: Number(mediaItem.rating),
        }
        );
      } catch (error) {
        console.error('Ошибка редактирования:', error);
      }
    }
  }

}
</script>

