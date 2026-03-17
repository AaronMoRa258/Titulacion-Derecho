<template>
    <h1>ACTUALIZAR PROCESOS</h1>
    <br>

    <form @submit.prevent="submit">
        <br>
        <!-- INFORMACION INICIAL GENERAL -->
        <label for="startDate">FECHA INICIO: </label>
        <input type="date" id="startDate" readonly="true" v-model="form.startDate">
        <br>
        <label for="studentId">MATRICULA: </label>
        <input type="text" id="studentId" readonly="true" v-model="form.studentId">
        <br>
        <label for="modality">MODALIDAD: </label>
        <input type="text" id="modality" readonly="true" v-model="form.modality">
        <br>
        <br>

        <!-- INFORMACION RELACIONADA CON LA MODALIDAD CENEVAL -->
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

        <!-- INFORMACION RELACIONADA CON LA MODALIDAD MEMORIAS SS Y PP -->
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="director" v-if="form.modality == 'MEMORIAS DE SS Y PP'">DIRECTOR: </label>
        <input type="text" id="director" v-model="form.director" v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.director">
            {{ form.errors.director }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="status_of_dir" v-if="form.modality == 'MEMORIAS DE SS Y PP'">ESTATUS OFICIO ASIGNACION DIRECTOR:
        </label>
        <input type="text" id="status_of_dir" v-model="form.status_of_dir"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.status_of_dir">
            {{ form.errors.status_of_dir }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_of_dir" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA ENVIO ASIGNACION DIRECTOR: </label>
        <input type="date" id="date_of_dir" v-model="form.date_of_dir" v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_of_dir">
            {{ form.errors.date_of_dir }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_vote_dir" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA VOTO DIRECTOR: </label>
        <input type="date" id="date_vote_dir" v-model="form.date_vote_dir"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_vote_dir">
            {{ form.errors.date_vote_dir }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="lector_1" v-if="form.modality == 'MEMORIAS DE SS Y PP'">LECTOR 1: </label>
        <input type="text" id="lector_1" v-model="form.lec_1" v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.lec_1">
            {{ form.errors.lec_1 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="status_of_lec_1" v-if="form.modality == 'MEMORIAS DE SS Y PP'">ESTATUS OFICIO ASIGNACION DIRECTOR:
        </label>
        <input type="text" id="status_of_lec_1" v-model="form.status_of_lec_1"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.status_of_lec_1">
            {{ form.errors.status_of_lec_1 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_of_lec_1" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA ENVIO ASIGNACION DIRECTOR:
        </label>
        <input type="date" id="date_of_lec_1" v-model="form.date_of_lec_1"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_of_lec_1">
            {{ form.errors.date_of_lec_1 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_vote_lec_1" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA VOTO DIRECTOR: </label>
        <input type="date" id="date_vote_lec_1" v-model="form.date_vote_lec_1"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_vote_lec_1">
            {{ form.errors.date_vote_lec_1 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="lector_2" v-if="form.modality == 'MEMORIAS DE SS Y PP'">LECTOR 2: </label>
        <input type="text" id="lector_2" v-model="form.lec_2" v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.lec_2">
            {{ form.errors.lec_2 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="status_of_lec_2" v-if="form.modality == 'MEMORIAS DE SS Y PP'">ESTATUS OFICIO ASIGNACION DIRECTOR:
        </label>
        <input type="text" id="status_of_lec_2" v-model="form.status_of_lec_2"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.status_of_lec_2">
            {{ form.errors.status_of_lec_2 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_of_lec_2" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA ENVIO ASIGNACION DIRECTOR:
        </label>
        <input type="date" id="date_of_lec_2" v-model="form.date_of_lec_2"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_of_lec_2">
            {{ form.errors.date_of_lec_2 }}
        </div>
        <br v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <label for="date_vote_lec_2" v-if="form.modality == 'MEMORIAS DE SS Y PP'">FECHA VOTO DIRECTOR: </label>
        <input type="date" id="date_vote_lec_2" v-model="form.date_vote_lec_2"
            v-if="form.modality == 'MEMORIAS DE SS Y PP'">
        <div v-if="form.errors.date_vote_lec_2">
            {{ form.errors.date_vote_lec_2 }}
        </div>

        <br>
        <br>
        <br>
        <!-- INFORMACION FINAL GENERAL -->
        <label for="numOficioDae">OFICIO DE DAE: </label>
        <input type="text" id="numOficioDae" v-model="form.numOficioDae">
        <br>
        <label for="numOficioLibrary">OFICIO DE BIBLIOTECA: </label>
        <input type="text" id="numOficioLibrary" v-model="form.numOficioLibrary">
        <br>
        <label for="status">ESTATUS DE OFICIOS: </label>
        <input type="text" id="status" v-model="form.status">
        <br>
        <label for="endDate" v-if="form.status == 'ENTREGADOS'">FECHA CONCLUYO: </label>
        <input type="date" id="endDate" v-model="form.endDate" v-if="form.status == 'ENTREGADOS'">

        <br>
        <br>
        <button type="submit" :disabled="form.processing">ACTUALIZAR PROCESO</button>
    </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'

const page = usePage()

const props = defineProps({
    process: Object,
    ceneval: Object,
    memssppDir: Object,
    memssppLec1: Object,
    memssppLec2: Object,
})

const form = useForm({
    startDate: props.process.FECHA_INICIO,
    studentId: props.process.MATRICULA,
    modality: props.process.MODALIDAD,
    numOficioDae: props.process.NUM_OFICIO_DAE,
    numOficioLibrary: props.process.NUM_OFICIO_LIBRARY,
    status: props.process.ESTATUS,
    endDate: props.process.FECHA_CONCLUYO,

    folio: props.ceneval.FOLIO ?? '000000000',
    applicationDate: props.ceneval.FECHA_APLICACION ?? '2020-01-01',
    curp: props.ceneval.CURP ?? 'SN',

    director: props.memssppDir.PROFESOR ?? 'SN',
    status_of_dir: props.memssppDir.ESTATUS_OFICIO_ASIGNACION ?? 'DESCONOCIDO',
    date_of_dir: props.memssppDir.FECHA_ENVIO_ASIGNACION ?? '',
    date_vote_dir: props.memssppDir.FECHA_VOTO ?? '',
    lec_1: props.memssppLec1.PROFESOR ?? 'SN',
    status_of_lec_1: props.memssppLec1.ESTATUS_OFICIO_ASIGNACION ?? 'DESCONOCIDO',
    date_of_lec_1: props.memssppLec1.FECHA_ENVIO_ASIGNACION ?? '',
    date_vote_lec_1: props.memssppLec1.FECHA_VOTO ?? '',
    lec_2: props.memssppLec2.PROFESOR ?? 'SN',
    status_of_lec_2: props.memssppLec2.ESTATUS_OFICIO_ASIGNACION ?? 'DESCONOCIDO',
    date_of_lec_2: props.memssppLec2.FECHA_ENVIO_ASIGNACION ?? '',
    date_vote_lec_2: props.memssppLec2.FECHA_VOTO ?? '',
})

function submit() {
    form.put(route('processes.update', props.process.ID))
}
</script>