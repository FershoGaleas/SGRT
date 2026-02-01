<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    second_name:'',
    email: '',
    password: '',
    identidad:'',
    turno:'',
    departamento:'',
    Rol:'',
    sello:'',
    especialidad:'',
    maquina:'',
    terms: false,
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow" style="min-height:1200px;">
                    <div class="container mt-5 text-center">
                        <div class="row" style="width: 100%;">
                            <div class="col d-flex justify-content-center">
                                <img src="/images/Tegra.png" alt="logo" width="50px" height="auto">
                            </div>
                        </div>
                        <div class="row" style="width: 100%;">
                            <div class="col">
                                <h2>Registrarse</h2>
                            </div>
                        </div>
                    </div>
                    <div class="card-body" style="width:100%; height:200px; align-content: center">


                        <form @submit.prevent="submit">
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input v-model="form.name" type="text" class="form-control" id="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="second_name" class="form-label">Apellido</label>
                                <input v-model="form.second_name" type="text" class="form-control" id="second_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="second_name" class="form-label">Identidad</label>
                                <input v-model="form.identidad" type="text" class="form-control" id="identidad" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo</label>
                                <input v-model="form.email" type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input v-model="form.password" type="password" class="form-control" id="password" required>
                            </div>
                            <div class="mb-3">
                                <label for="turno" class="form-label">Turno:</label>
                                <select v-model="form.turno"  class="form-select" id="turno" required>
                                    <option disabled value="">Seleccione una opción</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="4X3">4X3</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="departamento" class="form-label">Departamento:</label>
                                <select v-model="form.departamento"  class="form-select" id="departamento" required>
                                    <option disabled value="">Seleccione una opción</option>
                                    <option value="Diseño">Diseño</option>
                                    <option value="Plotter">Plotter</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="Rol" class="form-label">Rol:</label>
                                <select v-model="form.Rol"  class="form-select" id="Rol" required>
                                    <option disabled value="">Seleccione una opción</option>
                                    <option value="Diseñador">Diseñador</option>
                                    <option value="Operador_Plotter">Operador de Plotter</option>
                                    <option value="Supervisor">Supervisor</option>
                                    <option value="Coordinador">Coordinador</option>
                                    <option value="Administrador">Administrador</option>
                                    <option value="Digitador">Digitador</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="sello" class="form-label">Sello: </label>
                                <input v-model="form.sello" type="text" class="form-control" id="sello" required>
                            </div>
                            <div class="mb-3">
                                <label for="especialidad" class="form-label">Especialidad: </label>
                                <select v-model="form.especialidad" class="form-select" id="especialidad" required>
                                    <option disabled value="">Seleccionar una opción</option>
                                    <option value="Produccion">Produccion</option>
                                    <option value="Miscelaneos">Miscelaneos</option>
                                    <option value="Non-Modified">Non-Modified</option>
                                    <option value="Fanatics">Fanatics</option>
                                    <option value="Fanatics">Todos</option>
                                    <option value="Fanatics">Ninguno</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="maquina" class="form-label">Maquina: </label>
                                <select v-model="form.maquina" class="form-select" id="maquina" required>
                                    <option disabled value="">Seleccionar una opción</option>
                                    <option value="Diseñador">Diseñador</option>
                                    <option value="Ninguno">Ninguno</option>
                                    <option value="JP1">JP#1</option>
                                    <option value="JP2">JP#2</option>
                                    <option value="JP3">JP#3</option>
                                    <option value="JP4">JP#4</option>
                                    <option value="JP5">JP#5</option>
                                    <option value="JP6">JP#6</option>
                                    <option value="JP7">JP#7</option>
                                    <option value="JP9">JP#9</option>
                                    <option value="JP10">JP#10</option>
                                    <option value="JP17">JP#17</option>
                                    <option value="JP15">JP#15</option>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Registrar</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
