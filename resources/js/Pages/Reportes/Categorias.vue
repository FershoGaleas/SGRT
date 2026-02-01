<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {onMounted, ref} from 'vue';
import axios from "axios";
import { Modal } from 'bootstrap';


const categorias = ref([]);
const editing = ref({id:null, cod:'',nombre:''});
const errors = ref({cod:null,nombre:null});
const form = useForm({
    cod:'',
    nombre:''
})
function enviar(){
        form.post(route('categorias.store'), {
            onSuccess: () => {
                form.reset()
            }
        })
}
onMounted(()=>{
    //carga de categorias a la interfaz
    axios.get("/categorias")
        .then(response => {
            categorias.value = response.data;
        })
        .catch(error => {
            console.error("Error cargando categorías:", error);
        });
})

//fragmento de modal y update
function openEditing(cat){
    editing.value = {id:cat.id, cod:cat.cod, nombre:cat.nombre};
    errors.value={cod:null,nombre:null};

    //aqui abro el modal
    const modal = new Modal(document.getElementById('modalEditor'));
    modal.show();
}

function saveEdit(){
    errors.value = {cod:null, nombre:null};
    axios.put(`/categorias/${editing.value.id}`, {
        cod:editing.value.cod,
        nombre:editing.value.nombre
    }).then(()=> {
        //en este fragmento estoy cerrando el modal y refrescandolo
        const modal = Modal.getInstance(document.getElementById('modalEditar'));
        modal.hide();
        onMounted();
    }).catch(err=> {
        if(err.response?.status === 422){
            const e = err.response.data.errors || {};
            errors.value.dof = e.cod?.[0] || null;
            errors.value.nombre = e.nombre?.[0] || null;
        }else{
            console.error("Error guardando categoria",err);
        }
    });
}



</script>

<template>
<authenticated-layout>
    <Head title="Categorias" />
    <template #header>
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">CATEGORIAS</h2>
    </template>
    <div class="container shadow-lg w-50">
        <form @submit.prevent="enviar">
            <div class="row">
                <div class="col text-center p-2">
                    <h4>INGRESE CATEGORIA</h4>
                </div>

            </div>
            <div class="row">
                <div class="col">
                    <label>Codigo de Categoria:</label>
                    <input v-model="form.cod" style="text-transform: uppercase" class="form-control" placeholder="PROD"/>

                </div>
            </div>
            <div class="row">
                <div class="col mb-3">
                    <label>Nombre Categoria:</label>
                    <input v-model="form.nombre" style="text-transform: uppercase" class="form-control" placeholder="PRODUCCION"/>
                </div>
            </div>
            <div class="row p-3">
                <button type="submit" class="btn btn-success">Ingresar</button>
            </div>
        </form>
    </div>
    <div class="container shadow-lg w-50">
        <table class="table table-hover">
            <thead>
            <tr>
                <th scope="col">COD</th>
                <th scope="col">NOMBRE</th>
                <th scope="col">ACCIÓN</th>
            </tr>
            </thead>
            <tbody class="table-group-divider">
            <tr v-for="cat in categorias" :key="cat.id">
                <td>{{ cat.cod }}</td>
                <td>{{ cat.nombre }}</td>
                <td><button type="button" class="btn btn-warning text-white" @click="openEditing(cat)">
                    Editar
                </button></td>
            </tr>

            </tbody>
        </table>
    </div>
    <div class="modal fade" id="modalEditor" tabindex="-1" aria-labelledby="modalEditarLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEditarLabel">Editar Categoria</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <form @submit.prevent = "saveEdit">
                        <div class="mb-3">
                            <label class="form-label">Cod:</label>
                            <input type="text" class="form-control" v-model="editing.cod">
                            <small v-if="errors.cod" class="text-danger">{{ errors.cod }}</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nombre:</label>
                            <input type="text" class="form-control" v-model="editing.nombre">
                            <small v-if="errors.nombre" class="text-danger">{{ errors.nombre }}</small>
                        </div>
                        <div class="row">
                            <div class="col btn-group" role="group" aria-label="Button group with nested dropdown">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary">Guardar Cambios</button>
                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>



</authenticated-layout>
</template>

<style scoped>

</style>
