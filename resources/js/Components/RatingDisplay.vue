<script setup>
import { ref } from 'vue';

const props = defineProps({
  value: {
    type: Number,
    required: true,
    default: 0
  },
  maxStars: {
    type: Number,
    default: 5
  },
  readOnly: {
    type: Boolean,
    default: true // Default to read-only for display purposes
  }
});

const emit = defineEmits(['update:value']);

const setRating = (star) => {
  if (!props.readOnly) {
    emit('update:value', star);
  }
};
</script>

<style scoped>
.star-rating .filled {
  color: gold; /* Color for filled stars */
}
.star-rating span {
  cursor: pointer; /* Makes it look clickable even if read-only is true, adjust as needed */
  font-size: 1.5em;
}
</style>

<template>
  <div class="star-rating">
    <span
      v-for="star in maxStars"
      :key="star"
      :class="{ 'filled': star <= value }"
      @click="setRating(star)"
    >
      ★
    </span>
  </div>
</template>

