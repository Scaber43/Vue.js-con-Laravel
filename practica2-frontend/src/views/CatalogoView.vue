<script setup>

import {
ref,
onMounted,
computed
}
from 'vue'

import axios
from 'axios'

import { useCarritoStore }
from '../stores/carrito'

const carrito = useCarritoStore()

const productos = ref([])

const busqueda = ref('')

const loading = ref(false)

onMounted(async () => {

loading.value = true

try {

const res = await axios.get(
'http://127.0.0.1:8000/api/productos'
)

productos.value =
res.data.data || res.data

} catch (e) {

console.log(e)

}

loading.value = false

})

const productosFiltrados = computed(() =>

productos.value.filter(p =>

p.nombre
.toLowerCase()
.includes(
busqueda.value.toLowerCase()
)

)

)

</script>

<template>

<div>

<h1>Catálogo</h1>

<input
v-model="busqueda"
placeholder="Buscar producto"
/>

<p v-if="loading">

Cargando productos...

</p>

<div
v-for="p in productosFiltrados"
:key="p.id"

style="
border:1px solid #ccc;
padding:20px;
margin:20px;
"
>

<img

:src="
p.imagen_url ||
'https://placehold.co/300'
"

:alt="p.nombre"

style="
width:200px;
height:200px;
object-fit:cover;
"

/>

<h2>

{{ p.nombre }}

</h2>

<p>

{{ p.descripcion }}

</p>

<p>

${{ p.precio }}

</p>

<p>

Stock:
{{ p.stock }}

</p>

<router-link
:to="`/catalogo/${p.id}`"
>

Ver detalle

</router-link>

<br><br>

<button
@click="carrito.agregar(p)"
>

<template
v-if="
carrito.cantidadDeProducto(p.id) > 0
"
>

En carrito
(
{{
carrito.cantidadDeProducto(p.id)
}}
)

</template>

<template v-else>

Agregar al carrito

</template>

</button>

</div>

</div>

</template>