<script setup>
import { ref } from 'vue'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'
import NavLink from '@/Components/NavLink.vue'
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue'
import { Link, usePage } from '@inertiajs/vue3'

const showingNavigationDropdown = ref(false)
const isSidebarOpen = ref(true)
const user = usePage().props.auth.user
</script>

<template>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside
            :class="[isSidebarOpen ? 'bg-black' : 'bg-gray-200','text-white vh-100 transition-all d-flex flex-column align-items-center']"
            :style="{ width: isSidebarOpen ? '60px' : '240px'}"
        >

            <!-- Logo -->
            <div class="py-3">
                <img src="/images/Tegra.png" alt="Logo Tegra" class="img-fluid" style="max-height: 50px;" />
            </div>

            <!-- Botón toggle -->
            <button class=" bg-black btn btn-outline-light mb-3" @click="isSidebarOpen = !isSidebarOpen">

                <i v-if = "!isSidebarOpen" class="bi bi-list"></i>
                <i v-else class="bi bi-list"></i>
            </button>

            <!-- Links -->
            <ul v-if="!isSidebarOpen" class="nav flex-column text-center" style="width:100%">
                <li class="nav-item">
                    <Link href="/dashboard" class="nav-link text-decoration-none d-flex justify-content-center align-items-center">
                        <img src="/images/dashboard.png" alt="Dashboard" style="width:50px; height: 50px;" />
                        <span class="ms-3">Dashboard</span>
                    </Link>
                </li>
                <li class="nav-item">
                    <Link href="/plan" class="nav-link text-decoration-none d-flex justify-content-center align-items-center" style="font-size: 20px">
                        <img src="/images/plan_semanal.png" alt="Plan Semanal" style="width:50px; height: 50px;" />
                        <span class="ms-3">Plan Semanal</span>
                    </Link>
                </li>
                <li class="nav-item">
                    <Link :href="route('reportes.index')" class="nav-link d-flex justify-content-center align-items-center">
                        <img src="/images/reportes_llenado.png" alt="Reportes" style="width:50px; height: 50px;" />
                        <span class="ms-3">Reportes</span>
                    </Link>
                </li>
                <li class="nav-item">
                    <Link :href="route('categorias_view')" class="nav-link d-flex justify-content-center align-items-center">
                        <img src="/images/categorias.png" alt="Categorias" style="width:50px; height: 50px;" />
                        <span class="ms-3">Categorias</span>
                    </Link>
                </li>
                <li class="nav-item">
                    <Link :href="route('perfiles_view')" class="nav-link d-flex justify-content-center align-items-center">
                        <img src="/images/perfil_1.png" alt="Perfiles" style="width:50px; height: 50px;" />
                        <span class="ms-3">Perfiles Plotter</span>
                    </Link>
                </li>
            </ul>


        </aside>
        <!-- Contenido principal -->
        <div class="flex-grow-1 min-vh-100 bg-light">
            <!-- Navbar superior -->
            <nav class="navbar navbar-light bg-white border-bottom px-3">
                <div class="ms-auto"> <!-- esto empuja el dropdown a la derecha -->
                    <Dropdown align="right" width="48">
                        <template #trigger>
                            <button class="btn btn-light d-flex align-items-center">
                                {{ user.name }}
                                <i class="bi bi-caret-down-fill ms-2"></i>
                            </button>
                        </template>

                        <template #content>
                            <DropdownLink :href="route('profile.edit')">Profile</DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </nav>

            <!-- Page Heading -->
            <header class="bg-white shadow" v-if="$slots.header">
                <div class="container py-6 text-end">
                    <slot name="header" />
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-4">
                <slot />
            </main>
        </div>
    </div>
</template>
<style>

aside {
    position:fixed;
    z-index:1000;

}

.nav-link {
    color:black;
    width: 100%;
}

.nav-link:hover {
    color:white;
    filter: invert(100%) sepia(100%) saturate(500%) hue-rotate(200deg);
    span {
        color:white;
        filter: invert(100%) sepia(100%) saturate(500%) hue-rotate(200deg);
    }
}

.nav-item{
    padding:20px;
    color: black;
    text-decoration: none;
    transition: all 0.3s ease;
    font-size: 20px;
    width: 100%;
    align-items: center;
}
.nav-item:hover{
    padding:20px;
    color: white; /* azul Bootstrap */
    background-color: #A30707;
    box-shadow: 0 2px 8px rgba(0,0,0,0.3);
    border-radius: 5px;
}
li{
    padding-bottom: 20px;

}
</style>


