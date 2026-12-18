<template>
  <div class="login-container">
    <div class="login-card">
      <div class="login-header">
        <div class="logo-icon">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h2>Hệ Thống Quản Lý CLB</h2>
        <p>Vui lòng đăng nhập để tiếp tục</p>
      </div>

      <form class="login-form" @submit.prevent="handleLogin">
        <div class="input-group">
          <label>Tài khoản</label>
          <div class="input-wrapper">
            <i class="fas fa-user"></i>
            <input
              type="text"
              v-model="username"
              required
              placeholder="Nhập tên đăng nhập..."
            />
          </div>
        </div>

        <div class="input-group">
          <div class="label-row">
            <label>Mật khẩu</label>
            <a href="#" class="forgot-password">Quên mật khẩu?</a>
          </div>
          <div class="input-wrapper">
            <i class="fas fa-lock"></i>
            <input
              type="password"
              v-model="password"
              required
              placeholder="Nhập mật khẩu..."
            />
          </div>
        </div>

        <div class="form-options">
          <label class="checkbox-container">
            Ghi nhớ đăng nhập
            <input type="checkbox" />
            <span class="checkmark"></span>
          </label>
        </div>

        <button type="button" class="btn-submit" @click="handleLogin">Đăng Nhập</button>
      </form>

      <p v-if="errorMessage" class="error-message">{{ errorMessage }}</p>
    </div>

    <div class="login-footer">
      <p>© 2026 Trường Đại học Công nghệ Sài Gòn (STU)<br>Phát triển bởi Đồ án Hệ thống Quản lý Câu lạc bộ</p>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api.js'

const router = useRouter()
const username = ref('')
const password = ref('')
const errorMessage = ref('')

const handleLogin = async () => {
  errorMessage.value = ''
  console.log('1. Đã bấm Đăng nhập:', username.value)

  try {
    const response = await api.post('/login', {
      username: username.value,
      password: password.value
    })
    console.log('2. API trả về:', response.data)

    const user = response.data?.user
    const token = response.data?.access_token

    if (!token || !user) {
      errorMessage.value = 'Phản hồi từ server không hợp lệ!'
      return
    }

    localStorage.setItem('auth_token', token)
    localStorage.setItem('user', JSON.stringify(user))

if (user.role === 'Manager') {
      window.location.href = '/ctsv'
    } else if (user.role === 'ClubBoard') {
      window.location.href = '/club-board'
    } else {
      window.location.href = '/student'
    }
  } catch (error) {
    console.error('3. Lỗi đăng nhập:', error)
    errorMessage.value = error.response?.data?.message || 'Sai tài khoản hoặc mật khẩu!'
  }
}
</script>

<style scoped>
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.login-container {
  width: 100%;
  max-width: 420px;
  margin: 0;
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.login-card {
  background: white;
  border-radius: 16px;
  padding: 40px 30px;
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
}

.login-header {
  text-align: center;
  margin-bottom: 35px;
}

.logo-icon {
  background-color: #00b4d8;
  color: white;
  width: 50px;
  height: 50px;
  border-radius: 12px;
  font-size: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin: 0 auto 15px auto;
}

.login-header h2 {
  font-size: 22px;
  color: #0d1b2a;
  font-weight: 700;
  margin-bottom: 6px;
}

.login-header p {
  font-size: 13px;
  color: #718096;
}

.login-form {
  display: flex;
  flex-direction: column;
  gap: 20px;
}

.input-group {
  display: flex;
  flex-direction: column;
  gap: 8px;
}

.input-group label {
  font-size: 13px;
  font-weight: 600;
  color: #4a5568;
}

.label-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.forgot-password {
  font-size: 12px;
  color: #3182ce;
  text-decoration: none;
}

.forgot-password:hover {
  text-decoration: underline;
}

.input-wrapper {
  position: relative;
  display: flex;
  align-items: center;
}

.input-wrapper i {
  position: absolute;
  left: 15px;
  color: #a0aec0;
  font-size: 14px;
}

.input-wrapper input {
  width: 100%;
  padding: 12px 15px 12px 42px;
  border: 1px solid #e2e8f0;
  border-radius: 8px;
  font-size: 14px;
  color: #2d3748;
  outline: none;
  transition: 0.2s;
}

.input-wrapper input:focus {
  border-color: #3182ce;
  box-shadow: 0 0 0 3px rgba(49, 130, 206, 0.1);
}

.form-options {
  display: flex;
  align-items: center;
}

.checkbox-container {
  display: flex;
  align-items: center;
  position: relative;
  padding-left: 25px;
  cursor: pointer;
  font-size: 13px;
  color: #718096;
  user-select: none;
}

.checkbox-container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
  height: 0;
  width: 0;
}

.checkmark {
  position: absolute;
  top: 1px;
  left: 0;
  height: 16px;
  width: 16px;
  background-color: #fff;
  border: 1px solid #cbd5e0;
  border-radius: 4px;
}

.checkbox-container:hover input ~ .checkmark {
  border-color: #a0aec0;
}

.checkbox-container input:checked ~ .checkmark {
  background-color: #3182ce;
  border-color: #3182ce;
}

.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

.checkbox-container input:checked ~ .checkmark:after {
  display: block;
}

.checkbox-container .checkmark:after {
  left: 5px;
  top: 2px;
  width: 4px;
  height: 8px;
  border: solid white;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

.btn-submit {
  background-color: #0d1b2a;
  color: white;
  padding: 12px;
  border: none;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: 0.2s;
  margin-top: 5px;
}

.btn-submit:hover {
  background-color: #1a2e40;
}

.login-footer {
  text-align: center;
  font-size: 11px;
  color: #a0aec0;
  line-height: 1.5;
}

.error-message {
  color: #e53e3e;
  font-size: 13px;
  text-align: center;
  margin-top: 15px;
}
</style>