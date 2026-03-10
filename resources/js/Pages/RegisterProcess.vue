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
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" v-model="form.modality">
        <br>
        <label for="folio" v-if="form.modality=='CENEVAL'">FOLIO: </label>
        <input type="text" id="folio" v-model="form.folio" v-if="form.modality=='CENEVAL'">
        <br>
        <label for="dateAplication" v-if="form.modality=='CENEVAL'">FECHA DE APLICACIÓN: </label>
        <input type="date" id="dateAplication" v-model="form.dateAplication" v-if="form.modality=='CENEVAL'">
        <br>
        <br>
        <button type="submit">REGISTRAR</button>
    </form>

</template>

<script setup>
import { useForm } from '@inertiajs/vue3'


defineProps({
    students: Array
})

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