<script setup>
import Container from "../../Components/Container.vue";
import { router, Head } from "@inertiajs/vue3";
import RatingDisplay from '../../Components/RatingDisplay.vue';

const props = defineProps({
  product: Object,
  category: Object,
});
</script>

<template>
  <Head title="- Show product" />

  <Container class="flex gap-4">
    <div class="w-1/4 rounded-md overflow-hidden">
      <img
        class="w-full h-full object-cover object-center"
        :src="
          props.product.image
            ? `${props.product.image}`
            : '/storage/images/product/default.png'
        "
        alt="product image"
      />
    </div>

    <div class="w-3/4">
        <!-- Edit and Delete button -->
          <div class="pl-4 flex items-center gap-4">
            <Link
              :href="route('product.edit', props.product.id)"
              class="bg-green-500 rounded-md text-white px-6 py-2 hover:outline outline-green-500 outline-offset-2"
            >
              Edit
            </Link>

            <button
              @click="deleteProduct"
              class="bg-red-500 rounded-md text-white px-6 py-2 hover:outline outline-red-500 outline-offset-2"
            >
              Delete
            </button>
          </div>
      <h2 class="text-2xl font-bold mb-2">{{ props.product.title }}</h2>
      <p class="text-slate-600 mb-4">{{ props.product.description }}</p>

      <div class="bg-transparent bg-green-300 ">
          <span class="font-bold">Price:</span>
          $ {{ props.product.price }}
        </div>

      <div class="mt-2 flex items-center gap-2">
        <span class="font-bold">Category:</span>
        <span>{{ props.category.name }}</span>
      </div>

      <RatingDisplay :value="currentRating" :read-only="true" />
       <p>Current rating: {{ props.product.rate }} out of 5</p>
    </div>
  </Container>
</template>
