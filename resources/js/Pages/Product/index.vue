<script setup>
import Title from "../../Components/Title.vue";
import PaginationLinks from "../../Components/PaginationLinks.vue";
import InputField from "../../Components/InputField.vue";
import { router, useForm } from "@inertiajs/vue3";
import { ref, watch } from "vue";

const props = defineProps({
  products: Object,
  categories: Array, // new prop for categories
});

const deleteList = (id) => {
  if (confirm("Are you sure?")) {
    router.delete(route("product.destroy", id));
  }
};

const params = route().params;
const form = useForm({ search: params.search });
const sortByPrice = ref(params.sort || null);
const categoryFilter = ref(params.category || null);

// Watch sort or category changes
watch([sortByPrice, categoryFilter], () => {
  router.get(
    route("product.dashboard", {
      search: form.search,
      sort: sortByPrice.value,
      category: categoryFilter.value,
      page: null,
    }),
    { preserveState: true, replace: true }
  );
});

const search = () => {
  router.get(
    route("product.dashboard", {
      search: form.search,
      sort: sortByPrice.value,
      category: categoryFilter.value,
    }),
    { preserveState: true }
  );
};
</script>

<template>
  <Head title="- Dashboard"></Head>

  <div v-if="products">
    <div v-if="Object.keys(products.data).length">
      <div class="mb-6">
        <!-- heading -->
        <div class="flex items-center justify-between mb-4">
          <Title>Your latest products</Title>
        </div>

        <!-- Search, Sort, Category -->
        <div class="flex flex-wrap items-center gap-3 mb-4">
          <!-- Search Form -->
          <form @submit.prevent="search" class="flex-grow min-w-[200px]">
            <InputField
              v-model="form.search"
              type="search"
              label=""
              icon="magnifying-glass"
              placeholder="Search products..."
              class="w-full"
            />
          </form>

          <!-- Clear Search Button -->
          <Link
            v-if="params.search"
            class="flex items-center gap-1 px-3 py-2 bg-indigo-500 text-white rounded-md hover:bg-indigo-600 transition"
            :href="
              route('product.dashboard', {
                ...params,
                search: null,
                page: null,
              })
            "
          >
            <span>{{ params.search }}</span>
            <i class="fa-solid fa-xmark"></i>
          </Link>

          <!-- Sort Dropdown -->
          <select
            v-model="sortByPrice"
            class="px-3 py-2 border border-gray-300 rounded-md bg-white dark:bg-slate-800 dark:text-white hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition min-w-[180px]"
          >
            <option value="" disabled>Sort by Price</option>
            <option value="asc">Low to High</option>
            <option value="desc">High to Low</option>
          </select>

          <!-- Category Dropdown -->
          <select
            v-model="categoryFilter"
            class="px-3 py-2 border border-gray-300 rounded-md bg-white dark:bg-slate-800 dark:text-white hover:border-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 transition min-w-[220px]"
          >
            <option value="" disabled>All Categories</option>
            <option v-for="cat in categories" :key="cat.id" :value="cat.id">
              {{ cat.name }}
            </option>
          </select>
        </div>

        <!-- Table -->
        <table
          class="w-full table-fixed border-collapse overflow-hidden rounded-md text-sm ring-1 ring-slate-300 dark:ring-slate-600 bg-white shadow-lg"
        >
          <thead
            class="bg-slate-300 text-xs uppercase text-slate-600 dark:text-slate-400 dark:bg-slate-900"
          >
            <tr>
              <th class="w-3/4 p-3 text-left">Product Title</th>
              <th class="w-3/4 p-3 text-center">Category</th>
              <th class="w-3/4 p-3 text-center">Price</th>
              <th class="w-1/4 py-3 pr-3 text-right">View</th>
              <th class="w-1/4 py-3 pr-3 text-right">Edit</th>
              <th class="w-1/4 py-3 pr-3 text-right">Delete</th>
            </tr>
          </thead>
          <tbody>
            <tr
              v-for="product in products.data"
              :key="product.id"
              class="border-b border-slate-200 hover:bg-slate-100 dark:bg-slate-800 dark:hover:bg-slate-600 dark:border-slate-600"
            >
              <td class="w-3/4 p-3 text-left">
                <div class="flex items-center gap-2">
                  <img
                    :src="
                      product.image
                        ? `${product.image}`
                        : '/storage/images/product/default.png'
                    "
                    alt=""
                    class="h-10 w-10 rounded-full object-cover object-center"
                  />
                  <h4 class="font-bold">{{ product.title }}</h4>
                </div>
              </td>
              <td class="w-1/4 p-3 text-center">{{ product.category.name }}</td>
              <td class="w-1/4 p-3 text-center">$ {{ product.price }}</td>
              <td class="w-1/4 py-3 pr-3 text-right text-indigo-500">
                <Link :href="route('product.show', product.id)">View</Link>
              </td>
              <td class="w-1/4 py-3 pr-3 text-right text-indigo-500">
                <Link :href="route('product.edit', product.id)">Edit</Link>
              </td>
              <td class="w-1/4 py-3 pr-3 text-right text-red-500">
                <Button type="button" @click="deleteList(product.id)"
                  >Delete</Button
                >
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div>
        <PaginationLinks :paginator="products" />
      </div>
    </div>
    <div v-else>You have no products!</div>
  </div>
</template>
