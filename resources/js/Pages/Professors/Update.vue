<template>
    <h1>FORMULARIO DE ACTUALIZACION DE PROFESOR</h1>
    <br>

    <form @submit.prevent="submit">
        <label for="name">NOMBRE: </label>
        <input type="text" id="name" v-model="form.name">
        <div v-if="form.errors.name">
            {{ form.errors.name }}
        </div>
        <br>
        <label for="email">EMAIL: </label>
        <input type="email" id="email" v-model="form.email">
        <div v-if="form.errors.email">
            {{ form.errors.email }}
        </div>
        <br>
        <br>
        <button type="submit" :disabled="form.processing">ACTUALIZAR PROFESOR</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const props = defineProps({
    professor: Object,
});
const form = useForm({
    name: props.professor.NOMBRE,
    email: props.professor.EMAIL,
});

/**
 * Enviar datos para actualizar.
 * 
 */
function submit() {
    form.put(route('professors.update', props.professor.ID));
}
</script>