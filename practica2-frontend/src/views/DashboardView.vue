<script setup>
import { useAuthStore } from '../stores/auth'

const auth = useAuthStore()

const logout = async () => {

  await auth.logout()

  location.href = '/login'
}
</script>

<template>

  <div>

    <h1>Dashboard</h1>

    <h2>
      Bienvenido
      {{ auth.user?.name }}
    </h2>

    <button @click="logout">

      Logout

    </button>

  </div>

</template>