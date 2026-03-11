<template>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <h1>LICENCIATURA</h1>
    <ul>
        <li v-on:click="changeDegree('all')">TODAS</li>
        <li v-on:click="changeDegree(1)">DERECHO</li>
        <li v-on:click="changeDegree(2)">CRIMINOLOGIA</li>
        <li v-on:click="changeDegree(3)">CONSULTORIA</li>
    </ul>
    <br>
    <h1>PROMEDIO</h1>
    <ul>
        <li v-on:click="changeAccuracy(0)">TODOS</li>
        <li v-on:click="changeAccuracy(5)">5</li>
        <li v-on:click="changeAccuracy(6)">6</li>
        <li v-on:click="changeAccuracy(7)">7</li>
        <li v-on:click="changeAccuracy(8)">8</li>
        <li v-on:click="changeAccuracy(9)">9</li>
    </ul>
    <br>
    <h1>ORDENAR POR</h1>
    <ul>
        <li v-on:click="changeTypeOrder('name')">NOMBRE</li>
        <li v-on:click="changeTypeOrder('accuracy')">PROMEDIO</li>
    </ul>
    <br>
    <h1>ORDEN</h1>
    <ul>
        <li v-on:click="changeOrder('asc')">ASCENDENTE</li>
        <li v-on:click="changeOrder('desc')">DESCENDENTE</li>
    </ul>
    <br>
    <button v-on:click="(page = 1) && loadData()">CARGAR</button>
    <br>
    <br>
    <p>Elementos del {{ (page - 1) * 30 + 1 }} a {{ ((page - 1) * 30) + items.length }}</p>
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
    <button v-if="page > 1" v-on:click="page-- && loadData()">ANTERIOR</button>
    <br>
    <button v-if="hasMore" v-on:click="page++ && loadData()">SIGUIENTE</button>
</template>

<script>
import { filter } from '../../../public/JS/main';

let valAccuracy = 0;
let valDegree = 'all';
let valOrder = 'asc';
let valTypeOrder = 'name';

export default {
    methods: {
        async loadData() {
            const data = await filter(valAccuracy, valDegree, valOrder, this.page, valTypeOrder);
            console.log(data);
            this.items = data.items;
            this.hasMore = data.hasMore;
        },
        changeDegree(degree) {
            valDegree = degree;
            console.log(valDegree);
        },
        changeAccuracy(accuracy) {
            valAccuracy = accuracy;
            console.log(valAccuracy);
        },
        changeOrder(order) {
            valOrder = order;
            console.log(valOrder);
        },
        changeTypeOrder(type) {
            valTypeOrder = type;
            console.log(valTypeOrder);
        }
    },
    data() {
        return {
            hasMore: true,
            items: [],
            page: 1,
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