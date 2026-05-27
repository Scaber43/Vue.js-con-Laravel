<script setup>
import { useRoute }
from 'vue-router'
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'

const route = useRoute()
const router = useRouter()

const auth = useAuthStore()

const form = ref({
  email: '',
  password: ''
})

const login = async () => {

  try {

    await auth.login(form.value)

    router.push(
      route.query.redirect || '/admin'
    )

  } catch (error) {

    alert('Credenciales incorrectas')
  }
}
</script>

<template>

  <div>

    <h1>Login</h1>

    <input
      v-model="form.email"
      placeholder="Email"
    />

    <input
      v-model="form.password"
      type="password"
      placeholder="Password"
    />

    <button @click="login">

      Iniciar sesión

    </button>

  </div>

</template>