<script setup>
import Title from "../../Components/Title.vue";
import TextLink from "../../Components/TextLink.vue";
import InputField from "../../Components/InputField.vue";
import PrimaryBtn from "../../Components/PrimaryBtn.vue";
import { useForm } from "@inertiajs/vue3";
import ErrorMessages from "../../Components/ErrorMessages.vue";
import TextArea from "../../Components/TextArea.vue";
import ImageUpload from "../../Components/ImageUpload.vue";

const props = defineProps({
  product: Object,
  category: Object,
});

const form = useForm({
  title: props.product.title,
  description: props.product.description,
  price: props.product.price,
  category: props.category.name,
  image: props.product.image,
  count: props.product.count,
  _method: "PUT",
});
</script>

<template>
  <Head title="- Edit product"></Head>

  <Container>
    <div class="mb-6">
      <Title>Edit a New product</Title>
    </div>
    <ErrorMessages :errors="form.errors"></ErrorMessages>
    <form
      @submit.prevent="form.post(route('product.update', product.id))"
      class="grid grid-cols-2 gap-6"
    >
      <div class="space-y-6">
        <InputField
          label="Title"
          icon="heading"
          placeholder="My new product"
          v-model="form.title"
        />

        <InputField
          label="Price"
          icon="tags"
          placeholder=""
          v-model="form.price"
        />

        <TextArea
          label="Description"
          icon="newspaper"
          placeholder="This is my product description"
          v-model="form.description"
        />

        <InputField
          label="Count"
          icon="calculator"
          placeholder=""
          v-model="form.count"
        />
      </div>
      <div class="space-y-6">
        <InputField
          label="Category"
          icon="list"
          placeholder=""
          v-model="form.category"
        />

        <InputField
          label="Image Link"
          icon="up-right-from-square"
          placeholder="https://exapmle.com"
          v-model="form.image"
        />

        <ImageUpload
          @image="(e) => (form.image = e)"
          :productImage="props.product.image"
        />
      </div>

      <div><PrimaryBtn :disabled="form.processing">Update</PrimaryBtn></div>
    </form>
  </Container>
</template>