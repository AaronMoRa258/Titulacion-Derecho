<template>
    <h1>REGISTRAR PROCESOS</h1>
    <br>

    <form @submit.prevent="submit">
        <input type="hidden" v-model="form.studentId">
        <br>
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" v-model="form.modality">
        <div v-if="form.errors.modality">
            {{ form.errors.modality }}
        </div>
        <br>
        <label for="folio" v-if="form.modality == 'CENEVAL'">FOLIO: </label>
        <input type="text" id="folio" v-model="form.folio" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.folio">
            {{ form.errors.folio }}
        </div>
        <br>
        <label for="dateAplication" v-if="form.modality == 'CENEVAL'">FECHA DE APLICACIÓN: </label>
        <input type="date" id="dateAplication" v-model="form.aplicationDate" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.aplicationDate">
            {{ form.errors.aplicationDate }}
        </div>
        <br>
        <br>
        <button type="submit" :disabled="form.processing">REGISTRAR PROCESO</button>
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

function submit() {
    form.post(route('processes.store'))
}
</script>