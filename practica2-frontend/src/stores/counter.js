import { defineStore } from 'pinia'
import axios from 'axios'

const API = 'http://127.0.0.1:8000/api'

export const useAuthStore = defineStore('auth', {

    state: () => ({
        user: null,
        token: localStorage.getItem('token') || null,
    }),

    getters: {
        isAuthenticated: (state) => !!state.token,
    },

    actions: {

        async register(data) {

            const response = await axios.post(
                `${API}/register`,
                data
            )

            this.token = response.data.token

            this.user = response.data.user

            localStorage.setItem(
                'token',
                this.token
            )
        },

        async login(credentials) {

            const response = await axios.post(
                `${API}/login`,
                credentials
            )

            this.token = response.data.token

            this.user = response.data.user

            localStorage.setItem(
                'token',
                this.token
            )
        },

        async logout() {

            await axios.post(
                `${API}/logout`,
                {},
                {
                    headers: {
                        Authorization:
                        `Bearer ${this.token}`
                    }
                }
            )

            this.user = null

            this.token = null

            localStorage.removeItem('token')
        }

    }

})