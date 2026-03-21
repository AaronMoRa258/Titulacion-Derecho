<template>
    <h1>FORMULARIO DE ACTUALIZACION DE ESTUDIANTE</h1>
    <br>

    <form @submit.prevent="submit">
        <label for="matricula">MATRICULA: </label>
        <input type="text" id="matricula" v-model="form.id">
        <div v-if="form.errors.id">
            {{ form.errors.id }}
        </div>
        <br>
        <label for="name">NOMBRE: </label>
        <input type="text" id="name" v-model="form.name">
        <div v-if="form.errors.name">
            {{ form.errors.name }}
        </div>
        <br>
        <label for="career">LICENCIATURA: </label>
        <input type="text" id="career" v-model="form.career">
        <div v-if="form.errors.career">
            {{ form.errors.career }}
        </div>
        <br>
        <label for="average">PROMEDIO: </label>
        <input type="text" id="average" v-model="form.average">
        <div v-if="form.errors.average">
            {{ form.errors.average }}
        </div>
        <br>
        <label for="tel">TELEFONO: </label>
        <input type="text" id="tel" v-model="form.tel">
        <div v-if="form.errors.tel">
            {{ form.errors.tel }}
        </div>
        <br>
        <label for="email">EMAIL: </label>
        <input type="email" id="email" v-model="form.email">
        <div v-if="form.errors.email">
            {{ form.errors.email }}
        </div>
        <br>
        <br>
        <button type="submit" :disabled="form.processing">ACTUALIZAR ESTUDIANTE</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    student: Object,
});
const form = useForm({
    id: props.student.MATRICULA,
    name: props.student.NOMBRE,
    career: props.student.LICENCIATURA,
    average: props.student.PROMEDIO,
    tel: props.student.TEL,
    email: props.student.EMAIL,
});

/**
 * Enviar datos para actuailzar.
 * 
 */
function submit() {
    form.put(route('students.update', props.student.MATRICULA));
}
</script>