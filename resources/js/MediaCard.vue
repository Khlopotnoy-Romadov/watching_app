<template>
    <div class="media-card">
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
            <div>
                Просмотрено {{ item.episodes_watched }} из {{item.total_episodes}}
            </div>
        </div>
    </div>
</template>
<script>
export default {

    name: MediaCard,

    props: {
        item: Object,
    },
    
    data() {
        return {
            statusLabels: {
                planned: 'Запланировано',
                watching: 'Смотрю',
                completed: 'Просмотрено',
                dropped: 'Брошено'
            },
        }
    }
}

</script>