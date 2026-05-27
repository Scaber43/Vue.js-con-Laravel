<script setup>
import { ref, onMounted }
from 'vue'

import axios from 'axios'

import { useRouter }
from 'vue-router'

const props = defineProps({
  id: String
})

const router = useRouter()

const producto = ref(null)

onMounted(async () => {

  const res = await axios.get(
    `http://127.0.0.1:8000/api/productos/${props.id}`
  )

  producto.value = res.data
})
</script>

<template>

  <div v-if="producto">

    <h1>{{ producto.nombre }}</h1>

    <p>{{ producto.descripcion }}</p>

    <p>${{ producto.precio }}</p>

    <p>Stock: {{ producto.stock }}</p>

    <button @click="router.back()">

      Volver

    </button>

  </div>

</template>