<script setup>
import { useAuthStore }
from '../stores/auth'

const auth = useAuthStore()
</script>

<template>

  <div>

    <aside>

      <h2>Panel Admin</h2>

      <p>
        {{ auth.user?.name }}
      </p>

      <router-link to="/admin">

        Dashboard

      </router-link>

      <br>

      <router-link to="/admin/productos">

        Productos

      </router-link>

    </aside>

    <main>

      <router-view />

    </main>

  </div>

</template>