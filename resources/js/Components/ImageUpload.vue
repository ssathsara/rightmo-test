<script setup>
import { ref } from "vue";

const emit = defineEmits(["image"]);

const props = defineProps({
  productImage: String,
});

const currentImage = props.productImage
  ? `${props.productImage}`
  : null;

const preview = ref(currentImage);
const oversizedImge = ref(false);


const imageSeleted = (e) => {
  preview.value = URL.createObjectURL(e.target.files[0]);
  emit("image", e.target.files[0]);
};


</script>

<template>
  <div>
    <span
      class="block text-sm font-medium text-slate-700 dark:text-slate-300"
    >Image
    </span>

    <label
      for="image"
      class="block rounded-md mt-1 bg-slate-300 h-[140px] overflow-hidden cursor-pointer border-slate-300 border relative"
    >
      <img
        :src="preview ?? '/storage/images/listing/default.png'"
        alt=""
        class="object-cover object-center h-full w-full"
      />

      <button
        type="button"
      
        class="absolute top-2 right-2 bg-white/75 w-8 h-8 rounded-full grid place-items-center text-slate-700"
      >
        <i class="fa-solid fa-rotate-left"></i>
      </button>
    </label>

    <input @input="imageSeleted" type="file" name="image" id="image" hidden />
  </div>
</template>