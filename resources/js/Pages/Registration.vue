
<template>
    <div class="registration-page">
        <h1>Register</h1>

        <form @submit.prevent="submitForm">
            <div class="form-group">
                <label for="name">Name</label>
                <input
                    type="text"
                    id="name"
                    v-model="form.name"
                    placeholder="Enter your name"
                    required
                />
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input
                    type="email"
                    id="email"
                    v-model="form.email"
                    placeholder="Enter your email"
                    required
                />
                <!-- <p v-if="form.errors.email" class="text-red-500">
                    {{ form.errors.email }}
                </p> -->
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input
                    type="password"
                    id="password"
                    v-model="form.password"
                    placeholder="Enter your password"
                    required
                />
            </div>

            <div class="form-group">
                <label for="password_confirmation">Confirm Password</label>
                <input
                    type="password"
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    placeholder="Confirm your password"
                    required
                />
            </div>

            <div class="form-group">
                <label for="nationality">Nationality</label>

                <select v-model="form.nationality" id="nationality">
                    <option disabled value="">Select nationality</option>
                    <option value="Japan">Japan</option>
                    <option value="Bangladesh">Bangladesh</option>
                    <option value="India">India</option>
                    <option value="Pakistan">Pakistan</option>
                </select>
            </div>

            <div style="display: flex; gap: 25px;" class="form-group">
                <label>Sex</label>
                <label style="display: flex; margin-left: 0px;">
                    Men <input style="margin-left: 10px;" type="radio" v-model="form.sex" value="men">
                </label>
                <label style="display: flex; margin-left: 20px;">
                    Women<input style="margin-left: 10px;" type="radio" v-model="form.sex" value="women">
                </label>
            </div>

            <div class="form-group" style="display:flex; gap:15px">
                <label>Skill</label>
                <label><input type="checkbox" v-model="form.skill" value="SSC">SSC</label>
                <label><input type="checkbox" v-model="form.skill" value="HSC">HSC</label>
                <label><input type="checkbox" v-model="form.skill" value="Graduation">Graduation</label>
            </div>

            <p v-if="error" class="error">{{ error }}</p>

            <button type="submit">Register</button>
        </form>
    </div>
</template>


<script>
export default {
    data() {
        return {
            form: {
                name: '',
                email: '',
                password: '',
                password_confirmation: '',
                nationality: '',
                sex: '',
                skill: [],
            },
            error: null,
        };
    },
    methods: {
        submitForm() {
            console.log('Submitting form with data:', this.form);
            this.error = null;

            if (this.form.password !== this.form.password_confirmation) {
                this.error = 'Passwords do not match';
                return;
            }

            console.log('Form submitted:', this.form);

            // Example (Inertia):
            // this.$inertia.post(route('register'), this.form);
            this.$inertia.post(route('registration.store'), this.form);

        },
    },
};
</script>


<style scoped>
.registration-page {
    max-width: 600px;
    margin: 0 auto;
    padding: 20px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #f9f9f9;
}

.form-group {
    margin-bottom: 15px;
}

label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
}

input {
    width: 100%;
    padding: 8px;
    box-sizing: border-box;
}

button {
    width: 100%;
    padding: 10px;
    background-color: #007bff;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

button:hover {
    background-color: #0056b3;
}

.error {
    color: red;
    margin-bottom: 10px;
    font-size: 14px;
}
</style>
