<script setup>
import Card from "../Components/Card.vue";
import PaginationLinks from "../Components/PaginationLinks.vue";
import InputField from "../Components/InputField.vue";
import Title from "../Components/Title.vue";
import { router, useForm } from "@inertiajs/vue3";

const props = defineProps({
  apiData: {
    type: [Object, Array],
    required: true,
  },
});
</script>

<template>
  <Head title="- Products"></Head>
  <div>
    <div class="mb-8 text-center">
        <Title>Products</Title>
    </div>
    <div v-if="props.apiData.error" class="error">
      {{ props.apiData.error }}
    </div>
    <div v-else>
        <!-- <pre>{{ props.apiData }}</pre> -->
      <!-- Display product data  -->
      <div v-if="Object.keys(props.apiData).length">
        <div class="grid grid-cols-3 gap-4">
          <div v-for="product in props.apiData" :key="product.id">
            <Card :product="product" />
          </div>
        </div>

        <!-- <div class="mt-8">
          <PaginationLinks :paginator="apiData" />
        </div> -->
      </div>
    </div>
  </div>
</template>