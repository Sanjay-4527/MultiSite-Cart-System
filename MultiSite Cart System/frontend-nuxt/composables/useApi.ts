export const useApi = () => {
  const config = useRuntimeConfig()

  const get = async <T>(path: string): Promise<T> => {
    return await $fetch<T>(`${config.public.apiBase}${path}`, {
      credentials: 'include'
    })
  }

  const post = async <T>(path: string, body?: any): Promise<T> => {
    return await $fetch<T>(`${config.public.apiBase}${path}`, {
      method: 'POST',
      body,
      credentials: 'include'
    })
  }

  return { get, post }
}
