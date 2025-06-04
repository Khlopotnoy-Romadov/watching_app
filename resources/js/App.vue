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

<style>
/* Основные стили */
.app-container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 2rem;
  font-family: 'Segoe UI', sans-serif;
}

/* Шапка */
.header {
  text-align: center;
  margin-bottom: 3rem;
}

.title {
  font-size: 3rem;
  margin-bottom: 1.5rem;
  color: #2c3e50;
  letter-spacing: 1px;
}

.search-container {
  max-width: 600px;
  margin: 0 auto;
}

.search-input {
  width: 100%;
  padding: 1rem;
  font-size: 1.2rem;
  border: 2px solid #ddd;
  border-radius: 50px;
  outline: none;
  transition: all 0.3s;
}

.search-input:focus {
  border-color: #42b983;
  box-shadow: 0 0 0 3px rgba(66, 185, 131, 0.2);
}

/* Фильтры */
.filters-container {
  display: flex;
  justify-content: center;
  gap: 1rem;
  margin-bottom: 3rem;
  flex-wrap: wrap;
}

.filter-btn {
  padding: 0.8rem 1.5rem;
  font-size: 1.1rem;
  border: none;
  border-radius: 50px;
  background: #f0f0f0;
  cursor: pointer;
  transition: all 0.2s;
}

.filter-btn:hover {
  background: #e0e0e0;
}

.filter-btn.active {
  background: #42b983;
  color: white;
}

/* Сетка медиа */
.media-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
  gap: 2rem;
  margin-bottom: 3rem;
}

.media-card {
  position: relative;
  background: white;
  border-radius: 12px;
  overflow: hidden;
  box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
  transition: transform 0.3s, box-shadow 0.3s;
  display: flex;
  flex-direction: column;
  height: 100%;
}

.media-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

.media-poster {
  height: 180px;
  background: #f5f5f5;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 4rem;
}

.media-info {
  padding: 1.5rem;
  flex-grow: 1;
}

.media-title {
  font-size: 1.5rem;
  margin: 0 0 0.5rem 0;
  color: #2c3e50;
}

.media-status {
  display: inline-block;
  padding: 0.3rem 0.8rem;
  border-radius: 50px;
  font-size: 0.9rem;
  font-weight: 500;
  margin-bottom: 1rem;
}

.media-status.planned {
  background: #ffeaa7;
  color: #d35400;
}

.media-status.watching {
  background: #a5d8ff;
  color: #0984e3;
}

.media-status.completed {
  background: #b2f2bb;
  color: #2b8a3e;
}

.media-status.dropped {
  background: #ffc9c9;
  color: #c92a2a;
}

.media-rating {
  font-size: 1.1rem;
  color: #f39c12;
  font-weight: bold;
}

/* Кнопка добавления */
.add-btn {
  position: fixed;
  bottom: 2rem;
  right: 2rem;
  width: 80px;
  height: 80px;
  border-radius: 50%;
  background: #42b983;
  color: white;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(66, 185, 131, 0.4);
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 100;
}

.add-btn:hover {
  transform: scale(1.1);
  background: #3aa876;
  box-shadow: 0 6px 20px rgba(66, 185, 131, 0.6);
}


/* Кнопка редактирования */
.edit-btn {
  position: absolute;
  top: 1rem;
  right: 1rem;
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: #3498db;
  color: white;
  border: none;
  font-size: 1rem;
  cursor: pointer;
  box-shadow: 0 2px 10px rgba(52, 152, 219, 0.4);
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 10;
}

.edit-btn:hover {
  transform: scale(1.1);
  background: #2980b9;
  box-shadow: 0 4px 15px rgba(52, 152, 219, 0.6);
}

.delete-btn {
  background: #ff6b6b;
  color: white;
  border: none;
  transition: all 0.3s;
}

.delete-btn:hover {
  background: #fa5252;
}

/* Состояние загрузки */
.loading {
  text-align: center;
  font-size: 1.5rem;
  color: #7f8c8d;
  padding: 3rem;
}
</style>