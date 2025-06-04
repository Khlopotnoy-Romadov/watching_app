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
                {{ item.episodes_watched }} из {{ item.total_episodes }} эпизодов просмотрено
            </div>
        </div>

        <div class="pa-4 text-center">
            <v-dialog v-model="dialog" max-width="800">
                <template v-slot:activator="{ props: activatorProps }">
                    <button class="edit-btn" text="Изменить медиа" variant="tonal" v-bind="activatorProps"> ✎ </button>
                </template>

                <v-card title="Изменить медиа">
                    <v-card-text>
                        <v-row dense>
                            <v-col cols="3" sm="6">
                                <v-text-field label="Введите название" v-model="changeMedia.title"
                                    required></v-text-field>
                            </v-col>

                            <v-col cols="3" sm="6">
                                <v-select v-model="changeMedia.type" :items="['Фильм', 'Сериал', 'Аниме']"
                                    label="Выберите тип" auto-select-first></v-select>
                            </v-col>

                            <v-col cols="3" sm="6">
                                <v-select v-model="changeMedia.status"
                                    :items="['Просмотрено', 'Смотрю', 'Запланировано', 'Брошено']"
                                    label="Выберите статус просмотра" auto-select-first></v-select>
                            </v-col>

                            <v-col cols="3" sm="6">
                                <v-text-field label="Введите количество просмотренных эпизодов"
                                    v-model="changeMedia.episodes_watched" required></v-text-field>
                            </v-col>

                            <v-col cols="3" sm="6">
                                <v-text-field label="Введите количество эпизодов всего"
                                    v-model="changeMedia.total_episodes" required></v-text-field>
                            </v-col>

                            <v-col cols="3" sm="6">
                                <v-select v-model="changeMedia.rating" :items="[1, 2, 3, 4, 5, 6, 7, 8, 9, 10]" label="Выберите оценку от 1 до 10" 
                                persistent-hint></v-select>
                            </v-col>

                        </v-row>

                    </v-card-text>

                    <v-divider></v-divider>

                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn text="Отменить" variant="plain" @click="cancelChanges"></v-btn>
                        <v-btn color="primary" text="Сохранить" variant="tonal" @click="saveChanges"></v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </div>

        <v-btn @click="deleteMedia" class="delete-btn" variant="outlined">
            Удалить
        </v-btn>
    </div>
</template>
<script>
export default {

    name: "MediaCard",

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
            dialog: false,
            changeMedia: {
                title: this.item.title,
                type: this.mapType(this.item.type, true),
                status: this.mapStatus(this.item.status, true),
                episodes_watched: this.item.episodes_watched,
                total_episodes: this.item.total_episodes,
                rating: this.item.rating
            },
        }
    },

    methods: {
        mapStatus(status, toShow) {
            if (toShow) {
                const statuses = {
                    'planned': 'Запланировано',
                    'watching': 'Смотрю',
                    'completed': 'Просмотрено',
                    'dropped': 'Брошено'
                }
                return statuses[status]
            }

            const statuses = {
                'Запланировано': 'planned',
                'Смотрю': 'watching',
                'Просмотрено': 'completed',
                'Брошено': 'dropped'
            };

            return statuses[status];
        },

        mapType(type, toShow) {

            if (toShow) {
                const types = {
                    'movie': 'Фильм',
                    'series': 'Сериал',
                    'anime': 'Аниме'
                };

                return types[type];
            }

            const types = {
                'Фильм': 'movie',
                'Сериал': 'series',
                'Аниме': 'anime'
            };
            return types[type];
        },

        cancelChanges() {
            this.dialog = false
            this.changeMedia = {
                title: this.item.title,
                type: this.mapType(this.item.type, true),
                status: this.mapStatus(this.item.status, true),
                episodes_watched: this.item.episodes_watched,
                total_episodes: this.item.total_episodes,
                rating: this.item.rating
            }
        },

        saveChanges() {
            this.dialog = false
            this.item.title = this.changeMedia.title
            this.item.type = this.mapType(this.changeMedia.type, false)
            this.item.status = this.mapStatus(this.changeMedia.status, false)
            this.item.episodes_watched = this.changeMedia.episodes_watched
            this.item.total_episodes = this.changeMedia.total_episodes
            this.item.rating = this.changeMedia.rating

            this.$emit('changed', this.item)
        },

        deleteMedia() {
            this.$emit('deleted', this.item.id)
        }
    }
}

</script>