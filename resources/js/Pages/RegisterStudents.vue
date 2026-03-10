<template>

    <h1>REGISTRAR ESTUDIANTES</h1>
    <br>

    <form @submit.prevent="form.post('/api/students')">
        <label for="matricula">MATRICULA: </label>
        <input type="text" id="matricula" v-model="form.matricula">
        <br>
        <label for="name">NOMBRE: </label>
        <input type="text" id="name" v-model="form.name">
        <br>
        <label for="lastName">APELLIDO: </label>
        <input type="text" id="lastName" v-model="form.lastName">
        <br>
        <label for="career">LICENCIATURA: </label>
        <input type="text" id="career" v-model="form.career">
        <br>
        <label for="average">PROMEDIO: </label>
        <input type="text" id="average" v-model="form.average">
        <br>
        <label for="tel">TELEFONO: </label>
        <input type="text" id="tel" v-model="form.tel">
        <br>
        <label for="email">EMAIL: </label>
        <input type="email" id="email" v-model="form.email">
        <br>
        <br>
        <button type="submit">REGISTRAR ESTUDIANTE</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const form = useForm({
    matricula: '',
    name: '',
    lastName: '',
    career: '',
    average: '',
    tel: '',
    email: '',
})

</script>