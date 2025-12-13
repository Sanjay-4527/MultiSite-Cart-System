import { defineNuxtConfig } from 'nuxt/config'

export default defineNuxtConfig({
  modules: ['@nuxt/ui'],

  runtimeConfig: {
    public: {
      // ✅ Use localhost (NOT 127.0.0.1) and correct port
      apiBase: 'http://localhost:8000/api'
    }
  },

  devtools: { enabled: true }
})
