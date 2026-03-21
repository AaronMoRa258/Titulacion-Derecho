<template>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <h1>MODALIDAD</h1>
    <ul>
        <li v-on:click="changeModality('all')">TODAS</li>
        <li v-on:click="changeModality(1)">AUTOMATICA</li>
        <li v-on:click="changeModality(2)">CENEVAL</li>
        <li v-on:click="changeModality(3)">MEMORIAS DE SS Y PP</li>
    </ul>
    <br>
    <h1>ESTATUS OFICIOS</h1>
    <ul>
        <li v-on:click="changeStatus('all')">TODOS</li>
        <li v-on:click="changeStatus(0)">DESCONOCIDO</li>
        <li v-on:click="changeStatus(1)">PENDIENTES</li>
        <li v-on:click="changeStatus(2)">POR ELABORAR</li>
        <li v-on:click="changeStatus(3)">ELABORADOS</li>
        <li v-on:click="changeStatus(4)">EN FIRMA</li>
        <li v-on:click="changeStatus(5)">LISTOS</li>
        <li v-on:click="changeStatus(6)">NOTIFICADO</li>
        <li v-on:click="changeStatus(7)">ENTREGADOS</li>
    </ul>
    <br>
    <h1>FECHA</h1>
    <ul>
        <li v-on:click="changeTypeDate('start_date')">FECHA INICIO</li>
        <li v-on:click="changeTypeDate('end_date')">FECHA CONCLUYO</li>
    </ul>
    <input type="date" min="2020-01-01" :max="today" v-model="valStartDate">
    <input type="date" min="2020-01-01" :max="today" v-model="valEndDate">
    <br>
    <br>
    <h1>ORDENAR POR</h1>
    <ul>
        <li v-on:click="changeTypeOrder('name')">NOMBRE</li>
        <li v-on:click="changeTypeOrder('start_date')">FECHA INICIO</li>
        <li v-on:click="changeTypeOrder('end_date')">FECHA CONCLUYO</li>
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
                <th>FECHA INICIO</th>
                <th>MATRICULA</th>
                <th>NOMBRE</th>
                <th>MODALIDAD</th>
                <th>ESTATUS</th>
                <th>FECHA CONCLUYO</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in items" :key="item.ID">
                <td>{{ item.FECHA_INICIO }}</td>
                <td>{{ item.MATRICULA }}</td>
                <td>{{ item.NOMBRE }}</td>
                <td>{{ item.MODALIDAD }}</td>
                <td>{{ item.ESTATUS }}</td>
                <td v-if="item.FECHA_CONCLUYO != '1970-01-01'">{{ item.FECHA_CONCLUYO }}</td>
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
import { filter } from '@/Api/Processes';

let valEndDate = new Date().toISOString().split('T')[0];
let valModality = 'all';
let valOrder = 'asc';
let valTypeDate = 'start_date';
let valTypeOrder = 'name';
let valStartDate = '2020-01-01';
let valStatus = 'all';

export default {
    methods: {
        /**
         * Carga los datos de la API con los filtros seleccionados.
         *
         */
        async loadData() {
            const data = await filter(valModality, valStatus, valTypeDate, valStartDate, valEndDate, this.pageNumber, valOrder, valTypeOrder);
            this.items = data.items;
            this.hasMore = data.hasMore;
        },
        /**
         * Cambia la modalidad del filtro.
         * 
         * @param modality La modalidad seleccionada.
         */
        changeModality(modality) {
            valModality = modality;
        },
        /**
         * Cambia el orden de los resultados.
         * 
         * @param order El orden seleccionado.
         */
        changeOrder(order) {
            valOrder = order;
        },
        /**
         * Cambia el estatus del filtro.
         * 
         * @param status El estatus seleccionado.
         */
        changeStatus(status) {
            valStatus = status;
        },
        /**
        * Cambia el tipo de fecha para filtrar.
        * 
        * @param type El tipo de fecha seleccionado.
        */
        changeTypeDate(type) {
            valTypeDate = type;
        },
        /**
         * Cambia el tipo de orden para filtrar.
         * 
         * @param type El tipo de orden seleccionado.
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
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const today = new Date().toISOString().split('T')[0];
</script>