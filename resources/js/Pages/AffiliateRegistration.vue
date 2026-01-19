
<template>
    <div class="landing-page">
        <!-- Hero Section -->
        <header class="hero-section">
            <div class="hero-content">
                <h1 class="hero-title">アフィリエイトプログラムに参加</h1>
                <p class="hero-subtitle">あなたのスキルを活かして、新しい収益源を始めましょう</p>
            </div>
        </header>

        <!-- Features Section -->
        <section class="features-section">
            <div class="container">
                <h2 class="section-title">なぜ選ばれるのか</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">💰</div>
                        <h3>高収益</h3>
                        <p>魅力的な報酬システムで、あなたの努力が報われます</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">🚀</div>
                        <h3>簡単スタート</h3>
                        <p>登録は数分で完了。すぐに始められます</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">📈</div>
                        <h3>成長サポート</h3>
                        <p>専任チームがあなたの成功をサポートします</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Registration Form Section -->
        <section class="registration-section">
            <div class="container">
                <div class="registration-card">
                    <h2 class="form-title">今すぐ登録</h2>
                    <p class="form-subtitle">無料でアカウントを作成して、今すぐ始めましょう</p>

                    <form @submit.prevent="submitForm" class="registration-form">
            <div class="form-group">
                <label for="name">名前</label>
                <input
                    type="text"
                    id="name"
                    v-model="form.name"
                    placeholder="お名前を入力してください"
                    required
                />
            </div>

            <div class="form-group">
                <label for="email">メールアドレス</label>
                <input
                    type="email"
                    id="email"
                    v-model="form.email"
                    placeholder="メールアドレスを入力してください"
                    required
                />
                <!-- <p v-if="form.errors.email" class="text-red-500">
                    {{ form.errors.email }}
                </p> -->
            </div>

            <div class="form-group">
                <label for="password">パスワード</label>
                <input
                    type="password"
                    id="password"
                    v-model="form.password"
                    placeholder="パスワードを入力してください"
                    required
                />
            </div>

            <div class="form-group">
                <label for="password_confirmation">パスワード確認</label>
                <input
                    type="password"
                    id="password_confirmation"
                    v-model="form.password_confirmation"
                    placeholder="パスワードを確認してください"
                    required
                />
            </div>

            <div class="form-group">
                <label for="nationality">国籍</label>

                <select v-model="form.nationality" id="nationality">
                    <option disabled value="">国籍を選択してください</option>
                    <option value="Japan">日本</option>
                    <option value="Bangladesh">バングラデシュ</option>
                    <option value="India">インド</option>
                    <option value="Pakistan">パキスタン</option>
                </select>
            </div>

            <div style="display: flex; gap: 25px;" class="form-group">
                <label>性別</label>
                <label style="display: flex; margin-left: 0px;">
                    男性 <input style="margin-left: 10px;" type="radio" v-model="form.sex" value="men">
                </label>
                <label style="display: flex; margin-left: 20px;">
                    女性<input style="margin-left: 10px;" type="radio" v-model="form.sex" value="women">
                </label>
            </div>

            <div class="form-group" style="display:flex; gap:15px">
                <label>スキル</label>
                <label><input type="checkbox" v-model="form.skill" value="SSC">音楽</label>
                <label><input type="checkbox" v-model="form.skill" value="HSC">ダンス</label>
                <label><input type="checkbox" v-model="form.skill" value="Graduation">卒業</label>
            </div>

            <div class="form-group">
                <label for="phone">電話番号</label>
                <input
                    type="tel"
                    id="phone"
                    v-model="form.phone"
                    placeholder="090-1234-5678"
                    pattern="[0-9]{2,4}-[0-9]{2,4}-[0-9]{3,4}"
                />
                <small style="color: #666;">形式: 090-1234-5678</small>
            </div>

            <div class="form-group">
                <label for="prefecture">都道府県</label>
                <select v-model="form.prefecture" id="prefecture">
                    <option disabled value="">都道府県を選択してください</option>
                    <option value="Tokyo">東京</option>
                    <option value="Osaka">大阪</option>
                    <option value="Kyoto">京都</option>
                    <option value="Kanagawa">神奈川</option>
                    <option value="Aichi">愛知</option>
                    <option value="Fukuoka">福岡</option>
                </select>
            </div>

            <div class="form-group" style="display:flex; gap:15px; flex-wrap: wrap;">
                <label style="width: 100%;">興味</label>
                <label><input type="checkbox" v-model="form.interests" value="Programming">プログラミング</label>
                <label><input type="checkbox" v-model="form.interests" value="Design">デザイン</label>
                <label><input type="checkbox" v-model="form.interests" value="Marketing">マーケティング</label>
                <label><input type="checkbox" v-model="form.interests" value="Sales">営業</label>
                <label><input type="checkbox" v-model="form.interests" value="Management">マネジメント</label>
            </div>

            <div class="form-group">
                <label for="description">説明</label>
                <textarea
                    id="description"
                    v-model="form.description"
                    placeholder="説明を入力してください（最大500文字）"
                    rows="5"
                    maxlength="500"
                    style="width: 100%; padding: 8px; box-sizing: border-box; resize: vertical;"
                ></textarea>
                <small style="color: #666;">{{ form.description ? form.description.length : 0 }}/500 文字</small>
            </div>

                        <p v-if="error" class="error">{{ error }}</p>

                        <button type="submit" class="submit-button">無料で登録する</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="footer">
            <div class="container">
                <p>&copy; 2024 アフィリエイトプログラム. All rights reserved.</p>
            </div>
        </footer>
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
                phone: '',
                prefecture: '',
                interests: [],
                description: '',
                ref: this.ref || '',
            },
            error: null,
        };
    },
    methods: {
        submitForm() {
            console.log('Submitting form with data:', this.form);
            this.error = null;

            if (this.form.password !== this.form.password_confirmation) {
                this.error = 'パスワードが一致しません';
                return;
            }

            console.log('Form submitted:', this.form);

            // Example (Inertia):
            // this.$inertia.post(route('register'), this.form);
            this.$inertia.post(route('affiliateregister.store'), this.form);

        },
    },
};
</script>


<style scoped>
.landing-page {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* Hero Section */
.hero-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 80px 20px;
    text-align: center;
}

.hero-content {
    max-width: 800px;
    margin: 0 auto;
}

.hero-title {
    font-size: 3rem;
    font-weight: 700;
    margin-bottom: 20px;
    line-height: 1.2;
}

.hero-subtitle {
    font-size: 1.25rem;
    opacity: 0.9;
    margin-bottom: 0;
}

/* Features Section */
.features-section {
    padding: 80px 20px;
    background-color: #f8f9fa;
}

.section-title {
    text-align: center;
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 50px;
    color: #333;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
    margin-top: 40px;
}

.feature-card {
    background: white;
    padding: 40px 30px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 15px rgba(0, 0, 0, 0.15);
}

.feature-icon {
    font-size: 3rem;
    margin-bottom: 20px;
}

.feature-card h3 {
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 15px;
    color: #333;
}

.feature-card p {
    color: #666;
    line-height: 1.6;
}

/* Registration Section */
.registration-section {
    padding: 80px 20px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.registration-card {
    max-width: 700px;
    margin: 0 auto;
    background: white;
    border-radius: 16px;
    padding: 50px 40px;
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
}

.form-title {
    font-size: 2rem;
    font-weight: 700;
    text-align: center;
    margin-bottom: 10px;
    color: #333;
}

.form-subtitle {
    text-align: center;
    color: #666;
    margin-bottom: 40px;
    font-size: 1rem;
}

.registration-form {
    margin-top: 30px;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 8px;
    font-weight: 600;
    color: #333;
    font-size: 0.95rem;
}

input[type="text"],
input[type="email"],
input[type="password"],
input[type="tel"],
select,
textarea {
    width: 100%;
    padding: 12px 15px;
    box-sizing: border-box;
    border: 2px solid #e0e0e0;
    border-radius: 8px;
    font-size: 1rem;
    transition: border-color 0.3s ease;
}

input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #667eea;
}

textarea {
    resize: vertical;
    min-height: 120px;
    font-family: inherit;
}

small {
    display: block;
    margin-top: 5px;
    font-size: 0.85rem;
}

.submit-button {
    width: 100%;
    padding: 16px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    margin-top: 10px;
}

.submit-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

.submit-button:active {
    transform: translateY(0);
}

.error {
    color: #e74c3c;
    margin-bottom: 15px;
    font-size: 0.95rem;
    padding: 12px;
    background-color: #fee;
    border-radius: 6px;
    border-left: 4px solid #e74c3c;
}

/* Footer */
.footer {
    background-color: #2c3e50;
    color: white;
    padding: 30px 20px;
    text-align: center;
}

.footer p {
    margin: 0;
    opacity: 0.8;
}

/* Responsive Design */
@media (max-width: 768px) {
    .hero-title {
        font-size: 2rem;
    }

    .hero-subtitle {
        font-size: 1rem;
    }

    .section-title {
        font-size: 2rem;
    }

    .features-grid {
        grid-template-columns: 1fr;
    }

    .registration-card {
        padding: 30px 20px;
    }

    .form-title {
        font-size: 1.5rem;
    }
}
</style>
