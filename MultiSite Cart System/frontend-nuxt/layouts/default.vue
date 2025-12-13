<script setup lang="ts">
const { count } = useCart()
</script>

<template>
  <UApp>
    <div class="min-h-screen bg-slate-950 text-slate-100">
      <header class="border-b border-slate-800 bg-slate-950/90 backdrop-blur">
        <UContainer class="py-4 flex items-center justify-between gap-4">
          <NuxtLink to="/">
            <div class="flex items-center gap-2">
              <span class="text-emerald-400 text-2xl">🛍️</span>
              <span class="font-semibold text-lg">Multi-Site Cart</span>
            </div>
          </NuxtLink>

          <div class="flex items-center gap-3">
            <NuxtLink to="/site1">
              <UButton variant="ghost" color="gray">Site 1</UButton>
            </NuxtLink>
            <NuxtLink to="/site2">
              <UButton variant="ghost" color="gray">Site 2</UButton>
            </NuxtLink>
            <NuxtLink to="/cart-center">
              <UButton color="emerald" class="relative">
                Cart Center
                <span
                  v-if="count > 0"
                  class="ml-2 inline-flex items-center justify-center rounded-full bg-emerald-500 text-xs px-2 py-0.5"
                >
                  {{ count }}
                </span>
              </UButton>
            </NuxtLink>
          </div>
        </UContainer>
      </header>

      <main class="py-6">
        <UContainer>
          <slot />
        </UContainer>
      </main>
    </div>
  </UApp>
</template>
