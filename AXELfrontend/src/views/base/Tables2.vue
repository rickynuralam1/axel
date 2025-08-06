<template>
  <CRow>
    <CCol xs="12">
      <CCard class="mb-4 card-full-width">
        <CCardHeader>
          <strong>Daftar Penelitian</strong>
        </CCardHeader>
        <CCardBody>
          <div class="table-container">
            <div class="table-wrapper">
              <CTable hover class="custom-table">
                <CTableHead color="dark">
                  <CTableRow>
                    <CTableHeaderCell>Judul Penelitian</CTableHeaderCell>
                    <CTableHeaderCell>Periode</CTableHeaderCell>
                    <CTableHeaderCell>Tim Peneliti</CTableHeaderCell>
                    <CTableHeaderCell>Publikasi</CTableHeaderCell>
                    <CTableHeaderCell>Aksi</CTableHeaderCell>
                  </CTableRow>
                </CTableHead>
                <CTableBody>
                  <template v-for="project in researchProjects" :key="project.id">
                    <CTableRow @click="toggleDetails(project.id)">
                      <CTableDataCell>{{ project.project_title }}</CTableDataCell>
                      <CTableDataCell>
                        {{ formatDate(project.research_start_date) }} - {{ formatDate(project.research_end_date) }}
                      </CTableDataCell>
                      <CTableDataCell>
                        <ul>
                          <li v-for="member in project.research_team" :key="member.id">
                            {{ member.position }} - {{ member.study_program }}
                          </li>
                        </ul>
                      </CTableDataCell>
                      <CTableDataCell>
                        <span v-if="project.publications.length">
                          {{ project.publications.length }} Publikasi
                        </span>
                        <span v-else>-</span>
                      </CTableDataCell>
                      <CTableDataCell>
                        <CButton color="primary" size="sm" @click.stop="editProject(project)">
                          <CIcon :icon="icons.cilPencil" />
                        </CButton>
                        <CButton color="danger" size="sm" @click.stop="deleteProject(project.id)">
                          <CIcon :icon="icons.cilTrash" />
                        </CButton>
                      </CTableDataCell>
                    </CTableRow>
                    <CTableRow v-if="expandedProject === project.id" class="details-row">
                      <CTableDataCell colspan="5">
                        <div class="project-details">
                          <h4>Detail Penelitian</h4>
                          <p><strong>Judul:</strong> {{ project.project_title }}</p>
                          <p><strong>Deskripsi:</strong> {{ project.description }}</p>

                          <h5 class="mt-3">Publikasi:</h5>
                          <div class="tabs">
                            <button
                              v-if="hasJournal(project)"
                              @click="activeTab = 'journal'"
                              :class="['tab-button', { active: activeTab === 'journal' }]"
                            >
                              Journal
                            </button>
                            <button
                              v-if="hasProceeding(project)"
                              @click="activeTab = 'proceeding'"
                              :class="['tab-button', { active: activeTab === 'proceeding' }]"
                            >
                              Proceeding
                            </button>
                            <button
                              v-if="hasBookChapter(project)"
                              @click="activeTab = 'book-chapter'"
                              :class="['tab-button', { active: activeTab === 'book-chapter' }]"
                            >
                              Book Chapter
                            </button>
                          </div>

                          <div class="tab-content">
                            <ul v-if="activeTab === 'journal'">
                              <li v-for="pub in project.publications.filter(p => p.type === 'Journal')" :key="pub.id">
                                {{ pub.title }} - {{ pub.publisher }}
                              </li>
                            </ul>
                            <ul v-if="activeTab === 'proceeding'">
                              <li v-for="pub in project.publications.filter(p => p.type === 'Proceeding')" :key="pub.id">
                                {{ pub.title }} - {{ pub.publisher }}
                              </li>
                            </ul>
                            <ul v-if="activeTab === 'book-chapter'">
                              <li v-for="pub in project.publications.filter(p => p.type === 'Book Chapter')" :key="pub.id">
                                {{ pub.title }} - {{ pub.publisher }}
                              </li>
                            </ul>
                          </div>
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
      researchProjects: [],
      expandedProject: null,
      activeTab: "journal",
      icons: { cilPencil, cilTrash },
    };
  },
  methods: {
    async fetchResearchProjects() {
      try {
        const response = await axios.get("http://localhost:8000/api/research-projects");
        this.researchProjects = response.data;
      } catch (error) {
        console.error("Error fetching research projects:", error);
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
    editProject(project) {
      alert(`Edit proyek: ${project.project_title}`);
    },
    async deleteProject(projectId) {
      if (confirm("Apakah Anda yakin ingin menghapus penelitian ini?")) {
        try {
          await axios.delete(`http://localhost:8000/api/research-projects/${projectId}`);
          this.researchProjects = this.researchProjects.filter((project) => project.id !== projectId);
          alert("Penelitian berhasil dihapus");
        } catch (error) {
          console.error("Error deleting project:", error);
          alert("Gagal menghapus penelitian");
        }
      }
    },
    toggleDetails(projectId) {
      this.expandedProject = this.expandedProject === projectId ? null : projectId;
    },
    hasJournal(project) {
      return project.publications.some((pub) => pub.type === "Journal");
    },
    hasProceeding(project) {
      return project.publications.some((pub) => pub.type === "Proceeding");
    },
    hasBookChapter(project) {
      return project.publications.some((pub) => pub.type === "Book Chapter");
    },
  },
  mounted() {
    this.fetchResearchProjects();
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
}
.details-row {
  background-color: #f9f9f9;
}
.project-details {
  padding: 10px;
}
.tabs {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}
.tab-button {
  padding: 5px 10px;
  cursor: pointer;
  border: 1px solid #ccc;
  background: #f1f1f1;
}
.tab-button.active {
  background: #007bff;
  color: white;
}
.tab-content {
  margin-top: 10px;
}
</style>
