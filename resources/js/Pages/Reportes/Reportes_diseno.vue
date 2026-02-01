<script setup>
import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout.vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import { ref, onMounted, onBeforeUnmount } from "vue";
import axios from 'axios'

const tiempoInicial = ref(null)
const tiempoFinal =ref(null)
const tiempoTranscurrido =ref(0)
let intervalo = null
const pausado = ref(false)
const iniciado = ref(false)
const inputsHabilitados = ref(false) //me va a controlar la habilitación de inputs al darle en iniciar o finalizar
const errorPo = ref('')
const concatenate = ref("");
const categorias = ref([]);
const selectedValue = ref(localStorage.getItem("selectedValue") || null)
const tiempoOff = ref(false);

const form = useForm({
    tiempo_inicial:'',
    tiempo_final:'',
    deporte:'',
    estilo:'',
    po:'',
    cantidad_piezas:'',
    categoria_id: 2,
    comentarios:'',
    revisador:'',
    duracion_minutos:''
})
const options = [
    {label: "Produccion", value: 'Produccion'},
    {label: "Nombres", value: 'Nombres'}
];
function setWork(value){
    selectedValue.value = value;
    localStorage.setItem("selectedValue",value);
    if(selectedValue.value === "Nombres"){
        form.categoria_id = 2;
        form.comentarios = 'NOMBRES';
        form.revisador = 'NOMBRES';
    }else{
        form.categoria_id = 1;
        form.comentarios = 'NINGUNO';
        form.revisador = 'NINGUNO';
    }
}
function horaLocal(date){
    const h = String(date.getHours()).padStart(2,'0')
    const m = String(date.getMinutes()).padStart(2,'0')
    const s = String(date.getSeconds()).padStart(2,'0')
    return `${h}:${m}:${s}`
}
function iniciar(){
    tiempoInicial.value = new Date()
    form.tiempo_inicial = horaLocal(tiempoInicial.value)
    intervalo = setInterval(()=>{
        tiempoTranscurrido.value++
        localStorage.setItem('reporteActivo',JSON.stringify({
            iniciado: true,
            pausado: false,
            tiempo_inicial: form.tiempo_inicial,
            tiempoTranscurrido: tiempoTranscurrido.value,
            formData: form
        }))
    },1000)
    pausado.value = false
    iniciado.value = true
    inputsHabilitados.value = true
    localStorage.setItem('reporteActivo', JSON.stringify({
        iniciado: true,
        pausado: false,
        tiempo_inicial: form.tiempo_inicial,
        tiempoTranscurrido: tiempoTranscurrido.value,
        formData: form
    }))

}
function pausar(){
    clearInterval(intervalo)
    pausado.value = true
}
function reanudar(){
    intervalo = setInterval(()=>{ tiempoTranscurrido.value++ },1000)
    pausado.value = false
}
function finalizar(){
    iniciado.value = false
    inputsHabilitados.value = false
    clearInterval(intervalo)
    tiempoFinal.value = new Date()
    form.tiempo_final = horaLocal(tiempoFinal.value)
    form.duracion = tiempoTranscurrido.value + ' segundos'
    form.duracion_minutos = (tiempoTranscurrido.value / 60).toFixed(2)
    enviar()
    localStorage.removeItem('reporteActivo')
}
//activemos el tiempo off
function activartiempoOff(){
    tiempoOff.value = true;
}
function enviar(){
    if(tiempoOff.value){
        form.post(route('reportes.store'),{
            data: {
                tiempo_inicial: form.tiempo_inicial,
                tiempo_final: form.tiempo_final,
                categoria: form.categoria,
                comentarios:form.comentarios
            },
            onSuccess: ()=> {
                form.reset('tiempo_inicial','tiempo_final','categoria','comentarios');
                tiempoOff.value = false;
            }
        });
    }else{
        validarPo()
        concatenate.value="";
        if(errorPo.value) return
        form.post(route('reportes.store'), {
            onSuccess: () => {
                form.reset()
                tiempoInicial.value = null
                tiempoFinal.value = null
                tiempoTranscurrido.value = 0
                pausado.value = false
                clearInterval(intervalo)
                intervalo = null
            }
        })
    }
}

function formatoTiempo(segundos){
    const h = String(Math.floor(segundos/3600)).padStart(2,'0')
    const m = String(Math.floor((segundos % 3600)/60)).padStart(2,'0')
    const s = String(segundos % 60).padStart(2,'0')
    return `${h}:${m}:${s}`
}
defineProps({
    reportes: Object,
    totalMinutos:Number,
    totalPiezas:Number,
});

function validarPo(){
    if(form.po.length !== 7){
        errorPo.value = "Po mal escrita, revisa"
    }else{
        errorPo.value=''
    }
}

// quiero evitar que se cierre y no guarde reporte le advierto aqui
onMounted(()=>{
    window.addEventListener("beforeunload",handleBeforeUnload)

    const saved = localStorage.getItem('reporteActivo')
    if(saved){
        const data = JSON.parse(saved)
        if(data.iniciado && data.tiempo_inicial){
            iniciado.value = true
            inputsHabilitados.value = true
            form.tiempo_inicial = data.tiempo_inicial
            tiempoTranscurrido.value = data.tiempoTranscurrido
            Object.assign(form,data.formData)

            intervalo = setInterval(()=>{tiempoTranscurrido.value++},1000)
        }else{
            localStorage.removeItem('reporteActivo')
        }
    }
    //carga de categorias a la interfaz
    axios.get("/categorias")
        .then(response => {
            categorias.value = response.data;
        })
        .catch(error => {
            console.error("Error cargando categorías:", error);
        });
})



onBeforeUnmount(()=>{
    window.removeEventListener("beforeunload",handleBeforeUnload)
    localStorage.removeItem('reporteActivo')
})

function handleBeforeUnload(event){
    event.preventDefault()
    event.returnValue = "Tiene un reporte en proceso, ¿seguro que quiere salir?"
}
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
        form.comentarios = "NINGUNO"
        form.revisador = "NINGUNO"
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
    <Head title="Reportes Diseño" />

    <AuthenticatedLayout>
        <template #header>
            <div class="row">
                <div class="col col-3">
                    <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                        <button type="button" v-for="option in options" :key="option.value" class="btn btn-primary" :class="{'active':selectedValue === option.value}" @click="setWork(option.label)">
                            {{option.label}}
                        </button>
                    </div>
                </div>
                <div class="col">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">REPORTES DISEÑO</h2>
                </div>
            </div>
        </template>
        <div class="container-fluid w-75">


            <div class="mb-3">
                <div class="row">
                    <div class="col">
                        <p class="border border-primary rounded-4 p-4 bg-light w-70"><strong>Tiempo Inicial: </strong>{{ form.tiempo_inicial}}</p>
                    </div>
                    <div class="col">
                        <p class="border border-danger rounded-4 p-4 bg-light w-70"><strong>Tiempo Final: </strong>{{ form.tiempo_final}}</p>
                    </div>
                    <div class="col">
                        <p class="border border-success rounded-4 p-4 bg-light w-70"><strong>Duración: </strong>{{ formatoTiempo(tiempoTranscurrido)}}</p>
                    </div>
                </div>




                <button v-if="!iniciado" class="btn btn-success me-2" @click="iniciar">Iniciar</button>
                <button v-if="iniciado" class="btn btn-danger me-2" @click="finalizar">Finalizar</button>
                <button v-if="iniciado && !pausado" class="btn btn-warning me-2" @click="pausar">Pausar</button>
                <button v-if="iniciado && pausado" class="btn btn-info me-2" @click="reanudar">Reanudar</button>

            </div>
            <form @submit.prevent="enviar">
               <div class="row text-end">
                   <div class="col-md-9">
                       <p><strong>Total Minutos: {{ totalMinutos}}</strong></p>
                   </div>
                   <div class="col-md-2">
                       <p><strong>Total Piezas: {{ totalPiezas}}</strong></p>
                   </div>
               </div>
                <div class="row">
                    <div class="col col-7">
                        <label>Concatenate:</label>
                        <input v-model="concatenate" style="text-transform: uppercase" @input="unamos" class="form-control w-25" maxlength="14" placeholder="V123456/DZ4666" :disabled="!inputsHabilitados"/>
                    </div>
                    <div class="col">
                        <div class="btn-group" role="group" aria-label="Button group with nested dropdown">
                            <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" @click="activartiempoOff" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" >Tiempo Off</button>
                            <button type="button" class="btn btn-secondary" @click="limpiarForm">Limpiar Campos</button>
                        </div>
                    </div>
                    <div class="col">
                       <!-- aqui vamos a colocar formulario con funcion toggle para tiempos off-->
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
                                        <div class="col p-2">
                                            <button type="submit" class="btn btn-success w-100">Ingresar</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col">

                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <label>Po</label>
                        <input v-model="form.po" style="text-transform: uppercase" class="form-control" maxlength="7" :disabled="!inputsHabilitados"/>
                        <span v-if="errorPo" class="text-danger">{{ errorPo }}</span>
                    </div>
                    <div class="col mb-3">
                        <label>Estilo</label>
                        <input v-model="form.estilo" style="text-transform: uppercase" class="form-control" :disabled="!inputsHabilitados" />
                    </div>
                    <div class="col mb-3">
                        <label>Deporte</label>
                        <input v-model="form.deporte" style="text-transform: uppercase" class="form-control" :disabled="!inputsHabilitados"/>
                    </div>
                    <div class="col mb-3">
                        <label>Cantidad Piezas:</label>
                        <input v-model="form.cantidad_piezas" style="text-transform: uppercase" class="form-control" :disabled="!inputsHabilitados"/>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Categoria</label>
                        <select v-model="form.categoria_id"  class="form-control" :disabled="!inputsHabilitados">
                            <option v-for="cat in categorias" :key="cat.id" :value="cat.id">
                                {{ cat.nombre }}
                            </option>

                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label>Comentarios:</label>
                        <input v-model="form.comentarios" style="text-transform: uppercase" class="form-control" :disabled="!inputsHabilitados"/>
                    </div>
                    <div class="col mb-3">
                        <label>Revisado Por:</label>
                        <input v-model="form.revisador" style="text-transform: uppercase" class="form-control" :disabled="!inputsHabilitados"/>
                    </div>
                </div>
            </form>
            <div class="row">
                <div class="col">
                    <table class="table text-center">
                        <thead>
                        <tr>
                            <th>Tiempo Inicial</th>
                            <th>Tiempo Final</th>
                            <th>Po</th>
                            <th>Estilo</th>
                            <th>Deporte</th>
                            <th>Cantidad Piezas</th>
                            <th>Categoria</th>
                            <th>Comentarios</th>
                            <th>Revisado Por</th>
                            <th>Fecha</th>
                            <th>Minutos</th>
                            <th>Bi-Horario</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr v-for="p in reportes.data" :key="p.id">
                            <td>{{ p.tiempo_inicial }}</td>
                            <td>{{ p.tiempo_final }}</td>
                            <td>{{ p.po }}</td>
                            <td>{{ p.estilo }}</td>
                            <td>{{ p.deporte }}</td>
                            <td>{{ p.cantidad_piezas }}</td>
                            <td>{{ p.categoria ? p.categoria.nombre:'' }}</td>
                            <td>{{ p.comentarios }}</td>
                            <td>{{ p.revisador }}</td>
                            <td>{{ p.fecha }}</td>
                            <td>{{ p.duracion_minutos}}</td>
                            <td>{{p.bi_horario}}</td>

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
