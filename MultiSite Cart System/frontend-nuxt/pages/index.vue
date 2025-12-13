<script setup lang="ts">
const { count, total } = useCart()
</script>

<template>
  <div class="space-y-8">
    <UCard class="bg-gradient-to-r from-slate-900 via-slate-800 to-emerald-700 border-none shadow-2xl">
      <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
        <div>
          <h1 class="text-3xl md:text-4xl font-bold text-white flex items-center gap-3">
            <span class="text-emerald-300 text-4xl">🛒</span>
            Multi-Site Cart Demo
          </h1>
          <p class="text-slate-200 mt-3 max-w-xl">
            Explore products from <span class="font-semibold">Site 1</span> and
            <span class="font-semibold">Site 2</span>, add them to a shared cart, and review everything in
            <span class="font-semibold">Cart Center</span>. No database, just clean API + Nuxt state.
          </p>
        </div>

        <UCard class="bg-black/30 border border-emerald-400/40 min-w-[220px]">
          <div class="text-sm text-emerald-100 mb-2">Current Cart Snapshot</div>
          <div class="text-2xl font-bold text-white">{{ count }} item(s)</div>
          <div class="text-sm text-emerald-200 mt-1">
            Total: <span class="font-semibold">₹ {{ total }}</span>
          </div>
          <div class="mt-4 flex gap-3">
            <NuxtLink to="/cart-center">
              <UButton color="emerald" size="xs">Open Cart Center</UButton>
            </NuxtLink>
          </div>
        </UCard>
      </div>
    </UCard>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
      <UCard class="bg-slate-900/70 border border-slate-700">
        <div class="flex items-center justify-between mb-4">
          <div>
            <div class="text-lg font-semibold text-white flex items-center gap-2">
              <span>🏬 Site 1</span>
            </div>
            <p class="text-slate-300 text-sm mt-1">
              Fashion store with t-shirts, jeans and sneakers.
            </p>
          </div>
          <NuxtLink to="/site1">
            <UButton color="emerald">Browse Site 1</UButton>
          </NuxtLink>
        </div>
        <p class="text-xs text-slate-400">
          Products are served from Laravel and rendered with Nuxt UI.
        </p>
      </UCard>

      <UCard class="bg-slate-900/70 border border-slate-700">
        <div class="flex items-center justify-between mb-4">
          <div>
            <div class="text-lg font-semibold text-white flex items-center gap-2">
              <span>📦 Site 2</span>
            </div>
            <p class="text-slate-300 text-sm mt-1">
              Gadgets & accessories like watches, earbuds and bags.
            </p>
          </div>
          <NuxtLink to="/site2">
            <UButton color="emerald">Browse Site 2</UButton>
          </NuxtLink>
        </div>
        <p class="text-xs text-slate-400">
          Both sites share the same cart state managed on the frontend.
        </p>
      </UCard>
    </div>
  </div>
</template>
