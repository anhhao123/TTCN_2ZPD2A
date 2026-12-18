<template>
  <div class="student-layout">
    <header class="topbar">
      <div class="brand">
        <span class="brand-dot"></span>
        <div>
          <div class="brand-title">Câu lạc bộ</div>
          <div class="brand-sub">Hệ thống Quản lý CLB & ĐRL Sinh viên</div>
        </div>
      </div>

      <div class="user-area">
        <div class="user-meta">
          <div class="user-name">{{ user?.full_name || 'Sinh viên' }}</div>
          <div class="user-id">MSSV: {{ user?.username || '---' }}</div>
        </div>
        <div class="avatar" @click="handleLogout" title="Bấm để đăng xuất">
          {{ avatarLetter }}
        </div>
      </div>
    </header>

    <main class="main-container">
      <section class="stats-grid">
        <div class="stat-card role-card">
          <div class="stat-label">VAI TRÒ HIỆN TẠI</div>
          <div class="role-value">{{ roleLabel }}</div>
        </div>

        <div class="stat-card info-card">
          <div class="stat-icon icon-blue"></div>
          <div>
            <div class="stat-label">CLB THAM GIA</div>
            <div class="stat-text">{{ joinedClubsText }}</div>
          </div>
        </div>

        <div class="stat-card info-card">
          <div class="stat-icon icon-green"></div>
          <div>
            <div class="stat-label">ĐRL TÍCH LŨY ({{ currentSemester }})</div>
            <div class="stat-score-row">
              <span class="stat-number">{{ totalPoints }}</span>
              <span class="badge-rank">{{ rankLabel }}</span>
            </div>
          </div>
        </div>

        <div class="stat-card info-card">
          <div class="stat-icon icon-orange"></div>
          <div>
            <div class="stat-label">SỰ KIỆN ĐÃ ĐĂNG KÝ</div>
            <div class="stat-score-row">
              <span class="stat-number">{{ registeredCount }}</span>
              <span class="stat-sub">Hoạt động</span>
            </div>
          </div>
        </div>
      </section>

      <section class="content-grid">
        <aside class="sidebar-card">
          <button
            class="nav-item"
            :class="{ active: activeTab === 'events' }"
            @click="activeTab = 'events'"
          >
            Sự kiện & Hoạt động
          </button>
          <button
            class="nav-item"
            :class="{ active: activeTab === 'clubs' }"
            @click="activeTab = 'clubs'"
          >
            Câu lạc bộ (CLB)
          </button>
          <button
            class="nav-item"
            :class="{ active: activeTab === 'points' }"
            @click="activeTab = 'points'"
          >
            Điểm Rèn Luyện (ĐRL)
          </button>
          <button class="nav-item logout-item" @click="handleLogout">
            Đăng xuất
          </button>
        </aside>

        <div class="panel-card">
          <div v-if="noticeMessage" class="alert success">{{ noticeMessage }}</div>
          <div v-if="errorMessage" class="alert error">{{ errorMessage }}</div>

          <template v-if="activeTab === 'events'">
            <div class="panel-header">
              <div>
                <h2>Sự kiện & Hoạt động Ngoại khóa</h2>
                <p>Danh sách sự kiện đã duyệt từ các câu lạc bộ STU.</p>
              </div>
              <div class="filter-box">
                <label>Lọc tiêu chí:</label>
                <select v-model="selectedCategory">
                  <option value="all">Tất cả tiêu chí</option>
                  <option v-for="cat in categories" :key="cat" :value="cat">
                    {{ cat }}
                  </option>
                </select>
              </div>
            </div>

            <div v-if="loading" class="empty-state">Đang tải dữ liệu...</div>
            <div v-else-if="filteredEvents.length === 0" class="empty-state">
              Chưa có sự kiện nào.
            </div>
            <div v-else class="event-list">
              <div v-for="event in filteredEvents" :key="event.id" class="event-item">
                <div class="event-info">
                  <div class="event-meta-top">
                    <span class="point-badge">+{{ event.points }} ĐRL</span>
                    <span class="event-category">{{ event.criteria_category || 'Hoạt động CLB' }}</span>
                    <span v-if="event.approval_status" class="status-tag">
                      {{ event.approval_status }}
                    </span>
                  </div>
                  <h3 class="event-title">{{ event.event_name }}</h3>
                  <p class="event-desc">{{ event.description }}</p>
                  <div class="event-meta-bottom">
                    <span>{{ formatDateTime(event.start_time) }}</span>
                    <span>Địa điểm: {{ event.location || 'Chưa cập nhật' }}</span>
                  </div>
                </div>

                <div class="event-actions-col">
                  <template v-if="event.registered">
                    <span v-if="event.registration_status === 'đã duyệt'" class="status-tag">
                      Đã duyệt
                    </span>
                    <span v-else-if="event.registration_status === 'từ chối'" class="status-tag-red">
                      Từ chối
                    </span>
                    <span v-else class="point-badge">
                      Chờ duyệt
                    </span>

                    <div v-if="event.registration_status === 'đã duyệt'" class="checkin-box">
                      <input
                        v-model="checkinCodes[event.id]"
                        type="text"
                        placeholder="Nhập mã điểm danh..."
                        class="checkin-input"
                      />
                      <button class="btn-dark" @click="submitCheckin(event.id)">
                        Điểm danh
                      </button>
                    </div>
                  </template>
                  <template v-else>
                    <button class="btn-primary" @click="registerEvent(event)">Đăng ký ngay</button>
                  </template>
                </div>
              </div>
            </div>
          </template>

          <template v-else-if="activeTab === 'clubs'">
            <div class="panel-header">
              <div>
                <h2>Danh sách Câu lạc bộ STU</h2>
                <p>Xem thông tin và gửi yêu cầu tham gia câu lạc bộ.</p>
              </div>
            </div>

            <div v-if="loading" class="empty-state">Đang tải danh sách CLB...</div>
            <div v-else-if="clubs.length === 0" class="empty-state">
              Chưa có câu lạc bộ nào.
            </div>
            <div v-else class="club-list">
              <div v-for="club in clubs" :key="club.id" class="event-item">
                <div class="event-info">
                  <div class="event-meta-top">
                    <span class="point-badge">{{ club.status || 'Active' }}</span>
                    <span class="event-category" v-if="club.established_date">
                      Thành lập: {{ club.established_date }}
                    </span>
                  </div>
                  <h3 class="event-title">{{ club.club_name }}</h3>
                  <p class="event-desc">{{ club.description }}</p>
                </div>
                <div class="event-actions">
                  <span v-if="club.join_status === 'đã duyệt'" class="status-tag">Đã tham gia</span>
                  <span v-else-if="club.join_status === 'chờ duyệt'" class="point-badge">Chờ duyệt</span>
                  <button v-else class="btn-primary" @click="joinClub(club.id)">Tham gia CLB</button>
                </div>
              </div>
            </div>
          </template>

          <template v-else-if="activeTab === 'points'">
            <div class="panel-header">
              <div>
                <h2>Bảng Điểm Rèn Luyện (ĐRL)</h2>
                <p>Lịch sử cộng điểm rèn luyện theo học kỳ {{ currentSemester }}.</p>
              </div>
            </div>

            <div v-if="loading" class="empty-state">Đang tải điểm rèn luyện...</div>
            <div v-else-if="activityPoints.length === 0" class="empty-state">
              Chưa có bản ghi điểm rèn luyện nào.
            </div>
            <div v-else class="points-summary">
              <div v-for="item in activityPoints" :key="item.id" class="event-item">
                <div class="event-info">
                  <h3 class="event-title">
                    {{ item.event?.event_name || `Sự kiện #${item.event_id}` }}
                  </h3>
                  <div class="event-meta-bottom">
                    <span>Học kỳ: {{ item.semester }}</span>
                  </div>
                </div>
                <span class="point-badge">+{{ item.points_earned || item.points || 0 }} ĐRL</span>
              </div>
            </div>
          </template>
        </div>
      </section>
    </main>

    <footer class="footer">
      Hệ thống Thông tin Quản lý Tập trung Các Hoạt động Ngoại khóa & Câu lạc bộ Sinh viên © 2026
    </footer>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import api from '../services/api.js'

const router = useRouter()
const user = ref(null)
const activeTab = ref('events')
const selectedCategory = ref('all')
const loading = ref(true)
const noticeMessage = ref('')
const errorMessage = ref('')

const clubs = ref([])
const events = ref([])
const activityPoints = ref([])
const checkinCodes = ref({})

const avatarLetter = computed(() => {
  const name = (user.value?.full_name || user.value?.username || 'S').trim()
  const parts = name.split(' ')
  return parts[parts.length - 1].charAt(0).toUpperCase()
})

const roleLabel = computed(() => {
  if (user.value?.role === 'Student') return 'Sinh viên'
  if (user.value?.role === 'ClubBoard') return 'Ban chủ nhiệm'
  if (user.value?.role === 'Manager') return 'Cán bộ CTSV'
  if (user.value?.role === 'Admin') return 'Quản trị viên'
  return 'Sinh viên'
})

const joinedClubsText = computed(() => {
  if (clubs.value.length === 0) return 'Chưa có CLB'
  return clubs.value[0].club_name
})

const currentSemester = computed(() => {
  if (activityPoints.value.length > 0 && activityPoints.value[0].semester) {
    return activityPoints.value[0].semester
  }
  return 'HK1-2025-2026'
})

const totalPoints = computed(() => {
  return activityPoints.value.reduce((sum, item) => sum + Number(item.points_earned || item.points || 0), 0)
})

const rankLabel = computed(() => {
  if (totalPoints.value >= 90) return 'Xuất sắc'
  if (totalPoints.value >= 80) return 'Loại Tốt'
  if (totalPoints.value >= 65) return 'Loại Khá'
  return 'Đang tích lũy'
})

const categories = computed(() => {
  const list = events.value.map((e) => e.criteria_category).filter(Boolean)
  return [...new Set(list)]
})

const filteredEvents = computed(() => {
  if (selectedCategory.value === 'all') return events.value
  return events.value.filter((e) => e.criteria_category === selectedCategory.value)
})

const registeredCount = computed(() => {
  return events.value.filter((e) => e.registered).length
})

const formatDateTime = (value) => {
  if (!value) return 'Chưa có thời gian'
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return date.toLocaleString('vi-VN')
}

const clearMessages = () => {
  noticeMessage.value = ''
  errorMessage.value = ''
}

const fetchData = async () => {
  loading.value = true
  try {
    const [meRes, clubRes, eventRes, pointRes] = await Promise.allSettled([
      api.get('/me'),
      api.get('/clubs'),
      api.get('/events'),
      api.get('/activity-points')
    ])

    if (meRes.status === 'fulfilled') {
      user.value = meRes.value.data
      localStorage.setItem('user', JSON.stringify(meRes.value.data))
    }
    if (clubRes.status === 'fulfilled') {
      const data = clubRes.value.data
      clubs.value = Array.isArray(data) ? data : (data.data || [])
    }
    if (eventRes.status === 'fulfilled') {
      const data = eventRes.value.data
      events.value = Array.isArray(data) ? data : (data.data || [])
    }
    if (pointRes.status === 'fulfilled') {
      const data = pointRes.value.data
      activityPoints.value = Array.isArray(data) ? data : (data.data || [])
    }
  } finally {
    loading.value = false
  }
}

const registerEvent = async (event) => {
  clearMessages()
  try {
    const res = await api.post(`/events/${event.id}/register`)
    event.registered = true
    event.registration_status = 'chờ duyệt'
    noticeMessage.value = res.data?.message || `Đã gửi đăng ký sự kiện "${event.event_name}", chờ Ban chủ nhiệm duyệt.`
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể đăng ký sự kiện này.'
  }
}

const submitCheckin = async (eventId) => {
  const code = (checkinCodes.value[eventId] || '').trim()
  if (!code) {
    errorMessage.value = 'Vui lòng nhập mã điểm danh.'
    return
  }

  clearMessages()
  try {
    const res = await api.post(`/events/${eventId}/checkin`, {
      checkin_code: code
    })
    noticeMessage.value = res.data?.message || 'Điểm danh thành công!'
    checkinCodes.value[eventId] = ''
    await fetchData()
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể điểm danh.'
  }
}

const joinClub = async (clubId) => {
  clearMessages()
  try {
    const res = await api.post(`/clubs/${clubId}/join`)
    const target = clubs.value.find((c) => c.id === clubId)
    if (target) target.join_status = 'chờ duyệt'
    noticeMessage.value = res.data?.message || 'Đã gửi yêu cầu tham gia câu lạc bộ.'
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể tham gia câu lạc bộ này.'
  }
}

const handleLogout = async () => {
  try {
    await api.post('/logout')
  } finally {
    localStorage.removeItem('auth_token')
    localStorage.removeItem('user')
    router.push('/login')
  }
}

onMounted(() => {
  const savedUser = localStorage.getItem('user')
  if (savedUser) {
    user.value = JSON.parse(savedUser)
  }
  fetchData()
})
</script>

<style scoped>
.student-layout {
  width: 100%;
  min-height: 100vh;
  background-color: #f4f7fb;
  display: flex;
  flex-direction: column;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  color: #0d1b2a;
}

.topbar {
  background-color: #0d1b2a;
  color: #ffffff;
  height: 60px;
  padding: 0 32px;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
}

.brand-dot {
  width: 24px;
  height: 24px;
  border-radius: 50%;
  background-color: #1698d9;
  display: inline-block;
}

.brand-title {
  font-size: 16px;
  font-weight: 700;
  line-height: 1.2;
}

.brand-sub {
  font-size: 11px;
  color: #b0c4de;
}

.user-area {
  display: flex;
  align-items: center;
  gap: 12px;
}

.user-meta {
  text-align: right;
}

.user-name {
  font-size: 13px;
  font-weight: 600;
}

.user-id {
  font-size: 11px;
  color: #b0c4de;
}

.avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background-color: #4a5568;
  color: #ffffff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  font-size: 14px;
  cursor: pointer;
}

.main-container {
  width: 100%;
  max-width: 1360px;
  margin: 0 auto;
  padding: 28px 32px;
  flex: 1;
  box-sizing: border-box;
}

.stats-grid {
  display: grid;
  grid-template-columns: 1fr 1.3fr 1.3fr 1.2fr;
  gap: 20px;
  margin-bottom: 24px;
}

.stat-card {
  background: #ffffff;
  border-radius: 14px;
  padding: 20px 24px;
  box-shadow: 0 2px 10px rgba(13, 27, 42, 0.04);
}

.role-card {
  text-align: center;
  display: flex;
  flex-direction: column;
  justify-content: center;
}

.role-value {
  font-size: 18px;
  font-weight: 700;
  color: #2563eb;
  margin-top: 6px;
}

.info-card {
  display: flex;
  align-items: center;
  gap: 16px;
}

.stat-icon {
  width: 40px;
  height: 40px;
  border-radius: 10px;
  flex-shrink: 0;
}

.icon-blue {
  background-color: #ebf4ff;
}

.icon-green {
  background-color: #ecfdf5;
}

.icon-orange {
  background-color: #fef3e2;
}

.stat-label {
  font-size: 12px;
  color: #64748b;
  letter-spacing: 0.3px;
}

.stat-text {
  font-size: 15px;
  color: #1e293b;
  margin-top: 4px;
  font-weight: 600;
}

.stat-score-row {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 4px;
}

.stat-number {
  font-size: 22px;
  font-weight: 700;
  color: #0f172a;
}

.badge-rank {
  background-color: #d1fae5;
  color: #047857;
  font-size: 12px;
  padding: 3px 10px;
  border-radius: 6px;
  font-weight: 600;
}

.stat-sub {
  font-size: 13px;
  color: #64748b;
}

.content-grid {
  display: grid;
  grid-template-columns: 240px 1fr;
  gap: 24px;
  align-items: start;
}

.sidebar-card {
  background: #ffffff;
  border-radius: 14px;
  padding: 14px;
  display: flex;
  flex-direction: column;
  gap: 6px;
  box-shadow: 0 2px 10px rgba(13, 27, 42, 0.04);
}

.nav-item {
  width: 100%;
  text-align: left;
  background: transparent;
  border: none;
  padding: 12px 14px;
  border-radius: 8px;
  font-size: 14px;
  color: #334155;
  cursor: pointer;
}

.nav-item:hover {
  background-color: #f1f5f9;
}

.nav-item.active {
  background-color: #eff6ff;
  color: #2563eb;
  font-weight: 600;
}

.logout-item {
  margin-top: 8px;
  color: #dc2626;
  border-top: 1px solid #f1f5f9;
  padding-top: 14px;
}

.panel-card {
  background: #ffffff;
  border-radius: 14px;
  padding: 28px 32px;
  box-shadow: 0 2px 10px rgba(13, 27, 42, 0.04);
}

.alert {
  padding: 10px 14px;
  border-radius: 8px;
  margin-bottom: 16px;
  font-size: 13px;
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

.panel-header {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 20px;
}

.panel-header h2 {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 6px 0;
}

.panel-header p {
  font-size: 13px;
  color: #64748b;
  margin: 0;
}

.filter-box {
  display: flex;
  align-items: center;
  gap: 10px;
  font-size: 13px;
  color: #475569;
}

.filter-box select {
  padding: 8px 14px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  background-color: #ffffff;
  font-size: 13px;
  color: #0f172a;
  outline: none;
}

.empty-state {
  text-align: center;
  color: #64748b;
  padding: 36px 0;
  font-size: 14px;
}

.event-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px 0;
  border-top: 1px solid #eef2f6;
  gap: 16px;
}

.event-meta-top {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}

.point-badge {
  background-color: #e0f2fe;
  color: #0369a1;
  font-size: 12px;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 4px;
}

.status-tag {
  background-color: #d1fae5;
  color: #047857;
  font-size: 11px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 4px;
}

.status-tag-red {
  background-color: #fee2e2;
  color: #b91c1c;
  font-size: 11px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 4px;
}

.event-category {
  font-size: 13px;
  color: #64748b;
}

.event-title {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 6px 0;
}

.event-desc {
  font-size: 13px;
  color: #475569;
  margin: 0 0 8px 0;
  line-height: 1.45;
}

.event-meta-bottom {
  display: flex;
  gap: 20px;
  font-size: 13px;
  color: #64748b;
}

.event-actions {
  display: flex;
  gap: 10px;
  flex-shrink: 0;
}

.event-actions-col {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 8px;
  flex-shrink: 0;
}

.checkin-box {
  display: flex;
  gap: 8px;
  align-items: center;
}

.checkin-input {
  padding: 8px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 13px;
  width: 170px;
  text-transform: uppercase;
  outline: none;
}

.checkin-input:focus {
  border-color: #2563eb;
}

.btn-dark {
  background-color: #0d1b2a;
  color: #ffffff;
  border: none;
  padding: 8px 14px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.btn-primary {
  background-color: #2563eb;
  color: #ffffff;
  border: none;
  padding: 10px 22px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.footer {
  background: #ffffff;
  text-align: center;
  padding: 20px;
  font-size: 12px;
  color: #64748b;
  border-top: 1px solid #e2e8f0;
}
</style>