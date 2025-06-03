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
                {{ item.episodes_watched }} из {{ item.total_episodes }}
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

                            <!-- <v-col cols="3" sm="6">
                <v-text-field label="Введите количество эпизодов" v-model="newMedia.episodes" required></v-text-field>
              </v-col> -->

                        </v-row>

                    </v-card-text>

                    <v-divider></v-divider>

                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn text="Отменить" variant="plain" @click="dialog = false"></v-btn>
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
                type: this.mapStatusToType(this.item.type),
                status: this.mapStatusToShow(this.item.status),
            },
        }
    },

    methods: {
        mapStatusToShow(status) {
            const statuses = {
                'planned': 'Запланировано',
                'watching': 'Смотрю',
                'completed': 'Просмотрено',
                'dropped': 'Брошено'
            };
            return statuses[status];
        },

        mapStatusToType(type) {
            const types = {
                'movie': 'Фильм',
                'series': 'Сериал',
                'anime': 'Аниме'
            };
            return types[type];
        },

        saveChanges() {
            this.dialog = false
        },

        deleteMedia() {
            this.$emit('deleted', this.item.id)
        }
    }
}

</script>