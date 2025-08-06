<template>
  <div class="bwrapper min-vh-100 d-flex flex-row align-items-center">
    <CContainer>
      <CRow class="justify-content-center">
        <CCol :md="9" :lg="7" :xl="6">
          <CCard class="mx-4">
            <CCardBody class="p-4">
              <CForm @submit.prevent="register">
                <h1>Register</h1>
                <p class="text-body-secondary">Create your account</p>

                <!-- Nama Lengkap -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>
                    <CIcon icon="cil-user" />
                  </CInputGroupText>
                  <CFormInput v-model="form.name" placeholder="Full Name" required />
                </CInputGroup>

                <!-- Email -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>@</CInputGroupText>
                  <CFormInput v-model="form.email" type="email" placeholder="Email" required />
                </CInputGroup>

                <!-- Password -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>
                    <CIcon icon="cil-lock-locked" />
                  </CInputGroupText>
                  <CFormInput v-model="form.password" type="password" placeholder="Password" required />
                </CInputGroup>

                <!-- Konfirmasi Password -->
                <CInputGroup class="mb-4">
                  <CInputGroupText>
                    <CIcon icon="cil-lock-locked" />
                  </CInputGroupText>
                  <CFormInput v-model="confirmPassword" type="password" placeholder="Repeat password" required />
                </CInputGroup>

                <!-- Nomor Telepon -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>📞</CInputGroupText>
                  <CFormInput v-model="form.phone" type="tel" placeholder="Phone Number" required />
                </CInputGroup>

                <!-- Role -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>👤</CInputGroupText>
                  <CFormSelect v-model="form.role">
                    <option value="dosen">Dosen</option>
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="Kepala LPPM">Kepala LPPM</option>
                    <option value="Ketua">Ketua</option>
                  </CFormSelect>
                </CInputGroup>

                <!-- NIDN -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>#</CInputGroupText>
                  <CFormInput v-model="form.nidn" placeholder="NIDN (Optional)" />
                </CInputGroup>

                <!-- NIK -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>#</CInputGroupText>
                  <CFormInput v-model="form.nik" placeholder="NIK" required />
                </CInputGroup>

                <!-- Jabatan Akademik -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>🎓</CInputGroupText>
                  <CFormInput v-model="form.academic_position" placeholder="Academic Position (Optional)" />
                </CInputGroup>

                <!-- Program Studi -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>📚</CInputGroupText>
                  <CFormInput v-model="form.study_program" placeholder="Study Program" />
                </CInputGroup>

                <!-- Universitas -->
                <CInputGroup class="mb-3">
                  <CInputGroupText>🏫</CInputGroupText>
                  <CFormInput v-model="form.university" placeholder="University" required />
                </CInputGroup>

                <!-- Pesan Error -->
                <p v-if="error" class="text-danger">{{ error }}</p>

                <!-- Pesan Sukses -->
                <p v-if="success" class="text-success">{{ success }}</p>

                <!-- Tombol Register -->
                <div class="d-grid">
                  <CButton type="submit" color="success" :disabled="loading">
                    {{ loading ? "Creating Account..." : "Create Account" }}
                  </CButton>
                </div>

                <!-- Tombol ke Halaman Login -->
                <div class="text-center mt-3">
                  <CButton color="primary" variant="outline" @click="$router.push('/pages/login')">
                    Already have an account? Login
                  </CButton>
                </div>

              </CForm>
            </CCardBody>
          </CCard>
        </CCol>
      </CRow>
    </CContainer>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      form: {
        name: '',
        email: '',
        password: '',
        phone: '',
        role: 'dosen',
        nidn: '',
        nik: '',
        academic_position: '',
        study_program: '',
        university: '',
      },
      confirmPassword: '',
      loading: false,
      error: '',
      success: '',
    }
  },
  methods: {
    async register() {
      this.loading = true
      this.error = ''
      this.success = ''

      // Validasi Password
      if (this.form.password !== this.confirmPassword) {
        this.error = 'Passwords do not match!'
        this.loading = false
        return
      }

      try {
        const response = await axios.post('http://localhost:8000/api/users', this.form, {
          headers: { 'Content-Type': 'application/json' }
        })

        // Jika berhasil, tampilkan pesan sukses dan kosongkan form
        this.success = 'Registration successful! Redirecting to login...'
        setTimeout(() => {
          this.$router.push('/pages/login')
        }, 2000)

        this.form = {
          name: '',
          email: '',
          password: '',
          phone: '',
          role: 'dosen',
          nidn: '',
          nik: '',
          academic_position: '',
          study_program: '',
          university: '',
        }
        this.confirmPassword = ''
      } catch (err) {
        this.error = err.response?.data?.message || 'Registration failed. Please try again.'
      } finally {
        this.loading = false
      }
    }
  }
}
</script>

<style scoped>
.text-danger {
  color: red;
}

.text-success {
  color: green;
}
</style>
