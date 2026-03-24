<template>
    <div v-if="page.props.flash.success">
        {{ page.props.flash.success }}
    </div>
    <div v-if="page.props.flash.error">
        {{ page.props.flash.error }}
    </div>

    <h1>Informacion de Profesor</h1>
    <br>
    <h1>{{ professor.NOMBRE }}</h1>
    <p>CORREO ELECTRONICO: {{ professor.EMAIL }}</p>
    <br>
    <br>
    <button @click="$inertia.get(route('professors.edit', { id: professor.ID }))">Actualizar Informacion</button>
    <br>
    <br>
    <h1>PROCESOS DE MEMORIAS DE SERVICIO SOCIAL Y PRACTICAS PROFESIONALES</h1>
    <br>
    <table>
        <thead>
            <tr>
                <th>MATRICULA</th>
                <th>ESTUDIANTE</th>
                <th>CARGO</th>
                <th>FECHA ENVIO ASIGNACION</th>
                <th>FECHA VOTO</th>
            </tr>
        </thead>
        <tbody>
            <tr v-for="item in memsspp" :key="item.MATRICULA">
                <td @click="showStudent(item.MATRICULA)">{{ item.MATRICULA }}</td>
                <td @click="showStudent(item.MATRICULA)">{{ item.ESTUDIANTE }}</td>
                <td>{{ item.CARGO }}</td>
                <td v-if="item.FECHA_ENVIO_ASIGNACION != '2020-01-01'">{{ item.FECHA_ENVIO_ASIGNACION }}</td>
                <td v-if="item.FECHA_VOTO != '2020-01-01'">{{ item.FECHA_VOTO }}</td>
            </tr>
        </tbody>
    </table>
</template>

<script setup>
import { usePage } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const page = usePage();

defineProps({
    professor: Object,
    memsspp: Object,
});

/**
 * Cambiar al perfil del estudiante seleccionado.
 * 
 * @param id Matricula del estudiante.
 */
function showStudent(id) {
    router.visit(route('students.show', id));
}

</script>