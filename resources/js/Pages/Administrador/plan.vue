<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, router, Link } from "@inertiajs/vue3";
import { ref } from "vue";

const file = ref(null);
const fileInput = ref(null);
//aqui hago la constannte de los valores de filters
const filters = ref({
    po:"",
    style:"",
    adjusted_wk:""
});


function submit() {
    const selectedFile = fileInput.value?.files?.[0]
    if (!selectedFile) {
        alert("Por favor selecciona un archivo Excel")
        return
    }

    const formData = new FormData()
    formData.append("excel_file", selectedFile)
    router.post(route("plan.importar"), formData)
}


defineProps({
    plan: Object
});

function Buscar(){
//función para activar boton de filtros
router.get(route("plan.index"),filters.value,{preserveState: true});
}

</script>

<template>
    <Head title="Plan Semanal" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">PLAN SEMANAL</h2>
        </template>
        <div class="py-12 text-center">
            <h3>Ingrese El Plan Semanal en formato Excel</h3>
            <div class="container-fluid">
                <form @submit.prevent="submit">
                    <div class="row">
                        <div class="col">
                            <input type="file" ref="fileInput" />
                        </div>
                    </div>
                    <div class="row py-6">
                        <div class="col">
                            <button class="btn btn-success" type="submit">Importar Excel <i class="bi bi-file-earmark-spreadsheet"></i></button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg text-center">


                    <div class="container-fluid">
                        <div class="row p-2">
                            <div class="col">
                                <input v-model="filters.po" type="text" placeholder="V124532..." class="form-control"/>
                            </div>
                            <div class="col">
                                <input v-model="filters.style" type="text" placeholder="DZ4666..." class="form-control"/>
                            </div>
                            <div class="col">
                                <input v-model="filters.adjusted_wk" type="text" placeholder="3..." class="form-control"/>
                            </div>
                            <div class="col">
                                <button class="btn btn-success" @click="Buscar"><i class="bi bi-funnel"></i>
                                </button>

                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <table class="table">
                                    <thead>
                                    <tr>
                                        <th>Concatenate</th>
                                        <th>Deporte</th>
                                        <th>Program</th>
                                        <th>Estilo</th>
                                        <th>Po</th>
                                        <th>Fam</th>
                                        <th>Fill</th>
                                        <th>Type</th>
                                        <th>UD</th>
                                        <th>Color1</th>
                                        <th>Adjusted Promised Date Plotter</th>
                                        <th>Week</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <tr v-for="p in plan.data" :key="p.id">
                                        <td>{{ p.concatenate}}</td>
                                        <td>{{ p.deporte}}</td>
                                        <td>{{ p.program }}</td>
                                        <td>{{ p.style }}</td>
                                        <td>{{ p.po}}</td>
                                        <td>{{p.fam}}</td>
                                        <td>{{ p.fill }}</td>
                                        <td>{{ p.type }}</td>
                                        <td>{{p.ud}}</td>
                                        <td>{{p.color1}}</td>
                                        <td>{{p.status}}</td>
                                        <td>{{p.adjusted_wk}}</td>


                                    </tr>
                                    <tr v-if="plan.length === 0">
                                        <td colspan="27" class="text-center py-4">No hay registros disponibles</td>
                                    </tr>
                                    </tbody>
                                </table>
                                <div class="mt-3 d-flex justify-content-center">
                                    <Link
                                        v-for="link in plan.links"
                                        :key="link.label"
                                        :href="link.url"
                                        v-html="link.label"
                                        class="btn btn-light mx-1"
                                        :class="{ 'active': link.active, 'disabled': !link.url }"
                                    />
                                </div>




                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
