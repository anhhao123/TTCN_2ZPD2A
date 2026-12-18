<template>
  <div class="manage-layout">
    <header class="topbar">
      <div class="brand">
        <span class="brand-dot"></span>
        <div>
          <div class="brand-title">Câu lạc bộ</div>
          <div class="brand-sub">Cổng Quản lý Dành cho BCN CLB & CTSV</div>
        </div>
      </div>

      <div class="user-area">
        <div class="user-meta">
          <div class="user-name">{{ user?.full_name || 'Quản lý' }}</div>
          <div class="user-id">{{ user?.username || '---' }}</div>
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
            <div class="stat-label">TỔNG SỐ CLB</div>
            <div class="stat-score-row">
              <span class="stat-number">{{ clubs.length }}</span>
              <span class="stat-sub">Câu lạc bộ</span>
            </div>
          </div>
        </div>

        <div class="stat-card info-card">
          <div class="stat-icon icon-green"></div>
          <div>
            <div class="stat-label">TỔNG SỰ KIỆN</div>
            <div class="stat-score-row">
              <span class="stat-number">{{ events.length }}</span>
              <span class="stat-sub">Sự kiện</span>
            </div>
          </div>
        </div>

        <div class="stat-card info-card">
          <div class="stat-icon icon-orange"></div>
          <div>
            <div class="stat-label">TỔNG QUỸ CLB ĐANG CHỌN</div>
            <div class="stat-score-row">
              <span class="stat-number">{{ formatCurrency(totalFundBalance) }}</span>
            </div>
          </div>
        </div>
      </section>

      <section class="content-grid">
        <aside class="sidebar-card">
          <button
            class="nav-item"
            :class="{ active: activeTab === 'clubs' }"
            @click="activeTab = 'clubs'"
          >
            Quản lý Câu lạc bộ
          </button>
          <button
            class="nav-item"
            :class="{ active: activeTab === 'events' }"
            @click="activeTab = 'events'"
          >
            Quản lý Sự kiện
          </button>
          <button
            class="nav-item"
            :class="{ active: activeTab === 'funds' }"
            @click="activeTab = 'funds'"
          >
            Quản lý Quỹ CLB
          </button>
          <button class="nav-item logout-item" @click="handleLogout">
            Đăng xuất
          </button>
        </aside>

        <div class="panel-card">
          <div v-if="noticeMessage" class="alert success">{{ noticeMessage }}</div>
          <div v-if="errorMessage" class="alert error">{{ errorMessage }}</div>

          <template v-if="activeTab === 'clubs'">
            <div class="panel-header">
              <div>
                <h2>Quản lý Câu lạc bộ</h2>
                <p>Xem danh sách, thành viên và tạo mới câu lạc bộ sinh viên STU.</p>
              </div>
              <button class="btn-primary" @click="showClubForm = !showClubForm">
                {{ showClubForm ? 'Đóng biểu mẫu' : '+ Tạo CLB mới' }}
              </button>
            </div>

            <form v-if="showClubForm" class="form-box" @submit.prevent="createClub">
              <div class="form-grid">
                <div class="form-group">
                  <label>Tên câu lạc bộ</label>
                  <input v-model="clubForm.club_name" type="text" required placeholder="VD: CLB Thiết kế STU" />
                </div>
                <div class="form-group">
                  <label>Ngày thành lập</label>
                  <input v-model="clubForm.established_date" type="date" />
                </div>
              </div>
              <div class="form-group">
                <label>Mô tả</label>
                <textarea v-model="clubForm.description" rows="2" placeholder="Giới thiệu ngắn về CLB..."></textarea>
              </div>
              <button type="submit" class="btn-dark">Lưu câu lạc bộ</button>
            </form>

            <div v-if="loading" class="empty-state">Đang tải danh sách CLB...</div>
            <div v-else-if="clubs.length === 0" class="empty-state">Chưa có câu lạc bộ nào.</div>
            <div v-else class="item-list">
              <div v-for="club in clubs" :key="club.id" class="club-block">
                <div class="list-item">
                  <div class="item-info">
                    <div class="meta-top">
                      <span class="badge-blue">{{ club.status || 'Active' }}</span>
                      <span class="meta-text" v-if="club.established_date">Thành lập: {{ club.established_date }}</span>
                    </div>
                    <h3>{{ club.club_name }}</h3>
                    <p>{{ club.description }}</p>
                    <div class="meta-bottom">
                      <span>Thành viên: {{ club.members ? club.members.length : 0 }}</span>
                    </div>
                  </div>
                  <div class="item-actions">
                    <button class="btn-outline" @click="toggleMembers(club.id)">
                      {{ expandedClubId === club.id ? 'Ẩn thành viên' : 'Xem thành viên' }}
                    </button>
                    <button class="btn-outline" @click="openClubFunds(club.id)">Xem quỹ</button>
                  </div>
                </div>

                <div v-if="expandedClubId === club.id" class="member-box">
                  <div v-if="!club.members || club.members.length === 0" class="empty-state">
                    CLB này chưa có thành viên nào.
                  </div>
                  <table v-else class="member-table">
                    <thead>
                      <tr>
                        <th>MSSV</th>
                        <th>Họ và tên</th>
                        <th>Chức vụ</th>
                        <th>Trạng thái</th>
                        <th>Ngày tham gia</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr v-for="m in club.members" :key="m.id">
                        <td>{{ m.user?.username || '---' }}</td>
                        <td>{{ m.user?.full_name || '---' }}</td>
                        <td>{{ m.role_in_club === 'president' ? 'Chủ nhiệm' : 'Thành viên' }}</td>
                        <td>
                          <span :class="m.join_status === 'đã duyệt' ? 'badge-green' : 'badge-blue'">
                            {{ m.join_status }}
                          </span>
                        </td>
                        <td>{{ formatDateTime(m.join_date) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </template>

          <template v-else-if="activeTab === 'events'">
            <div class="panel-header">
              <div>
                <h2>Quản lý Sự kiện & Hoạt động</h2>
                <p>Tạo đề xuất sự kiện mới và theo dõi trạng thái duyệt.</p>
              </div>
              <button class="btn-primary" @click="showEventForm = !showEventForm">
                {{ showEventForm ? 'Đóng biểu mẫu' : '+ Tạo sự kiện' }}
              </button>
            </div>

            <form v-if="showEventForm" class="form-box" @submit.prevent="createEvent">
              <div class="form-grid">
                <div class="form-group">
                  <label>Câu lạc bộ tổ chức</label>
                  <select v-model="eventForm.club_id" required>
                    <option v-for="club in clubs" :key="club.id" :value="club.id">
                      {{ club.club_name }}
                    </option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Tên sự kiện</label>
                  <input v-model="eventForm.event_name" type="text" required placeholder="Nhập tên sự kiện..." />
                </div>
                <div class="form-group">
                  <label>Địa điểm</label>
                  <input v-model="eventForm.location" type="text" required placeholder="VD: Phòng A201" />
                </div>
                <div class="form-group">
                  <label>Tiêu chí ĐRL</label>
                  <input v-model="eventForm.criteria_category" type="text" placeholder="VD: Tiêu chí 3" />
                </div>
                <div class="form-group">
                  <label>Thời gian bắt đầu</label>
                  <input v-model="eventForm.start_time" type="datetime-local" required />
                </div>
                <div class="form-group">
                  <label>Thời gian kết thúc</label>
                  <input v-model="eventForm.end_time" type="datetime-local" required />
                </div>
                <div class="form-group">
                  <label>Điểm rèn luyện (+ĐRL)</label>
                  <input v-model.number="eventForm.points" type="number" min="0" required />
                </div>
                <div class="form-group">
                  <label>Kinh phí dự kiến (VNĐ)</label>
                  <input v-model.number="eventForm.estimated_budget" type="number" min="0" />
                </div>
              </div>
              <div class="form-group">
                <label>Mô tả</label>
                <textarea v-model="eventForm.description" rows="2" placeholder="Nội dung chi tiết sự kiện..."></textarea>
              </div>
              <button type="submit" class="btn-dark">Gửi tạo sự kiện</button>
            </form>

            <div v-if="loading" class="empty-state">Đang tải danh sách sự kiện...</div>
            <div v-else-if="events.length === 0" class="empty-state">Chưa có sự kiện nào.</div>
            <div v-else class="item-list">
              <div v-for="event in events" :key="event.id" class="list-item">
                <div class="item-info">
                  <div class="meta-top">
                    <span class="badge-blue">+{{ event.points }} ĐRL</span>
                    <span class="badge-green">{{ event.approval_status || 'chờ duyệt' }}</span>
                    <span class="meta-text">{{ event.criteria_category || 'Hoạt động CLB' }}</span>
                  </div>
                  <h3>{{ event.event_name }}</h3>
                  <p>{{ event.description }}</p>
                  <div class="meta-bottom">
                    <span>{{ formatDateTime(event.start_time) }}</span>
                    <span>Địa điểm: {{ event.location }}</span>
                    <span>Dự trù: {{ formatCurrency(event.estimated_budget || 0) }}</span>
                  </div>
                </div>
              </div>
            </div>
          </template>

          <template v-else-if="activeTab === 'funds'">
            <div class="panel-header">
              <div>
                <h2>Quản lý Quỹ Câu lạc bộ</h2>
                <p>Theo dõi các khoản thu, chi và cập nhật giao dịch quỹ.</p>
              </div>
              <div class="filter-box">
                <label>Chọn CLB:</label>
                <select v-model="selectedClubId" @change="fetchFunds">
                  <option v-for="club in clubs" :key="club.id" :value="club.id">
                    {{ club.club_name }}
                  </option>
                </select>
              </div>
            </div>

            <form class="form-box" @submit.prevent="createFund">
              <div class="form-grid">
                <div class="form-group">
                  <label>Loại giao dịch</label>
                  <select v-model="fundForm.type" required>
                    <option value="income">Thu quỹ</option>
                    <option value="expense">Chi quỹ</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>Số tiền (VNĐ)</label>
                  <input v-model.number="fundForm.amount" type="number" min="1000" required />
                </div>
              </div>
              <div class="form-group">
                <label>Nội dung thu / chi</label>
                <input v-model="fundForm.description" type="text" required placeholder="VD: Thu quỹ tháng 12 hoặc In ấn poster..." />
              </div>
              <button type="submit" class="btn-primary">Ghi nhận giao dịch</button>
            </form>

            <div v-if="funds.length === 0" class="empty-state">Chưa có giao dịch quỹ nào cho câu lạc bộ này.</div>
            <div v-else class="item-list">
              <div v-for="fund in funds" :key="fund.id" class="list-item">
                <div class="item-info">
                  <div class="meta-top">
                    <span :class="isIncome(fund) ? 'badge-green' : 'badge-red'">
                      {{ isIncome(fund) ? 'Thu' : 'Chi' }}
                    </span>
                    <span class="meta-text">{{ formatDateTime(fund.created_at) }}</span>
                  </div>
                  <h3>{{ fund.description || 'Giao dịch quỹ' }}</h3>
                </div>
                <div class="fund-amount" :class="isIncome(fund) ? 'text-green' : 'text-red'">
                  {{ isIncome(fund) ? '+' : '-' }}{{ formatCurrency(fund.amount) }}
                </div>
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
const activeTab = ref('clubs')
const loading = ref(true)
const noticeMessage = ref('')
const errorMessage = ref('')

const clubs = ref([])
const events = ref([])
const funds = ref([])
const selectedClubId = ref(null)
const expandedClubId = ref(null)

const showClubForm = ref(false)
const showEventForm = ref(false)

const clubForm = ref({
  club_name: '',
  established_date: '',
  description: ''
})

const eventForm = ref({
  club_id: '',
  event_name: '',
  location: '',
  criteria_category: 'Tiêu chí 3',
  start_time: '',
  end_time: '',
  points: 5,
  estimated_budget: 0,
  description: ''
})

const fundForm = ref({
  type: 'income',
  amount: 100000,
  description: ''
})

const avatarLetter = computed(() => {
  const name = (user.value?.full_name || user.value?.username || 'Q').trim()
  const parts = name.split(' ')
  return parts[parts.length - 1].charAt(0).toUpperCase()
})

const roleLabel = computed(() => {
  if (user.value?.role === 'Manager') return 'Cán bộ CTSV'
  if (user.value?.role === 'ClubBoard') return 'Ban chủ nhiệm CLB'
  return 'Quản lý'
})

const isIncome = (fund) => {
  const t = String(fund.type || fund.transaction_type || '').toLowerCase()
  return t === 'income' || t === 'thu' || t === 'in'
}

const totalFundBalance = computed(() => {
  return funds.value.reduce((sum, item) => {
    const amt = Number(item.amount || 0)
    return sum + (isIncome(item) ? amt : -amt)
  }, 0)
})

const formatCurrency = (value) => {
  return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(Number(value || 0))
}

const formatDateTime = (value) => {
  if (!value) return 'Chưa cập nhật'
  const date = new Date(value)
  if (Number.isNaN(date.getTime())) return value
  return date.toLocaleString('vi-VN')
}

const clearMessages = () => {
  noticeMessage.value = ''
  errorMessage.value = ''
}

const toggleMembers = (clubId) => {
  expandedClubId.value = expandedClubId.value === clubId ? null : clubId
}

const fetchFunds = async () => {
  if (!selectedClubId.value) return
  try {
    const res = await api.get(`/clubs/${selectedClubId.value}/funds`)
    const data = res.data
    funds.value = Array.isArray(data) ? data : (data.data || [])
  } catch {
    funds.value = []
  }
}

const fetchAll = async () => {
  loading.value = true
  try {
    const [meRes, clubRes, eventRes] = await Promise.allSettled([
      api.get('/me'),
      api.get('/clubs'),
      api.get('/events')
    ])

    if (meRes.status === 'fulfilled') {
      user.value = meRes.value.data
      localStorage.setItem('user', JSON.stringify(meRes.value.data))
    }
    if (clubRes.status === 'fulfilled') {
      const data = clubRes.value.data
      clubs.value = Array.isArray(data) ? data : (data.data || [])
      if (clubs.value.length > 0 && !selectedClubId.value) {
        selectedClubId.value = clubs.value[0].id
        eventForm.value.club_id = clubs.value[0].id
        await fetchFunds()
      }
    }
    if (eventRes.status === 'fulfilled') {
      const data = eventRes.value.data
      events.value = Array.isArray(data) ? data : (data.data || [])
    }
  } finally {
    loading.value = false
  }
}

const openClubFunds = async (clubId) => {
  selectedClubId.value = clubId
  activeTab.value = 'funds'
  await fetchFunds()
}

const createClub = async () => {
  clearMessages()
  try {
    const res = await api.post('/clubs', clubForm.value)
    noticeMessage.value = res.data?.message || 'Tạo câu lạc bộ thành công.'
    clubForm.value = { club_name: '', established_date: '', description: '' }
    showClubForm.value = false
    await fetchAll()
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể tạo câu lạc bộ.'
  }
}

const createEvent = async () => {
  clearMessages()
  try {
    const res = await api.post('/events', eventForm.value)
    noticeMessage.value = res.data?.message || 'Tạo sự kiện thành công.'
    eventForm.value.event_name = ''
    eventForm.value.location = ''
    eventForm.value.description = ''
    showEventForm.value = false
    await fetchAll()
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể tạo sự kiện.'
  }
}

const createFund = async () => {
  clearMessages()
  if (!selectedClubId.value) return
  try {
    const res = await api.post(`/clubs/${selectedClubId.value}/funds`, fundForm.value)
    noticeMessage.value = res.data?.message || 'Ghi nhận giao dịch quỹ thành công.'
    fundForm.value.description = ''
    await fetchFunds()
  } catch (error) {
    errorMessage.value = error.response?.data?.message || 'Không thể ghi nhận giao dịch quỹ.'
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
  fetchAll()
})
</script>

<style scoped>
.manage-layout {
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
}

.brand-title {
  font-size: 16px;
  font-weight: 700;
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
  grid-template-columns: 1.1fr 1fr 1fr 1.3fr;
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
}

.stat-score-row {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-top: 4px;
}

.stat-number {
  font-size: 20px;
  font-weight: 700;
  color: #0f172a;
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
  gap: 16px;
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
}

.form-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 24px;
}

.form-grid {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 14px;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 12px;
}

.form-group label {
  font-size: 12px;
  font-weight: 600;
  color: #475569;
}

.form-group input,
.form-group select,
.form-group textarea {
  padding: 9px 12px;
  border: 1px solid #cbd5e1;
  border-radius: 8px;
  font-size: 13px;
  outline: none;
  background: #ffffff;
}

.empty-state {
  text-align: center;
  color: #64748b;
  padding: 36px 0;
  font-size: 14px;
}

.club-block {
  border-top: 1px solid #eef2f6;
}

.club-block .list-item {
  border-top: none;
}

.list-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 18px 0;
  border-top: 1px solid #eef2f6;
  gap: 16px;
}

.item-actions {
  display: flex;
  gap: 8px;
  flex-shrink: 0;
}

.member-box {
  background: #f8fafc;
  border: 1px solid #e2e8f0;
  border-radius: 10px;
  padding: 14px 16px;
  margin-bottom: 16px;
}

.member-table {
  width: 100%;
  border-collapse: collapse;
  font-size: 13px;
}

.member-table th,
.member-table td {
  text-align: left;
  padding: 10px 8px;
  border-bottom: 1px solid #e2e8f0;
}

.member-table th {
  color: #475569;
  font-weight: 600;
}

.member-table tr:last-child td {
  border-bottom: none;
}

.meta-top {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 8px;
}

.badge-blue {
  background-color: #e0f2fe;
  color: #0369a1;
  font-size: 12px;
  font-weight: 700;
  padding: 3px 8px;
  border-radius: 4px;
}

.badge-green {
  background-color: #d1fae5;
  color: #047857;
  font-size: 12px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 4px;
}

.badge-red {
  background-color: #fee2e2;
  color: #b91c1c;
  font-size: 12px;
  font-weight: 600;
  padding: 3px 8px;
  border-radius: 4px;
}

.meta-text {
  font-size: 12px;
  color: #64748b;
}

.list-item h3 {
  font-size: 16px;
  font-weight: 700;
  color: #0f172a;
  margin: 0 0 6px 0;
}

.list-item p {
  font-size: 13px;
  color: #475569;
  margin: 0 0 8px 0;
}

.meta-bottom {
  display: flex;
  gap: 20px;
  font-size: 13px;
  color: #64748b;
}

.fund-amount {
  font-size: 15px;
  font-weight: 700;
  white-space: nowrap;
}

.text-green {
  color: #047857;
}

.text-red {
  color: #b91c1c;
}

.btn-primary {
  background-color: #2563eb;
  color: #ffffff;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.btn-dark {
  background-color: #0d1b2a;
  color: #ffffff;
  border: none;
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 600;
  cursor: pointer;
}

.btn-outline {
  background-color: #ffffff;
  color: #2563eb;
  border: 1px solid #bfdbfe;
  padding: 8px 16px;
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