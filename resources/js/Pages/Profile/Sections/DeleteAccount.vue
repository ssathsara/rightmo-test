<script setup>
import { useForm } from "@inertiajs/vue3";
import Container from "../../../Components/Container.vue";
import Title from "../../../Components/Title.vue";
import InputField from "../../../Components/InputField.vue";
import PrimaryBtn from "../../../Components/PrimaryBtn.vue";
import ErrorMessages from "../../../Components/ErrorMessages.vue";
import { ref } from "vue";

const showConfirmPassword = ref(false);

const form = useForm({
  password: "",
});

const submit = () => {
  form.delete(route("profile.destroy"), {
    onSuccess: () => form.reset(),
    onError: () => form.reset(),
    preserveScroll: true,
  });
};
</script>

<template>
  <Container class="mb-6">
    <Title>Delete Account</Title>
    <p>
      Once your account is deleted, all of its resources data will be
      permanently deleted. This action cannot be undone.
    </p>

    <ErrorMessages :errors="form.errors"></ErrorMessages>
    <div v-if="showConfirmPassword">
      <form @submit.prevent="submit" class="flex items-end gap-4">
        <InputField
          label="Confirm Password"
          v-model="form.password"
          type="password"
          icon="key"
          class="w-1/2"
        />
        <p v-if="form.recentlySuccessful" class="text-green-500 font-medium">
          Saved!
        </p>
        <PrimaryBtn :disabled="form.processing">Confirm</PrimaryBtn>
        <button
          @click="showConfirmPassword = false"
          class="text-indigo-500 font-medium underline dark:text-indigo-400"
        >
          Cancel
        </button>
      </form>
    </div>

    <button
      v-if="!showConfirmPassword"
      @click="showConfirmPassword = true"
      class="px-6 py-2 rounded-lg bg-red-500 text-white"
    >
      <i class="fa-solid fa-triangle-exclamation mr-2"></i>
      Delete Account
    </button>
  </Container>
</template>