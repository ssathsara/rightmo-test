import { vi } from 'vitest'

vi.mock('@inertiajs/vue3', () => ({
  router: {
    get: vi.fn(),
  },
  useForm: (initial) => ({ ...initial }),
}))

import { mount } from '@vue/test-utils'
import ProductDashboard from '@/Pages/Product/index.vue' // adjust path
import { describe, it, expect, vi } from 'vitest'

describe('ProductDashboard', () => {
  const products = {
    data: [
      { id: 1, title: 'Product A', price: 10, category: { id: 1, name: 'Cat 1' }, image: null },
      { id: 2, title: 'Product B', price: 20, category: { id: 2, name: 'Cat 2' }, image: null },
    ],
    links: [],
    meta: {},
  }

  const categories = [
    { id: 1, name: 'Cat 1' },
    { id: 2, name: 'Cat 2' },
  ]

  it('renders search, sort, and category dropdown', () => {
    const wrapper = mount(ProductDashboard, {
      props: { products, categories },
    })

    // Search input exists
    expect(wrapper.find('input[type="search"]').exists()).toBe(true)

    // Sort dropdown exists
    expect(wrapper.find('select').exists()).toBe(true)

    // Category dropdown options
    const options = wrapper.findAll('select')[1].findAll('option')
    expect(options).toHaveLength(categories.length + 1) // includes "All Categories"
    expect(options[1].text()).toBe('Cat 1')
    expect(options[2].text()).toBe('Cat 2')
  })

  it('emits search event on form submit', async () => {
    const wrapper = mount(ProductDashboard, {
      props: { products, categories },
    })

    const input = wrapper.find('input[type="search"]')
    await input.setValue('Test search')

    await wrapper.find('form').trigger('submit.prevent')

    // Since your component uses router.get, you can mock it
    expect(wrapper.vm.form.search).toBe('Test search')
  })

  it('updates sort and category filters', async () => {
    const wrapper = mount(ProductDashboard, {
      props: { products, categories },
    })

    const sortSelect = wrapper.find('select')
    await sortSelect.setValue('asc')
    expect(wrapper.vm.sortByPrice).toBe('asc')

    const categorySelect = wrapper.findAll('select')[1]
    await categorySelect.setValue(2)
    expect(wrapper.vm.categoryFilter).toBe(2)
  })
})
