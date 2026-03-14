<template>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <h1>LICENCIATURA</h1>
    <ul>
        <li v-on:click="changeCareet('all')">TODAS</li>
        <li v-on:click="changeCareet(1)">DERECHO</li>
        <li v-on:click="changeCareet(2)">CRIMINOLOGIA</li>
        <li v-on:click="changeCareet(3)">CONSULTORIA</li>
    </ul>
    <br>
    <h1>PROMEDIO</h1>
    <ul>
        <li v-on:click="changeAverage(0)">TODOS</li>
        <li v-on:click="changeAverage(5)">5</li>
        <li v-on:click="changeAverage(6)">6</li>
        <li v-on:click="changeAverage(7)">7</li>
        <li v-on:click="changeAverage(8)">8</li>
        <li v-on:click="changeAverage(9)">9</li>
    </ul>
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
        <tr>
            <th>MATRICULA</th>
            <th>NOMBRE</th>
            <th>LICENCIATURA</th>
            <th>PROMEDIO</th>
        </tr>
        <tr v-for="item in items" :key="item.MATRICULA">
            <td>{{ item.MATRICULA }}</td>
            <td>{{ item.NOMBRE }}</td>
            <td>{{ item.LICENCIATURA }}</td>
            <td>{{ item.PROMEDIO }}</td>
        </tr>
    </table>
    <br>
    <br>
    <button v-if="pageNumber > 1" v-on:click="pageNumber-- && loadData()">ANTERIOR</button>
    <br>
    <button v-if="hasMore" v-on:click="pageNumbers++ && loadData()">SIGUIENTE</button>
</template>

<script>
import { filter } from '@/Api/Students';

let valAverage = 0;
let valCareet = 'all';
let valOrder = 'asc';
let valTypeOrder = 'name';

export default {
    methods: {
        /**
         * Carga los datos de la API con los filtros seleccionados.
         *
         */
        async loadData() {
            const data = await filter(valAverage, valCareet, this.pageNumber, valOrder, valTypeOrder);
            this.items = data.items;
            this.hasMore = data.hasMore;
        },
        /**
         * Cambia el promedio seleccionado.
         * 
         * @param average Promedio seleccionado.
         */
        changeAverage(average) {
            valAverage = average;
        },
        /**
         * Cambia la licenciatura seleccionada.
         * 
         * @param careet Licenciatura seleccionada.
         */
        changeCareet(careet) {
            valCareet = careet;
        },
        /**
         * Cambia el orden seleccionado.
         * 
         * @param order Orden seleccionado.
         */
        changeOrder(order) {
            valOrder = order;
        },
        /**
         * Cambia el tipo de orden seleccionado.
         * 
         * @param type Tipo de orden seleccionado.
         */
        changeTypeOrder(type) {
            valTypeOrder = type;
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
import { usePage } from '@inertiajs/vue3'

const page = usePage()
</script>