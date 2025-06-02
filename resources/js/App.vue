<template>
  <div class="app-container">
    <header class="header">
      <h1 class="title">МОЙ КИНОТРЕКЕР 🎬</h1>
      <div class="search-container">
        <input 
          type="text" 
          placeholder="Введите название..." 
          class="search-input"
        >
      </div>
    </header>

    <div class="filters-container">
      <button 
        v-for="filter in filters" 
        :key="filter" 
        :class="['filter-btn', { active: activeFilter === filter }]"
        @click="activeFilter = filter"
      >
        {{ filter }}
      </button>
    </div>

    <div v-if="loading" class="loading">Загрузка вашей коллекции...</div>
    
    <div v-else class="media-grid">
      <div 
        v-for="item in filteredItems" 
        :key="item.id" 
        class="media-card"
      >
        <div class="media-poster">
          {{ item.type === 'movie' ? '🎥' : item.type === 'series' ? '📺' : '🇯🇵' }}
        </div>
        <div class="media-info">
          <h3 class="media-title">{{ item.title }}</h3>
          <span class="media-status" :class="item.status">
            {{ statusLabels[item.status] }}
          </span>
          <div v-if="item.rating" class="media-rating">
            ★ {{ item.rating }}/10
          </div>
        </div>
      </div>
    </div>

    <button class="add-btn" @click="showAddForm = true">
      + Добавить
    </button>
  </div>
</template>

<script>
export default {
  name: "App",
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
      showAddForm: false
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
  }
}
</script>

<style scoped>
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
  width: 60px;
  height: 60px;
  border-radius: 50%;
  background: #42b983;
  color: white;
  border: none;
  font-size: 2rem;
  cursor: pointer;
  box-shadow: 0 4px 15px rgba(66, 185, 131, 0.4);
  transition: all 0.3s;
  display: flex;
  align-items: center;
  justify-content: center;
}

.add-btn:hover {
  transform: scale(1.1);
  box-shadow: 0 6px 20px rgba(66, 185, 131, 0.6);
}

/* Состояние загрузки */
.loading {
  text-align: center;
  font-size: 1.5rem;
  color: #7f8c8d;
  padding: 3rem;
}
</style>