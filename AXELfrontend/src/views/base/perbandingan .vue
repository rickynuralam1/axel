<template>
    <CRow>
      <CCol :xs="12">
        <CCard class="mb-4">
          <CCardHeader>
            <strong>Daftar Penelitian</strong>
          </CCardHeader>
          <CCardBody>
            <CTable striped responsive>
              <CTableHead>
                <CTableRow>
                  <CTableHeaderCell>#</CTableHeaderCell>
                  <CTableHeaderCell>Judul Penelitian</CTableHeaderCell>
                  <CTableHeaderCell>Nomor SPKP</CTableHeaderCell>
                  <CTableHeaderCell>Periode</CTableHeaderCell>
                  <CTableHeaderCell>Pendanaan</CTableHeaderCell>
                  <CTableHeaderCell>Semester</CTableHeaderCell>
                  <CTableHeaderCell>Tahun Akademik</CTableHeaderCell>
                  <CTableHeaderCell>Aksi</CTableHeaderCell>
                </CTableRow>
              </CTableHead>
              <CTableBody>
                <template v-for="(research, index) in researchProjects" :key="research.id">
                  <CTableRow>
                    <CTableHeaderCell>{{ index + 1 }}</CTableHeaderCell>
                    <CTableDataCell>{{ research.project_title }}</CTableDataCell>
                    <CTableDataCell>{{ research.spkp_number }}</CTableDataCell>
                    <CTableDataCell>
                      {{ formatDate(research.research_start_date) }} - {{ formatDate(research.research_end_date) }}
                    </CTableDataCell>
                    <CTableDataCell>Rp {{ formatCurrency(research.funding_amount) }}</CTableDataCell>
                    <CTableDataCell>{{ research.semester }}</CTableDataCell>
                    <CTableDataCell>{{ research.academic_year }}</CTableDataCell>
                    <CTableDataCell>
                      <CButton color="primary" size="sm" @click="openResearchTeamPopup(research)">
                        Lihat Tim
                      </CButton>
                      <CButton color="info" size="sm" class="ms-2" @click="openPublicationPopup(research)">
                        Lihat Publikasi
                      </CButton>
                    </CTableDataCell>
                  </CTableRow>
                </template>
              </CTableBody>
            </CTable>
          </CCardBody>
        </CCard>
      </CCol>
    </CRow>
  
    <!-- Popup Tim Peneliti -->
    <CModal :visible="showResearchTeamPopup" @close="closeResearchTeamPopup" size="xl">
      <CModalHeader>
        <CModalTitle>Tim Peneliti</CModalTitle>
      </CModalHeader>
      <CModalBody>
        <CButton color="success" class="mb-3" @click="addNewMember">
          Tambah Tim
        </CButton>
        <div class="table-responsive">
          <CTable striped class="wide-table">
            <CTableHead>
              <CTableRow>
                <CTableHeaderCell>Nama</CTableHeaderCell>
                <CTableHeaderCell>Posisi</CTableHeaderCell>
                <CTableHeaderCell>Program Studi</CTableHeaderCell>
                <CTableHeaderCell>Telepon</CTableHeaderCell>
                <CTableHeaderCell>Email</CTableHeaderCell>
                <CTableHeaderCell>NIK</CTableHeaderCell>
                <CTableHeaderCell>NIDN</CTableHeaderCell>
                <CTableHeaderCell>Aksi</CTableHeaderCell>
              </CTableRow>
            </CTableHead>
            <CTableBody>
              <CTableRow v-for="member in selectedResearchTeam" :key="member.id">
                <CTableDataCell>{{ member.researcher_type }}</CTableDataCell>
                <CTableDataCell>{{ member.position }}</CTableDataCell>
                <CTableDataCell>{{ member.study_program }}</CTableDataCell>
                <CTableDataCell>{{ member.phone }}</CTableDataCell>
                <CTableDataCell>{{ member.email }}</CTableDataCell>
                <CTableDataCell>{{ member.nik }}</CTableDataCell>
                <CTableDataCell>{{ member.nidn }}</CTableDataCell>
                <CTableDataCell>
                  <CButton color="warning" size="sm" @click="editMember(member)">Edit</CButton>
                </CTableDataCell>
              </CTableRow>
            </CTableBody>
          </CTable>
        </div>
      </CModalBody>
    </CModal>
  </template>
  
  <script setup>
  import { ref, onMounted } from "vue";
  
  const researchProjects = ref([]);
  const showResearchTeamPopup = ref(false);
  const selectedResearchTeam = ref([]);
  const showPublicationPopup = ref(false);
  const selectedPublications = ref([]);
  const expandedPublication = ref(null);
  
  onMounted(async () => {
    try {
      const response = await fetch("http://localhost:8000/api/research-projects");
      const data = await response.json();
      researchProjects.value = data;
    } catch (error) {
      console.error("Error fetching data:", error);
    }
  });
  
  const openResearchTeamPopup = (research) => {
    selectedResearchTeam.value = research.research_team;
    showResearchTeamPopup.value = true;
  };
  
  const closeResearchTeamPopup = () => {
    showResearchTeamPopup.value = false;
  };
  
  const editMember = (member) => {
    alert(`Edit data: ${member.researcher_type} - ${member.email}`);
  };
  
  const addNewMember = () => {
    alert("Tambah anggota tim baru!");
  };
  
  const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString("id-ID");
  };
  
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat("id-ID").format(amount);
  };
  </script>
  
  <style scoped>
  .wide-table {
    min-width: 1200px;
  }
  
  .nowrap-text {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 180px;
  }
  </style>
  