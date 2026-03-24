<template>
    <h1>FORMULARIO DE REGISTRO DE PROFESOR</h1>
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
        <button type="submit" :disabled="form.processing">REGISTRAR PROFESOR</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
});

/**
 * Enviar datos para crear.
 * 
 */
function submit() {
    form.post(route('professors.store'));
}
</script>