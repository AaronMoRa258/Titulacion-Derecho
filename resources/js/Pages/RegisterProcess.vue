<template>
    <h1>REGISTRAR PROCESOS</h1>
    <br>

    <form @submit.prevent="form.post('/Proceso')">
        <input type="hidden" v-model="form.studentId">
        <br>
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" v-model="form.modality">
        <br>
        <label for="folio" v-if="form.modality=='CENEVAL'">FOLIO: </label>
        <input type="text" id="folio" v-model="form.folio" v-if="form.modality=='CENEVAL'">
        <br>
        <label for="dateAplication" v-if="form.modality=='CENEVAL'">FECHA DE APLICACIÓN: </label>
        <input type="date" id="dateAplication" v-model="form.aplicationDate" v-if="form.modality=='CENEVAL'">
        <br>
        <br>
        <button type="submit">REGISTRAR PROCESO</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    studentId: String
})

const form = useForm({
    studentId: props.studentId,
    modality: '',
    folio: '000000000',
    aplicationDate: '1970-01-01',
    curp: 'SN',
})
</script>