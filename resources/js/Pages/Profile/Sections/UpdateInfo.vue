<script setup>
import { useForm } from "@inertiajs/vue3";
import Container from "../../../Components/Container.vue";
import Title from "../../../Components/Title.vue";
import InputField from "../../../Components/InputField.vue";
import PrimaryBtn from "../../../Components/PrimaryBtn.vue";
import ErrorMessages from "../../../Components/ErrorMessages.vue";


const props = defineProps({
  user: Object,
});
const form = useForm({
  name: props.user.name,
  email:  props.user.email,
});
</script>

<template>
  <Container class="mb-6">
    <div class="mb-6">
      <Title>Update Information</Title>
      <p>Update your account's profile information and email address.</p>
        <ErrorMessages :errors="form.errors"></ErrorMessages>
      <form @submit.prevent="form.patch(route('profile.info'))" class="space-y-6">
        <InputField
          label="Name"
          v-model="form.name"
          icon="id-badge"
          class="w-1/2"
        />
        <InputField
          label="Email"
          v-model="form.email"
          icon="at"
          class="w-1/2"
        />

        <!-- <div>
                    <p>Your email address is unverified</p>
                </div> -->

        <PrimaryBtn :disabled="form.processing">Save</PrimaryBtn>
      </form>
    </div>
  </Container>
</template>