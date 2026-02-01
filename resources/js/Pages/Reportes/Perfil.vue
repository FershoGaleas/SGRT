<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import {onMounted, ref} from 'vue';
import axios from "axios";
import { Modal } from 'bootstrap';


const perfiles = ref([]);
const editing = ref({id:null, nombre_perfil:'',maquina:''});
const errors = ref({nombre_perfil:null,maquina:null});
const form = useForm({
    nombre_perfil:'',
    maquina:''
})
function enviar(){
    form.post(route('perfiles.store'), {
        onSuccess: () => {
            form.reset()
        }
    })
}
onMounted(()=>{
    //carga de perfiles a la interfaz
    axios.get("/perfiles")
        .then(response => {
            perfiles.value = response.data;
        })
        .catch(error => {
            console.error("Error cargando perfiles:", error);
        });
})

//fragmento de modal y update
function openEditing(per){
    editing.value = {id:per.id, nombre_perfil:per.nombre_perfil, maquina:per.maquina};
    errors.value={nombre_perfil:null,maquina:null};

    //aqui abro el modal
    const modal = new Modal(document.getElementById('modalEditor'));
    modal.show();
}

function saveEdit(){
    errors.value = {nombre_perfil:null, maquina:null};
    axios.put(`/perfiles/${editing.value.id}`, {
        nombre_perfil:editing.value.nombre_perfil,
        maquina:editing.value.maquina
    }).then(()=> {
        //en este fragmento estoy cerrando el modal y refrescandolo
        const modal = Modal.getInstance(document.getElementById('modalEditor'));
        modal.hide();
        onMounted();
    }).catch(err=> {
        if(err.response?.status === 422){
            const e = err.response.data.errors || {};
            errors.value.dof = e.nombre_perfil?.[0] || null;
            errors.value.maquina = e.maquina?.[0] || null;
        }else{
            console.error("Error guardando perfiles",err);
        }
    });
}



</script>

<template>
    <authenticated-layout>
        <Head title="Perfiles" />
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">PERFILES</h2>
        </template>
        <div class="container shadow-lg w-50">
            <form @submit.prevent="enviar">
                <div class="row">
                    <div class="col text-center p-2">
                        <h4>INGRESE PERFILES</h4>
                    </div>

                </div>
                <div class="row">
                    <div class="col">
                        <label>Nombre de Perfil:</label>
                        <input v-model="form.nombre_perfil" style="text-transform: uppercase" class="form-control" placeholder="JP#5 MODIFIED COLOR"/>

                    </div>
                </div>
                <div class="row">
                    <div class="col mb-3">
                        <label>Maquina:</label>
                        <input v-model="form.maquina" style="text-transform: uppercase" class="form-control" placeholder="JP#5"/>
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
                    <th scope="col">NOMBRE PERFIL</th>
                    <th scope="col">MAQUINA</th>
                    <th scope="col">ACCIÓN</th>
                </tr>
                </thead>
                <tbody class="table-group-divider">
                <tr v-for="per in perfiles" :key="per.id">
                    <td>{{ per.nombre_perfil }}</td>
                    <td>{{ per.maquina }}</td>
                    <td><button type="button" class="btn btn-warning text-white" @click="openEditing(per)">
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
                        <h5 class="modal-title" id="modalEditarLabel">Editar Perfil</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body">
                        <form @submit.prevent = "saveEdit">
                            <div class="mb-3">
                                <label class="form-label">Nombre Perfil:</label>
                                <input type="text" class="form-control" v-model="editing.nombre_perfil">
                                <small v-if="errors.nombre_perfil" class="text-danger">{{ errors.nombre_perfil }}</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre:</label>
                                <input type="text" class="form-control" v-model="editing.maquina">
                                <small v-if="errors.maquina" class="text-danger">{{ errors.maquina }}</small>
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
