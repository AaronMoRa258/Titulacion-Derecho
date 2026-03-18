<template>
    <h1>REGISTRAR PROCESOS</h1>
    <br>

    <form @submit.prevent="submit">
        <label for="idStudent">MATRICULA: </label>
        <input type="text" id="idStudent" readonly="true" v-model="form.idStudent">
        <br>
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" v-model="form.modality">
        <div v-if="form.errors.modality">
            {{ form.errors.modality }}
        </div>
        <br>

        <br v-if="form.modality == 'CENEVAL'">
        <label for="folio" v-if="form.modality == 'CENEVAL'">FOLIO: </label>
        <input type="text" id="folio" v-model="form.folio" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.folio">
            {{ form.errors.folio }}
        </div>
        <br v-if="form.modality == 'CENEVAL'">
        <label for="dateAplication" v-if="form.modality == 'CENEVAL'">FECHA DE APLICACIÓN: </label>
        <input type="date" id="dateAplication" v-model="form.applicationDate" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.applicationDate">
            {{ form.errors.applicationDate }}
        </div>
        <br v-if="form.modality == 'CENEVAL'">
        <label for="curp" v-if="form.modality == 'CENEVAL'">CURP: </label>
        <input type="text" id="curp" v-model="form.curp" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.curp">
            {{ form.errors.curp }}
        </div>

        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="director" v-if="form.modality == 'MEMORIAS DE SS Y PP'">DIRECTOR: </label>
        <input type="text" id="director" v-model="form.director" v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.director">
            {{ form.errors.director }}
        </div>

        <br>
        <br>
        <button type="submit" :disabled="form.processing">REGISTRAR PROCESO</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    idStudent: String
})

const form = useForm({
    idStudent: props.idStudent,
    modality: '',
    folio: '000000000',
    applicationDate: '2000-01-01',
    curp: 'SN',
    director: 'SN',
})

function submit() {
    form.post(route('processes.store'))
}
</script>