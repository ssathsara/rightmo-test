<script setup>
import UpdateInfo from './Sections/UpdateInfo.vue';
import UpdatePassword from './Sections/UpdatePassword.vue';
import DeleteAccount from './Sections/DeleteAccount.vue';

defineProps({
    user:Object
})
</script>

<template>
    <Head title = " - Profile"></Head>
    <UpdateInfo :user="user" />
    <UpdatePassword />
    <DeleteAccount/>
</template>