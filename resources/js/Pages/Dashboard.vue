<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';

</script>

<template>

    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">DASHBOARD</h2>
        </template>
        <div class="text-center">
            <div style="display:flex; flex-direction:column; align-items:center; gap:40px">
                <div class="row">
                    <div class="col">
                        <h3>Adherence Diseño</h3>
                            <div class="row">
                                <div class="col">
                                    <h5 class="border border-success rounded-4 p-3 bg-light w-70">Ready: {{ totalDiseno }}</h5>
                                </div>
                                <div class="col" style="width: 300px">
                                    <h5 class="border border-danger rounded-4 p-3 bg-light w-70">Pending: {{ pendientesDiseno }}</h5>
                                </div>
                            </div>
                        <canvas id="graficoDiseno" width="700" height="350"></canvas>
                    </div>
                    <div class="col">
                        <h3>Adherence Plotter</h3>
                        <div class="row">
                            <div class="col">
                                <h5 class="border border-success rounded-4 p-3 bg-light w-70">Ready: {{ totalPlotter }}</h5>
                            </div>
                            <div class="col" style="width: 300px">
                                <h5 class="border border-danger rounded-4 p-3 bg-light w-70">Pendientes: {{ pendientesPlotter }}</h5>
                            </div>
                        </div>
                        <canvas id="graficoPlotter" width="700" height="350"></canvas>
                    </div>
                </div>
            </div>
                
        </div>


    </AuthenticatedLayout>
</template>
<script>
import axios from 'axios';

import {Chart, BarController, BarElement, CategoryScale, LinearScale,Tooltip, Legend} from 'chart.js';
Chart.register(BarController, BarElement, CategoryScale, LinearScale, Tooltip,Legend);

export default {
    data(){
        return {
            datos: {},
            totalDiseno: 0,
            pendientesDiseno: 0,
            totalPlotter: 0,
            pendientesPlotter: 0
        }
    },
    mounted(){
        axios.get('/dashboard-data')
            .then(res=>{
                console.log(res.data);
                this.datos = res.data;
                
                this.totalDiseno = this.datos.Diseno.reduce((acc, item)=> acc + Number(item.disenados), 0);
                this.pendientesDiseno = this.datos.Diseno.reduce((acc, item)=> acc + Number(item.total_piezas), 0);

                this.totalPlotter = this.datos.Plotter.reduce((acc, item)=> acc + Number(item.disenados), 0);
                this.pendientesPlotter = this.datos.Plotter.reduce((acc, item)=> acc + Number(item.total_piezas), 0);

                this.renderChart('graficoDiseno',this.datos.Diseno,"Diseño");
                this.renderChart('graficoPlotter',this.datos.Plotter,"Plotter");

            });
    },
    methods:{
        renderChart(canvasId, datosDepto, titulo){
            if(!datosDepto || datosDepto.length === 0) return;
            const fechas = datosDepto.map(item=> item.adjusted_promised_plotter);
            const disenados = datosDepto.map(item=>Number(item.disenados));
            const pendientes = datosDepto.map(item => Number(item.pendientes));

            new Chart(document.getElementById(canvasId),{
                type: 'bar',
                data: {
                    labels:fechas,
                    datasets:[
                        {
                            label: 'Diseñados',
                            data: disenados,
                            backgroundColor: 'green'
                        },
                        {
                            label: 'Pendientes',
                            data: pendientes,
                            backgroundColor: 'red'
                        }
                    ]
                },
                options:{
                    responsive:false,
                    maintainAspectRatio:false,
                    plugins:{
                        legend:{position:'top'}
                    },
                    scales: {
                        x: {stacked:true},
                        y: {stacked: true}
                    }
                }
            });
        }
    }
}


</script>
