<template>
    <div class="container">

        <h2>Software Download</h2>

        <div class="card">

            <label>Current Software Version</label>
            <input v-model="version" placeholder="e.g. v3.3.5" />

            <label>Hardware Version</label>
            <input v-model="hwVersion" placeholder="e.g. CPAA_2022.10.10" />

            <button @click="submit" :disabled="loading">
                {{ loading ? 'Checking...' : 'Check for Updates' }}
            </button>

            <!-- ERRORS -->
            <div v-if="error" class="error">
                ⚠ {{ error }}
            </div>

            <!-- SUCCESS -->
            <div v-if="response" class="result">
                <p>{{ response.msg }}</p>

                <div v-if="response.link">
                    <a :href="response.link" class="btn">Download Firmware</a>
                </div>

                <div v-if="response.st">
                    <a :href="response.st">Download ST Package</a>
                </div>

                <div v-if="response.gd">
                    <a :href="response.gd">Download GD Package</a>
                </div>
            </div>

        </div>
    </div>
</template>

<script>
import axios from 'axios';

export default {
    data() {
        return {
            version: '',
            hwVersion: '',
            response: null,
            error: '',
            loading: false
        }
    },
    methods: {
        validate() {
            if (!this.version) return "Software version required";
            if (!this.hwVersion) return "Hardware version required";

            if (this.version.length < 3) return "Invalid version format";

            return null;
        },

        async submit() {
            this.error = '';
            this.response = null;

            const validationError = this.validate();
            if (validationError) {
                this.error = validationError;
                return;
            }

            this.loading = true;

            try {
                const res = await axios.post('/api/software/version', {
                    version: this.version,
                    hwVersion: this.hwVersion
                });

                if (!res.data.versionExist) {
                    this.error = res.data.msg;
                } else {
                    this.response = res.data;
                }

            } catch (e) {
                this.error = "Server error. Please try again.";
            }

            this.loading = false;
        }
    }
}
</script>

<style>
.container {
    max-width: 500px;
    margin: auto;
    padding: 20px;
}

.card {
    background: #fff;
    padding: 20px;
    border-radius: 8px;
}

input {
    width: 100%;
    margin-bottom: 10px;
    padding: 8px;
}

button {
    width: 100%;
    padding: 10px;
}

.error {
    color: red;
    margin-top: 10px;
}

.result {
    margin-top: 15px;
}

.btn {
    display: block;
    margin-top: 10px;
}
</style>