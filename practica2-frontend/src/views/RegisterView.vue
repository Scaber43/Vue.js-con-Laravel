<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const router = useRouter()

const auth = useAuthStore()

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const register = async () => {

  try {

    await auth.register(form.value)

    router.push('/dashboard')

  } catch (error) {

    alert('Error al registrarse')
  }
}
</script>

<template>

  <div>

    <h1>Registro</h1>

    <input
      v-model="form.name"
      placeholder="Nombre"
    />

    <input
      v-model="form.email"
      placeholder="Email"
    />

    <input
      v-model="form.password"
      type="password"
      placeholder="Password"
    />

    <input
      v-model="form.password_confirmation"
      type="password"
      placeholder="Confirmar Password"
    />

    <button @click="register">

      Registrarse

    </button>

  </div>

</template>