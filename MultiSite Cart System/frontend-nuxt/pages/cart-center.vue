<script setup lang="ts">
const { cart, total, clear, removeItem } = useCart()
</script>

<template>
  <div class="space-y-4">
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-semibold flex items-center gap-2">
          <span>🧺 Cart Center</span>
        </h1>
        <p class="text-slate-400">
          Items added from <strong>Site 1</strong> and <strong>Site 2</strong> appear here.
        </p>
      </div>

      <UButton
        color="red"
        variant="soft"
        :disabled="cart.items.length === 0"
        @click="clear"
      >
        Clear Cart
      </UButton>
    </div>

    <div v-if="cart.items.length === 0" class="text-slate-400">
      Cart is empty. Go to Site 1 or Site 2 and add some products.
    </div>

    <div v-else class="space-y-3">
      <UCard
        v-for="item in cart.items"
        :key="item.id"
        class="bg-slate-900/70 border border-slate-800"
      >
        <div class="flex items-center justify-between gap-4">
          <div>
            <div class="font-medium text-white">{{ item.name }}</div>
            <div class="text-sm text-slate-400">
              ₹ {{ item.price }} × {{ item.quantity }}
            </div>
          </div>

          <div class="flex items-center gap-4">
            <div class="font-semibold text-lg text-emerald-300">
              ₹ {{ item.price * item.quantity }}
            </div>
            <UButton
              size="xs"
              color="red"
              variant="outline"
              @click="removeItem(item.id)"
            >
              Remove
            </UButton>
          </div>
        </div>
      </UCard>

      <UCard class="bg-slate-900/80 border border-emerald-500/40">
        <div class="flex items-center justify-between">
          <div class="font-semibold text-slate-200">Total</div>
          <div class="text-2xl font-bold text-emerald-300">₹ {{ total }}</div>
        </div>
      </UCard>
    </div>
  </div>
</template>
