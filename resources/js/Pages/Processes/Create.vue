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
        <input type="text" id="director" v-model="form.director" v-if="form.modality == 'MEMORIAS DE SS Y PP'"
            @input="searchProfessor(form.director)">
        <div v-if="form.errors.director">
            {{ form.errors.director }}
        </div>
        <ul v-if="resultsDir.length">
            <li v-for="item in resultsDir" :key="item.id" @click="selectedProfessor(item.NOMBRE, 0)">
                {{ item.NOMBRE }}
            </li>
        </ul>

        <br>
        <br>
        <button type="submit" :disabled="form.processing">REGISTRAR PROCESO</button>
    </form>
</template>

<script setup>
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const resultsDir = ref([]);
const props = defineProps({
    idStudent: String
});
const form = useForm({
    idStudent: props.idStudent,
    modality: '',
    folio: '000000000',
    applicationDate: '2000-01-01',
    curp: 'SN',
    director: 'SN',
});

let timeout = null;

/**
 * Enviar datos para crear.
 * 
 */
function submit() {
    if (form.modality == 'MEMORIAS DE SS Y PP' && form.director == 'SN') {
        alert('Debe ingresar el nombre de algun profesor para que haga de director.');
    } else {
        form.post(route('processes.store'));
    }
}

/**
 * Mandar a llamar funcion que consulta la api para obtener nombres de profesores.
 * 
 * @param value Cadena ingresada por usuario.
 */
function searchProfessor(value) {
    clearTimeout(timeout);

    timeout = setTimeout(() => {
        fetchResults(value);
    }, 500);
}

/**
 * Colocar nombre seleccionado en el input correspondiente y vaciar su arreglo correspondiente.
 * 
 * @param name Nombre seleccionado de la lista mostrada de sugerencias con base en la cadena ingresada.
 */
function selectedProfessor(name) {
    form.director = name;
    resultsDir.value = [];
}

/**
 * Validar cadena recibida y consultar api de profesores.
 * 
 * @param value Cadena ingresada por usuario para mostrar los profesores que contienen dicha cadena en el nombre.
 */
async function fetchResults(value) {
    if (!value) return;

    let likeName = value.toUpperCase()

    // Verificar que la cadena no sea el grado del profesor
    if (likeName.includes('MTRO') || likeName.includes('DR.') || likeName.includes('MTRA') || likeName.includes('DRA.')) return;

    // Verificar que la cadena tenga al menos 4 caracteres
    if (likeName.length >= 4) {
        try {
            const res = await fetch(`/api/professors/${likeName}`);
            const data = await res.json();

            // Asignar datos a arreglo
            resultsDir.value = data;

        } catch (error) {
            console.error(error);
        }
    } else {
        // Vaciar arreglo
        resultsDir.value = [];
    }
}
</script>