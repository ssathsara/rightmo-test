<script setup>
import Container from '../../Components/Container.vue';
import Title from '../../Components/Title.vue';
import TextLink from '../../Components/TextLink.vue';
import InputField from '../../Components/InputField.vue';
import PrimaryBtn from '../../Components/PrimaryBtn.vue';
import { useForm } from '@inertiajs/vue3';
import ErrorMessages from '../../Components/ErrorMessages.vue';

const form = useForm({
    name:"",
    email:"",
    password:"",
    password_confirmation:"",
});

const submit= () => {
    form.post(route('register'),{
        onFinish :() => form.reset('password','password_confirmation')
    })
}

</script>

<template>
        <Head title=" - Register"/>

    <Container class="w-1/2">
        <div class="mb-8 text-center">
            <Title>Register a New Account</Title>
            <p>Already have an account? <TextLink routeName="login" label="Login"></TextLink>
            </p>
        </div>
        <!-- Error Messages -->

        <ErrorMessages :errors="form.errors"/>
        <form class="space-y-6" @submit.prevent="submit">
            <InputField label="Name" v-model="form.name" icon="id-badge"/>
            <InputField label="Email" v-model="form.email" type="email" icon="at"/>
            <InputField label="Password" v-model="form.password" type="password" icon="key"/>
            <InputField label="Confirm Password" v-model="form.password_confirmation" type="password" icon="key"/>

            <p class="text-slate-500 text-sm dark:text-slate-400">
                By creating an account, you agree to our Terms of Service and Privacy Policy.
            </p>

            <PrimaryBtn :disabled="form.processing">Register</PrimaryBtn>

        </form>
    </Container>
</template> 