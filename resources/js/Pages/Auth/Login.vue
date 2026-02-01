<template>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow" style="min-height:700px;">
                    <div class="container mt-5 text-center">
                            <div class="row" style="width: 100%;">
                               <div class="col d-flex justify-content-center">
                                   <img src="/images/Tegra.png" alt="logo" class="image-fluid">
                               </div>
                            </div>
                            <div class="row" style="width: 100%;">
                                <div class="col">
                                    <h2>Iniciar Sesión</h2>
                                </div>

                            </div>
                    </div>
                    <div class="card-body" style="width:100%; height:200px; align-content: center">


                        <form @submit.prevent="submit">
                            <div class="mb-3">
                                <label for="email" class="form-label">Correo</label>
                                <input v-model="form.email" type="email" class="form-control" id="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input v-model="form.password" type="password" class="form-control" id="password" required>
                            </div>
                            <button type="submit" class="btn btn-danger w-100">Entrar</button>
                        </form>
                        <div class="text-center mt-3">
                            <Link href="/Register" class="text-decoration-none" style="color:red;">
                                ¿No tienes una cuenta? Regístrate aquí
                            </Link>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import getWindowScroll from "@popperjs/core/lib/dom-utils/getWindowScroll";

const form = useForm({
    email: '',
    password: '',
})

function submit() {
    form.post('/login')
}
</script>
