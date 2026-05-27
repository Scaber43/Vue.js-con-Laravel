<script setup>
import { useCarritoStore }
from '../stores/carrito'

const carrito = useCarritoStore()
</script>

<template>

<router-link to="/carrito">

<span>

🛒

<span
v-if="carrito.totalItems > 0"
>

{{ carrito.totalItems }}

</span>

</span>

</router-link>

</template>