<script setup lang="ts">
const { get } = useApi()
const { addItem } = useCart()
const toast = useToast()

type Product = {
  id: number
  name: string
  price: number
  site: string
}

const products = ref<Product[]>([])
const loading = ref(true)
const error = ref<string | null>(null)
const addingId = ref<number | null>(null)

onMounted(async () => {
  try {
    products.value = await get<Product[]>('/products/site2')
  } catch (e: any) {
    error.value = 'Failed to load products for Site 2'
  } finally {
    loading.value = false
  }
})

const addToCart = (product: Product) => {
  addingId.value = product.id
  addItem({
    id: product.id,
    name: product.name,
    price: product.price
  })
  toast.add({
    title: 'Added to cart',
    description: product.name,
    color: 'emerald'
  })
  setTimeout(() => {
    addingId.value = null
  }, 250)
}
</script>

<template>
  <div class="space-y-4">
    <h1 class="text-2xl font-semibold flex items-center gap-2">
      <span>📦 Site 2</span>
      <span class="text-sm font-normal text-slate-400">Gadgets & accessories</span>
    </h1>
    <p class="text-slate-400">
      Add tech products from Site 2 to the same shared cart.
    </p>

    <div v-if="loading">
      <USkeleton class="h-32 mb-3" v-for="i in 3" :key="i" />
    </div>

    <div v-else-if="error">
      <UAlert color="red" icon="i-heroicons-exclamation-triangle">
        {{ error }}
      </UAlert>
    </div>

    <div v-else class="grid grid-cols-1 md:grid-cols-3 gap-5">
      <UCard
        v-for="product in products"
        :key="product.id"
        class="bg-slate-900/70 border border-slate-800 flex flex-col justify-between"
      >
        <div>
          <div class="text-lg font-medium text-white">{{ product.name }}</div>
          <div class="mt-1 text-sm text-emerald-300">₹ {{ product.price }}</div>
          <div class="mt-2 text-xs text-slate-400">
            From: <span class="font-semibold">{{ product.site }}</span>
          </div>
        </div>

        <div class="mt-4 flex justify-end">
          <UButton
            :loading="addingId === product.id"
            color="emerald"
            size="sm"
            @click="addToCart(product)"
          >
            Add to Cart
          </UButton>
        </div>
      </UCard>
    </div>
  </div>
</template>
