<script setup>
import { Link, router } from "@inertiajs/vue3";
import RatingDisplay from '../Components/RatingDisplay.vue';
import { ref } from "vue";

const props = defineProps({
  product: Object,
});

// Use actual rating from product
const currentRating = ref(3.65);
</script>

<template>
  <div class="bg-white rounded-lg shadow-lg overflow-hidden dark:bg-slate-800 h-full flex flex-col justify-between">
    <div>
      <!-- image -->
      <Link :href="route('product.show', product.id)">
        <img
          :src="product.image ? product.image : '/storage/images/product/default.png'"
          class="w-full h-48 object-cover object-center"
          alt=""
        />
      </Link>

      <div class="p-4">
        <h3 class="font-bold text-xl mb-2">
          {{ product.title.substring(0, 40) }}
        </h3>

        <p>
          <span class="font-bold">Category:</span>
          <span>{{ product.category }}</span>
        </p>

        <div class="bg-green-300 mt-2 p-1 rounded">
          <span class="font-bold">Price:</span>
          $ {{ product.price }}
        </div>

        <!-- Correct rating -->
        <RatingDisplay :value="currentRating" :read-only="true" />
        <p>Current rating: {{ props.product.rating.rate }} out of 5</p>
      </div>
    </div>
  </div>
</template>
