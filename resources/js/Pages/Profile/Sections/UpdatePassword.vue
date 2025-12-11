<script setup>
import { useForm } from "@inertiajs/vue3";
import Container from "../../../Components/Container.vue";
import Title from "../../../Components/Title.vue";
import InputField from "../../../Components/InputField.vue";
import PrimaryBtn from "../../../Components/PrimaryBtn.vue";
import ErrorMessages from "../../../Components/ErrorMessages.vue";

const form = useForm({
  current_password: "",
  password: "",
  password_confirmation: "",
});

const submit=() => {
    form.put(route("profile.password"),{
        onFinish:() => form.reset(),
        preserveScroll:true
    })
};
</script>

<template>
  <Container class="mb-6">
    <div class="mb-6">
      <Title>Update Password</Title>
      <p>Ensure your are using a long, random password to stay secure.</p>

      <ErrorMessages :errors="form.errors"></ErrorMessages>

      <form
        @submit.prevent="submit"
        class="space-y-6"
      >
        <InputField
          label="Current Password"
          v-model="form.current_password"
          type="password"
          icon="key"
          class="w-1/2"
        />

        <InputField
          label="New Password"
          v-model="form.password"
          type="password"
          icon="key"
          class="w-1/2"
        />

        <InputField
          label="Confirm New Password"
          v-model="form.password_confirmation"
          type="password"
          icon="key"
          class="w-1/2"
        />
        <p v-if="form.recentlySuccessful" class="text-green-500 font-medium">Saved!</p>
        <PrimaryBtn :disabled="form.processing">Save</PrimaryBtn>
      </form>
    </div>
  </Container>
</template>