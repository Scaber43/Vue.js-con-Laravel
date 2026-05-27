<script setup>

import { reactive, ref }
from 'vue'

import axios
from 'axios'

const form = reactive({

nombre: '',
precio: '',
descripcion: ''

})

const imagen = ref(null)
const preview = ref(null)

const mensaje = ref('')
const loading = ref(false)

const onImageChange = (e) => {

const file = e.target.files[0]

if (!file) return

imagen.value = file

preview.value =
URL.createObjectURL(file)

}

const guardar = async () => {

if (!form.nombre || !form.precio) {

mensaje.value =
'Completa los campos'

return

}

loading.value = true

try {

const fd = new FormData()

fd.append('nombre', form.nombre)
fd.append('precio', form.precio)
fd.append('descripcion', form.descripcion)

if (imagen.value) {

fd.append('imagen', imagen.value)

}

await axios.post(

'http://localhost:8000/api/productos',

fd,

{
headers: {

'Content-Type':
'multipart/form-data'

}
}

)

mensaje.value =
'Producto guardado'

form.nombre = ''
form.precio = ''
form.descripcion = ''

preview.value = null

setTimeout(() => {

mensaje.value = ''

}, 3000)

} catch (e) {

mensaje.value =
'Error al guardar'

}

loading.value = false

}

</script>

<template>

<div>

<h1>Nuevo Producto</h1>

<p v-if="mensaje">
{{ mensaje }}
</p>

<form @submit.prevent="guardar">

<input
v-model="form.nombre"
placeholder="Nombre"
/>

<input
v-model="form.precio"
type="number"
placeholder="Precio"
/>

<textarea
v-model="form.descripcion"
placeholder="Descripción"
/>

<div v-if="preview">

<img
:src="preview"
style="max-width:200px"
/>

</div>

<input
type="file"
accept="image/*"
@change="onImageChange"
/>

<button
type="submit"
:disabled="loading"
>

{{ loading
? 'Guardando...'
: 'Guardar'
}}

</button>

</form>

</div>

</template>