<script setup>
import { ref, onMounted } from 'vue'
import axios from 'axios'

const productos = ref([])

onMounted(async () => {

  const res = await axios.get(
    'http://127.0.0.1:8000/api/productos'
  )

  productos.value = res.data.slice(0, 3)
})
</script>

<template>

  <div>

    <h1>Bienvenido</h1>

    <router-link to="/catalogo">

      Ver catálogo

    </router-link>

    <h2>Últimos productos</h2>

    <div
      v-for="p in productos"
      :key="p.id"
    >

      <h3>{{ p.nombre }}</h3>

      <p>${{ p.precio }}</p>

    </div>

  </div>

</template>