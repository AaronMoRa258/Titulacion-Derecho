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
        <tr>
            <th>EDITAR PROCESO</th>
            <th>FECHA INICIO</th>
            <th>MODALIDAD</th>
            <th>ESTATUS</th>
            <th>OF. DAE</th>
            <th>OF. BIBLIOTECA</th>
            <th>FECHA CONCLUYO</th>
        </tr>
        <tr v-for="item in process" :key="item.ID">
            <td><button @click="$inertia.get(route('processes.edit', { id: item.ID }))">Editar</button></td>
            <td>{{ item.FECHA_INICIO }}</td>
            <td>{{ item.MODALIDAD }}</td>
            <td>{{ item.ESTATUS }}</td>
            <td>{{ item.NUM_OFICIO_DAE }}</td>
            <td>{{ item.NUM_OFICIO_LIBRARY }}</td>
            <td v-if="item.FECHA_FIN != '1970-01-01'">{{ item.FECHA_FIN }}</td>
        </tr>
    </table>
    <br>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3'

const page = usePage()

defineProps({
    student: Object,
    process: Array,
})
</script>