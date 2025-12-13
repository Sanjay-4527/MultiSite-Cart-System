import { computed, onMounted } from 'vue'
import { useState } from 'nuxt/app'

type CartItem = {
  id: number
  name: string
  price: number
  quantity: number
}

type CartState = {
  items: CartItem[]
}

export const useCart = () => {
  const cart = useState<CartState>('cart', () => ({
    items: []
  }))

  // Load from localStorage on client
  onMounted(() => {
    if (process.client) {
      const saved = localStorage.getItem('cart')
      if (saved) {
        try {
          cart.value = JSON.parse(saved)
        } catch {
          // ignore parse errors
        }
      }
    }
  })

  const save = () => {
    if (process.client) {
      localStorage.setItem('cart', JSON.stringify(cart.value))
    }
  }

  const addItem = (item: { id: number; name: string; price: number }) => {
    const existing = cart.value.items.find(i => i.id === item.id)
    if (existing) {
      existing.quantity += 1
    } else {
      cart.value.items.push({
        id: item.id,
        name: item.name,
        price: item.price,
        quantity: 1
      })
    }
    save()
  }

  const removeItem = (id: number) => {
    cart.value.items = cart.value.items.filter(i => i.id !== id)
    save()
  }

  const clear = () => {
    cart.value.items = []
    save()
  }

  const total = computed(() =>
    cart.value.items.reduce((sum, item) => sum + item.price * item.quantity, 0)
  )

  const count = computed(() =>
    cart.value.items.reduce((sum, item) => sum + item.quantity, 0)
  )

  return {
    cart,
    addItem,
    removeItem,
    clear,
    total,
    count
  }
}
