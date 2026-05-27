<script setup>
import { RouterView, RouterLink }
from 'vue-router'

import CartIcon
from './components/CartIcon.vue'
</script>

<template>

<header>

<h1>

Mi Tienda Vue

</h1>

<nav>

<RouterLink to="/">
Home
</RouterLink>

<RouterLink to="/catalogo">
Catálogo
</RouterLink>

<RouterLink to="/login">
Login
</RouterLink>

<RouterLink to="/register">
Registro
</RouterLink>

<RouterLink to="/admin">
Admin
</RouterLink>

<CartIcon />

</nav>

</header>

<main>

<RouterView />

</main>

</template>

<style scoped>

header {

display: flex;

justify-content: space-between;

align-items: center;

padding: 20px;

background: #222;

color: white;

}

nav {

display: flex;

gap: 15px;

align-items: center;

}

a {

color: white;

text-decoration: none;

font-weight: bold;

}

a.router-link-exact-active {

color: #42b883;

}

main {

padding: 20px;

}

</style>