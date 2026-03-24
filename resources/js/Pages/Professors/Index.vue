<template>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>
    <h1 @click="$inertia.get(route('professors.create'))">REGISTRAR NUEVO PROFESOR</h1>
    <br>
    <br>
    <br>
    <label for="likeName">NOMBRE: </label>
    <input id="likeName" v-model="valLikeName" type="text">
    <br>
    <br>
    <h1>ORDEN</h1>
    <ul>
        <li v-on:click="changeOrder('asc')">ASCENDENTE</li>
        <li v-on:click="changeOrder('desc')">DESCENDENTE</li>
    </ul>
    <br>
    <button v-on:click="(pageNumber = 1) && loadData()">CARGAR</button>
    <br>
    <br>
    <p>Elementos del {{ (pageNumber - 1) * 30 + 1 }} a {{ ((pageNumber - 1) * 30) + items.length }}</p>
    <br>
    <br>
    <table>
        <thead>
            <tr>
                <th>NOMBRE</th>
                <th>EMAIL</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in items" :key="item.ID">
                <td @click="showProfessor(item.ID)">{{ item.NOMBRE }}</td>
                <td>{{ item.EMAIL }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <button v-if="pageNumber > 1" v-on:click="pageNumber-- && loadData()">ANTERIOR</button>
    <br>
    <button v-if="hasMore" v-on:click="pageNumber++ && loadData()">SIGUIENTE</button>
</template>

<script>
import { filter } from '@/Api/Professors';
import { router } from '@inertiajs/vue3';

let valLikeName = '';
let valOrder = 'asc';

export default {
    methods: {
        /**
         * Cargar los datos de la API con los filtros seleccionados.
         *
         */
        async loadData() {
            const data = await filter(valLikeName, this.pageNumber, valOrder);
            this.items = data.items;
            this.hasMore = data.hasMore;
        },
        /**
         * Cambiar el orden seleccionado.
         * 
         * @param order Orden seleccionado.
         */
        changeOrder(order) {
            valOrder = order;
        },
        /**
         * Cambiar al perfil del profesor seleccionado.
         * 
         * @param id Identificador del profesor.
         */
        showProfessor(id) {
            router.visit(route('professors.show', id))
        }
    },
    data() {
        return {
            hasMore: true,
            items: [],
            pageNumber: 1,
        };
    },
    mounted() {
        this.loadData();
    },
}
</script>

<script setup>
import { usePage } from '@inertiajs/vue3';

const page = usePage();
</script>