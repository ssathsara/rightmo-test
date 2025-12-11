<script setup>
import Container from '../../Components/Container.vue';
import Title from '../../Components/Title.vue';
import TextLink from '../../Components/TextLink.vue';
import InputField from '../../Components/InputField.vue';
import PrimaryBtn from '../../Components/PrimaryBtn.vue';
import { useForm } from '@inertiajs/vue3';
import ErrorMessages from '../../Components/ErrorMessages.vue';
import CheckBox from '../../Components/CheckBox.vue';

const form = useForm({
    email:"",
    password:"",
});

const submit= () => {
    form.post(route('login'),{
        onFinish :() => form.reset('password')
    })
}

</script>

<template>
    <Head title=" - Login"/>

    <Container class="w-1/2">
        <div class="mb-8 text-center">
            <Title>Login to your Account</Title>
            <p>Need an account? <TextLink routeName="register" label="register"></TextLink>
            </p>
        </div>
        <!-- Error Messages -->

        <ErrorMessages :errors="form.errors"/>
        <form class="space-y-6" @submit.prevent="submit">
            <InputField label="Email" v-model="form.email" type="email" icon="at"/>
            <InputField label="Password" v-model="form.password" type="password" icon="key"/>

            <div class="flex items-center justify-between">
                <CheckBox name="remember" v-model="form.remember">Remember Me</CheckBox>

                <TextLink routeName="home" label="Forgot Password" />
            </div>
            <PrimaryBtn :disabled="form.processing">Login</PrimaryBtn>

        </form>
    </Container>
</template> 