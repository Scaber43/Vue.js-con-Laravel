<script setup>
import { ref, onMounted } from 'vue'

import {
  getProductos,
  createProducto,
  updateProducto,
  deleteProducto
} from '../services/productoService'

const productos = ref([])

const mensaje = ref('')

const editando = ref(false)

const producto = ref({
  id: null,
  nombre: '',
  descripcion: '',
  precio: '',
  stock: ''
})

const cargarProductos = async () => {
  try {
    const response = await getProductos()
    productos.value = response.data
  } catch (error) {
    console.log(error)
  }
}

const guardarProducto = async () => {
  try {

    if (editando.value) {

      await updateProducto(
        producto.value.id,
        producto.value
      )

      mensaje.value = 'Producto actualizado correctamente'

    } else {

      await createProducto(producto.value)

      mensaje.value = 'Producto creado correctamente'
    }

    limpiarFormulario()

    cargarProductos()

  } catch (error) {

    mensaje.value = 'Error al guardar producto'

    console.log(error)
  }
}

const editarProducto = (p) => {

  editando.value = true

  producto.value = { ...p }
}

const eliminarProducto = async (id) => {

  if (confirm('¿Eliminar producto?')) {

    await deleteProducto(id)

    mensaje.value = 'Producto eliminado'

    cargarProductos()
  }
}

const limpiarFormulario = () => {

  editando.value = false

  producto.value = {
    id: null,
    nombre: '',
    descripcion: '',
    precio: '',
    stock: ''
  }
}

onMounted(() => {
  cargarProductos()
})
</script>

<template>

  <div class="container">

    <h1>CRUD Productos</h1>

    <p>{{ mensaje }}</p>

    <div class="formulario">

      <input
        v-model="producto.nombre"
        placeholder="Nombre"
      />

      <input
        v-model="producto.descripcion"
        placeholder="Descripción"
      />

      <input
        v-model="producto.precio"
        type="number"
        placeholder="Precio"
      />

      <input
        v-model="producto.stock"
        type="number"
        placeholder="Stock"
      />

      <button @click="guardarProducto">

        {{ editando ? 'Actualizar' : 'Guardar' }}

      </button>

      <button @click="limpiarFormulario">

        Limpiar

      </button>

    </div>

    <table>

      <thead>
        <tr>
          <th>ID</th>
          <th>Nombre</th>
          <th>Descripción</th>
          <th>Precio</th>
          <th>Stock</th>
          <th>Acciones</th>
        </tr>
      </thead>

      <tbody>

        <tr
          v-for="p in productos"
          :key="p.id"
        >

          <td>{{ p.id }}</td>
          <td>{{ p.nombre }}</td>
          <td>{{ p.descripcion }}</td>
          <td>${{ p.precio }}</td>
          <td>{{ p.stock }}</td>

          <td>

            <button @click="editarProducto(p)">
              Editar
            </button>

            <button @click="eliminarProducto(p.id)">
              Eliminar
            </button>

          </td>

        </tr>

      </tbody>

    </table>

  </div>

</template>

<style scoped>

.container {
  width: 90%;
  margin: auto;
  font-family: Arial;
}

h1 {
  text-align: center;
}

.formulario {
  display: flex;
  gap: 10px;
  margin-bottom: 20px;
  flex-wrap: wrap;
}

input {
  padding: 8px;
}

button {
  padding: 8px 15px;
  cursor: pointer;
}

table {
  width: 100%;
  border-collapse: collapse;
}

th, td {
  border: 1px solid #ccc;
  padding: 10px;
  text-align: center;
}

th {
  background: #f2f2f2;
}

</style>