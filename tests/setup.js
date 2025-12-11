import { vi } from 'vitest'

// Mock Inertia
vi.mock('@inertiajs/vue3', () => ({
  router: { get: vi.fn() },
  useForm: (initial) => ({ ...initial }),
}))

// Mock Ziggy's route function
global.route = vi.fn((name, params = {}) => {
  // Return a simple URL string for testing
  if (params && Object.keys(params).length > 0) {
    const query = Object.entries(params)
      .map(([k, v]) => `${k}=${v}`)
      .join('&')
    return `/${name}?${query}`
  }
  return `/${name}`
})
