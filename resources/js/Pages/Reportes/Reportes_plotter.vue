<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref, onMounted, onBeforeUnmount,defineProps } from "vue";
import axios from 'axios'

const tiempoInicial = ref(null)
const tiempoFinal =ref(null)
const inputsHabilitados = ref(false) //me va a controlar la habilitación de inputs al darle en iniciar o finalizar
const errorPo = ref('')
const concatenate = ref("");
const categorias = ref([]);
const selectedCategoria = ref(null);
const tiempoOff = ref(false);
const selectedValue = ref(localStorage.getItem("selectedValue") || null)

const options = [
    {label: "JP#1", value: 'JP#1'},
    {label: "JP#2", value: 'JP#2'},
    {label: "JP#3", value: 'JP#3'},
    {label: "JP#4", value: 'JP#4'},
    {label: "JP#5", value: 'JP#5'},
    {label: "JP#6", value: 'JP#6'},
    {label: "JP#7", value: 'JP#7'},
    {label: "JP#8", value: 'JP#8'},
    {label: "JP#9", value: 'JP#9'},
    {label: "JP#10", value: 'JP#10'},
    {label: "JP#11", value: 'JP#11'},
    {label: "JP#12", value: 'JP#12'},
    {label: "JP#13", value: 'JP#13'},
    {label: "JP#14", value: 'JP#14'},
    {label: "JP#15", value: 'JP#15'},
    {label: "JP#16", value: 'JP#16'},
    {label: "JP#17", value: 'JP#17'},

];
const form = useForm({
    tiempo_inicial:'',
    tiempo_final:'',
    deporte:'',
    estilo:'',
    po:'',
    color:'',
    cantidad_piezas:'',
    crd:'',
    adjusted_promised_plotter:'',
    combo:'',
    velocidad:4,
    metro_inicial:'',
    metro_final:'',
    categoria_id: 1,
    comentarios:'',
    revisador:'',
    duracion_minutos:'',
    perfil:'',
    numero_lote_papel:'',
    maquina: selectedValue.value || ""


})

//opcion de maquinas

function setMaquina(value){
    selectedValue.value = value;
    localStorage.setItem("selectedValue",value);
    form.maquina = value;

}
//activemos el tiempo off
function activartiempoOff(){
    tiempoOff.value = true;
}
function enviar() {
    console.log(form);
    if (tiempoOff.value) {
        form.post(route('reportes.store'), {
            tiempo_inicial: form.tiempo_inicial,
            tiempo_final: form.tiempo_final,
            categoria_id: form.categoria_id,
            comentarios: form.comentarios
        }, {
            onSuccess: () => {
                form.reset('tiempo_inicial','tiempo_final','categoria_id','comentarios');
                tiempoOff.value = false;

            }
        });
    } else {
        validarPo();
        concatenate.value = "";
        if (errorPo.value) return;

        form.post(route('reportes.store'), {
            onSuccess: () => {
                form.reset();
                tiempoInicial.value = null;
                tiempoFinal.value = null;
            }
        });
    }
}

const props = defineProps({
    reportes: Object,
    totalMinutos: Number,
    totalPiezas: Number,
    perfiles: Array
})


function validarPo(){
    if(form.po.length !== 7){
        errorPo.value = "Po mal escrita, revisa"
    }else{
        errorPo.value=''
    }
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

async function validacionPO(){

    if(!form.po || !form.estilo){
        errorPo.value = "Debe ingresar PO y Estilo"
        return
    }
    try{
        const {data} = await axios.get('/buscar-plan',{
            params:{ po:form.po, estilo: form.estilo }
        })
        form.deporte = data.deporte
        form.cantidad_piezas = data.cantidad_piezas
        form.color = data.color1
        form.crd = data.crd
        form.adjusted_promised_plotter = data.adjusted_promised_plotter
        form.combo = data.combo
        console.log(data)
        errorPo.value = null

    }catch(err){
        errorPo.value = "No se encontro el plan con esa po y estilo"
    }
}
function unamos(){
    if (concatenate.value.length === 7 && !concatenate.value.includes("/")){
        concatenate.value += "/";
    }
    if(concatenate.value.length === 14){
        const [po, estilo] = concatenate.value.split("/");
        form.po = po;
        form.estilo = estilo;
        validacionPO();
    }
}
function limpiarForm(){
    form.reset(
        'po',
        'estilo',
        'deporte',
        'cantidad_piezas',
        'categoria',
        'comentarios',
        'revisador',
    );

    concatenate.value = "";
    errorPo.value="";
}

</script>

<template>
    <Head title="Reportes Plotter" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">REPORTES PLOTTER</h2>
        </template>
        <div class="container-fluid" style="width: 85%">
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                <div class="offcanvas-header">
                    <h5 class="offcanvas-title" id="offcanvasRightLabel">Tiempo OFF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
                </div>
                <div class="offcanvas-body">
                    <form @submit.prevent="enviar">
                        <div class="row">
                            <div class="col">
                                <label for="tiempo_inicial">Tiempo Inicial:</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="time" id="tiempo_inicial" class="w-100" v-model="form.tiempo_inicial"/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label for="tiempo_final">Tiempo Final:</label>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <input type="time" id="tiempo_final" class="w-100" v-model="form.tiempo_final"/>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col">
                                <label>Categoria</label>
                                <select v-model="form.categoria_id"  class="form-control">
                                    <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
                                        {{ cat.nombre }}
                                    </option>

                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <label>Comentarios:</label>
                                <input v-model="form.comentarios" style="text-transform: uppercase" class="form-control"/>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col mb-3">
                                <input type="hidden" v-model="form.maquina" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="col p-2">
                                <button type="submit" class="btn btn-success w-100">Ingresar</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <form @submit.prevent="enviar">
                <div class="row text-end">
                    <div class="col-md-9">
                        <p><strong>Total Tiempo OFF: {{ totalMinutos}}</strong></p>
                    </div>
                    <div class="col-md-2">
                        <p><strong>Total Piezas: {{ totalPiezas}}</strong></p>
                    </div>
                </div>
                <div class="row">
                    <div class="col p-4">
                        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                            <button type="button" v-for="option in options" :key="option.value" class="btn btn-primary" :class="{'active':selectedValue === option.value}" @click="setMaquina(option.label)">
                                {{option.label}}
                            </button>
                        </div>
                    </div>
                    <div class="col-8">
                        <label>Concatenate:</label>
                        <input v-model="concatenate" style="text-transform: uppercase" @input="unamos" class="form-control w-25" maxlength="14" placeholder="V123456/DZ4666" />
                    </div>
                    <div class="col">
                        <div class="col p-4">
                            <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                                <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" @click="activartiempoOff" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" >Tiempo Off</button>
                                <button type="button" class="btn btn-secondary" @click="limpiarForm">Limpiar Campos</button>
                            </div>
                        </div>
                        <!-- aqui vamos a colocar boton con funcion toggle para tiempos off-->

                    </div>

                </div>
                <div class="row">
                    <div class="col">
                        <label>Po</label>
                        <input v-model="form.po" style="text-transform: uppercase" class="form-control" maxlength="7"/>
                        <span v-if="errorPo" class="text-danger">{{ errorPo }}</span>
                    </div>
                    <div class="col mb-3">
                        <label>Estilo</label>
                        <input v-model="form.estilo" style="text-transform: uppercase" class="form-control"  />
                    </div>
                    <div class="col mb-3">
                        <label>Deporte</label>
                        <input v-model="form.deporte" style="text-transform: uppercase" class="form-control" />
                    </div>
                    <div class="col">
                        <label>Color</label>
                        <input v-model="form.color" style="text-transform: uppercase" class="form-control" />
                    </div>
                    <div class="col mb-3">
                        <label>Cantidad Piezas:</label>
                        <input v-model="form.cantidad_piezas" style="text-transform: uppercase" class="form-control" />
                    </div>
                    <div class="col">
                        <label>CRD</label>
                        <input v-model="form.crd" class="form-control" />
                    </div>
                    <div class="col">
                        <label>F.Plotter</label>
                        <input v-model="form.adjusted_promised_plotter" class="form-control" />
                    </div>
                    <div class="col">
                        <label>Combo</label>
                        <input v-model="form.combo" class="form-control" />
                    </div>

                </div>
                <div class="row">

                    <div class="col mb-3">
                        <label>Tipo Perfil</label>
                        <select v-model="form.perfil" class="form-control">
                            <option v-for="perf in props.perfiles" :key="perf.id" :value="perf.nombre_perfil">
                                {{ perf.nombre_perfil}}
                            </option>
                        </select>
                    </div>
                    <div class="col mb-3">
                        <label># Lote Papel</label>
                        <input v-model="form.numero_lote_papel" style="text-transform: uppercase" class="form-control" />
                    </div>
                    <div class="col mb-3">
                        <label>Comentarios</label>
                        <select v-model="form.categoria_id"  class="form-control" >
                            <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
                                {{ cat.nombre }}
                            </option>
                        </select>
                    </div>
                    <div class="col mb-3">
                        <label>Velocidad</label>
                        <select v-model="form.velocidad"  class="form-control" >
                            <option value="4">4 Pasos</option>
                            <option value="2">2 Pasos</option>
                        </select>
                    </div>
                    <div class="col mb-3">
                        <label>Metro Inicial</label>
                        <input type="number" v-model="form.metro_inicial" class="form-control" />
                    </div>
                    <div class="col mb-3">
                        <label>Metro Final</label>
                        <input type="number" v-model="form.metro_final" class="form-control" />
                    </div>
                    <div class="col mb-3">
                        <input type="hidden" v-model="form.maquina" />
                    </div>
                </div>
                <div class="row">
                    <div class="col p-2">
                        <button type="submit" class="btn btn-success w-20">Ingresar</button>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col">
                    <table class="table table-striped table-hover">
                        <thead>
                        <tr>
                            <th>Po</th>
                            <th>Estilo</th>
                            <th>Deporte</th>
                            <th>Color 1/2</th>
                            <th>Piezas</th>
                            <th>CRD</th>
                            <th>F.Plotter</th>
                            <th>Combo</th>
                            <th>Tipo Perfil</th>
                            <th>#Lote Papel</th>
                            <th>Comentarios</th>
                            <th>Velocidad</th>
                            <th>Metro Inicial</th>
                            <th>Metro Final</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="reporte in props.reportes.data" :key="reporte.id">
                            <td>{{ reporte.po }}</td>
                            <td>{{ reporte.estilo }}</td>
                            <td>{{ reporte.deporte }}</td>
                            <td>{{ reporte.extension?.color }}</td>
                            <td>{{ reporte.cantidad_piezas }}</td>
                            <td>{{ reporte.extension?.crd }}</td>
                            <td>{{ reporte.extension?.adjusted_promised_plotter }}</td>
                            <td>{{ reporte.extension?.combo }}</td>
                            <td>{{reporte.extension?.perfil}}</td>
                            <td>{{reporte.extension?.numero_lote_papel}}</td>
                            <td>{{reporte.categoria ?.nombre}}</td>
                            <td>{{reporte.extension?.velocidad}} Pasos</td>
                            <td>{{reporte.extension?.metro_inicial}}</td>
                            <td>{{reporte.extension?.metro_final}}</td>




                        </tr>
                        <tr v-if="reportes.length === 0">
                            <td colspan="27" class="text-center py-4">No hay registros disponibles</td>
                        </tr>
                        </tbody>
                    </table>
                    <div class="mt-3 d-flex justify-content-center">
                        <Link
                            v-for="link in reportes.links"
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



    </AuthenticatedLayout>
</template>
<script>





</script>
