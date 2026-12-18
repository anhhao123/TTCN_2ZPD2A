<template>
  <div class="page-container">
    <header class="page-header">
      <div>
        <h2>Danh Sách Câu Lạc Bộ</h2>
        <p>Khám phá và tham gia các câu lạc bộ sinh viên</p>
      </div>
      <div class="header-actions">
        <button class="btn-secondary" @click="goToDashboard">← Quay lại Dashboard</button>
      </div>
    </header>

    <div v-if="message" class="alert success">{{ message }}</div>
    <div v-if="errorMessage" class="alert error">{{ errorMessage }}</div>

    <div v-if="loading" class="loading-text">Đang tải danh sách câu lạc bộ...</div>

    <div v-else-if="clubs.length === 0" class="empty-state">
      Hiện chưa có câu lạc bộ nào.
    </div>

    <div v-else class="club-grid">
      <div v-for="club in clubs" :key="club.id" class="club-card">
        <div class="club-card-body">
          <h3>{{ club.name || club.club_name }}</h3>
          <p class="club-desc">{{ club.description || 'Chưa có mô tả chi tiết.' }}</p>
        </div>
        <div class="club-card-footer">
          <button class="btn-join" @click="joinClub(club.id)">Tham gia CLB</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api.js'

const router = useRouter()
const clubs = ref([])
const loading = ref(true)
const message = ref('')
const errorMessage = ref('')

const fetchClubs = async () => {
  loading.value = true
  errorMessage.value = ''
  try {
    const response = await api.get('/clubs')
    clubs.value = Array.isArray(response.data) ? response.data : (response.data.data || [])
  } catch (error) {
    errorMessage.value = 'Không thể tải danh sách câu lạc bộ.'
    console.error(error)
  } finally {
    loading.value = false
  }
}

const joinClub = async (clubId) => {
  message.value = ''
  errorMessage.value = ''
  try {
    const response = await api.post(`/clubs/${clubId}/join`)
    message.value = response.data.message || 'Gửi yêu cầu tham gia câu lạc bộ thành công!'
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể tham gia câu lạc bộ này.'
    console.error(error)
  }
}

const goToDashboard = () => {
  router.push('/dashboard')
}

onMounted(() => {
  fetchClubs()
})
</script>

<style scoped>
.page-container {
  width: 100%;
  max-width: 1000px;
  min-height: 100vh;
  margin: 0 auto;
  padding: 24px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.page-header {
  background: #ffffff;
  padding: 20px 24px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.page-header h2 {
  font-size: 20px;
  color: #0d1b2a;
  margin: 0 0 4px 0;
}

.page-header p {
  font-size: 13px;
  color: #718096;
  margin: 0;
}

.btn-secondary {
  background-color: #edf2f7;
  color: #2d3748;
  border: none;
  padding: 10px 16px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.btn-secondary:hover {
  background-color: #e2e8f0;
}

.alert {
  padding: 12px 16px;
  border-radius: 8px;
  margin-bottom: 16px;
  font-size: 14px;
}

.alert.success {
  background-color: #e6fffa;
  color: #234e52;
  border: 1px solid #b2f5ea;
}

.alert.error {
  background-color: #fff5f5;
  color: #c53030;
  border: 1px solid #feb2b2;
}

.loading-text,
.empty-state {
  text-align: center;
  color: #718096;
  background: #ffffff;
  padding: 40px;
  border-radius: 12px;
}

.club-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
  gap: 20px;
}

.club-card {
  background: #ffffff;
  border-radius: 12px;
  padding: 20px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

.club-card h3 {
  font-size: 17px;
  color: #0d1b2a;
  margin: 0 0 8px 0;
}

.club-desc {
  font-size: 14px;
  color: #4a5568;
  line-height: 1.5;
  margin: 0 0 16px 0;
}

.btn-join {
  width: 100%;
  background-color: #0d1b2a;
  color: #ffffff;
  border: none;
  padding: 10px;
  border-radius: 8px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
}

.btn-join:hover {
  background-color: #1a2e40;
}
</style>