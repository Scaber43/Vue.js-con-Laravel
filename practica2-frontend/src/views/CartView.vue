<script setup>
import { useCarritoStore }
from '../stores/carrito'

const carrito = useCarritoStore()

const finalizarCompra = () => {

alert('Compra realizada')

carrito.vaciar()
}
</script>

<template>

<div>

<h1>Carrito</h1>

<div
v-for="item in carrito.items"
:key="item.id"
>

<h2>{{ item.nombre }}</h2>

<p>
Precio:
${{ item.precio }}
</p>

<p>
Cantidad:
{{ item.cantidad }}
</p>

<button
@click="
carrito.cambiarCantidad(
item.id,
item.cantidad - 1
)"
>

-

</button>

<button
@click="
carrito.cambiarCantidad(
item.id,
item.cantidad + 1
)"
>

+

</button>

<button
@click="
carrito.quitar(item.id)
"
>

Eliminar

</button>

<p>

Subtotal:

${{
item.precio *
item.cantidad
}}

</p>

<hr>

</div>

<h2>

Total:
${{ carrito.totalPrecio }}

</h2>

<button
@click="carrito.vaciar()"
>

Vaciar carrito

</button>

<button
@click="finalizarCompra"
>

Finalizar compra

</button>

</div>

</template>