<template>
    <h1>REGISTRAR PROCESOS</h1>
    <br>
    <pre>{{ process }}</pre>
    <pre>{{ ceneval }}</pre>

    <form @submit.prevent="submit">
        <br>
        <label for="startDate">FECHA INICIO: </label>
        <input type="date" id="startDate" readonly="true" v-model="form.startDate">
        <br>
        <label for="studentId">MATRICULA: </label>
        <input type="text" id="studentId" readonly="true" v-model="form.studentId">
        <br>
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" readonly="true" v-model="form.modality">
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
        <label for="curp" v-if="form.modality == 'CENEVAL'">CURP: </label>
        <input type="text" id="curp" v-model="form.curp" v-if="form.modality == 'CENEVAL'">
        <div v-if="form.errors.curp">
            {{ form.errors.curp }}
        </div>

        <br>
        <label for="numOficioDae">OFICIO DE DAE: </label>
        <input type="text" id="numOficioDae" v-model="form.numOficioDae">
        <br>
        <label for="numOficioLibrary">OFICIO DE BIBLIOTECA: </label>
        <input type="text" id="numOficioLibrary" v-model="form.numOficioLibrary">
        <br>
        <label for="status">ESTATUS DE OFICIOS: </label>
        <input type="text" id="status" v-model="form.status">
        <br>
        <label for="startDate" v-if="form.status == 'ENTREGADOS'">FECHA CONCLUYO: </label>
        <input type="date" id="startDate" v-model="form.endDate" v-if="form.status == 'ENTREGADOS'">

        <br>
        <br>
        <button type="submit" :disabled="form.processing">ACTUALIZAR PROCESO</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'

const props = defineProps({
    process: Object,
    ceneval: Object,
})

const form = useForm({
    startDate: props.process.FECHA_INICIO,
    studentId: props.process.MATRICULA,
    modality: props.process.MODALIDAD,
    numOficioDae: props.process.NUM_OFICIO_DAE,
    numOficioLibrary: props.process.NUM_OFICIO_LIBRARY,
    status: props.process.ESTATUS,
    endDate: props.process.FECHA_CONCLUYO,

    folio: props.ceneval.FOLIO ?? '',
    applicationDate: props.ceneval.FECHA_APLICACION ?? '',
    curp: props.ceneval.CURP ?? '',
})

function submit() {
    form.put(route('process.update', props.process.ID))
}
</script>