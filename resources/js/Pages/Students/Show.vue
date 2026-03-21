<template>
    <div v-if="page.props.flash.success">
        {{ page.props.flash.success }}
    </div>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <h1>Informacion de Estudiante</h1>
    <br>
    <h1>{{ student.NOMBRE }}</h1>
    <p>MATRICULA: {{ student.MATRICULA }}</p>
    <p>LICENCIATURA: {{ student.LICENCIATURA }}</p>
    <p>PROMEDIO: {{ student.PROMEDIO }}</p>
    <p>TELEFONO: {{ student.TEL }}</p>
    <p>CORREO ELECTRONICO: {{ student.EMAIL }}</p>

    <br>
    <br>
    <button @click="$inertia.get(route('students.edit', { id: student.MATRICULA }))">Actualizar Informacion</button>
    <br>
    <br>
    <button @click="$inertia.get(route('processes.create', { id: student.MATRICULA }))">Registrar Proceso</button>
    <br>
    <br>
    <table>
        <thead>
            <tr>
                <th>EDITAR PROCESO</th>
                <th>FECHA INICIO</th>
                <th>MODALIDAD</th>
                <th>ESTATUS</th>
                <th>OF. DAE</th>
                <th>OF. BIBLIOTECA</th>
                <th>FECHA CONCLUYO</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in process" :key="item.ID">
                <td><button @click="$inertia.get(route('processes.edit', { id: item.ID }))">Editar</button></td>
                <td>{{ item.FECHA_INICIO }}</td>
                <td @click="showProcess(item)">{{ item.MODALIDAD }}</td>
                <td>{{ item.ESTATUS }}</td>
                <td>{{ item.NUM_OFICIO_DAE }}</td>
                <td>{{ item.NUM_OFICIO_LIBRARY }}</td>
                <td v-if="item.FECHA_FIN != '2020-01-01'">{{ item.FECHA_FIN }}</td>
            </tr>
        </tbody>
    </table>
    <br>
    <br>
    <table v-if="activeProcess && activeProcess.MODALIDAD === 'CENEVAL'">
        <tr>
            <th>FOLIO</th>
            <th>FECHA DE APLICACION</th>
            <th>CURP</th>
        </tr>
        <tr>
            <td>{{ ceneval.FOLIO }}</td>
            <td v-if="ceneval.FECHA_APLICACION != '2000-01-01'">{{ ceneval.FECHA_APLICACION }}</td>
            <td>{{ ceneval.CURP }}</td>
        </tr>
    </table>
    <table v-if="activeProcess && activeProcess.MODALIDAD === 'MEMORIAS DE SS Y PP'">
        <tr>
            <th>CARGO</th>
            <th>PROFESOR</th>
            <th>ESTATUS OFICIO ASIGNACION</th>
            <th>FECHA ENVIO ASIGNACION</th>
            <th>FECHA VOTO</th>
        </tr>
        <tr v-for="item in memsspp" :key="item.CARGO">
            <td>{{ item.CARGO }}</td>
            <td>{{ item.PROFESOR }}</td>
            <td>{{ item.ESTATUS_OFICIO_ASIGNACION }}</td>
            <td v-if="item.FECHA_ENVIO_ASIGNACION != '2020-01-01'">{{ item.FECHA_ENVIO_ASIGNACION }}</td>
            <td v-if="item.FECHA_VOTO != '2020-01-01'">{{ item.FECHA_VOTO }}</td>
        </tr>
    </table>
</template>

<script setup>
import { ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const activeProcess = ref(null);
const page = usePage();

defineProps({
    student: Object,
    process: Array,
    ceneval: Object,
    memsspp: Object,
});

function showProcess(process) {
    activeProcess.value = process;
}
</script>