<template>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <label for="likeName">NOMBRE: </label>
    <input id="likeName" v-model="valLikeName" type="text">
    <br>
    <br>
    <h1>LICENCIATURA</h1>
    <ul>
        <li v-on:click="changeCareet('all')">TODAS</li>
        <li v-on:click="changeCareet(1)">DERECHO</li>
        <li v-on:click="changeCareet(2)">CRIMINOLOGIA</li>
        <li v-on:click="changeCareet(3)">CONSULTORIA</li>
    </ul>
    <br>
    <label for="average">PROMEDIO: </label>
    <input id="average" type="number" max="10" min="0" step="0.1" v-model="valAverage">
    <br>
    <br>
    <h1>ORDENAR POR</h1>
    <ul>
        <li v-on:click="changeTypeOrder('name')">NOMBRE</li>
        <li v-on:click="changeTypeOrder('average')">PROMEDIO</li>
    </ul>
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
                <th>MATRICULA</th>
                <th>NOMBRE</th>
                <th>LICENCIATURA</th>
                <th>PROMEDIO</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in items" :key="item.MATRICULA">
                <td @click="showStudent(item.MATRICULA)">{{ item.MATRICULA }}</td>
                <td @click="showStudent(item.MATRICULA)">{{ item.NOMBRE }}</td>
                <td>{{ item.LICENCIATURA }}</td>
                <td>{{ item.PROMEDIO }}</td>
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
import { filter } from '@/Api/Students';
import { router } from '@inertiajs/vue3';

let valAverage = 0;
let valCareet = 'all';
let valLikeName = '';
let valOrder = 'asc';
let valTypeOrder = 'name';

export default {
    methods: {
        /**
         * Cargar los datos de la API con los filtros seleccionados.
         *
         */
        async loadData() {
            const data = await filter(valAverage, valCareet, valLikeName, this.pageNumber, valOrder, valTypeOrder);
            this.items = data.items;
            this.hasMore = data.hasMore;
        },
        /**
         * Cambiar la licenciatura seleccionada.
         * 
         * @param careet Licenciatura seleccionada.
         */
        changeCareet(careet) {
            valCareet = careet;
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
         * Cambiar el tipo de orden seleccionado.
         * 
         * @param type Tipo de orden seleccionado.
         */
        changeTypeOrder(type) {
            valTypeOrder = type;
        },
        /**
         * Cambiar al perfil del estudiante seleccionado.
         * 
         * @param id Matricula del estudiante.
         */
        showStudent(id) {
            router.visit(route('students.show', id));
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