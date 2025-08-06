<template>
  <CRow>
    <CCol xs="12">
      <CCard class="mb-4 card-full-width">
        <CCardHeader>
          <strong>Daftar Pengguna</strong>
        </CCardHeader>
        <CCardBody>
          <div class="table-container">
            <div class="table-wrapper">
              <CTable hover class="custom-table">
                <CTableHead color="dark">
                  <CTableRow>
                    <CTableHeaderCell>Nama</CTableHeaderCell>
                    <CTableHeaderCell>Email</CTableHeaderCell>
                    <CTableHeaderCell>Role</CTableHeaderCell>
                    <CTableHeaderCell>Dibuat</CTableHeaderCell>
                    <CTableHeaderCell>Diperbarui</CTableHeaderCell>
                    <CTableHeaderCell>Aksi</CTableHeaderCell>
                  </CTableRow>
                </CTableHead>
                <CTableBody>
                  <template v-for="user in users" :key="user.id">
                    <CTableRow @click="toggleDetails(user.id)">
                      <CTableDataCell>{{ user.name }}</CTableDataCell>
                      <CTableDataCell>{{ user.email }}</CTableDataCell>
                      <CTableDataCell>{{ user.role }}</CTableDataCell>
                      <CTableDataCell>{{
                        formatDate(user.created_at)
                      }}</CTableDataCell>
                      <CTableDataCell>{{
                        formatDate(user.updated_at)
                      }}</CTableDataCell>
                      <CTableDataCell>
                        <CButton
                          color="primary"
                          size="sm"
                          @click.stop="openEditModal(user)"
                        >
                          <CIcon :icon="icons.cilPencil" />
                        </CButton>
                        <CButton
                          color="danger"
                          size="sm"
                          @click.stop="deleteUser(user.id)"
                        >
                          <CIcon :icon="icons.cilTrash" />
                        </CButton>
                      </CTableDataCell>
                    </CTableRow>
                    <CTableRow
                      v-if="expandedUser === user.id"
                      class="details-row"
                    >
                      <CTableDataCell colspan="6">
                        <div class="user-details">
                          <p><strong>Telepon:</strong> {{ user.phone }}</p>
                          <p><strong>NIDN:</strong> {{ user.nidn }}</p>
                          <p><strong>NIK:</strong> {{ user.nik }}</p>
                          <p>
                            <strong>Jabatan Akademik:</strong>
                            {{ user.academic_position }}
                          </p>
                          <p>
                            <strong>Program Studi:</strong>
                            {{ user.study_program }}
                          </p>
                          <p>
                            <strong>Universitas:</strong> {{ user.university }}
                          </p>
                        </div>
                      </CTableDataCell>
                    </CTableRow>
                  </template>
                </CTableBody>
              </CTable>
            </div>
          </div>
        </CCardBody>
      </CCard>
    </CCol>

    <!-- Modal Edit User -->
    <CModal :visible="showEditModal" @close="showEditModal = false">
      <CModalHeader>
        <CModalTitle>Edit Pengguna</CModalTitle>
      </CModalHeader>
      <CModalBody>
        <CForm>
          <CFormInput label="Nama" v-model="selectedUser.name" />
          <CFormInput label="Email" v-model="selectedUser.email" />
          <CFormInput label="Telepon" v-model="selectedUser.phone" />
          <CFormInput label="NIDN" v-model="selectedUser.nidn" />
          <CFormInput label="NIK" v-model="selectedUser.nik" />
          <CFormInput
            label="Jabatan Akademik"
            v-model="selectedUser.academic_position"
          />
          <CFormInput
            label="Program Studi"
            v-model="selectedUser.study_program"
          />
          <CFormInput label="Universitas" v-model="selectedUser.university" />
          <CFormInput label="Role" v-model="selectedUser.role" />
        </CForm>
      </CModalBody>
      <CModalFooter>
        <CButton color="secondary" @click="showEditModal = false"
          >Batal</CButton
        >
        <CButton color="success" @click="updateUser">Simpan</CButton>
      </CModalFooter>
    </CModal>
  </CRow>
</template>

<script>
import axios from "axios";
import { CIcon } from "@coreui/icons-vue";
import { cilPencil, cilTrash } from "@coreui/icons";

export default {
  components: {
    CIcon,
  },
  data() {
    return {
      users: [],
      expandedUser: null,
      showEditModal: false,
      selectedUser: {},
      icons: { cilPencil, cilTrash },
    };
  },
  methods: {
    async fetchUsers() {
      try {
        const response = await axios.get("http://localhost:8000/api/users");
        this.users = response.data;
      } catch (error) {
        console.error("Error fetching data:", error);
      }
    },
    formatDate(dateString) {
      const date = new Date(dateString);
      return date.toLocaleDateString("id-ID", {
        year: "numeric",
        month: "long",
        day: "numeric",
      });
    },
    toggleDetails(userId) {
      this.expandedUser = this.expandedUser === userId ? null : userId;
    },
    openEditModal(user) {
      this.selectedUser = { ...user }; // Copy data agar tidak langsung mengubah tampilan tabel
      this.showEditModal = true;
    },
    async updateUser() {
      try {
        const response = await axios.put(
          `http://localhost:8000/api/users/${this.selectedUser.id}`,
          this.selectedUser
        );

        if (response.status === 200) {
          alert("Data berhasil diperbarui!");
          this.fetchUsers();
          this.showEditModal = false;
        }
      } catch (error) {
        console.error("Error updating user:", error);
        alert("Gagal memperbarui data.");
      }
    },
    async deleteUser(userId) {
      if (confirm("Apakah Anda yakin ingin menghapus pengguna ini?")) {
        try {
          await axios.delete(`http://localhost:8000/api/users/${userId}`);
          this.users = this.users.filter((user) => user.id !== userId);
          alert("Pengguna berhasil dihapus");
        } catch (error) {
          console.error("Error deleting user:", error);
          alert("Gagal menghapus pengguna");
        }
      }
    },
  },
  mounted() {
    this.fetchUsers();
  },
};
</script>

<style scoped>
.card-full-width {
  width: 100%;
}
.table-container {
  width: 100%;
  margin: 0 auto;
}
.table-wrapper {
  width: 100%;
  overflow-x: auto;
}
.custom-table {
  width: 100%;
  table-layout: auto;
}
.custom-table th,
.custom-table td {
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.details-row {
  background-color: #f9f9f9;
}
.user-details {
  padding: 10px;
}
</style>
