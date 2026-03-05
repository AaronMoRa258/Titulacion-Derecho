<template>
    <h1>INDEX</h1>
</template>

<script>
import { apiQuery } from '../../../public/JS/main';

export default {
    methods: {
        async loadItems() {

            const data = await apiQuery();
            console.log(data);
        },

    },
    data() {
        return {
            hasMore: true,
            items: [],
            page: 1,
        };
    },
    mounted() {
        this.loadItems();
    },
}
</script>