<template>
    <CRow>
    <CCol :xs="12">
      <CCard class="mb-4">
        <CCardHeader>
          <strong>Daftar Penelitian</strong>
        </CCardHeader>
        <CCardBody>
          <!-- Toolbar -->
        <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
          <div class="d-flex align-items-center gap-2">
            <CFormInput
              v-model="searchQuery"
              placeholder="Cari penelitian..."
              style="min-width: 220px"
            />
            <CFormSelect v-model="itemsPerPage" style="width: 90px;">
              <option :value="10">10</option>
              <option :value="20">20</option>
              <option :value="50">50</option>
            </CFormSelect>
          </div>

          <div class="d-flex align-items-center gap-2">
            <CButton
              color="success"
              @click="downloadExcel"
              title="Download Excel"
              v-if="userRole === 'Ketua' || userRole === 'Kepala LPPM'"
            >
              Download Excel
            </CButton>

            <CButton color="success" @click="showAddResearchModal = true">
              Tambah Penelitian
            </CButton>
          </div>
        </div>

          <!-- Table -->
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
                <CTableHeaderCell>Status</CTableHeaderCell>
                <CTableHeaderCell>Aksi</CTableHeaderCell>
              </CTableRow>
            </CTableHead>
            <CTableBody>
              <template v-for="(research, index) in paginatedResearch" :key="research.id">
                <CTableRow>
                  <CTableHeaderCell>
                    {{ (currentPage - 1) * itemsPerPage + index + 1 }}
                  </CTableHeaderCell>
                  <CTableDataCell>{{ research.project_title }}</CTableDataCell>
                  <CTableDataCell>{{ research.spkp_number }}</CTableDataCell>
                  <CTableDataCell>
                    {{ formatDate(research.research_start_date) }} -
                    {{ formatDate(research.research_end_date) }}
                  </CTableDataCell>
                  <CTableDataCell>
                    Rp {{ formatCurrency(research.funding_amount) }}
                  </CTableDataCell>
                  <CTableDataCell>{{ research.semester }}</CTableDataCell>
                  <CTableDataCell>{{ research.academic_year }}</CTableDataCell>
                  <CTableDataCell
                    v-b-tooltip.hover
                    :title="`Catatan: ${
                      research.publications?.[0]?.approvals?.[0]?.approval_notes || '-'
                    }\nDiperbarui: ${
                      research.publications?.[0]?.approvals?.[0]?.updated_at
                        ? new Date(research.publications[0].approvals[0].updated_at)
                            .toISOString()
                            .slice(0, 19)
                            .replace('T', ' ')
                        : '-'
                    }`"
                  >
                    {{ research.publications?.[0]?.approvals?.[0]?.approval_status || '-' }}
                  </CTableDataCell>
                  <CTableDataCell>
                    <CButton color="primary" size="sm" title="Lihat Tim" @click="openResearchTeamPopup(research)">
                      <CIcon name="cil-people" />
                    </CButton>
                    <CButton color="info" size="sm" title="Lihat Publikasi" @click="openPublicationPopup(research)">
                      📑
                    </CButton>
                    <CButton color="warning" size="sm" title="Perbarui" @click="openEditResearchPopup(research)">
                      <CIcon name="cil-pencil" />
                    </CButton>
                    <CButton color="danger" size="sm" title="Hapus" @click="deleteResearch(research.id)">
                      ❌
                    </CButton>
                    <CButton color="success" size="sm" title="Setujui" @click="handleApprovalPopup(research)" v-if="userRole === 'Ketua' || userRole === 'Kepala LPPM'">
                      <CIcon name="cil-check-circle" />
                    </CButton>
                        <CDropdown size="sm" v-if="research.publications?.[0]?.approvals?.[0]?.approval_status === 'approved' && research.publications?.[0]?.publication_type === 'Journal'">
                          <CDropdownToggle color="primary" v-if="userRole === 'Ketua' || userRole === 'Kepala LPPM'">Download Dokumen</CDropdownToggle>
                          <CDropdownMenu>
                            <CDropdownItem @click="downloadDocument(research.id, 'surat-tugas')">
                              Surat Tugas Penelitian
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'mou')">
                              MOU / Kontrak Penelitian
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'pengesahan')">
                              Halaman Pengesahan
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'penugasan-mahasiswa')">
                              Laporan Penugasan Mahasiswa
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'kuitansi')">
                              Kuitansi
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'pernyataan-keasilan')">
                              Surat Pernyataan Keaslian Karya Ilmiah
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'surat-publikasi')">
                              Surat Tugas Publikasi
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'tanda-terima')">
                              Tanda Terima Publikasi
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'cover')">
                              Cover Laporan
                            </CDropdownItem>
                            <CDropdownItem @click="downloadDocument(research.id, 'full')">
                              Download Seluruh Dokumen (Gabungan)
                            </CDropdownItem>
                          </CDropdownMenu>
                        </CDropdown>
                  </CTableDataCell>
                </CTableRow>
              </template>
            </CTableBody>
          </CTable>

          <!-- Pagination -->
          <CPagination align="center" class="mt-3">
            <CPaginationItem :disabled="currentPage === 1" @click="goToPage(currentPage - 1)">
              &laquo;
            </CPaginationItem>
            <CPaginationItem
              v-for="page in totalPages"
              :key="page"
              :active="page === currentPage"
              @click="goToPage(page)"
            >
              {{ page }}
            </CPaginationItem>
            <CPaginationItem :disabled="currentPage === totalPages" @click="goToPage(currentPage + 1)">
              &raquo;
            </CPaginationItem>
          </CPagination>
        </CCardBody>
      </CCard>
    </CCol>
  </CRow>
<!-- Modal untuk Approval -->
<CModal :visible.sync="modalVisible" title="Konfirmasi Persetujuan">
  <CModalHeader><strong>Approval</strong></CModalHeader>

  <CModalBody>
    <CFormSelect v-model="approvalStatus" label="Pilih Status" required>
      <option value="approved">Approved</option>
      <option value="rejected">Rejected</option>
      <option value="pending approved">Pending Approved</option>
    </CFormSelect>

    <CFormInput
      v-if="approvalStatus === 'approved'"
      v-model="editedResearch.spkp_number"
      placeholder="Nomor SPKP"
      label="Nomor SPKP"
    />

    <!-- Hidden Fields (tapi tetap sync ke editedResearch) -->
    <CFormInput style="display: none" v-model="editedResearch.project_title" />
    <CFormInput style="display: none" v-model="editedResearch.funding_amount" type="number" />
    <CFormSelect style="display: none" v-model="startYearEdit" :options="yearRange.map(y => ({ value: y, label: y }))" />
    <CFormSelect style="display: none" v-model="endYearEdit" :options="yearRange.map(y => ({ value: y, label: y }))" />
    <CFormInput style="display: none" v-model="editedResearch.academic_year" />
    <CFormInput style="display: none" v-model="editedResearch.research_start_date" type="date" />
    <CFormInput style="display: none" v-model="editedResearch.research_end_date" type="date" />
    <CFormInput style="display: none" v-model="editedResearch.agreement_start_date" type="date" />
    <CFormInput style="display: none" v-model="editedResearch.agreement_end_date" type="date" />
    <CFormSelect style="display: none" v-model="editedResearch.semester">
      <option value="Gasal">Gasal</option>
      <option value="Genap">Genap</option>
    </CFormSelect>

    <CLabel for="approval_notes">Catatan</CLabel>
    <textarea id="approval_notes" v-model="approvalNotes" class="form-control" placeholder="Catatan..." rows="3" />
  </CModalBody>

  <CModalFooter>
    <CButton color="secondary" @click="handleCloseModal">Batal</CButton>
    <CButton color="success" @click="handleSubmitApproval">Kirim</CButton>
  </CModalFooter>
</CModal>

  <!-- Modal untuk Edit Book Chapter -->
    <CModal :visible.sync="isModalVisibleBookChapter" title="Edit Book Chapter">
      <CModalHeader>
        <strong>Edit Book Chapter</strong>
      </CModalHeader>
      <CModalBody>
        <CForm>
          <CFormGroup>
            <CLabel for="book_title">Book Title</CLabel>
            <CFormInput
              id="book_title"
              v-model="bookChapterFormData.book_title"
              placeholder="Masukkan judul buku"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="chapter_title">Chapter Title</CLabel>
            <CFormInput
              id="chapter_title"
              v-model="bookChapterFormData.chapter_title"
              placeholder="Masukkan judul chapter"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="isbn">ISBN</CLabel>
            <CFormInput
              id="isbn"
              v-model="bookChapterFormData.isbn"
              placeholder="Masukkan ISBN"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="publisher">Publisher</CLabel>
            <CFormInput
              id="publisher"
              v-model="bookChapterFormData.publisher"
              placeholder="Masukkan penerbit"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="book_type">Book Type</CLabel>
            <CFormInput
              id="book_type"
              v-model="bookChapterFormData.book_type"
              placeholder="Masukkan tipe buku"
            />
          </CFormGroup>
        </CForm>
      </CModalBody>
      <CModalFooter>
        <CButton color="secondary" @click="closeBookChapterModal">Cancel</CButton>
        <CButton color="primary" @click="updateBookChapter">Save</CButton>
      </CModalFooter>
    </CModal>

  <!-- Modal untuk Edit Journal -->
    <CModal :visible.sync="isModalVisibleJournal" title="Edit Journal">
      <CModalHeader>
        <strong>Edit Journal</strong>
      </CModalHeader>
      <CModalBody>
        <CForm>
          <CFormGroup>
            <CLabel for="journal_name">Journal Name</CLabel>
            <CFormInput
              id="journal_name"
              v-model="journalFormData.journal_name"
              placeholder="Masukkan nama jurnal"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="issn">ISSN</CLabel>
            <CFormInput
              id="issn"
              v-model="journalFormData.issn"
              placeholder="Masukkan ISSN"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="eissn">E-ISSN</CLabel>
            <CFormInput
              id="eissn"
              v-model="journalFormData.eissn"
              placeholder="Masukkan E-ISSN"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="volume">Volume</CLabel>
          <CFormInput
            id="volume"
            v-model.number="journalFormData.volume"
            type="number"
            step="1"
            min="0"
            placeholder="Masukkan Volume"
          />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="issue">Issue</CLabel>
            <CFormInput
              id="issue"
              v-model.number="journalFormData.issue"
              placeholder="Masukkan Issue"
              type="number"
              step="1"
              min="0"
            />

          </CFormGroup>
          <CFormGroup>
            <CLabel for="sinta_category">Sinta Category</CLabel>
            <CFormInput
              id="sinta_category"
              v-model="journalFormData.sinta_category"
              placeholder="Masukkan Kategori Sinta"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="international_category">International Category</CLabel>
            <CFormInput
              id="international_category"
              v-model="journalFormData.international_category"
              placeholder="Masukkan Kategori Internasional"
            />
          </CFormGroup>
        </CForm>
      </CModalBody>
      <CModalFooter>
        <CButton color="secondary" @click="closeJournalModal">Cancel</CButton>
        <CButton color="primary" @click="updateJournal">Save</CButton>
      </CModalFooter>
    </CModal>

  <!--popup edit procceding-->
  <CModal :visible.sync="isModalVisibleProceeding" title="Edit Proceeding">
    <CModalHeader>
        <strong>Edit Proceeding</strong>
      </CModalHeader>
    <CModalBody>
        <CForm>
          <!-- Form input -->
          <CFormGroup>
            <CLabel for="presenter_name">Presenter Name</CLabel>
            <CFormInput
              id="presenter_name"
              v-model="proceedingFormData.presenter_name"
              placeholder="Masukkan nama presenter"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="paper_title">Paper Title</CLabel>
            <CFormInput
              id="paper_title"
              v-model="proceedingFormData.paper_title"
              placeholder="Masukkan judul paper"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="conference_name">Conference Name</CLabel>
            <CFormInput
              id="conference_name"
              v-model="proceedingFormData.conference_name"
              placeholder="Masukkan nama konferensi"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="conference_date">Conference Date</CLabel>
            <CFormInput
              type="date"
              id="conference_date"
              v-model="proceedingFormData.conference_date"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="conference_location">Conference Location</CLabel>
            <CFormInput
              id="conference_location"
              v-model="proceedingFormData.conference_location"
              placeholder="Masukkan lokasi konferensi"
            />
          </CFormGroup>
          <CFormGroup>
            <CLabel for="proceeding_category">Proceeding Category</CLabel>
            <CFormSelect
            v-model="proceedingFormData.proceeding_category"
            label="Kategori Proceeding"
            required
          >
            <option value="Kategori 1">Kategori 1</option>
            <option value="Kategori 2">Kategori 2</option>
            <option value="Kategori 3">Kategori 3</option>
          </CFormSelect>
          </CFormGroup>
        </CForm>
      </CModalBody>
      <CModalFooter>
        <CButton color="secondary" @click="closeProceedingModal">Cancel</CButton>
        <CButton color="primary" @click="updateProceeding">Save</CButton>
      </CModalFooter>
    </CModal>

    <!-- Popup Edit Form Publication -->
    <CModal :visible.sync="isModalVisible" title="Edit Publication">
  <CModalHeader>
    <strong>Edit Publication</strong>
  </CModalHeader>
  <CModalBody>
    <form @submit.prevent="updatePublication">
      <CFormSelect
        v-model="formData.publication_type"
        :options="[
          { label: 'Journal', value: 'Journal' },
          { label: 'Proceeding', value: 'Proceeding' },
          { label: 'Book', value: 'Book' },
          { label: 'Book Chapter', value: 'Book Chapter' }
        ]"
        label="Tipe Publikasi"
        required
      />

      <CFormInput v-model="formData.title" label="Judul" required />
      <CFormInput v-model="formData.subject" label="Subjek" required />
      <CFormInput v-model="formData.publication_date" type="date" label="Tanggal Publikasi" required />
      <CFormInput v-model="formData.link" label="Link" type="url" required />

      <!-- Journal -->
      <template v-if="formData.publication_type === 'Journal'">
<!-- Indexed In -->
<CFormSelect
  v-model="formData.indexed_in"
  label="Indexed In"
  :options="[
    'pilih',
    'Internasional bereputasi',
    'Internasional tidak bereputasi',
    'Nasional'
  ]"
/>

<!-- Tingkat Jurnal Berdasarkan Indexed In -->

<!-- Internasional bereputasi -->
<CFormSelect
  v-if="formData.indexed_in === 'Internasional bereputasi'"
  v-model="formData.journal_level"
  label="Tingkat Jurnal"
  :options="[
    'pilih',
    'Scopus Q1',
    'Scopus Q2',
    'Scopus Q3',
    'Scopus Q4',
    'WOS'
  ]"
/>

<!-- Internasional tidak bereputasi -->
<div v-else-if="formData.indexed_in === 'Internasional tidak bereputasi'">
  <CFormSelect
    v-model="formData.journal_level"
    label="Tingkat Jurnal"
    :options="[
      'pilih',
      'ICI',
      'DOAJ',
      'EBSCo',
      'lainnya'
    ]"
  />
  <CFormSelect
    v-model="formData.indexed"
    label="Index"
    :options="[
      'pilih',
      'Terindeks',
      'Tidak Terindeks'
    ]"
  />
  <!-- Input manual jika pilih "lainnya" -->
  <CFormInput
    v-if="formData.journal_level === 'lainnya'"
    v-model="formData.journal_level_lainnya"
    label="Isi Tingkat Jurnal Lainnya"
/>
</div>

<!-- Nasional -->
<CFormSelect
  v-else-if="formData.indexed_in === 'Nasional'"
  v-model="formData.journal_level"
  label="Tingkat Jurnal"
  :options="[
    'pilih',
    'Sinta 1',
    'Sinta 2',
    'Sinta 3',
    'Sinta 4',
    'Sinta 5',
    'Sinta 6',
    'Tidak Sinta'
  ]"
/>

        <CFormInput v-model="formData.journal_name" label="Nama Jurnal" required />
        <CFormInput
          v-model.number="formData.volume"
          label="Volume"
          type="number"
          step="1"
          min="0"
          required
        />

        <CFormInput
          v-model.number="formData.issue"
          label="Issue"
          type="number"
          step="1"
          min="0"
          required
        />

        <CFormInput v-model="formData.pages" label="Halaman" required />
        <CFormInput v-model="formData.issn" label="ISSN" required />
        <CFormInput v-model="formData.doi" label="DOI" required />
        <CFormInput v-model="formData.article_link" label="Link Artikel" required />
      </template>

      <!-- Proceeding -->
      <template v-else-if="formData.publication_type === 'Proceeding'">
        <!-- Indexed In -->
<CFormSelect
  v-model="formData.indexed_in"
  label="Indexed In"
  :options="[
    'pilih',
    'Internasional bereputasi',
    'Internasional tidak bereputasi',
    'Nasional'
  ]"
/>

<!-- Tingkat Jurnal Berdasarkan Indexed In -->

<!-- Internasional bereputasi -->
<CFormSelect
  v-if="formData.indexed_in === 'Internasional bereputasi'"
  v-model="formData.journal_level"
  label="Tingkat Jurnal"
  :options="[
    'pilih',
    'Scopus Q1',
    'Scopus Q2',
    'Scopus Q3',
    'Scopus Q4',
    'WOS'
  ]"
/>

<!-- Internasional tidak bereputasi -->
<div v-else-if="formData.indexed_in === 'Internasional tidak bereputasi'">
  <CFormSelect
    v-model="formData.journal_level"
    label="Tingkat Jurnal"
    :options="[
      'pilih',
      'ICI',
      'DOAJ',
      'EBSCo',
      'lainnya'
    ]"
  />
    <CFormSelect
    v-model="formData.indexed"
    label="Index"
    :options="[
      'pilih',
      'Terindeks',
      'Tidak Terindeks'
    ]"
  />

  <!-- Input manual jika pilih "lainnya" -->
  <CFormInput
    v-if="formData.journal_level === 'lainnya'"
    v-model="formData.journal_level_lainnya"
    label="Isi Tingkat Jurnal Lainnya"
/>
</div>

<!-- Nasional -->
<CFormSelect
  v-else-if="formData.indexed_in === 'Nasional'"
  v-model="formData.journal_level"
  label="Tingkat Jurnal"
  :options="[
    'pilih',
    'Sinta 1',
    'Sinta 2',
    'Sinta 3',
    'Sinta 4',
    'Sinta 5',
    'Sinta 6',
    'Tidak Sinta'
  ]"
/>
        <CFormInput v-model="formData.conference_name" label="Nama Konferensi" required />
        <CFormInput v-model="formData.conference_date" label="Tanggal Konferensi" type="date" required />
        <CFormInput v-model="formData.organizer" label="Penyelenggara" required />
        <CFormInput v-model="formData.isbn" label="ISBN" required />
        <CFormInput v-model="formData.proceeding_link" label="Link Proceeding" required />
      </template>

      <!-- Book -->
      <template v-else-if="formData.publication_type === 'Book'">
        <CFormInput v-model="formData.isbn" label="ISBN" required />
        <CFormInput v-model="formData.publisher" label="Penerbit" required />
        <CFormInput v-model="formData.total_pages" label="Jumlah Halaman" required />
        <CFormSelect
            v-model="formData.book_type"
            label="Jenis Buku"
            :options="[
              'pilih',
              'Buku Ajar',
              'Buku Referensi',
              'Monograf'
            ]"
          />
      </template>

      <!-- Book Chapter -->
      <template v-else-if="formData.publication_type === 'Book Chapter'">
        <CFormInput v-model="formData.isbn" label="ISBN" required />
        <CFormInput v-model="formData.book_title" label="Judul Buku" required />
        <CFormInput v-model="formData.chapter_title" label="Judul Chapter" required />
        <CFormInput v-model="formData.chapter_number" label="Nomor Chapter" required />
        <CFormInput v-model="formData.chapter_pages" label="Halaman Chapter" required />
        <CFormInput v-model="formData.related_subject" label="Subjek Terkait (Buku Ajar)" />
        <CFormSelect
            v-model="formData.book_type"
            label="Jenis Chapter"
            :options="[
              'pilih',
              'Hasil Penelitian',
              'Pengembangan Pengetahuan'
            ]"
          />
      </template>

      <CModalFooter>
        <CButton color="secondary" @click="closeisModalVisible">Batal</CButton>
        <CButton type="submit" color="primary">Update</CButton>
      </CModalFooter>
    </form>
  </CModalBody>
</CModal>

    <!-- Popup Edit Form -->
    <CModal :visible.sync="showEditResearchPopup">
      <CModalHeader>
        <strong>Edit Penelitian</strong>
      </CModalHeader>
      <CModalBody>
        <CForm>
          <div class="mb-3">
        <CFormInput
          v-model="editedResearch.project_title"
          placeholder="Judul Proyek" label="Judul Penelitian"
        />
      </div>
      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.spkp_number"
          placeholder="Nomor SPKP"
          style="display: none"
        />
      </div>
      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.funding_amount"
          placeholder="Jumlah Dana" label="Pendanaan" type="number"
        />
      </div>
<div class="mb-3">
  <label class="form-label">Tahun Awal Akademik</label>
  <CFormSelect
    v-model="startYearEdit"
    :options="yearRange.map(y => ({ value: y, label: y }))"
    placeholder="Pilih Tahun Awal"
  />
</div>

<div class="mb-3">
  <label class="form-label">Tahun Akhir Akademik</label>
  <CFormSelect
    v-model="endYearEdit"
    :options="yearRange.map(y => ({ value: y, label: y }))"
    placeholder="Pilih Tahun Akhir"
  />
</div>

<div class="mb-3 d-none">
  <label class="form-label">Tahun Akademik (gabungan)</label>
  <CFormInput
    v-model="editedResearch.academic_year"
    readonly
  />
</div>

      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.research_start_date"
          type="date"
          placeholder="Tanggal Mulai" label="Tanggal Mulai Penelitian"
        />
      </div>
      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.research_end_date"
          type="date"
          placeholder="Tanggal Selesai" label="Tanggal Selesai Penelitian"
        />
      </div>
      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.agreement_start_date"
          type="date"
          placeholder="Tanggal Mulai Perjanjian" label="Tanggal Awal Perjanjian"
        />
      </div>
      <div class="mb-3">
        <CFormInput
          v-model="editedResearch.agreement_end_date"
          type="date"
          placeholder="Tanggal Akhir Perjanjian" label="Tanggal Akhir Perjanjian"
        />
      </div>
      <div class="mb-3">
          <CFormSelect
            v-model="editedResearch.semester"
            label="Semester"
            required
          >
            <option value="">Pilih Semester</option>
            <option value="Gasal">Gasal</option>
            <option value="Genap">Genap</option>
          </CFormSelect>
      </div>
      <CModalFooter>
        <CButton color="secondary" @click="closeEditResearchPopup">Batal</CButton>
        <CButton color="primary" @click="updateResearch">Simpan</CButton>
      </CModalFooter>
          </CForm>
      </CModalBody>
    </CModal>

    <!-- Modal untuk menambah Proceeding -->
    <CModal :visible.sync="showAddProceedingModal">
      <CModalHeader>
        <strong>Tambah Proceeding</strong>
      </CModalHeader>
          <CModalBody>
      <CForm>
        <div class="mb-3">
          <CFormInput
            v-model="proceedingData.presenter_name"
            label="Nama Presenter"
            required
            placeholder="Masukkan Nama Presenter"
          />
        </div>
        <div class="mb-3">
          <CFormInput
            v-model="proceedingData.paper_title"
            label="Judul Paper"
            required
            placeholder="Masukkan Judul Paper"
          />
        </div>
        <div class="mb-3">
          <CFormInput
            v-model="proceedingData.conference_name"
            label="Nama Konferensi"
            required
            placeholder="Masukkan Nama Konferensi"
          />
        </div>
        <div class="mb-3">
          <CFormInput
            v-model="proceedingData.conference_date"
            label="Tanggal Konferensi"
            type="date"
            required
          />
        </div>
        <div class="mb-3">
          <CFormInput
            v-model="proceedingData.conference_location"
            label="Lokasi Konferensi"
            required
            placeholder="Masukkan Lokasi Konferensi"
          />
        </div>
        <div class="mb-3">
          <CFormSelect
            v-model="proceedingData.proceeding_category"
            label="Kategori Proceeding"
            required
          >
            <option value="">Pilih Kategori</option>
            <option value="Kategori 1">Kategori 1</option>
            <option value="Kategori 2">Kategori 2</option>
            <option value="Kategori 3">Kategori 3</option>
          </CFormSelect>
        </div>
      </CForm>
    </CModalBody>
      <CModalFooter>
        <CButton color="secondary" @click="closeModal">Batal</CButton>
        <CButton color="primary" @click="submitProceeding">Simpan</CButton>
      </CModalFooter>
    </CModal>
<!--modal book-->
<CModal :visible.sync="showAddBookChapterModal">
    <CModalHeader>
      <strong>Tambah Book Chapter</strong>
    </CModalHeader>

    <CModalBody>
      <CForm>
        <div class="mb-3">
          <CFormInput
            v-model="bookChapter.book_title"
            label="Book Title"
            required
          />
        </div>

        <div class="mb-3">
          <CFormInput
            v-model="bookChapter.chapter_title"
            label="Chapter Title"
            required
          />
        </div>

        <div class="mb-3">
          <CFormInput
            v-model="bookChapter.isbn"
            label="ISBN"
            required
          />
        </div>

        <div class="mb-3">
          <CFormInput
            v-model="bookChapter.publisher"
            label="Publisher"
            required
          />
        </div>

        <div class="mb-3">
          <CFormInput
            v-model="bookChapter.book_type"
            label="Book Type"
            required
          />
        </div>
      </CForm>
    </CModalBody>

    <CModalFooter>
      <CButton color="secondary" @click="showAddBookChapterModal = false">Batal</CButton>
      <CButton color="primary" @click="submitBookChapter">Simpan</CButton>
    </CModalFooter>
  </CModal>

<!--modal jurnal-->
<CModal :visible.sync="showAddJournalModal">
  <CModalHeader>
    <strong>Tambah Journal</strong>
  </CModalHeader>

  <CModalBody>
    <CForm>

      <div class="mb-3">
        <CFormInput v-model="journal.journal_name" label="Nama Journal" required />
      </div>

      <div class="mb-3">
        <CFormInput v-model="journal.issn" label="ISSN" required />
      </div>

      <div class="mb-3">
        <CFormInput v-model="journal.eissn" label="E-ISSN" required />
      </div>

      <div class="mb-3">
        <CFormInput
          v-model.number="journal.volume"
          label="Volume"
          type="number"
          step="1"
          min="0"
          required
        />

      </div>

      <div class="mb-3">
        <CFormInput
          v-model.number="journal.issue"
          label="Issue"
          type="number"
          step="1"
          min="0"
          required
        />

      </div>

      <div class="mb-3">
        <CFormInput v-model="journal.sinta_category" label="Sinta Category" required />
      </div>

      <div class="mb-3">
        <CFormInput v-model="journal.international_category" label="International Category" required />
      </div>

    </CForm>
  </CModalBody>

  <CModalFooter>
    <CButton color="secondary" @click="showAddJournalModal = false">Batal</CButton>
    <CButton color="primary" @click="submitJournal">Simpan</CButton>
  </CModalFooter>
</CModal>
 <!-- Modal untuk Menambahkan Publikasi -->
  <CModal :visible="showAddPublicationModal" @close="showAddPublicationModal = false">
    <CModalHeader>
      <CModalTitle>Tambah Publikasi Baru</CModalTitle>
    </CModalHeader>
    <CModalBody>
      <CForm @submit.prevent="submitNewPublication">
        <CFormSelect
          v-model="newPublication.publication_type"
          :options="[
            { label: 'Pilih Tipe', value: '' },
            { label: 'Journal', value: 'Journal' },
            { label: 'Proceeding', value: 'Proceeding' },
            { label: 'Book', value: 'Book' },
            { label: 'Book Chapter', value: 'Book Chapter' }
          ]"
          label="Tipe Publikasi"
          required
        />

        <CFormInput v-model="newPublication.title" label="Judul" required />
        <CFormInput v-model="newPublication.subject" label="Subjek" required />
        <CFormInput v-model="newPublication.publication_date" label="Tanggal Publikasi" type="date" required />
        <CFormInput v-model="newPublication.link" label="Link" required />

        <!-- Field Journal -->
        <template v-if="newPublication.publication_type === 'Journal'">
         <!-- Pilihan Indexed In -->
          <CFormSelect
            v-model="newPublication.indexed_in"
            label="Indexed In"
            :options="[
              'pilih',
              'Internasional bereputasi',
              'Internasional tidak bereputasi',
              'Nasional'
            ]"
          />

          <!-- Pilihan Tingkat Jurnal Berdasarkan Indexed In -->
          <!-- Internasional bereputasi -->
          <CFormSelect
            v-if="newPublication.indexed_in === 'Internasional bereputasi'"
            v-model="newPublication.journal_level"
            label="Tingkat Jurnal"
            :options="[
              'pilih',
              'Scopus Q1',
              'Scopus Q2',
              'Scopus Q3',
              'Scopus Q4',
              'WOS'
            ]"
          />

          <!-- Internasional tidak bereputasi -->
          <div v-else-if="newPublication.indexed_in === 'Internasional tidak bereputasi'">
            <CFormSelect
              v-model="newPublication.journal_level"
              label="Tingkat Jurnal"
              :options="[
                'pilih',
                'ICI',
                'DOAJ',
                'EBSCo',
                'lainnya'
              ]"
            />
            <CFormSelect
              v-model="newPublication.indexed"
              label="Index"
              :options="[
                'pilih',
                'Terindeks',
                'Tidak Terindeks'
              ]"
            />
            <!-- Jika pilih "lainnya", munculkan input manual -->
            <CFormInput
              v-if="newPublication.journal_level === 'lainnya'"
              v-model="newPublication.journal_level_lainnya"
              label="Isi Tingkat Jurnal Lainnya"
            />
          </div>

          <!-- Nasional -->
          <CFormSelect
            v-else-if="newPublication.indexed_in === 'Nasional'"
            v-model="newPublication.journal_level"
            label="Tingkat Jurnal"
            :options="[
              'pilih',
              'Sinta 1',
              'Sinta 2',
              'Sinta 3',
              'Sinta 4',
              'Sinta 5',
              'Sinta 6',
              'Tidak Sinta'
            ]"
          />
          <CFormInput v-model="newPublication.journal_name" label="Nama Jurnal" required />
          <CFormInput
            v-model.number="newPublication.volume"
            label="Volume"
            type="number"
            step="1"
            min="0"
            required
          />

          <CFormInput
          v-model.number="newPublication.issue"
          label="Issue"
          type="number"
          step="1"
          min="0"
          required
        />

          <CFormInput v-model="newPublication.pages" label="Halaman" required />
          <CFormInput v-model="newPublication.issn" label="ISSN" required />
          <CFormInput v-model="newPublication.doi" label="DOI" required />
          <CFormInput v-model="newPublication.article_link" label="Link Artikel" required />
        </template>

        <!-- Field Proceeding -->
        <template v-else-if="newPublication.publication_type === 'Proceeding'">
          <!-- Pilihan Indexed In -->
          <CFormSelect
            v-model="newPublication.indexed_in"
            label="Indexed In"
            :options="[
              'pilih',
              'Internasional bereputasi',
              'Internasional tidak bereputasi',
              'Nasional'
            ]"
          />

          <!-- Pilihan Tingkat Jurnal Berdasarkan Indexed In -->
          <!-- Internasional bereputasi -->
          <CFormSelect
            v-if="newPublication.indexed_in === 'Internasional bereputasi'"
            v-model="newPublication.journal_level"
            label="Tingkat Jurnal"
            :options="[
              'pilih',
              'Scopus Q1',
              'Scopus Q2',
              'Scopus Q3',
              'Scopus Q4',
              'WOS'
            ]"
          />

          <!-- Internasional tidak bereputasi -->
          <div v-else-if="newPublication.indexed_in === 'Internasional tidak bereputasi'">
            <CFormSelect
              v-model="newPublication.journal_level"
              label="Tingkat Jurnal"
              :options="[
                'pilih',
                'ICI',
                'DOAJ',
                'EBSCo',
                'lainnya'
              ]"
            />
            <CFormSelect
              v-model="newPublication.indexed"
              label="Index"
              :options="[
                'pilih',
                'Tidak Terindeks',
                'Terindeks'
              ]"
            />

            <!-- Jika pilih "lainnya", munculkan input manual -->
            <CFormInput
              v-if="newPublication.journal_level === 'lainnya'"
              v-model="newPublication.journal_level_lainnya"
              label="Isi Tingkat Jurnal Lainnya"
            />
          </div>

          <!-- Nasional -->
          <CFormSelect
            v-else-if="newPublication.indexed_in === 'Nasional'"
            v-model="newPublication.journal_level"
            label="Tingkat Jurnal"
            :options="[
              'pilih',
              'Sinta 1',
              'Sinta 2',
              'Sinta 3',
              'Sinta 4',
              'Sinta 5',
              'Sinta 6',
              'Tidak Sinta'
            ]"
          />
          <CFormInput v-model="newPublication.conference_name" label="Nama Konferensi" required />
          <CFormInput v-model="newPublication.conference_date" label="Tanggal Konferensi" type="date" required />
          <CFormInput v-model="newPublication.organizer" label="Penyelenggara" required />
          <CFormInput v-model="newPublication.isbn" label="ISBN" required />
          <CFormInput v-model="newPublication.proceeding_link" label="Link Proceeding" required />
        </template>

        <!-- Field Book -->
        <template v-else-if="newPublication.publication_type === 'Book'">
          <CFormInput v-model="newPublication.isbn" label="ISBN" required />
          <CFormInput v-model="newPublication.publisher" label="Penerbit" required />
          <CFormInput v-model="newPublication.total_pages" label="Jumlah Halaman" required />
          <CFormSelect
            v-model="newPublication.book_type"
            label="Jenis Buku"
            :options="[
              'pilih',
              'Buku Ajar',
              'Buku Referensi',
              'Monograf'
            ]"
          />
        </template>

        <!-- Field Book Chapter -->
        <template v-else-if="newPublication.publication_type === 'Book Chapter'">
          <CFormInput v-model="newPublication.isbn" label="ISBN" required />
          <CFormInput v-model="newPublication.book_title" label="Judul Buku" required />
          <CFormInput v-model="newPublication.chapter_title" label="Judul Chapter" required />
          <CFormInput v-model="newPublication.chapter_number" label="Nomor Chapter" required />
          <CFormInput v-model="newPublication.chapter_pages" label="Halaman Chapter" required />
          <CFormInput v-model="newPublication.book_type" label="Tipe Buku" required />
          <CFormInput v-model="newPublication.related_subject" label="Subjek Terkait (Buku Ajar)" />
          <CFormSelect
            v-model="newPublication.book_type"
            label="Jenis Chapter"
            :options="[
              'pilih',
              'Hasil Penelitian',
              'Pengembangan Pengetahuan'
            ]"
          />
        </template>

        <div class="mt-4 d-flex justify-content-end">
          <CButton color="secondary" @click="showAddPublicationModal = false">Batal</CButton>
          <CButton color="success" type="submit" class="ms-2">Simpan</CButton>
        </div>
      </CForm>
    </CModalBody>
  </CModal>



  <!-- Modal untuk Menambahkan Penelitian -->
  <CModal :visible="showAddResearchModal" @close="showAddResearchModal = false">
    <CModalHeader>
      <CModalTitle>Tambah Penelitian Baru</CModalTitle>
    </CModalHeader>
    <CModalBody>
      <CForm @submit.prevent="submitNewResearch">
        <CFormInput v-model="newResearch.project_title" label="Judul Penelitian" required />
        <CFormInput v-model="newResearch.funding_amount" label="Pendanaan" type="number" required />
  <div class="mb-3">
    <label class="form-label">Tahun Awal Akademik</label>
    <CFormSelect
      v-model="startYearNew"
      :options="yearRange.map(y => ({ value: y, label: y }))"
      placeholder="Pilih Tahun Awal"
    />
  </div>

  <div class="mb-3">
    <label class="form-label">Tahun Akhir Akademik</label>
    <CFormSelect
      v-model="endYearNew"
      :options="yearRange.map(y => ({ value: y, label: y }))"
      placeholder="Pilih Tahun Akhir"
    />
  </div>

  <!-- Untuk debug atau readonly jika ingin disembunyikan -->
  <div class="mb-3 d-none">
    <label class="form-label">Tahun Akademik (gabungan)</label>
    <CFormInput
      v-model="newResearch.academic_year"
      readonly
    />
  </div>

        <CFormInput v-model="newResearch.research_start_date" label="Tanggal Mulai Penelitian" type="date" required />
        <CFormInput v-model="newResearch.research_end_date" label="Tanggal Selesai Penelitian" type="date" required />
        <CFormInput v-model="newResearch.agreement_start_date" label="Tanggal Awal Perjanjian" type="date" required />
        <CFormInput v-model="newResearch.agreement_end_date" label="Tanggal Akhir Perjanjian" type="date" required />
        <CFormInput
            v-model="newResearch.username"
            label="Username"
            :readonly="true"
            required
            class="d-none"
          />
          <CFormSelect
            v-model="newResearch.semester"
            label="Semester"
            required
          >
            <option value="">Pilih Semester</option>
            <option value="Gasal">Gasal</option>
            <option value="Genap">Genap</option>
          </CFormSelect>

        <CModalFooter>
          <CButton color="secondary" @click="showAddResearchModal = false">Batal</CButton>
          <CButton color="success" type="submit">Simpan</CButton>
        </CModalFooter>
      </CForm>
    </CModalBody>
  </CModal>

  <!-- Popup Tim Peneliti -->
  <CModal
    :visible="showResearchTeamPopup"
    @close="closeResearchTeamPopup"
    size="xl"
  >
    <CModalHeader>
      <CModalTitle>Tim Peneliti</CModalTitle>
    </CModalHeader>

    <CModalBody>
      <CButton
        color="success"
        class="mb-3"
        @click="
          showModal = true;
          newMember.research_project_id = newMember.research_project_id;
        "
      >
        Tambah Tim
      </CButton>
      <CModal :visible="showModal" @close="showModal = false">
        <CModalHeader>
          <CModalTitle>Tambah Anggota Tim</CModalTitle>
        </CModalHeader>
        <CModalBody>
          <CForm @submit.prevent="submitForm">
            <CFormInput v-model="newMember.name" label="Nama" required />
            <CFormSelect
              v-model="newMember.researcher_type"
              label="Role Peneliti"
              required
            >
              <option value="">Pilih Role</option>
              <option value="Dosen">Dosen</option>
              <option value="Mahasiswa">Mahasiswa</option>
            </CFormSelect>
            <CFormSelect
              v-model="newMember.position"
              label="Posisi"
              required
            >
              <option value="">Pilih Posisi</option>
              <option value="Ketua">Ketua</option>
              <option value="Anggota 1">Anggota 1</option>
              <option value="Anggota 2">Anggota 2</option>
              <option value="Anggota 3">Anggota 3</option>
              <option value="Anggota 4">Anggota 4</option>
              <option value="Anggota 5">Anggota 5</option>
              <option value="Anggota 6">Anggota 6</option>
              <option value="Anggota 7">Anggota 7</option>
              <option value="Anggota 8">Anggota 8</option>
              <option value="Anggota 9">Anggota 9</option>
              <option value="Anggota 10">Anggota 10</option>
            </CFormSelect>
            <CFormSelect
              v-model="newMember.jabatan_anggota"
              label="Jabatan Anggota"
              required
            >
              <option value="">Pilih Jabatan</option>
              <option value="Asisten ahli">Asisten ahli</option>
              <option value="Lektor">Lektor</option>
              <option value="Lektor Kepala">Lektor Kepala</option>
              <option value="Guru besar">Guru besar</option>
              <option value="Guru besar">Mahasiswa</option>
            </CFormSelect>
            <CFormInput
              v-model="newMember.study_program"
              label="Program Studi"
              required
            />
            <CFormInput v-model="newMember.phone" label="Telepon" required />
            <CFormInput
              v-model="newMember.email"
              label="Email"
              type="email"
              required
            />
            <CFormInput v-model="newMember.nik" label="NIK / NPK" required />
            <CFormInput v-model="newMember.nidn" label="NIDN" />
            <p></p>

            <CModalFooter>
              <CButton color="secondary" @click="showModal = false"
                >Batal</CButton
              >
              <CButton
                type="submit"
                color="success"
                @click="openResearchTeamPopupV2(research)"
                >Simpan</CButton
              >
            </CModalFooter>
          </CForm>
        </CModalBody>
      </CModal>
      <div class="table-responsive">
        <CTable striped class="wide-table">
          <CTableHead>
            <CTableRow>
              <CTableHeaderCell>Nama</CTableHeaderCell>
              <CTableHeaderCell>Role</CTableHeaderCell>
              <CTableHeaderCell>Posisi</CTableHeaderCell>
              <CTableHeaderCell>Jabatan</CTableHeaderCell>
              <CTableHeaderCell>Program Studi</CTableHeaderCell>
              <CTableHeaderCell>Telepon</CTableHeaderCell>
              <CTableHeaderCell>Email</CTableHeaderCell>
              <CTableHeaderCell>NIK / NPK</CTableHeaderCell>
              <CTableHeaderCell>NIDN</CTableHeaderCell>
              <CTableHeaderCell>Aksi</CTableHeaderCell>
            </CTableRow>
          </CTableHead>
          <CTableBody>
            <CTableRow v-for="member in selectedResearchTeam" :key="member.id">
              <CTableDataCell class="nowrap-text">{{
                member.name
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.researcher_type
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.position
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.jabatan_anggota
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.study_program
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.phone
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.email
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.nik
              }}</CTableDataCell>
              <CTableDataCell class="nowrap-text">{{
                member.nidn
              }}</CTableDataCell>
              <CTableDataCell>
                <CButton
                  color="warning"
                  size="sm"
                  @click="openEditMemberPopup(member)"
                  >Edit</CButton
                >
                <CButton
                  color="danger"
                  size="sm"
                  class="ms-2"
                  @click="deleteMember(member.id)"
                  >Delete</CButton
                >
              </CTableDataCell>
            </CTableRow>
          </CTableBody>
        </CTable>
      </div>
      <!-- popup edit -->
      <CModal :visible="showEditMemberPopup" @close="closeEditMemberPopup">
        <CModalHeader>
          <CModalTitle>Edit Anggota Tim</CModalTitle>
        </CModalHeader>
        <CModalBody>
          <CForm @submit.prevent="updateMember">
            <CFormInput v-model="editedMember.name" label="Nama" required />
            <CFormSelect
              v-model="editedMember.researcher_type"
              label="Role Peneliti"
              required
            >
              <option value="">Pilih Role</option>
              <option value="Dosen">Dosen</option>
              <option value="Mahasiswa">Mahasiswa</option>
            </CFormSelect>
            <CFormSelect
              v-model="editedMember.position"
              label="Posisi"
              required
            >
              <option value="">Pilih Posisi</option>
              <option value="Ketua">Ketua</option>
              <option value="Anggota 1">Anggota 1</option>
              <option value="Anggota 2">Anggota 2</option>
              <option value="Anggota 3">Anggota 3</option>
              <option value="Anggota 4">Anggota 4</option>
              <option value="Anggota 5">Anggota 5</option>
              <option value="Anggota 6">Anggota 6</option>
              <option value="Anggota 7">Anggota 7</option>
              <option value="Anggota 8">Anggota 8</option>
              <option value="Anggota 9">Anggota 9</option>
              <option value="Anggota 10">Anggota 10</option>
            </CFormSelect>
            <CFormSelect
              v-model="editedMember.jabatan_anggota"
              label="Jabatan Anggota"
              required
            >
              <option value="">Pilih Jabatan</option>
              <option value="Asisten ahli">Asisten ahli</option>
              <option value="Lektor">Lektor</option>
              <option value="Lektor Kepala">Lektor Kepala</option>
              <option value="Guru besar">Guru besar</option>
              <option value="Mahasiswa">Mahasiswa</option>
            </CFormSelect>
            <CFormInput
              v-model="editedMember.study_program"
              label="Program Studi"
              required
            />
            <CFormInput v-model="editedMember.phone" label="Telepon" required />
            <CFormInput
              v-model="editedMember.email"
              label="Email"
              type="email"
              required
            />
            <CFormInput v-model="editedMember.nik" label="NIK / NPK" required />
            <CFormInput v-model="editedMember.nidn" label="NIDN" />
            <p></p>
            <CModalFooter>
              <CButton color="secondary" @click="closeEditMemberPopup"
                >Batal</CButton
              >
              <CButton type="submit" color="success">Simpan</CButton>
            </CModalFooter>
          </CForm>
        </CModalBody>
      </CModal>
      <!-- popup edit -->
    </CModalBody>
  </CModal>

  <CModal
    :visible="showPublicationPopup"
    @close="closePublicationPopup"
    size="xl"
  >
    <CModalHeader>
      <CModalTitle>Publikasi Penelitian</CModalTitle>
    </CModalHeader>
    <CModalBody>
      <CButton
      v-if="selectedResearch?.publications?.length === 0"
  color="success"
  size="sm"
  v-b-tooltip.hover
  title="Tambahkan Publikasi"
  @click="
    showPublicationPopup = false;
    newPublication.research_project_id = selectedResearch?.id;
    showAddPublicationModal = true;
  "
>
  Tambah Publikasi
</CButton>


      <div class="table-responsive">
        <CTable striped class="wide-table">
          <CTableHead>
            <CTableRow>
              <CTableHeaderCell>Judul Publikasi</CTableHeaderCell>
              <CTableHeaderCell>Tipe</CTableHeaderCell>
              <CTableHeaderCell>Subjek</CTableHeaderCell>
              <CTableHeaderCell>Tanggal Publikasi</CTableHeaderCell>
              <CTableHeaderCell>Link</CTableHeaderCell>
              <CTableHeaderCell>Indexed In</CTableHeaderCell>
              <CTableHeaderCell>Aksi</CTableHeaderCell>
            </CTableRow>
          </CTableHead>
          <CTableBody>
            <template
              v-for="publication in selectedPublications"
              :key="publication.id"
            >
              <!-- ROW UTAMA -->
              <CTableRow>
                <CTableDataCell class="nowrap-text">{{
                  publication.title
                }}</CTableDataCell>
                <CTableDataCell class="nowrap-text">{{
                  publication.publication_type
                }}</CTableDataCell>
                <CTableDataCell class="nowrap-text">{{
                  publication.subject
                }}</CTableDataCell>
                <CTableDataCell class="nowrap-text">{{
                  formatDate(publication.publication_date)
                }}</CTableDataCell>
                <CTableDataCell class="nowrap-text">{{
                  publication.link
                }}</CTableDataCell>
                <CTableDataCell class="nowrap-text">{{
                  publication.indexed_in
                }}</CTableDataCell>
                <CTableDataCell>
                  <CButton
                    color="primary"
                    size="sm"
                    class="me-2"
                    @click="toggleExpand(publication.id)"
                  >
                    {{
                      expandedPublication === publication.id
                        ? "Tutup"
                        : "Lihat Detail"
                    }}
                  </CButton>
                  <CButton
                    color="warning"
                    size="sm"
                    class="me-2"
                    @click="editPublication(publication.id)"
                  >
                    Edit
                  </CButton>
                </CTableDataCell>
              </CTableRow>

              <!-- Jika bukan Proceeding, tampilkan Book -->
<template v-if="publication.publication_type === 'Book'">
  <CTableRow v-if="expandedPublication === publication.id" class="bg-light">
    <CTableDataCell colspan="7">
      <CCard class="mb-3">
        <CCardHeader>
          <strong>📚 Detail Book Publication</strong>
        </CCardHeader>
        <CCardBody>

          <!-- 🔹 Baris 1: Informasi Dasar -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Publication Type:</strong><br /> {{ publication.publication_type }}
            </div>
            <div class="col-md-3">
              <strong>Title:</strong><br /> {{ publication.title }}
            </div>
            <div class="col-md-3">
              <strong>Subject:</strong><br /> {{ publication.subject }}
            </div>
            <div class="col-md-3">
              <strong>Publication Date:</strong><br />
{{ new Date(publication.publication_date).toLocaleDateString('id-ID') }}
            </div>
          </div>

          <!-- 🔹 Baris 2: Informasi Penerbit -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Publisher:</strong><br /> {{ publication.publisher || '-' }}
            </div>
            <div class="col-md-3">
              <strong>ISBN:</strong><br /> {{ publication.isbn || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Total Pages:</strong><br /> {{ publication.total_pages || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Link:</strong><br />
              <a :href="publication.link" target="_blank">{{ publication.link }}</a>
            </div>
          </div>

          <!-- 🔹 Baris 3: Tautan -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Book Type:</strong><br /> {{ publication.book_type }}
            </div>
            <div class="col-md-3">
              <strong>Created At:</strong><br /> {{ new Date(publication.created_at).toLocaleString() }}
            </div>
            <div class="col-md-3">
              <strong>Updated At:</strong><br /> {{ new Date(publication.updated_at).toLocaleString() }}
            </div>
          </div>
        </CCardBody>
      </CCard>
    </CTableDataCell>
  </CTableRow>
</template>

              <!-- Jika bukan Proceeding, tampilkan Book Chapter -->
<template v-if="publication.publication_type === 'Book Chapter'">
  <CTableRow v-if="expandedPublication === publication.id" class="bg-light">
    <CTableDataCell colspan="7">
      <CCard class="mb-3">
        <CCardHeader>
          <strong>📘 Detail Book Chapter Publication</strong>
        </CCardHeader>
        <CCardBody>

          <!-- 🔹 Baris 1: Informasi Umum -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Publication Type:</strong><br /> {{ publication.publication_type }}
            </div>
            <div class="col-md-3">
              <strong>Title:</strong><br /> {{ publication.title }}
            </div>
            <div class="col-md-3">
              <strong>Subject:</strong><br /> {{ publication.subject }}
            </div>
            <div class="col-md-3">
              <strong>Publication Date:</strong><br />
{{ new Date(publication.publication_date).toLocaleDateString('id-ID') }}
            </div>
          </div>

          <!-- 🔹 Baris 2: Informasi Buku -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Book Title:</strong><br /> {{ publication.book_title || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Jenis Chapter:</strong><br /> {{ publication.book_type || '-' }}
            </div>
            <div class="col-md-3">
              <strong>ISBN:</strong><br /> {{ publication.isbn || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Chapter Title:</strong><br /> {{ publication.chapter_title || '-' }}
            </div>
          </div>

          <!-- 🔹 Baris 3: Informasi Bab -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Chapter Number:</strong><br /> {{ publication.chapter_number || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Chapter Pages:</strong><br /> {{ publication.chapter_pages || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Related Subject:</strong><br /> {{ publication.related_subject || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Link:</strong><br />
              <a :href="publication.link" target="_blank">{{ publication.link }}</a>
            </div>
          </div>

          <!-- 🔹 Baris 4: Link & Tanggal -->
          <div class="row">
            <div class="col-md-3">
              <strong>Created At:</strong><br />
              {{ new Date(publication.created_at).toLocaleString() }}
            </div>
            <div class="col-md-3">
              <strong>Updated At:</strong><br />
              {{ new Date(publication.updated_at).toLocaleString() }}
            </div>
          </div>

        </CCardBody>
      </CCard>
    </CTableDataCell>
  </CTableRow>
</template>

              <!-- Jika publication_type adalah Journal -->
<template v-if="publication.publication_type === 'Journal'">
  <CTableRow v-if="expandedPublication === publication.id" class="bg-light">
    <CTableDataCell colspan="7">
      <CCard class="mb-3">
        <CCardHeader>
          <strong>📄 Detail Journal Publication</strong>
        </CCardHeader>
        <CCardBody>

          <!-- 🔹 Baris 1: Info Umum -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Publication Type:</strong><br /> {{ publication.publication_type }}
            </div>
            <div class="col-md-3">
              <strong>Title:</strong><br /> {{ publication.title }}
            </div>
            <div class="col-md-3">
              <strong>Subject:</strong><br /> {{ publication.subject }}
            </div>
            <div class="col-md-3">
              <strong>Publication Date:</strong><br />
{{ new Date(publication.publication_date).toLocaleDateString('id-ID') }}
            </div>
          </div>

          <!-- 🔹 Baris 2: Detail Jurnal -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Volume:</strong><br /> {{ publication.volume || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Issue:</strong><br /> {{ publication.issue || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Pages:</strong><br /> {{ publication.pages || '-' }}
            </div>
            <div class="col-md-3">
              <strong>ISSN:</strong><br /> {{ publication.issn || '-' }}
            </div>
          </div>

          <!-- 🔹 Baris 3: Link & Identitas -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>DOI:</strong><br /> {{ publication.doi || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Indexed In:</strong><br /> {{ publication.indexed_in }}
            </div>
            <div class="col-md-3">
              <strong>Index:</strong><br /> {{ publication.indexed || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Journal Level:</strong><br /> {{ publication.journal_level || '-' }}
            </div>
            
          </div>

          <!-- 🔹 Baris 4: Metadata -->
          <div class="row">
            <div class="col-md-3">
              <strong>Article Link:</strong><br />
              <a v-if="publication.article_link" :href="publication.article_link" target="_blank">{{ publication.article_link }}</a>
              <span v-else>-</span>
            </div>
            <div class="col-md-3">
              <strong>Journal Name:</strong><br /> {{ publication.journal_name || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Link:</strong><br />
              <a :href="publication.link" target="_blank">{{ publication.link }}</a>
            </div>
            <div class="col-md-3">
              <strong>Created At:</strong><br /> {{ new Date(publication.created_at).toLocaleString() }}
            </div>
          </div>

          <!-- 🔹 Baris 5: Metadata -->
          <div class="row">
            <div class="col-md-3">
              <strong>Updated At:</strong><br /> {{ new Date(publication.updated_at).toLocaleString() }}
            </div>
          </div>

        </CCardBody>
      </CCard>
    </CTableDataCell>
  </CTableRow>
</template>



              <!-- Jika Proceeding, hanya tampilkan Proceeding -->
              <template v-if="publication.publication_type === 'Proceeding'">
  <CTableRow v-if="expandedPublication === publication.id" class="bg-light">
    <CTableDataCell colspan="7">
      <CCard class="mb-3">
        <CCardHeader>
          <strong>📑 Detail Proceeding Publication</strong>
        </CCardHeader>
        <CCardBody>

          <!-- 🔹 Baris 1: Info Umum -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Publication Type:</strong><br /> {{ publication.publication_type }}
            </div>
            <div class="col-md-3">
              <strong>Title:</strong><br /> {{ publication.title }}
            </div>
            <div class="col-md-3">
              <strong>Subject:</strong><br /> {{ publication.subject }}
            </div>
            <div class="col-md-3">
              <strong>Publication Date:</strong><br />
{{ new Date(publication.publication_date).toLocaleDateString('id-ID') }}
            </div>
          </div>

          <!-- 🔹 Baris 2: Konferensi -->
          <div class="row mb-3">
            <div class="col-md-3">
              <strong>Conference Name:</strong><br /> {{ publication.conference_name || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Conference Date:</strong><br /> {{ publication.conference_date || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Organizer:</strong><br /> {{ publication.organizer || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Link:</strong><br />
              <a :href="publication.link" target="_blank">{{ publication.link }}</a>
            </div>
          </div>

          <!-- 🔹 Baris 3: Index dan Tautan -->
          <div class="row mb-3">

            <div class="col-md-3">
              <strong>ISBN:</strong><br /> {{ publication.isbn || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Indexed In:</strong><br /> {{ publication.indexed_in || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Journal Level:</strong><br /> {{ publication.journal_level || '-' }}
            </div>
            <div class="col-md-3">
              <strong>Index:</strong><br /> {{ publication.indexed || '-' }}
            </div>
          </div>

          <!-- 🔹 Baris 4: Proceeding & Metadata -->
          <div class="row">
            <div class="col-md-3">
              <strong>Proceeding Link:</strong><br />
              <a v-if="publication.proceeding_link" :href="publication.proceeding_link" target="_blank">{{ publication.proceeding_link }}</a>
              <span v-else>-</span>
            </div>
            <div class="col-md-3">
              <strong>Created At:</strong><br /> {{ new Date(publication.created_at).toLocaleString() }}
            </div>
            <div class="col-md-4">
              <strong>Updated At:</strong><br /> {{ new Date(publication.updated_at).toLocaleString() }}
            </div> 
          </div>

        </CCardBody>
      </CCard>
    </CTableDataCell>
  </CTableRow>
</template>
            </template>
          </CTableBody>
        </CTable>
        <!-- Popup Modal -->
        <CModal v-model="isApprovalPopupOpen">
          <CModalHeader>
            <CModalTitle>Setujui Penelitian</CModalTitle>
          </CModalHeader>
          <CModalBody>
            <CForm>
              <CFormGroup>
                <CLabel for="approvalStatus">Status Persetujuan</CLabel>
                <CSelect v-model="approvalData.approval_status">
                  <option value="approved">Disetujui</option>
                  <option value="rejected">Ditolak</option>
                </CSelect>
              </CFormGroup>

              <CFormGroup>
                <CLabel for="approvalNotes">Catatan</CLabel>
                <CTextarea v-model="approvalData.approval_notes" rows="3" />
              </CFormGroup>
            </CForm>
          </CModalBody>
          <CModalFooter>
            <CButton color="secondary" @click="isApprovalPopupOpen = false">
              Batal
            </CButton>
            <CButton color="primary" @click="submitApproval"> Kirim </CButton>
          </CModalFooter>
        </CModal>
      </div>
    </CModalBody>
  </CModal>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch, nextTick, toRaw, computed  } from "vue";
import { CButton, CModal, CModalBody, CModalFooter, CFormInput } from '@coreui/vue';
import axios from "axios";
import { CIcon } from "@coreui/icons-vue";
import ExcelJS from "exceljs";
import { saveAs } from "file-saver";
import { jsPDF } from 'jspdf';
import autoTable from 'jspdf-autotable';
import {
  cilPeople,
  cilLibrary,
  cilPencil,
  cilTrash,
  cilCheckCircle,
} from "@coreui/icons";

const userName = localStorage.getItem('user_name') || '';
const userRole = localStorage.getItem('user_role') || '';
const researchProjects = ref([]);
const showResearchTeamPopup = ref(false);
const showAddPublicationModal = ref(false);
const showPublicationPopup = ref(false);
const showAddJournalModal = ref(false);
const showAddBookChapterModal = ref(false);
const showAddProceedingModal = ref(false); 
const showAddResearchModal = ref(false);
const searchQuery = ref('');
const itemsPerPage = ref(10);
const currentPage = ref(1);
const newResearchTeam = ref(false);
const showEditResearchPopup = ref(false);
const isModalVisibleProceeding = ref(false);

const editedResearch = ref({});
const publication = ref(null);
const publicationId = ref(null);
const selectedResearchTeam = ref([]);
const selectedPublications = ref([]);
const selectedResearch = ref(null);
const expandedPublication = ref(null);
const approvalData = ref({});
const showApprovalPopup = ref(false);
const pollingInterval = 5000;
let intervalId = null;
const showEditMemberPopup = ref(false);
const editedMember = ref({});
const showModal = ref(false);
const selectedResearchProject = ref(null);
const now = new Date();
const options = { day: 'numeric', month: 'long', year: 'numeric' };
const formattedDate = now.toLocaleDateString('id-ID', options);


async function downloadDocument(id, type) {
  try {
    const { data } = await axios.get(`http://localhost:8000/api/research-projects/${id}`)
    const doc = new jsPDF()
    let y = 20

    doc.setFontSize(14)

    if (type === 'surat-tugas') {
      const pageWidth = doc.internal.pageSize.getWidth();
      doc.setFont('times', 'bold');
      y += 10;

      doc.setFontSize(16);
      doc.text('SURAT TUGAS PENELITIAN', pageWidth / 2, y, { align: 'center' });
      doc.line(pageWidth / 2 - 40, y + 1, pageWidth / 2 + 40, y + 1);
      y += 5;

      doc.setFont('times', 'normal');
      doc.setFontSize(12);
      doc.text('Nomor : ' + data.spkp_number, pageWidth / 2, y, { align: 'center', maxWidth: 170 });
      y += 15;

      doc.setFontSize(12);
      doc.text('Kepala LPPM STIE Malangkucecwara menugaskan kepada dosen berikut ini untuk ', 25, y, { align: 'left' });
      y += 5;
      doc.setFontSize(12);
      doc.text('melaksanakan penelitian dengan judul : ', 25, y, { align: 'left' });
      y += 5;
      doc.setFont('times', 'bold');
      doc.setFontSize(12);
      doc.text('"'+ data.project_title + '"', pageWidth / 2, y, { align: 'center' }); 
      y += 5;

autoTable(doc, {
  startY: y,
  head: [[ 
  'NO', 
  'NAMA PENELITI', 
  'NIK/NIDN\nJABATAN\nFUNGSIONAL', 
  'RENCANA PUBLIKASI\na. Submit / LOA\nb. Status Jurnal\nc. Nama Jurnal, Volume dan Waktu Terbit\nd. Belum Publikasi',
  'NAMA\nMAHASISWA\nYANG\nTERLIBAT'
]]
, // Kosongkan header karena kita custom
  body: (data.research_team || []).map((member, index) => [
    (index + 1).toString(),
    member.name || '-',
    `NIK:${member.nik || '-'}\nNIDN:${member.nidn || '-'}\n${member.jabatan_anggota || '-'}`,
    member.jabatan_anggota || '-'
  ]),
    styles: {
      font: 'times',
      fontSize: 10,
      lineHeight: 1.4,
      cellPadding: 4,
      valign: 'middle',
      halign: 'left',
      lineWidth: 0.5,              // 🔸 Ini menebalkan garis
      lineColor: [0, 0, 0],      // 🔸 Hitam
      textColor: [0, 0, 0]
    },
    headStyles: {
      fontStyle: 'bold',
      fontSize: 10,
      fillColor: [58, 77, 130],
      textColor: 255,
      valign: 'middle',
      halign: 'left',
      cellPadding: 4, // normal padding
      lineWidth: 0.75,             // 🔸 Tebal sedikit untuk header
      lineColor: [0, 0, 0]         // 🔸 Hitam
    },
    theme: 'grid',
    columnStyles: {
      0: { cellWidth: 13 },
      1: { cellWidth: 40 },
      2: { cellWidth: 50 },
      3: { cellWidth: 40 },
      3: { cellWidth: 40 }
    },
    didParseCell: function (data) {
      if (data.section === 'head') {
        data.row.height = 10; // Sesuaikan tingginya secukupnya
      }
    }
  });
      y = doc.lastAutoTable.finalY + 10;
      y += 5;
      doc.setFont('times', 'normal');
      doc.text('Hal-hal yang harus dilakukan oleh dosen terkait dengan kegiatan penelitan adalah :', 25, y, { align: 'left' });
      y += 5;
      doc.text('   1. Mengajukan proposal penelitian', 25, y, { align: 'left' });
      y += 5;
      doc.text('   2. Melaksanakan seminar proposal dan hasil penelitian', 25, y, { align: 'left' });
      y += 5;
      doc.text('   3. Mengikutsertakan mahasiswa dalam kegiatan penelitian', 25, y, { align: 'left' });
      y += 5;
      doc.text('   4. Menyerahkan hasil penelitian', 25, y, { align: 'left' });
      y += 5;
      doc.text('   5. Mempublikasikan hasil penelitian ke jurnal', 25, y, { align: 'left' });
      y += 5;
      doc.text('Demikian surat tugas ini disampaikan untuk dipergunakan dan dilaksanakan dengan penuh ', 25, y, { align: 'left' });
      y += 5;
      doc.text('tanggung jawab.', 25, y, { align: 'left' });
      y += 20;  
      doc.setFontSize(12);
      doc.text(`Malang, ${formattedDate}`, pageWidth - 91, y, { align: 'left' });
      y += 5;
      doc.text('Kepala LPPM STIE Malangkucecwara', pageWidth - 25, y, { align: 'right' });
      y += 30;

      doc.setFontSize(12);
      doc.text('Dr.Dra. Siti Munfaqiroh,M.Si.,', pageWidth - 38, y, { align: 'right' });
      y += 5;

      doc.setFontSize(12);
      doc.text('NIK: 202.710.232', pageWidth - 35, y, { align: 'right' });
      y += 15;

    } // Asumsikan kamu sudah inisialisasi jsPDF
// dan fungsi getImageBase64 sudah siap

else if (type === 'mou') {
  const ketua = data.research_team.find(m => m.position === 'Ketua');
  const mahasiswa = data.research_team.filter(m => m.position !== 'Ketua');
  const dana = `Rp ${Number(data.funding_amount || 0).toLocaleString('id-ID')}`;
  const periode = `${formatDate(data.agreement_start_date)} - ${formatDate(data.agreement_end_date)}`;
  const periode1 = `${formatDate(data.agreement_start_date)}`;
  const periode2 = `${formatDate(data.agreement_end_date)}`;
  const judul = data.project_title || '-';

  const pageWidth = doc.internal.pageSize.getWidth();
  const pageHeight = doc.internal.pageSize.getHeight();
  const pageMargin = 25;
  const indentX = pageMargin + 10;
  const centerX = pageWidth / 2;
  let y = 30;
function formatLongDate(date = new Date()) {
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  const day = days[date.getDay()];
  const dayNumber = date.getDate();
  const month = months[date.getMonth()];
  const year = date.getFullYear();

  return `Pada hari ini, ${day}, ${dayNumber} ${month} ${year}, kami yang bertanda tangan di bawah ini :`;
}

  function checkPageBreak(increment) {
    if (y + increment > pageHeight - 30) {
      doc.addPage();
      y = 30;
    }
  }

  await getImageBase64('https://i0.wp.com/web.stie-mce.ac.id/wp-content/uploads/2015/03/P3M-1.png?ssl=1')
    .then((imgData) => {
      doc.addImage(imgData, 'PNG', pageMargin, y - 10, 22, 22);
    });

  doc.setFontSize(11);
  doc.setFont('times', 'bold');
  doc.text('LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT', centerX, y, { align: 'center' }); y += 6;
  doc.text('STIE MALANGKUCECWARA MALANG', centerX, y, { align: 'center' }); y += 6;

  doc.setFont('times', 'normal');
  doc.text('Jl. Terusan Candi Kalasan Malang Tlp.491813 PSW 116 Fax 495619', centerX, y, { align: 'center' }); y += 6;
  doc.text('Web:http://www.stie-mce.ac.id, e-mail address: smunf@stie-mce.ac.id', centerX, y, { align: 'center' }); y += 4;

  doc.setLineWidth(1);
  doc.line(pageMargin, y, pageWidth - pageMargin, y); y += 10;

  doc.setFontSize(12);
  doc.setFont('times', 'bold');
  doc.text('SURAT PERJANJIAN KONTRAK PENELITIAN', centerX, y, { align: 'center' }); y += 8;

  doc.setFont('times', 'normal');
  doc.setFontSize(12);
 doc.text(`No : ${data.spkp_number || '........../BAU.04/ ...../..........'}`, centerX, y, { align: 'center' }); y += 12;

  doc.setFontSize(12);
  doc.text(formatLongDate(), pageMargin, y); y += 10;


  doc.text('Nama             : Dr. Dra. Siti Munfaqiroh, M.Si', indentX, y); y += 6;
  doc.text('NIK/NIDN    : 202.710.232 / 0728106801', indentX, y); y += 6;
  doc.text('Jabatan          : Kepala LPPM STIE Malangkucecwara Malang', indentX, y); y += 10;
  doc.text('Dalam hal ini bertindak untuk dan atas nama Ketua STIE Malangkucecwara Malang', pageMargin, y); y += 6;
  doc.text('selanjutnya disebut Pihak Pertama', pageMargin, y); y += 10;

  doc.setFont('times', 'normal');
  doc.text(`Nama             : ${ketua?.name || '-'}`, indentX, y); y += 6;
  doc.setFont('times', 'normal');
  doc.text(`NIK/NIDN    : ${ketua?.nik || '-'} / ${ketua?.nidn || '-'}`, indentX, y); y += 10;

  mahasiswa.forEach((m, i) => {
    doc.text(`Nama             : ${i + 1}. ${m.name}`, indentX, y); y += 6;
    doc.text(`NIK/NIDN    : ${m?.nik || '-'} / ${m?.nidn || '-'}`, indentX, y); y += 10;
  });

  doc.text('Selaku peneliti, selanjutnya disebut sebagai Pihak Kedua', pageMargin, y); y += 10;

  const pasalList = [
    {
      judul: 'Pasal 1', sub: 'Maksud dan Tujuan',
      isi: 'Tujuan pemberian dana adalah untuk memberi bantuan dan memotivasi dosen dalam melaksanakan salah satu kegiatan Tri Dharma Perguruan Tinggi yaitu penelitian.'
    },
    {
      judul: 'Pasal 2', sub: 'Ruang Lingkup Kegiatan',
      isi: `Pihak Pertama dalam jabatannya tersebut di atas memberi tugas kepada Pihak Kedua untuk melaksanakan penelitian dengan judul :\n${judul}`
    },
    {
      judul: 'Pasal 3', sub: 'Jadwal Waktu Perjanjian',
      isi: `Perjanjian ini berlaku untuk jangka waktu duabelas bulan (dua semester), terhitung mulai tanggal ${periode1} sampai dengan tanggal  ${periode1}`
    },
    {
      judul: 'Pasal 4', sub: 'Sumber dana',
      isi: `Kegiatan penelitian ini didanai oleh STIE Malangkucecwara berdasarkan anggaran LPPM untuk tahun akademik Genap 2024 sebesar ${dana}`
    },
    {
      judul: 'Pasal 5', sub: 'Tim Peneliti',
      isi: `Susunan tim dalam kegiatan penelitian ini adalah :\n1. Peneliti Utama : ${ketua?.name || '-'}\n2. Anggota : ${mahasiswa.length}\n3. Nama Mahasiswa :`
    },
    {
      judul: 'Pasal 6', sub: 'Cara pembayaran',
      isi: 'Pembayaran biaya penelitian diberikan sesuai dengan aturan dan tata cara yang telah ditetapkan dalam peraturan STIE Malangkucecwara yaitu :\n1. Tahap pertama akan dicairkan sebesar 80% dari nilai kontrak dan diterimakan paling lambat satu minggu setelah terbit LOA\n2. Tahap kedua akan dicairkan lagi sebesar 20% dan diterimakan paling lambat satu minggu setelah Publis'
    },
    {
      judul: 'Pasal 7', sub: 'Hak dan Kewajiban',
      isi: '1. Hak dan Kewajiban Pihak Pertama :\na. Pihak Pertama berhak menetapkan jumlah dana penelitian untuk masing-masing dosen.\nb. Pihak Pertama berhak memberikan teguran kepada Pihak Kedua, baik secara langsung maupun tertulis, apabila dalam pelaksanaan kegiatan dan penggunaan dana tidak sesuai dengan kesepakatan.\nc. Pihak Pertama berhak menerima laporan hasil penelitian dan jurnal publikasi hasil penelitian dari Pihak Kedua.\n\n2. Hak dan Kewajiban Pihak Kedua :\na. Berhak memperoleh dana penelitian sesuai dengan ketetapan dari Pihak Pertama\nb. Wajib melakukan seminar proposal\nc. Wajib melaksanakan penelitian dan menyelenggarakan seminar hasil penelitian\nd. Wajib menyerahkan laporan hasil penelitian kepada Pihak Pertama dengan format yang telah ditentukan\ne. Wajib mempublikasikan hasil penelitian ke dalam jurnal\nf. Jika setelah satu tahun penelitian belum dapat diselesaikan maka pihak kedua wajib menyerahkan hasil penelitian dengan judul yang berbeda.'
    },
    {
      judul: 'Pasal 8', sub: 'Sanksi',
      isi: 'Segala kelalian baik yang disengaja maupun tidak disengaja, sehingga menyebabkan hasil penelitian tidak dapat diselesaikan sesuai batas waktu yang ditentukan akan mendapatkan sanksi sebagai berikut :\n1. Tidak diperbolehkan mengajukan usulan penelitian baru untuk periode berikutnya\n2. Pihak Kedua diberikan perpanjangan waktu penelitian selama 2 bulan'
    },
    {
      judul: 'Pasal 9', sub: 'Penutup',
      isi: 'Perjanjian ini berlaku sejak ditandatangani dan disetujui Pihak Pertama dan Pihak Kedua'
    }
  ];

pasalList.forEach(pasal => {
    checkPageBreak(20);
    doc.setFont('times', 'bold');
    doc.text(pasal.judul, centerX, y, { align: 'center' }); y += 6;
    doc.text(pasal.sub, centerX, y, { align: 'center' }); y += 6;
    doc.setFont('times', 'normal');

    if (pasal.judul === 'Pasal 2') {
      const [intro, judulPenelitian] = pasal.isi.split(':\n');
      const introLines = doc.splitTextToSize(intro + ':', pageWidth - pageMargin * 2);
      introLines.forEach(line => {
        checkPageBreak(6);
        doc.text(line, pageMargin, y); y += 6;
      });
      y += 2;
      doc.setFont('times', 'bold');
      checkPageBreak(10);
      doc.text(judulPenelitian, centerX, y, { align: 'center' }); y += 10;
      doc.setFont('times', 'normal');
    } 

else if (pasal.judul === 'Pasal 6') {

  doc.setFont('times', 'normal');

  const indent = pageMargin + 10;
  const maxWidth = pageWidth - pageMargin * 2;

  const lines = pasal.isi.split('\n');

  lines.forEach(line => {
    checkPageBreak(6);

    const match = line.trim().match(/^(\d+\.)\s+(.*)/);
    if (match) {
      const [_, nomor, kalimat] = match;
      const nomorWidth = doc.getTextWidth(nomor + ' ');
      const textX = indent + nomorWidth;

      const wrapped = doc.splitTextToSize(kalimat, maxWidth - nomorWidth - 10);

      // Baris pertama dengan nomor
      doc.text(nomor, indent, y);
      doc.text(wrapped[0], textX, y);
      y += 6;

      // Baris lanjutan menjorok
      for (let i = 1; i < wrapped.length; i++) {
        checkPageBreak(6);
        doc.text(wrapped[i], textX, y);
        y += 6;
      }
    } else {
      // Baris biasa (paragraf awal)
      const wrapped = doc.splitTextToSize(line.trim(), maxWidth);
      wrapped.forEach(w => {
        checkPageBreak(6);
        doc.text(w, pageMargin, y);
        y += 6;
      });
    }
  });
}
else if (pasal.judul === 'Pasal 8') {

  doc.setFont('times', 'normal');

  const indent = pageMargin + 10;
  const maxWidth = pageWidth - pageMargin * 2;

  const lines = pasal.isi.split('\n');

  lines.forEach(line => {
    checkPageBreak(6);

    const match = line.trim().match(/^(\d+\.)\s+(.*)/);
    if (match) {
      const [_, nomor, kalimat] = match;
      const nomorWidth = doc.getTextWidth(nomor + ' ');
      const textX = indent + nomorWidth;

      const wrapped = doc.splitTextToSize(kalimat, maxWidth - nomorWidth - 10);

      // Baris pertama dengan nomor
      doc.text(nomor, indent, y);
      doc.text(wrapped[0], textX, y);
      y += 6;

      // Baris lanjutan menjorok
      for (let i = 1; i < wrapped.length; i++) {
        checkPageBreak(6);
        doc.text(wrapped[i], textX, y);
        y += 6;
      }
    } else {
      // Baris biasa (paragraf awal)
      const wrapped = doc.splitTextToSize(line.trim(), maxWidth);
      wrapped.forEach(w => {
        checkPageBreak(6);
        doc.text(w, pageMargin, y);
        y += 6;
      });
    }
  });
}
else if (pasal.judul === 'Pasal 7') {
  doc.setFont('times', 'normal');

  const indentAngka = pageMargin + 10;
  const indentHuruf = pageMargin + 20;
  const maxWidth = pageWidth - pageMargin * 2;

  const lines = pasal.isi.split('\n');

  lines.forEach(line => {
    checkPageBreak(6);

    const trimmed = line.trim();

    // Pola angka (1., 2., dst)
    const matchAngka = trimmed.match(/^(\d+\.)\s+(.*)/);
    // Pola huruf (a., b., dst)
    const matchHuruf = trimmed.match(/^([a-z]\.)\s+(.*)/i);

    if (matchAngka) {
      const [_, nomor, kalimat] = matchAngka;
      const nomorWidth = doc.getTextWidth(nomor + ' ');
      const textX = indentAngka + nomorWidth;

      const wrapped = doc.splitTextToSize(kalimat, maxWidth - (indentAngka - pageMargin) - nomorWidth);

      doc.text(nomor, indentAngka, y);
      doc.text(wrapped[0], textX, y);
      y += 6;

      for (let i = 1; i < wrapped.length; i++) {
        checkPageBreak(6);
        doc.text(wrapped[i], textX, y);
        y += 6;
      }

    } else if (matchHuruf) {
      const [_, huruf, kalimat] = matchHuruf;
      const hurufWidth = doc.getTextWidth(huruf + ' ');
      const textX = indentHuruf + hurufWidth;

      const wrapped = doc.splitTextToSize(kalimat, maxWidth - (indentHuruf - pageMargin) - hurufWidth);

      doc.text(huruf, indentHuruf, y);
      doc.text(wrapped[0], textX, y);
      y += 6;

      for (let i = 1; i < wrapped.length; i++) {
        checkPageBreak(6);
        doc.text(wrapped[i], textX, y);
        y += 6;
      }

    } else {
      // Baris biasa
      const wrapped = doc.splitTextToSize(trimmed, maxWidth);
      wrapped.forEach(w => {
        checkPageBreak(6);
        doc.text(w, pageMargin, y);
        y += 6;
      });
    }
  });
}


else if (pasal.judul === 'Pasal 5') {
  doc.setFont('times', 'normal');

  const indent = pageMargin + 10;
  const subIndent = indent + 38;

  const isiLines = pasal.isi.split('\n');

  isiLines.forEach((line) => {
    checkPageBreak(6);

    if (/^1\./.test(line.trim()) || /^2\./.test(line.trim())) {
      doc.text(line.trim(), indent, y);
      y += 6;
    } else if (/^3\./.test(line.trim())) {
      // Baris awal + nama pertama
      const first = mahasiswa[0];
      const firstLine = `3. Nama Mahasiswa : - ${first.name}   ${first.nik}`;
      doc.text(firstLine, indent, y);
      y += 6;

      // Sisanya
      for (let i = 1; i < mahasiswa.length; i++) {
        const m = mahasiswa[i];
        const formatted = `- ${m.name}   ${m.nik}`;
        doc.text(formatted, subIndent, y);
        y += 6;
      }
    } 
    
    else {
      doc.text(line.trim(), pageMargin, y);
      y += 6;
    }
  });

  y += 4;
}

    else {
      const lines = doc.splitTextToSize(pasal.isi, pageWidth - pageMargin * 2);
      lines.forEach(line => {
        checkPageBreak(6);
        doc.text(line, pageMargin, y); y += 6;
      });
      y += 4;
    }
  });



  checkPageBreak(40);
  doc.text(`Malang, ${formatDate(data.agreement_end_date)}`, pageWidth - 70, y); y += 10;

  doc.text('Pihak Pertama', pageMargin, y);
  doc.text('Pihak Kedua', pageWidth - 70, y); y += 30;

  doc.text('Dr. Dra. Siti Munfaqiroh, M.Si', pageMargin, y);
  doc.text(`${ketua?.name || '-'}`, pageWidth - 70, y);
} else if (type === 'pengesahan') {
      const pageWidth = doc.internal.pageSize.getWidth();
      doc.text('HALAMAN PENGESAHAN', pageWidth / 2, y, { align: 'center' }); 
      y += 10;

      doc.setFontSize(12)
      const utama = data.research_team.find(m => m.position === 'Ketua')
      doc.text(`Nama Peneliti            : ${utama?.name || '-'}`, 20, y); y += 8
      doc.text(`Judul                          : ${data.project_title || '-'}`, 20, y); y += 10;

      doc.text('Peneliti / Pelaksana', 20, y); y += 8;
      doc.text(`Nama Lengkap          : ${utama?.name || '-'}`, 20, y); y += 8;
      doc.text('Perguruan Tinggi       : STIE Malangkucecwara', 20, y); y += 8;
      doc.text(`NIDN                          : ${utama?.nidn || '-'}`, 20, y); y += 8;
      doc.text(`Jabatan Fungsional    : ${utama?.jabatan_anggota || '-'}`, 20, y); y += 8;
      doc.text(`Program Studi            : ${utama?.study_program || '-'}`, 20, y); y += 8;
      doc.text(`Nomor HP                  : ${utama?.phone || '-'}`, 20, y); y += 8;
      doc.text(`Alamat Surel (e-mail) : ${utama?.email || '-'}`, 20, y); y += 10;

      // Tampilkan label
      doc.text('Anggota Peneliti:', 20, y); y += 8;

      // Ambil semua anggota yang bukan Ketua
      const anggota = data.research_team.filter(m => m.position !== 'Ketua');

      // Loop dan tampilkan setiap anggota
      anggota.forEach((angg, index) => {
        doc.text(`Anggota (${index + 1})`, 20, y); y += 8;
        doc.text(`Nama Lengkap      : ${angg.name || '-'}`, 25, y); y += 8;
        doc.text(`NPK                       : ${angg.nik || '-'}`, 25, y); y += 8;
        doc.text('Universitas             : STIE Malangkucecwara', 25, y); y += 10;
      });

      const tahun = data.research_start_date?.slice(0, 4) || '-';
      doc.text(`Tahun Pelaksanaan   : ${tahun}`, 20, y); y += 8;
      const biaya = data.funding_amount 
        ? `Rp ${Number(data.funding_amount).toLocaleString('id-ID')}` 
        : '-';

      doc.text(`Biaya Keseluruhan     : ${biaya}`, 20, y); y += 8;

      // --- Blok Tanda Tangan ---
  const leftX = 30;
  const rightX = pageWidth - 90;
  const centerX = pageWidth / 2;

  doc.text('Mengetahui,', leftX, y);
  doc.text('Malang,', rightX, y); y += 7;

  doc.text('Ketua', leftX, y);
  doc.text('Ketua Peneliti', rightX, y); y += 23;

  // Ruang untuk tanda tangan basah

  doc.text('( Drs. Bunyamin, MM, Ph.D )', leftX, y);
  doc.text(`( ${utama?.name || '-'} )`, rightX, y); y += 7;

  doc.text('NIK : 202.710.182', leftX, y);
  doc.text(`NIK : ${utama?.nik || '-'}`, rightX, y); y += 20;

  doc.text('Menyetujui,', centerX, y, { align: 'center' }); y += 23;
  doc.text('( Dr. Dra. Siti Munfaqiroh, M.Si )', centerX, y, { align: 'center' }); y += 7;
  doc.text('NIK : 202.710.232', centerX, y, { align: 'center' });

    } else if (type === 'penugasan-mahasiswa') {
doc.setFontSize(16);
const pageWidth = doc.internal.pageSize.getWidth();
const title = "LAPORAN PENUGASAN MAHASISWA";
const textWidth = doc.getTextWidth(title);
const centerX = (pageWidth - textWidth) / 2;

doc.text(title, centerX, y);
y += 10;
const ketua = data.research_team.find(m => m.position === 'Ketua');
const mahasiswa = data.research_team.filter(m => m.position !== 'Ketua');
const jumlahMahasiswa = mahasiswa.length;

autoTable(doc, {
  startY: y,
  head: [['NO', 'KETERANGAN', 'URAIAN']],
  body: [
    ['1', 'Judul Penelitian', `${data.project_title || '-'}`],
    ['2', 'Tahun', `${new Date().getFullYear()}`],
    ['3', 'Nama Dosen', `${ketua?.name || '-'}`],
    ['4', 'NIK/NIDN', `${ketua?.nik || '-'} / ${ketua?.nidn || '-'}`],
    ['5', 'Sumber Dana', `Rp ${Number(data.funding_amount || 0).toLocaleString('id-ID')}`],
    ['6', 'Jumlah Mahasiswa Yang terlibat', `${jumlahMahasiswa} Orang`],
    ['7', 'Diskripsi Tugas', 
      'Menyebarkan kuesioner\nMembantu pengumpulan data\nMembantu pengolahan data\nMembantu penyusunan laporan hasil penelitian'
    ]
  ],
  styles: {
    fontSize: 10,
    cellPadding: 3,
    textColor: 0,
    lineWidth: 0.1,
    lineColor: [0, 0, 0]
  },
  headStyles: {
    fillColor: [255, 255, 255],
    textColor: 0,
    fontStyle: 'bold',
    lineWidth: 0.1,
    lineColor: [0, 0, 0]
  },
  bodyStyles: {
    textColor: 0,
    lineWidth: 0.1,
    lineColor: [0, 0, 0]
  },
  tableLineWidth: 0.1,
  tableLineColor: [0, 0, 0]
});


  // Tabel mahasiswa
const anggota = data.research_team.filter(m => m.position !== 'Ketua');
const bodyRows = anggota.map(m => [m.nik || '-', m.name || '-', '']);

autoTable(doc, {
  startY: doc.lastAutoTable.finalY + 2,
  head: [
    [
      { content: 'mahasiswa', colSpan: 3, styles: { halign: 'center', fontStyle: 'bold', textColor: 0 } }
    ],
    ['no pokok', 'nama', 'Tanda Tangan']
  ],
  body: bodyRows,
  styles: {
    fontSize: 10,
    cellPadding: 3,
    textColor: 0,
    lineWidth: 0.1,
    lineColor: [0, 0, 0]
  },
  headStyles: {
    fillColor: [255, 255, 255],
    textColor: 0,
    lineWidth: 0.1,
    lineColor: [0, 0, 0],
    fontStyle: 'bold'
  },
  bodyStyles: {
    textColor: 0,
    lineWidth: 0.1,
    lineColor: [0, 0, 0]
  },
  tableLineWidth: 0.1,
  tableLineColor: [0, 0, 0]
});



  // Tindak lanjut
  const tindakY = doc.lastAutoTable.finalY + 10;
  doc.setFontSize(12);
  doc.text("Tindak Lanjut dan Rekomendasi : Memberikan SKKM 10 kepada mahasiswa", 20, tindakY);

  // Tanda tangan
  const ttdY = tindakY + 30;
  doc.text(`Malang, ${formattedDate}`, 130, ttdY);
  doc.text("Mengetahui,", 20, ttdY + 6);
  doc.text("Yang Membuat Laporan", 130, ttdY + 6);
  doc.text("Kepala LPPM,", 20, ttdY + 12);
  doc.text("Ketua Peneliti,", 130, ttdY + 12);
  doc.text("Dr.Dra. Siti Munfaqiroh, M.Si", 20, ttdY + 30);
  doc.text(`${data.research_team.find(m => m.position === 'Ketua')?.name || '-'}`, 130, ttdY + 30);
  doc.text("NIK : 202.710.232", 20, ttdY + 36);
  doc.text(`NIK : ${data.research_team.find(m => m.position === 'Ketua')?.nik || '-'}`, 130, ttdY + 36);
}
 else if (type === 'kuitansi') {
  const ketua = data.research_team.find(m => m.position === 'Ketua');
  const mahasiswa = data.research_team.filter(m => m.position !== 'Ketua');
  const dana = `Rp ${Number(data.funding_amount || 0).toLocaleString('id-ID')}`;
  const periode = `${formatDate(data.agreement_start_date)} - ${formatDate(data.agreement_end_date)}`;
  const periode1 = `${formatDate(data.agreement_start_date)}`;
  const periode2 = `${formatDate(data.agreement_end_date)}`;
  const judul = data.project_title || '-';

  const pageWidth = doc.internal.pageSize.getWidth();
  const pageHeight = doc.internal.pageSize.getHeight();
  const pageMargin = 25;
  const indentX = pageMargin + 10;
  const centerX = pageWidth / 2;
  let y = 30;
function formatLongDate(date = new Date()) {
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  const day = days[date.getDay()];
  const dayNumber = date.getDate();
  const month = months[date.getMonth()];
  const year = date.getFullYear();

  return `Pada hari ini, ${day}, ${dayNumber} ${month} ${year}, kami yang bertanda tangan di bawah ini :`;
}

function formatLongDate2(date = new Date()) {
  const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
  const months = [
    'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
  ];

  const day = days[date.getDay()];
  const dayNumber = date.getDate();
  const month = months[date.getMonth()];
  const year = date.getFullYear();

  return `Pada hari ini, ${day}, ${dayNumber} ${month} ${year}, telah diterima hasil  publikasi penelitian sebagai berikut`;
}

  function checkPageBreak(increment) {
    if (y + increment > pageHeight - 30) {
      doc.addPage();
      y = 30;
    }
  }

  await getImageBase64('https://i0.wp.com/web.stie-mce.ac.id/wp-content/uploads/2015/03/P3M-1.png?ssl=1')
    .then((imgData) => {
      doc.addImage(imgData, 'PNG', pageMargin, y - 10, 22, 22);
    });

  doc.setFontSize(11);
  doc.setFont('times', 'bold');
  doc.text('LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT', centerX, y, { align: 'center' }); y += 6;
  doc.text('STIE MALANGKUCECWARA MALANG', centerX, y, { align: 'center' }); y += 6;

  doc.setFont('times', 'normal');
  doc.text('Jl. Terusan Candi Kalasan Malang Tlp.491813 PSW 116 Fax 495619', centerX, y, { align: 'center' }); y += 6;
  doc.text('Web:http://www.stie-mce.ac.id, e-mail address: smunf@stie-mce.ac.id', centerX, y, { align: 'center' }); y += 4;

  doc.setLineWidth(1);
  doc.line(pageMargin, y, pageWidth - pageMargin, y); y += 10;

  doc.setFontSize(12);
  doc.setFont('times', 'bold');
  doc.text('BERITA ACARA PENERIMAAN HASIL PUBLIKASI ILMIAH', centerX, y, { align: 'center' }); y += 8;

  doc.setFont('times', 'normal');
  doc.setFontSize(12);
 doc.text(`No : ${data.spkp_number || '........../BAU.04/ ...../..........'}`, centerX, y, { align: 'center' }); y += 12;

  doc.setFontSize(12);
  doc.text(formatLongDate2(), pageMargin, y); y += 10;


  doc.text('Nama Penulis            :   Dr. Hanif Mauludin, M.Si', indentX, y); y += 6;
  doc.text('NIK/NIDN		:   202.710.307 / 0712067302', indentX, y); y += 6;
  doc.text('Jabatan Akademik     :   Lektor Kepala', indentX, y); y += 6;
  doc.text('Posisi sebagai            :   Penulis Kedua (Penulis I : Aria Srihadiningrat )', indentX, y); y += 6;
  doc.text(`Judul	                  :  "${judul}", `, indentX, y); y += 6;
  doc.text(`                                      ${data.publications[0].subject},`, indentX, y); y += 6;
  doc.text(`                                      Volume ${data.publications[0].volume}, Nomor ${data.publications[0].issue}, Page ${data.publications[0].pages}, ISSN ${data.publications[0].issn},`, indentX, y); y += 6;
  doc.text(`                                      ${data.publications[0].article_link},`, indentX, y); y += 6;
  doc.text(`Nama PT/PIC/HP      :   `, indentX, y); y += 6;
  doc.text(`Kriteria Jurnal            : ${data.publications[0].publication_type} ${data.publications[0].indexed_in} ${data.publications[0].journal_level}`, indentX, y); y += 10;
  doc.text('Bersama ini dilampirkan Surat Bukti Penerbitan, dan kepada yang bersangkutan diberi insentif sesuai', pageMargin, y); y += 6;
  doc.text(`Memo Intern Ketua STIE Malangkucecwara nomor: ${data.spkp_number} perihal Pencairan Dana`, pageMargin, y); y += 6;
  doc.text(`Penelitian sebagai berikut:`, pageMargin, y); y += 50;

autoTable(doc, {
        startY: 170,
        head: [['NO', 'KETERANGAN', 'URAIAN']],
        body: [
          ['1', 'Tidak Sinta', 'Rp 1.500.000,-'],
          ['2', 'Jurnal Sinta 5-6', 'Rp 3.500.000,-'],
          ['3', 'Jurnal Sinta 3-4', 'Rp 4.000.000,-'],
          ['4', 'Jurnal Sinta 1-2', 'Rp 4.500.000,-'],
          ['5', 'Jurnal Internasional Tidak Bereputasi', 'Rp 4.000.000,-'],
          ['6', 'Jurnal Internasional Bereputasi', 'Rp 5.000.000,-']
        ],
        styles: {
          font: 'times',
          fontSize: 10,
          cellPadding: 1,
          textColor: 0,
          lineWidth: 0.1,
          lineColor: [0, 0, 0]
        },
        headStyles: {
          fillColor: [255, 255, 255],
          textColor: 0,
          fontStyle: 'bold',
          lineWidth: 0.1,
          lineColor: [0, 0, 0]
        },
        bodyStyles: {
          textColor: 0,
          lineWidth: 0.1,
          lineColor: [0, 0, 0]
        },
        tableLineWidth: 0.1,
        tableLineColor: [0, 0, 0]
      });

  doc.setFont('times', 'normal');
  doc.text(`Untuk artikel yang ditulis lebih dari satu orang, maka penulis pertama memperoleh 60% `, pageMargin, y); y += 6;
  doc.text(`sisanya dibagi rata untuk penulis lainnya.`, pageMargin, y); y += 6;
  // Hitung posisi awal daftar mahasiswa
const label = `Nama Mahasiswa (${mahasiswa.length} Orang) :`;
const labelWidth = doc.getTextWidth(label) + 2; // tambahin sedikit jarak

// Baris pertama: label + mahasiswa pertama
if (mahasiswa.length > 0) {
  const first = mahasiswa[0];
  doc.text(`${label} - ${first.nik}   ${first.name}`, pageMargin, y);
  y += 6;

  // Baris selanjutnya: kosongkan label, tapi mulai dari posisi setelah label
  for (let i = 1; i < mahasiswa.length; i++) {
    const m = mahasiswa[i];
    doc.text(`- ${m.nik}   ${m.name}`, pageMargin + labelWidth, y);
    y += 6;
  }
} else {
  doc.text(`${label} -`, pageMargin, y);
  y += 6;
}

  doc.text(`Demikian berita acara ini dibuat dan disepakati oleh kedua belah pihak.`, pageMargin, y); y += 10;

  doc.text(' Menyetujui,	                             Mengetahui	                               Dosen yang bersangkutan,', pageMargin, y); y += 6;
  doc.text(' Wakil Ketua II,	                       Kepala LPPM, ', pageMargin, y); y += 25;
  doc.text(` Dra. Istutik,Ak,MM,CA	         Dra. Siti Munfaqiroh,M.Si	        ${ketua?.name || '-'}`, pageMargin, y); y += 6;
  doc.text(` NIK: 202.710.153     	              NIK : 202.710.232	                    NIK : ${ketua?.nik || '-'}`, pageMargin, y); y += 6;
  doc.addPage();
  y = pageMargin;
  await getImageBase64('https://i0.wp.com/web.stie-mce.ac.id/wp-content/uploads/2015/03/P3M-1.png?ssl=1')
    .then((imgData) => {
      doc.addImage(imgData, 'PNG', pageMargin, y - 10, 22, 22);
    });

  doc.setFontSize(11);
  doc.setFont('times', 'bold');
  doc.text('LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT', centerX, y, { align: 'center' }); y += 6;
  doc.text('STIE MALANGKUCECWARA MALANG', centerX, y, { align: 'center' }); y += 6;

  doc.setFont('times', 'normal');
  doc.text('Jl. Terusan Candi Kalasan Malang Tlp.491813 PSW 116 Fax 495619', centerX, y, { align: 'center' }); y += 6;
  doc.text('Web:http://www.stie-mce.ac.id, e-mail address: smunf@stie-mce.ac.id', centerX, y, { align: 'center' }); y += 4;
  doc.line(pageMargin, y, pageWidth - pageMargin, y); y += 10;
  const fundingAmount = Number(data.funding_amount);
  const funding = fundingAmount.toLocaleString('id-ID');
  doc.text(`Nomor                       : ${data.spkp_number || '........../BAU.04/ ...../..........'}`, pageMargin, y); y += 6;
  doc.text('Sudah terima dari      : LPPM STIE Malangkucecwara Malang', pageMargin, y); y += 6;
  doc.text(`Banyaknya uang        : Satu Juta Enam Ratus Ribu Rupiah ( II : 40% x ${funding} )`, pageMargin, y); y += 6;
  doc.text(`Kriteria Jurnal           : ${data.publications[0].publication_type} ${data.publications[0].indexed_in} ${data.publications[0].journal_level}`, pageMargin, y); y += 6;
  doc.text(`Judul	                  :  ${judul}`, pageMargin, y); y += 6;
  const potongan40 = data.funding_amount * 0.4;
  const formatRupiah = 'Rp ' + potongan40.toLocaleString('id-ID');
  doc.text(`Jumlah	               :  ${formatRupiah}`, pageMargin, y); y += 10;
  doc.text(`Menyetujui,	                             Mengetahui	                               Malang, ${formatDate(data.agreement_end_date)}`, pageMargin, y); y += 6;
  doc.text('Wakil Ketua II,	                       Kepala LPPM,	                           Dosen yang bersangkutan,', pageMargin, y); y += 25;
  doc.text(`Dra. Istutik,Ak,MM,CA	         Dra. Siti Munfaqiroh,M.Si	        ${ketua?.name || '-'}`, pageMargin, y); y += 6;
  doc.text(`NIK: 202.710.153     	              NIK : 202.710.232	                    NIK : ${ketua?.nik || '-'}`, pageMargin, y); y += 20;
  doc.line(-1, y, 500 - pageMargin, y); y += 20;

  await getImageBase64('https://i0.wp.com/web.stie-mce.ac.id/wp-content/uploads/2015/03/P3M-1.png?ssl=1')
    .then((imgData) => {
      doc.addImage(imgData, 'PNG', pageMargin, y - 10, 22, 22);
    });
  doc.setFont('times', 'bold');
  doc.text('LEMBAGA PENELITIAN DAN PENGABDIAN MASYARAKAT', centerX, y, { align: 'center' }); y += 6;
  doc.text('STIE MALANGKUCECWARA MALANG', centerX, y, { align: 'center' }); y += 6;

  doc.setFont('times', 'normal');
  doc.text('Jl. Terusan Candi Kalasan Malang Tlp.491813 PSW 116 Fax 495619', centerX, y, { align: 'center' }); y += 6;
  doc.text('Web:http://www.stie-mce.ac.id, e-mail address: smunf@stie-mce.ac.id', centerX, y, { align: 'center' }); y += 4;
  doc.line(pageMargin, y, pageWidth - pageMargin, y); y += 10;

  doc.text(`Nomor                       : ${data.spkp_number || '........../BAU.04/ ...../..........'}`, pageMargin, y); y += 6;
  doc.text('Sudah terima dari      : LPPM STIE Malangkucecwara Malang', pageMargin, y); y += 6;
  doc.text(`Banyaknya uang        : Satu Juta Enam Ratus Ribu Rupiah ( II : 40% x ${funding} )`, pageMargin, y); y += 6;
  doc.text(`Kriteria Jurnal           : ${data.publications[0].publication_type} ${data.publications[0].indexed_in} ${data.publications[0].journal_level}`, pageMargin, y); y += 6;
  doc.text(`Judul	                  :  ${judul}`, pageMargin, y); y += 6;
  doc.text(`Jumlah	               :  ${formatRupiah}`, pageMargin, y); y += 10;
  doc.text(`Menyetujui,	                             Mengetahui	                               Malang, ${formatDate(data.agreement_end_date)}`, pageMargin, y); y += 6;
  doc.text('Wakil Ketua II,	                       Kepala LPPM,	                           Dosen yang bersangkutan,', pageMargin, y); y += 25;
  doc.text(`Dra. Istutik,Ak,MM,CA	         Dra. Siti Munfaqiroh,M.Si	        ${ketua?.name || '-'}`, pageMargin, y); y += 6;
  doc.text(`NIK: 202.710.153     	              NIK : 202.710.232	                    NIK : ${ketua?.nik || '-'}`, pageMargin, y); y += 6;
  
 }
 else if (type === 'pernyataan-keasilan') {
      const pageWidth = doc.internal.pageSize.getWidth();
      doc.setFont('times', 'bold');
      y += 10;

      doc.setFontSize(16);
      doc.text('SURAT PERNYATAAN KEASLIAN KARYA ILMIAH', pageWidth / 2, y, { align: 'center' });
      y += 15;

      doc.setFont('times', 'normal');

      const utama = data.research_team.find(m => m.position === 'Ketua');
      doc.setFontSize(12);
      doc.text('Saya yang bertanda tangan di bawah ini :', 25, y, { align: 'left' });
      y += 10;
      
      doc.setFontSize(12);
      doc.text(`Nama                         : ${utama?.name || '-'}`, 25, y, { align: 'left' });
      y += 5;
      
      doc.setFontSize(12);
      doc.text(`NIK / NIDN              : ${utama?.nik || '-'} / ${utama?.nidn || '-'}`, 25, y, { align: 'left' });
      y += 5;

      doc.setFontSize(12);
      doc.text(`Jabatan Fungsional   : ${utama?.jabatan_anggota || '-'}`, 25, y, { align: 'left' });
      y += 5;
      
      doc.setFontSize(12);
      doc.text(`Judul Penelitian        : ${utama?.position || '-'}`, 25, y, { align: 'left' });
      y += 10;

      doc.setFontSize(12);
      doc.setFont('times', 'bold');
      doc.text('"'+ data.project_title + '"', pageWidth / 2, y, { align: 'center' });
      
      y += 10;
      doc.setFont('times', 'normal');
      doc.text('Menyatakan bahwa Penelitian tersebut merupakan karya ilmiah yang asli, saya susun ', 25, y, { align: 'left' });
      y += 5;
      doc.text('sendiri bukan merupakan plagiasi atau tiruan karya ilmiah orang lain.', 25, y, { align: 'left' });
      y += 10;
      doc.setFont('times', 'normal');
      doc.text('Jika di belakang hari ternyata bahwa karya saya ini terbukti dengan jelas dan benar ', 25, y, { align: 'left' });
      y += 5;
      doc.text('merupakan hasil plagiasi atau tiruan karya ilmiah seseorang terdahulu maka saya siap ', 25, y, { align: 'left' });
      y += 5;
      doc.text('menerima sanksi sesuai dengan peraturan yang berlaku.', 25, y, { align: 'left' });
      y += 20;  
      doc.setFontSize(12);
      doc.text(`Malang, ${formattedDate}`, pageWidth - 77, y, { align: 'left' });
      y += 5;
      doc.text('Yang Menyatakan,', pageWidth - 45, y, { align: 'right' });
      y += 30;

      doc.setFontSize(12);
      doc.text(`${utama?.name || '-'}`, pageWidth - 47, y, { align: 'right' });
      y += 5;

      doc.setFontSize(12);
      doc.text('Ketua Peneliti', pageWidth - 53, y, { align: 'right' });
      y += 15;

    }  
    else if (type === 'surat-publikasi') {
      const pageWidth = doc.internal.pageSize.getWidth();
      doc.setFont('times', 'bold');
      y += 10;

      doc.setFontSize(16);
      doc.text('SURAT TUGAS PUBLIKASI PENELITIAN', pageWidth / 2, y, { align: 'center' });
      doc.line(pageWidth / 2 - 55, y + 1, pageWidth / 2 + 55, y + 1);
      y += 5;

      doc.setFont('times', 'normal');
      doc.setFontSize(12);
      doc.text('Nomor : ' + data.spkp_number, pageWidth / 2, y, { align: 'center', maxWidth: 170 });
      y += 15;

      doc.setFontSize(12);
      doc.text('Kepala LPPM STIE Malangkucecwara Malang memberi tugas kepada :', 25, y, { align: 'left' });
      y += 5;


autoTable(doc, {
  startY: y,
  head: [[ 'NO', 'NAMA', 'NIK /NIDN', 'JABATAN FUNGSIONAL' ]], // Kosongkan header karena kita custom
  body: (data.research_team || []).map((member, index) => [
    (index + 1).toString(),
    member.name || '-',
    `${member.nik || '-'} / ${member.nidn || '-'}`,
    member.jabatan_anggota || '-'
  ]),
    styles: {
      font: 'times',
      fontSize: 10,
      lineHeight: 1.4,
      cellPadding: 4,
      valign: 'middle',
      halign: 'left',
      lineWidth: 0.5,              // 🔸 Ini menebalkan garis
      lineColor: [0, 0, 0],      // 🔸 Hitam
      textColor: [0, 0, 0]
    },
    headStyles: {
      fontStyle: 'bold',
      fontSize: 10,
      fillColor: [58, 77, 130],
      textColor: 255,
      valign: 'middle',
      halign: 'left',
      cellPadding: 4, // normal padding
      lineWidth: 0.75,             // 🔸 Tebal sedikit untuk header
      lineColor: [0, 0, 0]         // 🔸 Hitam
    },
    theme: 'grid',
    columnStyles: {
      0: { cellWidth: 15 },
      1: { cellWidth: 45 },
      2: { cellWidth: 70 },
      3: { cellWidth: 40 }
    },
    didParseCell: function (data) {
      if (data.section === 'head') {
        data.row.height = 10; // Sesuaikan tingginya secukupnya
      }
    }
  });
      y = doc.lastAutoTable.finalY + 10;
      doc.setFontSize(12);
      doc.text('Untuk mempublikasikan karya ilmiah dengan judul : ', 25, y, { align: 'left' });
      doc.setFont('times', 'bold');
      y += 10;

      doc.setFontSize(12);
      doc.text('"'+ data.project_title + '"', pageWidth / 2, y, { align: 'center' });
      y += 10;
      doc.setFont('times', 'normal');
      doc.text('Demikian Surat Tugas ini untuk dilaksanakan dengan sebaik-baiknya dengan penuh tanggung ', 25, y, { align: 'left' });
      y += 5;
      doc.text('jawab dan setelah penerbitan harap menyerahkan berkas publikasi.', 25, y, { align: 'left' });
      y += 20;  
      doc.setFontSize(12);
      doc.text(`Malang, ${formattedDate}`, pageWidth - 77, y, { align: 'left' });
      y += 30;

      doc.setFontSize(12);
      doc.text('Dr.Dra. Siti Munfaqiroh,M.Si.,', pageWidth - 25, y, { align: 'right' });
      y += 5;

      doc.setFontSize(12);
      doc.text('NIK-P3.M. 202.710.232,', pageWidth - 35, y, { align: 'right' });
      y += 15;

    } else if (type === 'tanda-terima') {
  const pageWidth = doc.internal.pageSize.getWidth();
  doc.setFont('times', 'bold');
  y += 10;

  doc.setFontSize(15);
  doc.text('TANDA TERIMA', pageWidth / 2, y, { align: 'center' });
  doc.line(pageWidth / 2 - 22, y + 1, pageWidth / 2 + 22, y + 1);
  y += 5;

  doc.setFontSize(15);
  doc.text('LAPORAN HASIL PUBLIKASI PENELITIAN', pageWidth / 2, y, { align: 'center', maxWidth: 170 });
  doc.line(pageWidth / 2 - 55, y + 1, pageWidth / 2 + 55, y + 1);
  y += 5;

  doc.setFont('times', 'normal');
  doc.setFontSize(12);
  doc.text('No. : ' + data.spkp_number, pageWidth / 2, y, { align: 'center', maxWidth: 170 });
  y += 10;

  // ✅ Loop anggota tim
  if (Array.isArray(data.research_team)) {
    data.research_team.forEach((member, index) => {
      doc.text(`${index + 1}. Nama`, 20, y);
      doc.text(`: ${member.name}`, 70, y);
      y += 8;

      doc.text('   NIK / NIDN', 20, y);
      doc.text(`: ${member.nik} / ${member.nidn}`, 70, y);
      y += 8;

      doc.text('   Jabatan Fungsional', 20, y);
      doc.text(`: ${member.jabatan_anggota || '-'}`, 70, y);
      y += 12;
    });
  }
  // Tabel kosong 4 baris × 2 kolom
autoTable(doc, {
  startY: y,
  head: [[ '', '', '', '' ]], // Kosongkan header karena kita custom
body: [
  [
    '1',
    data.project_title,
    `1. ${data.publications[0].publication_type || '-'}\n` +
    `2. ${data.publications[0].indexed_in || '-'}, ${data.publications[0].journal_level || '-'}\n` +
    `3. ${data.publications[0].title || '-'},Vol. ${data.publications[0].volume || '-'}, ${data.publications[0].publication_date || '-'}\n` +
    `4. ${data.publications[0].article_link || '-'}`,

    // Kolom "Sumber Dana"
    data.funding_source || 'Intern'
  ]
],
  styles: {
    font: 'times',
    fontSize: 10,
    lineHeight: 1.4,
    cellPadding: 4,
    valign: 'middle',
    halign: 'left',
    lineWidth: 0.5,              // 🔸 Ini menebalkan garis
    lineColor: [0, 0, 0]         // 🔸 Hitam
  },
  headStyles: {
    fontStyle: 'bold',
    fontSize: 10,
    fillColor: [58, 77, 130],
    textColor: 255,
    valign: 'middle',
    halign: 'left',
    cellPadding: 4, // normal padding
    lineWidth: 0.75,             // 🔸 Tebal sedikit untuk header
    lineColor: [0, 0, 0]         // 🔸 Hitam
  },
  theme: 'grid',
  columnStyles: {
    0: { cellWidth: 10 },
    1: { cellWidth: 45 },
    2: { cellWidth: 80 },
    3: { cellWidth: 50 }
  },
  didParseCell: function (data) {
    if (data.section === 'head') {
      data.cell.text = [];
      data.row.height = 33; // Sesuaikan tingginya secukupnya
    }
  },
  didDrawCell: function (data) {
    const doc = data.doc;
    const cell = data.cell;
    const x = cell.x + 2;
    let y = cell.y + 6;

    if (data.section === 'head') {
      doc.setTextColor(255, 255, 255);
      doc.setFont('times', 'bold');

      if (data.column.index === 0) {
        doc.text('No.', x, y);
      }

      if (data.column.index === 1) {
        doc.text('Judul Penelitian', x, y);
      }

      if (data.column.index === 2) {
        doc.text('Status Publikasi:', x, y);
        const detailText =
          '1. Jenis Publikasi : Jurnal / Proceeding\n' +
          '2. Internasional Bereputasi, Internasional,\n' +
          '   SINTA 1–2, SINTA 3–4, SINTA 5–6, Tidak SINTA\n' +
          '3. Nama Journal, Volume, Nomor, Tahun\n' +
          '4. Url';
        doc.setFont('times', 'normal');
        const lines = doc.splitTextToSize(detailText, cell.width - 4);
        doc.text(lines, x, y + 6);
      }

      if (data.column.index === 3) {
        doc.text('Sumber Dana:', x, y);
        const detailText = '1. Intern\n2. Ekstern\n3. Mandiri';
        doc.setFont('times', 'normal');
        const lines = doc.splitTextToSize(detailText, cell.width - 4);
        doc.text(lines, x, y + 6);
      }
    }
  }
});
  y += 75;
  doc.setFontSize(12);
  doc.text(`Malang, ${formattedDate}`, pageWidth - 20, y, { align: 'right' });
  y += 5;

  doc.setFontSize(12);
  doc.text('Kepala  LPPM,', pageWidth - 40, y, { align: 'right' });
  y += 30;

  doc.setFontSize(12);
  doc.text('Dr.Dra. Siti Munfaqiroh,M.Si.,', pageWidth - 14, y, { align: 'right' });
  y += 5;

  doc.setFontSize(12);
  doc.text('NIK-P3.M. 202.710.232,', pageWidth - 24, y, { align: 'right' });
  y += 15;
}
 else if (type === 'cover') {
  const pageWidth = doc.internal.pageSize.getWidth();
  doc.setFont('times', 'bold')
  y += 15;
  doc.setFontSize(14);
  doc.text('HASIL PENELITIAN', pageWidth / 2, y, { align: 'center' });
  y += 15;

  doc.setFontSize(12);
  doc.text(data.project_title, pageWidth / 2, y, { align: 'center', maxWidth: 170 });
  y += 10;

  const imgData = await getImageBase64('https://i0.wp.com/web.stie-mce.ac.id/wp-content/uploads/2015/03/P3M-1.png?ssl=1');
  doc.addImage(imgData, 'PNG', pageWidth / 2 - (5.19 * 10 / 2), y, 51.9, 49.2);
  y += 85;

  const utama = data.research_team.find(m => m.position === 'Ketua');
  doc.setFontSize(12);
  doc.text('Oleh:', pageWidth / 2, y, { align: 'center' });
  y += 10;
  doc.text(`${utama?.name || '-'}`, pageWidth / 2, y, { align: 'center' });
  y += 10;
  doc.text(`NIK : ${utama?.nik || '-'}`, pageWidth / 2, y, { align: 'center' });
  y += 30;
  doc.setFontSize(14);
  doc.text('SEKOLAH TINGGI ILMU EKONOMI ( STIE )', pageWidth / 2, y, { align: 'center' });
  y += 10;
  doc.text('MALANGKUÇEÇWARA', pageWidth / 2, y, { align: 'center' });
  y += 10;
  doc.text(data.academic_year, pageWidth / 2, y, { align: 'center' });

    } else if (type === 'full') {
      doc.text('LAPORAN PENELITIAN LENGKAP', 20, y)
      doc.addPage()
      await downloadDocument(id, 'surat-tugas')
      await downloadDocument(id, 'mou')
      await downloadDocument(id, 'pengesahan')
      await downloadDocument(id, 'penugasan-mahasiswa')
      await downloadDocument(id, 'kuitansi')
      await downloadDocument(id, 'pernyataan-keasilan')
      await downloadDocument(id, 'surat-publikasi')
      await downloadDocument(id, 'tanda-terima')
      await downloadDocument(id, 'cover')
      return
    }

    doc.save(`${type.replace(/-/g, '_')}_${id}.pdf`)
  } catch (err) {
    console.error(err)
    alert('Gagal mengambil data atau membuat PDF')
  }
}

async function getImageBase64(url) {
  return new Promise((resolve) => {
    const img = new Image()
    img.crossOrigin = 'Anonymous'
    img.onload = function () {
      const canvas = document.createElement('canvas')
      canvas.width = this.width
      canvas.height = this.height
      const ctx = canvas.getContext('2d')
      ctx.drawImage(this, 0, 0)
      resolve(canvas.toDataURL('image/png'))
    }
    img.src = url
  })
}

onMounted(() => {
  fetchData()
})

// Filter data sesuai pencarian
const filteredResearch = computed(() => {
  const query = searchQuery.value.toLowerCase();

  // Jika role Ketua atau Kepala LPPM, tampilkan semua
  if (userRole === 'Ketua' || userRole === 'Kepala LPPM') {
    return researchProjects.value.filter(item => {
      // ...filter pencarian seperti sebelumnya...
      const combinedFields = `
        ${item.project_title}
        ${item.spkp_number}
        ${item.semester}
        ${item.academic_year}
        ${item.funding_amount}
        ${item.semester}
        ${item.publications?.[0]?.approvals?.[0]?.approval_status || ''}
        ${item.publications?.[0]?.publication_type || ''}
        ${item.publications?.[0]?.title || ''}
        ${item.publications?.[0]?.subject || ''}
        ${item.publications?.[0]?.link || ''}
        ${item.publications?.[0]?.indexed_in || ''}
        ${item.publications?.[0]?.indexed || ''}
        ${item.publications?.[0]?.journal_level || ''}
        ${item.publications?.[0]?.journal_name || ''}
        ${item.publications?.[0]?.volume || ''}
        ${item.publications?.[0]?.issue || ''}
        ${item.publications?.[0]?.pages || ''}
        ${item.publications?.[0]?.issn || ''}
        ${item.publications?.[0]?.doi || ''}
        ${item.publications?.[0]?.article_link || ''}
        ${item.publications?.[0]?.conference_name || ''}
        ${item.publications?.[0]?.conference_date || ''}
        ${item.publications?.[0]?.organizer || ''}
        ${item.publications?.[0]?.isbn || ''}
        ${item.publications?.[0]?.proceeding_link || ''}
        ${item.publications?.[0]?.publisher || ''}
        ${item.publications?.[0]?.total_pages || ''}
        ${item.publications?.[0]?.book_title || ''}
        ${item.publications?.[0]?.chapter_title || ''}
        ${item.publications?.[0]?.chapter_number || ''}
        ${item.publications?.[0]?.chapter_pages || ''}
        ${item.publications?.[0]?.book_type || ''}
        ${item.publications?.[0]?.related_subject || ''}
        ${item.publications?.[0]?.publication_date || ''}
        ${item.research_team?.[0]?.researcher_type || ''}
        ${item.research_team?.[0]?.position || ''}
        ${item.research_team?.[0]?.jabatan_anggota || ''}
        ${item.research_team?.[0]?.study_program || ''}
        ${item.research_team?.[0]?.phone || ''}
        ${item.research_team?.[0]?.email || ''}
        ${item.research_team?.[0]?.nik || ''}
        ${item.research_team?.[0]?.nidn || ''}
        ${item.research_team?.[0]?.name || ''}
      `.toLowerCase();

      return combinedFields.includes(query);
    });
  }

  // Jika bukan Ketua/Kepala LPPM, filter berdasarkan nama user
  return researchProjects.value.filter(item => {
    // Cek apakah userName ada di research_team
    const isOwner = (item.username || '').trim().toLowerCase() === userName.trim().toLowerCase();

    if (!isOwner) return false;

    // ...filter pencarian seperti sebelumnya...
    const combinedFields = `
      ${item.project_title}
      ${item.spkp_number}
      ${item.semester}
      ${item.academic_year}
      ${item.funding_amount}
      ${item.semester}
      ${item.publications?.[0]?.approvals?.[0]?.approval_status || ''}
      ${item.publications?.[0]?.publication_type || ''}
      ${item.publications?.[0]?.title || ''}
      ${item.publications?.[0]?.subject || ''}
      ${item.publications?.[0]?.link || ''}
      ${item.publications?.[0]?.indexed_in || ''}
      ${item.publications?.[0]?.indexed || ''}
      ${item.publications?.[0]?.journal_level || ''}
      ${item.publications?.[0]?.journal_name || ''}
      ${item.publications?.[0]?.volume || ''}
      ${item.publications?.[0]?.issue || ''}
      ${item.publications?.[0]?.pages || ''}
      ${item.publications?.[0]?.issn || ''}
      ${item.publications?.[0]?.doi || ''}
      ${item.publications?.[0]?.article_link || ''}
      ${item.publications?.[0]?.conference_name || ''}
      ${item.publications?.[0]?.conference_date || ''}
      ${item.publications?.[0]?.organizer || ''}
      ${item.publications?.[0]?.isbn || ''}
      ${item.publications?.[0]?.proceeding_link || ''}
      ${item.publications?.[0]?.publisher || ''}
      ${item.publications?.[0]?.total_pages || ''}
      ${item.publications?.[0]?.book_title || ''}
      ${item.publications?.[0]?.chapter_title || ''}
      ${item.publications?.[0]?.chapter_number || ''}
      ${item.publications?.[0]?.chapter_pages || ''}
      ${item.publications?.[0]?.book_type || ''}
      ${item.publications?.[0]?.related_subject || ''}
      ${item.publications?.[0]?.publication_date || ''}
      ${item.research_team?.[0]?.researcher_type || ''}
      ${item.research_team?.[0]?.position || ''}
      ${item.research_team?.[0]?.jabatan_anggota || ''}
      ${item.research_team?.[0]?.study_program || ''}
      ${item.research_team?.[0]?.phone || ''}
      ${item.research_team?.[0]?.email || ''}
      ${item.research_team?.[0]?.nik || ''}
      ${item.research_team?.[0]?.nidn || ''}
      ${item.research_team?.[0]?.name || ''}
    `.toLowerCase();

    return combinedFields.includes(query);
  });
});

// Potong data berdasarkan halaman
const paginatedResearch = computed(() => {
  const start = (currentPage.value - 1) * itemsPerPage.value
  return filteredResearch.value.slice(start, start + itemsPerPage.value)
})

// Hitung total halaman
const totalPages = computed(() => {
  return Math.ceil(filteredResearch.value.length / itemsPerPage.value)
})

// Ganti halaman
const goToPage = (page) => {
  if (page >= 1 && page <= totalPages.value) {
    currentPage.value = page
  }
}

// Reset halaman saat jumlah item per halaman berubah
watch(itemsPerPage, () => {
  currentPage.value = 1
})

// Reset halaman saat pencarian berubah
watch(searchQuery, () => {
  currentPage.value = 1
})

// Reset halaman jika filter menyebabkan halaman melebihi total
watch(filteredResearch, () => {
  if (currentPage.value > totalPages.value) {
    currentPage.value = 1
  }
})

const newMember = ref({
  research_project_id: null,
  name: "",
  researcher_type: "",
  position: "",
  jabatan_anggota: "",
  study_program: "",
  phone: "",
  email: "",
  nik: "",
  nidn: "",
});

const newPublication = ref({
  research_project_id: null,
  publication_type: '',
  title: '',
  subject: '',
  publication_date: '',
  link: '',
  indexed_in: '',
  journal_level: '',
  journal_name: '',
  volume: '',
  issue: '',
  pages: '',
  issn: '',
  doi: '',
  article_link: '',
  conference_name: '',
  conference_date: '',
  organizer: '',
  isbn: '',
  proceeding_link: '',
  publisher: '',
  total_pages: '',
  book_title: '',
  chapter_title: '',
  chapter_number: '',
  chapter_pages: '',
  book_type: '',
  related_subject: '',
  indexed: ''
});

const resetForm = () => {
  newPublication.value = {
    research_project_id: null,
    publication_type: '',
    title: '',
    subject: '',
    publication_date: '',
    link: '',
    indexed_in: '',
    journal_level: '',
    journal_name: '',
    volume: '',
    issue: '',
    pages: '',
    issn: '',
    doi: '',
    article_link: '',
    conference_name: '',
    conference_date: '',
    organizer: '',
    isbn: '',
    proceeding_link: '',
    publisher: '',
    total_pages: '',
    book_title: '',
    chapter_title: '',
    chapter_number: '',
    chapter_pages: '',
    book_type: '',
    related_subject: '',
    indexed: ''
  };
};

const submitNewPublication = async () => {
  // ✅ Perhatikan ".value" di kedua sisi!
  const finalJournalLevel = newPublication.value.journal_level_lainnya
    ? newPublication.value.journal_level_lainnya
    : newPublication.value.journal_level;

  // Simpan ke field utama sebelum submit
  newPublication.value.journal_level = finalJournalLevel;

  // Hapus field tambahan agar tidak ikut terkirim
  delete newPublication.value.journal_level_lainnya;


  try {
    if (!newPublication.value.research_project_id) {
      alert("ID penelitian belum dipilih!");
      return;
    }

    if (!newPublication.value.publication_type) {
      alert("Tipe publikasi belum dipilih!");
      return;
    }

    if (!accessToken) {
      alert("Akses token tidak ditemukan.");
      return;
    }

    const type = newPublication.value.publication_type;

    const baseFields = ['publication_type', 'title', 'subject', 'publication_date', 'link'];

    const requiredByType = {
      Journal: ['indexed_in', 'journal_level', 'journal_name', 'volume', 'issue', 'pages', 'issn', 'doi', 'article_link','indexed'],
      Proceeding: ['indexed_in', 'conference_name', 'conference_date', 'organizer', 'isbn', 'proceeding_link'],
      Book: ['isbn', 'publisher', 'total_pages'],
      'Book Chapter': ['isbn', 'book_title', 'chapter_title', 'chapter_number', 'chapter_pages', 'book_type'],
    };

    const requiredFields = [...baseFields, ...(requiredByType[type] || [])];

    const missingFields = requiredFields.filter(field => !newPublication.value[field]);

    if (missingFields.length > 0) {
      alert("Field berikut wajib diisi:\n" + missingFields.join(', '));
      return;
    }

    // Log data publikasi yang akan dikirim
    console.log("📤 Data yang dikirim ke /publications:", newPublication.value);

    const pubResponse = await axios.post('http://localhost:8000/api/publications', newPublication.value);
    console.log("✅ Respons dari /publications:", pubResponse.data);

    const publicationId = pubResponse.data.id;

    const approvalPayload = {
      publication_id: publicationId,
      approval_status: "pending approved",
      approval_notes: "Approved after review",
    };

    // Log data approval yang akan dikirim
    console.log("📤 Data yang dikirim ke /approvals:", approvalPayload);

    const approvalResponse = await fetch('http://localhost:8000/api/approvals', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer ${accessToken}`,
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(approvalPayload),
    });

    const approvalResponseData = await approvalResponse.json();
    console.log("✅ Respons dari /approvals:", approvalResponseData);

    if (!approvalResponse.ok) {
      throw new Error('Gagal approval: ' + JSON.stringify(approvalResponseData));
    }

    alert('Publikasi berhasil disimpan!');
    showAddPublicationModal.value = false;
    resetForm();

  } catch (error) {
    console.error("❌ Gagal menyimpan publikasi:", error);

    if (error.response) {
      console.error("🔍 Error response:", error.response.data);
      alert("Error:\n" + JSON.stringify(error.response.data));
    } else {
      alert("Terjadi kesalahan:\n" + error.message);
    }
  }
};


const fetchData = async () => {
  try {
    const response = await axios.get("http://localhost:8000/api/research-projects");
    researchProjects.value = response.data;
  } catch (error) {
    console.error("Error fetching data:", error);
  }
};

onMounted(() => {
  fetchData();
  intervalId = setInterval(fetchData, pollingInterval);
});

onUnmounted(() => {
  if (intervalId) {
    clearInterval(intervalId);
  }
});

const openApprovalPopup = (research) => {
  approvalData.value = {
    publication_id: research.id,
    approval_status: "approved",
    approved_by: 3,
    approval_notes: "",
  };
  showApprovalPopup.value = true;
};

const closeApprovalPopup = () => {
  showApprovalPopup.value = false;
};

const submitApproval = async () => {
  try {
    await axios.put(`http://localhost:8000/api/approvals/${approvalData.value.publication_id}`, approvalData.value);
    alert("Approval berhasil dikirim!");
    closeApprovalPopup();
  } catch (error) {
    console.error("Gagal mengirim approval:", error);
    alert("Terjadi kesalahan saat mengirim approval.");
  }
};

const deleteResearch = async (researchId) => {
  if (!confirm("Apakah Anda yakin ingin menghapus penelitian ini?")) return;

  try {
    await axios.delete(`http://localhost:8000/api/research-projects/${researchId}`);
    researchProjects.value = researchProjects.value.filter(r => r.id !== researchId);
    alert("Penelitian berhasil dihapus!");
  } catch (error) {
    console.error("Gagal menghapus penelitian:", error);
  }
};

const openEditMemberPopup = (member) => {
  editedMember.value = { ...member };
  showEditMemberPopup.value = true;
};

const closeEditMemberPopup = () => {
  showEditMemberPopup.value = false;
};

const updateMember = async () => {
  try {
    const response = await axios.put(`http://localhost:8000/api/research-teams/${editedMember.value.id}`, editedMember.value);
    alert("Member berhasil diperbarui");
    closeEditMemberPopup();
  } catch (error) {
    console.error("Gagal memperbarui member:", error);
    alert("Gagal memperbarui member");
  }
};

const openResearchTeamPopup = async (research) => {
  if (!research || !research.id) {
    alert("ID penelitian belum dipilih!");
    return;
  }
  selectedResearchProject.value = { ...research };
  selectedResearchTeam.value = research.research_team ? [...research.research_team] : [];
  newMember.value.research_project_id = research.id;
  await nextTick();
  showResearchTeamPopup.value = true;
};

const closeResearchTeamPopup = () => {
  showResearchTeamPopup.value = false;
};

const deleteMember = async (memberId) => {
  if (!confirm("Apakah Anda yakin ingin menghapus anggota ini?")) return;

  try {
    await axios.delete(`http://localhost:8000/api/research-teams/${memberId}`);
    selectedResearchTeam.value = selectedResearchTeam.value.filter(m => m.id !== memberId);
    alert("Anggota berhasil dihapus!");
  } catch (error) {
    console.error("Gagal menghapus anggota:", error);
    alert("Terjadi kesalahan saat menghapus anggota.");
  }
};

const toggleExpand = (id) => {
  expandedPublication.value = expandedPublication.value === id ? null : id;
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

const openPublicationPopup = (research) => {
  selectedResearch.value = research; // ← ini penting ditambahin
  selectedPublications.value = research.publications || [];
  newPublication.value.research_project_id = research.id;
  showPublicationPopup.value = true;
};

const closePublicationPopup = () => {
  showPublicationPopup.value = false;
};

const submitForm = async () => {
  try {
  const response = await axios.post("http://localhost:8000/api/research-teams", newMember.value);
  console.log("Response berhasil:", response);

  const newTeamMember = response.data;

  if (!Array.isArray(newResearchTeam.value)) {
    console.warn("newResearchTeam.value bukan array, diinisialisasi dulu.");
    newResearchTeam.value = [];
  }

  newResearchTeam.value.push(newTeamMember);

  newMember.value = {
    research_project_id: selectedResearchProject.value?.id || null,
    name: "",
    researcher_type: "",
    position: "",
    jabatan_anggota: "",
    study_program: "",
    phone: "",
    email: "",
    nik: "",
    nidn: "",
  };

  showModal.value = false;
  alert("Anggota tim berhasil ditambahkan!");
} catch (error) {
  console.error("Error dari API atau proses:", error.response?.data || error.message || error);
  alert("Gagal menambahkan anggota tim.");
}
};

const journal = ref({
  journal_name: '',
  issn: '',
  eissn: '',
  volume: '',
  issue: '',
  sinta_category: '',
  international_category: ''
});

// Fungsi untuk membuka modal jurnal
const openJournalModal = (pub) => {
  console.log("Received Publication:", pub); // Debug

  if (pub && pub.id) {
    publication.value = pub;
    publicationId.value = pub.id;
    showPublicationPopup.value = false;
    showAddJournalModal.value = true; 
    console.log("Modal harus terbuka");
    console.log("Publication ID yang telah disimpan:", publicationId.value);
  } else {
    alert("Data publikasi tidak valid.");
  }
};

// Fungsi untuk mengirimkan jurnal
const submitJournal = async () => {
  const journalData = {
    publication_id: publicationId.value,
    journal_name: journal.value.journal_name,
    issn: journal.value.issn,
    eissn: journal.value.eissn,
    volume: journal.value.volume,
    issue: journal.value.issue,
    sinta_category: journal.value.sinta_category,
    international_category: journal.value.international_category,
  };

  console.log("Data JSON yang akan dikirim:", JSON.stringify(journalData, null, 2));

  try {
    const response = await axios.post("http://localhost:8000/api/journals", journalData);
    alert("Journal berhasil ditambahkan!");
    showAddJournalModal.value = false;
  } catch (error) {
    alert("Gagal menambahkan journal.\n" + error.message);
    console.error(error);
  }
};

// data book
const bookChapter = ref({
  book_title: '',
  chapter_title: '',
  isbn: '',
  publisher: '',
  book_type: '',
});

const bookTypeOptions = [
  { value: 'Technical', text: 'Technical' },
  { value: 'Fiction', text: 'Fiction' },
  { value: 'Non-fiction', text: 'Non-fiction' },
];

// Fungsi untuk membuka modal Book Chapter
const openBookChapterModal = (pub) => {
  console.log("Received Publication:", pub);
  
  if (pub && pub.id) {
    publicationId.value = pub.id;
    showPublicationPopup.value = false;
    showAddBookChapterModal.value = true;
    console.log("Modal harus terbuka");
    console.log("Publication ID yang telah disimpan:", publicationId.value);
  } else {
    alert("Data publikasi tidak valid.");
  }
};

// Fungsi untuk mengirimkan Book Chapter
const submitBookChapter = async () => {
  const bookChapterData = {
    publication_id: publicationId.value,
    book_title: bookChapter.value.book_title,
    chapter_title: bookChapter.value.chapter_title,
    isbn: bookChapter.value.isbn,
    publisher: bookChapter.value.publisher,
    book_type: bookChapter.value.book_type,
  };

  // Log data JSON yang akan dikirim
  console.log("Data JSON yang akan dikirim:", JSON.stringify(bookChapterData, null, 2));

  try {
    const response = await axios.post("http://localhost:8000/api/book-chapters", bookChapterData, {
      headers: {
        'Accept': 'application/json',
        'Authorization': `Bearer your_access_token`, // Ganti dengan token yang valid
        'Content-Type': 'application/json',
      },
    });

    // Log respons yang diterima dari server
    console.log("Respons dari server:", JSON.stringify(response.data, null, 2));

    alert("Book Chapter berhasil ditambahkan!");
    resetBookChapter(); // Reset form setelah sukses
    showAddBookChapterModal.value = false; // Menyembunyikan modal
  } catch (error) {
    alert("Gagal menambahkan Book Chapter.\n" + error.message);
    console.error(error);
  }
};

// Fungsi untuk reset data form
const resetBookChapter = () => {
  bookChapter.value = {
    book_title: '',
    chapter_title: '',
    isbn: '',
    publisher: '',
    book_type: '', // Reset ke string kosong
  };
};

// State untuk kontrol tampilan modal dan data proceeding
const proceedingData = ref({
  publication_id: null,
  presenter_name: '',
  paper_title: '',
  conference_name: '',
  conference_date: '',
  conference_location: '',
  proceeding_category: '',
});

const openProceedingModal = (publication) => {
  console.log('Membuka modal untuk Publication:', publication);

  if (publication && publication.id) {
    proceedingData.value.publication_id = publication.id;
    showPublicationPopup.value = false;
    showAddProceedingModal.value = true; // Tampilkan modal
    console.log('Modal dibuka');
  } else {
    alert("Invalid Publication!");
    console.log('Invalid Publication!');
  }
};

const closeModal = () => {
  console.log('Menutup modal');
  showAddProceedingModal.value = false;

  // Reset data untuk proceeding jika perlu
  proceedingData.value = {
    publication_id: null,
    presenter_name: '',
    paper_title: '',
    conference_name: '',
    conference_date: '',
    conference_location: '',
    proceeding_category: '',
  };
};

const submitProceeding = async () => {
  console.log('Mengirim data proceeding:', proceedingData.value);

  // Log JSON untuk memverifikasi data yang akan dikirim
  console.log('JSON yang akan dikirim:', JSON.stringify(proceedingData.value, null, 2));

  try {
    const response = await fetch('http://localhost:8000/api/proceedings', {
      method: 'POST',
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(proceedingData.value),
    });

    if (!response.ok) {
      throw new Error('Network response was not ok: ' + response.statusText);
    }

    const data = await response.json();
    console.log('Sukses:', data);
    closeModal(); // Menutup modal setelah berhasil
  } catch (error) {
    console.error('Error:', error);
    alert('Something went wrong: ' + error.message);
  }
};

// State untuk kontrol modal dan data penelitian

// Pastikan ini hanya ada satu deklarasi untuk newResearch
const newResearch = ref({
  project_title: '',
  spkp_number: '',
  funding_amount: '',
  academic_year: '',
  research_start_date: '',
  research_end_date: '',
  agreement_start_date: '',
  agreement_end_date: '',
  semester: '',
  username: userName, 
});
// Tambahkan watcher di bawahnya
watch(() => userName, (val) => {
  newResearch.value.username = val
})  
// State untuk token dan user ID
const userId = localStorage.getItem('user_id'); // Ambil user_id dari localStorage
const accessToken = 'YOUR_ACCESS_TOKEN'; // Gantilah ini sesuai dengan token autentikasi Anda

// Fungsi untuk mengirim data penelitian dan approval
const submitNewResearch = async () => {
  console.log('Mengirim data penelitian:', newResearch.value);

  try {
    const response = await fetch('http://localhost:8000/api/research-projects', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(newResearch.value),
    });

    if (!response.ok) {
      throw new Error('Network response was not ok: ' + response.statusText);
    }

    const data = await response.json();
    console.log('Sukses mengirim penelitian:', data);

    // Set ID ke publikasi baru
    newPublication.value.research_project_id = data.data.id;

    // (Opsional) jika kamu juga pakai selectedResearch
    selectedResearch.value = data;

    // Reset form penelitian
    newResearch.value = {
      project_title: '',
      spkp_number: '',
      funding_amount: '',
      academic_year: '',
      research_start_date: '',
      research_end_date: '',
      agreement_start_date: '',
      agreement_end_date: '',
      semester: '',
      username:'',
    };

    // Tutup modal penelitian
    showAddResearchModal.value = false;
    await nextTick();
    // Buka modal publikasi
    showAddPublicationModal.value = true;
  } catch (error) {
    console.error('Error:', error);
    alert('Something went wrong: ' + error.message);
  }
};


//edit penelitian
const openEditResearchPopup = (research) => {
  console.log("Opening modal for research:", JSON.stringify(toRaw(research), null, 2)); // Gunakan toRaw dan JSON.stringify
  editedResearch.value = { ...toRaw(research) }; // Salin data penelitian ke editedResearch
  showEditResearchPopup.value = true; // Tampilkan modal
  console.log("Edited research data:", JSON.stringify(toRaw(editedResearch.value), null, 2)); // Gunakan toRaw dan JSON.stringify
};

// Fungsi untuk menutup popup
const closeEditResearchPopup = () => {
  console.log("Closing modal."); // Debug log
  showEditResearchPopup.value = false; // Sembunyikan modal
};

// Fungsi untuk menutup popup
const closeisModalVisible = () => {
  console.log("Closing modal."); // Debug log
  isModalVisible.value = false; // Sembunyikan modal
};
// Fungsi untuk memperbarui penelitian
const updateResearch = async () => {
  console.log("📤 Updating research with data:", JSON.stringify(toRaw(editedResearch.value), null, 2));

  try {
    const response = await axios.put(
      `http://localhost:8000/api/research-projects/${editedResearch.value.id}`,
      editedResearch.value
    );

    const result = response.data;
    console.log("✅ Response dari updateResearch:", result);

    alert("✅ Proyek penelitian berhasil diperbarui");
    closeEditResearchPopup(); // Tutup modal setelah berhasil

    return result; // ⬅️ Ini WAJIB agar bisa diakses oleh handleSubmitApproval
  } catch (error) {
    console.error("❌ Gagal memperbarui proyek penelitian:", error);
    alert("❌ Gagal memperbarui proyek penelitian");
    throw error; // ⬅️ Tetap throw agar bisa ditangkap oleh pemanggil
  }
};


// edit publikasi
const isModalVisible = ref(false);
const isSuccessPopupVisible = ref(false); // Popup untuk konfirmasi sukses
const successMessage = ref(''); // Pesan keberhasilan
const errorMessage = ref(''); // Pesan kesalahan jika update gagal

const formData = ref({
  publication_type: '',
  title: '',
  subject: '',
  publication_date: '',
  link: '',
  indexed_in: '',
  journal_level: '',
  journal_name: '',
  volume: '',
  issue: '',
  pages: '',
  issn: '',
  doi: '',
  article_link: '',
  conference_name: '',
  conference_date: '',
  organizer: '',
  isbn: '',
  proceeding_link: '',
  publisher: '',
  total_pages: '',
  book_title: '',
  chapter_title: '',
  chapter_number: '',
  chapter_pages: '',
  book_type: '',
  related_subject: '',
  indexed: ''
});

const researchProjectId = ref(null);

async function editPublication(id) {
  try {
    const response = await axios.get(`http://localhost:8000/api/publications/${id}`);
    formData.value = response.data; // Isi formData dengan data yang didapat
    publicationId.value = id; // Simpan ID publikasi
    researchProjectId.value = response.data.research_project_id; // Simpan ID proyek riset

    // === Tambahkan pengecekan ini ===
    if (
      formData.value.indexed_in === 'Internasional tidak bereputasi' &&
      !['ICI', 'DOAJ', 'EBSCo'].includes(formData.value.journal_level)
    ) {
      formData.value.journal_level_lainnya = formData.value.journal_level;
      formData.value.journal_level = 'lainnya';
    }
    // ===============================

    isModalVisible.value = true; // Tampilkan modal
    showPublicationPopup.value = false; // Tutup popup publikasi sebelumnya
  } catch (error) {
    console.error('Error fetching publication data:', error);
  }
}


async function updatePublication() {
  console.log('Sebelum update, formData:', JSON.stringify(formData.value, null, 2));

  const finalJournalLevel = 
    formData.value.journal_level === 'lainnya' && formData.value.journal_level_lainnya?.trim() !== ''
      ? formData.value.journal_level_lainnya
      : formData.value.journal_level;

  console.log('finalJournalLevel yang akan dikirim:', finalJournalLevel);

  // Update nilai ke formData yang akan dikirim
  formData.value.journal_level = finalJournalLevel;
  delete formData.value.journal_level_lainnya;

  console.log('Setelah update, formData:', JSON.stringify(formData.value, null, 2));

  const updatedData = {
    ...formData.value,
    research_project_id: researchProjectId.value,
  };

  delete updatedData.id;
  delete updatedData.created_at;
  delete updatedData.updated_at;

  try {
    const response = await axios.put(`http://localhost:8000/api/publications/${publicationId.value}`, updatedData);
    console.log('Update successful:', response.data);

    successMessage.value = 'Data publikasi berhasil diubah!';
    isSuccessPopupVisible.value = true;

    await refreshPublication(publicationId.value);
    showPublicationPopup.value = true;

    isModalVisible.value = false;
  } catch (error) {
    console.error('Update failed:', error);
    errorMessage.value = 'Gagal mengubah data publikasi. Silakan coba lagi.';
  }
}




// Fungsi untuk mengambil data terbaru dari publikasi
async function refreshPublication(id) {
  try {
    const response = await axios.get(`http://localhost:8000/api/publications/${id}`);
    formData.value = response.data; // Update formData dengan data terbaru
  } catch (error) {
    console.error('Error fetching updated publication data:', error);
  }
}

// Fungsi untuk menutup popup keberhasilan
function closeSuccessPopup() {
  isSuccessPopupVisible.value = false;
}

// Fungsi untuk menutup popup kesalahan
function closeErrorPopup() {
  errorMessage.value = '';
}

//edit procceding
const proceedingFormData = ref({
  id: null,
  publication_id: null,
  presenter_name: "",
  paper_title: "",
  conference_name: "",
  conference_date: "",
  conference_location: "",
  proceeding_category: "",
});
const proceedings = ref([]); // Daftar proceedings

// Ambil daftar proceedings ketika komponen dimuat
onMounted(async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/proceedings');
    proceedings.value = response.data; // Pastikan response adalah array dari proceedings
  } catch (error) {
    console.error('Error fetching proceedings:', error);
  }
});

// Fungsi untuk membuka modal dengan data yang relevan
const openModal = async (proceedingId, publicationId) => {
  try {
    // Tutup popup publikasi jika ada
    showPublicationPopup.value = false;

    // Ambil data proceeding berdasarkan proceedingId
    const response = await axios.get(`http://localhost:8000/api/proceedings/${proceedingId}`);
    // Isi data ke dalam form
    proceedingFormData.value = {
      ...response.data,
      publication_id: publicationId // Menyimpan publication_id jika diperlukan
    };
    
    // Buka modal untuk edit proceeding
    isModalVisibleProceeding.value = true; 
  } catch (error) {
    console.error('Error fetching data:', error);
  }
};

// Fungsi untuk menutup modal
const closeProceedingModal = () => {
  isModalVisibleProceeding.value = false;
};

// Fungsi untuk memperbarui proceeding
const updateProceeding = async () => {
  try {
    const response = await axios.put(`http://localhost:8000/api/proceedings/${proceedingFormData.value.id}`, proceedingFormData.value, {
      headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
      },
    });

    console.log('Data updated successfully:', response.data);
    closeProceedingModal(); // Menutup modal setelah melakukan permintaan
  } catch (error) {
    console.error('Error updating proceeding:', error);
  }
};
//Edit Journal
const isModalVisibleJournal = ref(false);
const journalFormData = ref({});
const journals = ref([]);

// Function to fetch journals when component mounts
onMounted(async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/journals', {
      headers: {
        'Authorization': 'Bearer your_access_token', // Ganti dengan token yang valid
      }
    });
    journals.value = response.data; // Mengisi daftar jurnal
  } catch (error) {
    console.error('Error fetching journals:', error);
  }
});

// Function to open the modal with selected journal data
const editJournal = (journal) => {
  journalFormData.value = { ...journal }; // Menyalin data jurnal ke form
  isModalVisibleJournal.value = true; // Menampilkan modal
  showPublicationPopup.value = false;
};

// Function to close the modal
const closeJournalModal = () => {
  isModalVisibleJournal.value = false;
};

// Function to update the journal data via API
const updateJournal = async () => {
  try {
    const journalId = journalFormData.value.id; // Ambil ID jurnal
    const response = await axios.put(`http://localhost:8000/api/journals/${journalId}`, journalFormData.value, {
      headers: {
        'Accept': 'application/json',
        'Authorization': 'Bearer your_access_token', // Ganti dengan token yang valid
        'Content-Type': 'application/json',
      },
    });

    console.log('Data updated successfully:', response.data);
    closeJournalModal(); // Menutup modal setelah melakukan permintaan
  } catch (error) {
    console.error('Error updating journal:', error);
  }
};

//edit book
const isModalVisibleBookChapter = ref(false);
const bookChapterFormData = ref({});
const bookChapters = ref([]);

onMounted(async () => {
  await fetchBookChapters();
});

// Fungsi untuk mendapatkan daftar book chapters
const fetchBookChapters = async () => {
  try {
    const response = await axios.get('http://localhost:8000/api/book-chapters', {
      headers: {
        'Authorization': 'Bearer your_access_token', // Ganti dengan token yang valid
      }
    });
    // Pastikan ini sesuai dengan struktur data yang Anda dapatkan dari API
    // Jika API mengembalikan { data: { book_chapters: [] } }, sesuaikan ini
    bookChapters.value = response.data; // atau response.data.book_chapters;
  } catch (error) {
    console.error('Error fetching book chapters:', error);
  }
};

// Fungsi untuk mengedit book chapter
const editBookChapter = (chapter) => {
  bookChapterFormData.value = { ...chapter }; // Copy data chapter ke form
  isModalVisibleBookChapter.value = true; // Menampilkan modal
  showPublicationPopup.value = false; // Jika ada logika lain di sini
};

const closeBookChapterModal = () => {
  isModalVisibleBookChapter.value = false; // Menutup modal
};

const updateBookChapter = async () => {
  try {
    const chapterId = bookChapterFormData.value.id; // Ambil ID chapter
    const response = await axios.put(`http://localhost:8000/api/book-chapters/${chapterId}`, bookChapterFormData.value, {
      headers: {
        'Accept': 'application/json',
        'Authorization': 'Bearer your_access_token', // Ganti dengan token yang valid
        'Content-Type': 'application/json',
      },
    });
    console.log('Data updated successfully:', response.data);
    closeBookChapterModal(); // Menutup modal setelah penyimpanan
    await fetchBookChapters(); // Memperbarui daftar chapters setelah update
  } catch (error) {
    console.error('Error updating book chapter:', error);
  }
};

// Fungsi untuk approved
const modalVisible = ref(false);
const approvalNotes = ref('');
const approvalStatus = ref('approved');
const research = ref({});

// Fungsi untuk membuka modal
const handleApprovalPopup = (researchInput) => {
  // Simpan data original untuk keperluan approval (optional)
  research.value = researchInput;

  // 1. Salin data lengkap ke editedResearch
  editedResearch.value = { ...toRaw(researchInput) };

  // 2. Ambil academic year → isi ke start/end year
  const [startYear, endYear] = (editedResearch.value.academic_year || '').split('/');
  startYearEdit.value = startYear || '';
  endYearEdit.value = endYear || '';

  // 3. Ambil status & catatan approval terakhir
  approvalStatus.value = researchInput?.publications?.[0]?.approvals?.[0]?.approval_status || 'approved';
  approvalNotes.value = researchInput?.publications?.[0]?.approvals?.[0]?.approval_notes || '';

  // 4. Tampilkan modal approval
  modalVisible.value = true;
};


// Fungsi untuk menutup modal
const handleCloseModal = () => {
  modalVisible.value = false; 
};

const handleSubmitApproval = async () => {
  console.log('🟢 handleSubmitApproval triggered');
  
  // ✅ 1. Validasi SPKP jika status Approved
  if (
    approvalStatus.value === 'approved' &&
    (!editedResearch.value.spkp_number || editedResearch.value.spkp_number.trim() === '')
  ) {
    alert('❌ Nomor SPKP wajib diisi jika status diset Approved.');
    return;
  }

  // ✅ 2. Susun academic_year dari dropdown
  editedResearch.value.academic_year = `${startYearEdit.value}/${endYearEdit.value}`;

  // ✅ 3. Pastikan semua properti penting ada
  const requiredFields = [
    'project_title',
    'spkp_number',
    'funding_amount',
    'academic_year',
    'research_start_date',
    'research_end_date',
    'agreement_start_date',
    'agreement_end_date',
    'semester',
  ];

  requiredFields.forEach(field => {
    if (!(field in editedResearch.value)) {
      editedResearch.value[field] = '';
    }
  });

  try {
    // ✅ 4. Kirim PUT updateResearch
    console.log('📤 Mengirim ke updateResearch:', editedResearch.value);
    const result = await updateResearch();

    const updatedData = result?.data;
    console.log('✅ Response dari updateResearch:', updatedData);

    // ✅ 5. Ambil publication & approval ID
    const publication = updatedData?.publications?.[0];
    const approval = publication?.approvals?.[0];

    if (!approval?.id || !approval?.publication_id) {
      console.error('❌ Approval ID atau Publication ID tidak ditemukan:', approval);
      alert('❌ Gagal mengambil ID approval/publication dari response update.');
      return;
    }

    // ✅ 6. Siapkan payload approval
    const approvalData = {
      publication_id: approval.publication_id,
      approval_status: approvalStatus.value,
      approval_notes: approvalNotes.value,
    };

    console.log(`📡 Kirim PUT ke /approvals/${approval.id}`);
    console.log('📝 Payload:', approvalData);

    // ✅ 7. Kirim PUT approval
    const response = await fetch(`http://localhost:8000/api/approvals/${approval.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
      },
      body: JSON.stringify(approvalData),
    });

    if (response.ok) {
      alert('✅ Status persetujuan berhasil diperbarui.');
      modalVisible.value = false;
    } else {
      const errorText = await response.text();
      console.error('❌ Gagal PUT Approval. Status:', response.status);
      console.error('❌ Response Error Text:', errorText);
      alert(`❌ Gagal memperbarui approval:\n${errorText}`);
    }
  } catch (error) {
    console.error('❌ Catch Error:', error);
    alert('❌ Terjadi kesalahan saat memperbarui data approvals.');
  }
};



// Data publication, misalnya dikirim lewat props
const props = defineProps({
  publication: {
    type: Object,
    required: true
  }
})

// download pdf
  const downloadExcel = async () => {
    try {
      const response = await axios.get('http://localhost:8000/api/research-projects')
      const projects = response.data

      const workbook = new ExcelJS.Workbook()
      const worksheet = workbook.addWorksheet('Laporan')

      const headerRow1 = [
        'Judul Penelitian', 'Nomor SPKP', 'Periode', 'Pendanaan', 'Semester', 'Tahun Akademik',
        'Jenis Publikasi', 'Judul Publikasi', 'Subject', 'Tanggal Publikasi', 'Link', 'Indexed In',
        'Tingkat Jurnal', 'Nama Jurnal', 'Volume', 'Issue', 'Halaman', 'ISSN', 'DOI', 'Link Artikel',
        'Nama Konferensi', 'Tanggal Konferensi', 'Penyelenggara', 'ISBN', 'Link Prosiding',
        'Penerbit', 'Jumlah Halaman', 'Judul Buku', 'Judul Bab', 'Nomor Bab', 'Halaman Bab',
        'Tipe Buku', 'Topik Terkait',
        'Dibuat Pada', 'Diperbarui Pada', 'Status Persetujuan', 'Catatan Persetujuan',
        'Tim Peneliti', '', '', '', '', '', '', ''
      ]

      const headerRow2 = [
        '', '', '', '', '', '',
        '', '', '', '', '', '',
        '', '', '', '', '', '', '', '',
        '', '', '', '', '',
        '', '', '', '', '', '',
        '', '',
        '', '', '', '',
        'Position', 'Nama', 'Tipe', 'Prodi', 'NIK', 'NIDN', 'Email', 'HP'
      ]

      worksheet.addRow(headerRow1)
      worksheet.addRow(headerRow2)

      // Merge untuk header baris 1
      for (let i = 1; i <= 37; i++) {
        worksheet.mergeCells(1, i, 2, i) // Kolom A–AK (1–37), merge baris 1–2
      }
      worksheet.mergeCells(1, 38, 1, 45) // Kolom AL–AR, merge hanya baris 1

      // Format header
      worksheet.getRow(1).height = 25
      worksheet.getRow(2).height = 25
      worksheet.getRow(1).alignment = { vertical: 'middle', horizontal: 'center', wrapText: true }
      worksheet.getRow(2).alignment = { vertical: 'middle', horizontal: 'center', wrapText: true }
      worksheet.getRow(1).font = { bold: true }
      worksheet.getRow(2).font = { bold: true }

      // Tambahkan auto filter
      worksheet.autoFilter = {
        from: { row: 2, column: 1 },
        to: { row: 2, column: 45 }
      }

      // Freeze header
      worksheet.views = [{ state: 'frozen', ySplit: 2 }]

      let currentRow = 3

      projects.forEach(project => {
        project.publications.forEach(publication => {
          const teamList = project.research_team.length > 0 ? project.research_team : [{}]
          const rowStart = currentRow

          teamList.forEach((teamMember, index) => {
            const rowValues = [
              index === 0 ? project.project_title : '',
              index === 0 ? project.spkp_number : '',
              index === 0 ? `${project.research_start_date} / ${project.research_end_date}` : '',
              index === 0 ? project.funding_amount : '',
              index === 0 ? project.semester : '',
              index === 0 ? project.academic_year : '',

              index === 0 ? publication.publication_type : '',
              index === 0 ? publication.title : '',
              index === 0 ? publication.subject : '',
              index === 0 ? publication.publication_date : '',
              index === 0 ? publication.link : '',
              index === 0 ? publication.indexed_in : '',
              index === 0 ? publication.indexed : '',
              index === 0 ? publication.journal_level : '',
              index === 0 ? publication.journal_name : '',
              index === 0 ? publication.volume : '',
              index === 0 ? publication.issue : '',
              index === 0 ? publication.pages : '',
              index === 0 ? publication.issn : '',
              index === 0 ? publication.doi : '',
              index === 0 ? publication.article_link : '',

              index === 0 ? publication.conference_name : '',
              index === 0 ? publication.conference_date : '',
              index === 0 ? publication.organizer : '',
              index === 0 ? publication.isbn : '',
              index === 0 ? publication.proceeding_link : '',
              index === 0 ? publication.publisher : '',
              index === 0 ? publication.total_pages : '',
              index === 0 ? publication.book_title : '',
              index === 0 ? publication.chapter_title : '',
              index === 0 ? publication.chapter_number : '',
              index === 0 ? publication.chapter_pages : '',
              index === 0 ? publication.book_type : '',
              index === 0 ? publication.related_subject : '',

              index === 0 ? publication.created_at : '',
              index === 0 ? publication.updated_at : '',
              index === 0 ? (publication.approvals?.[0]?.approval_status || '') : '',
              index === 0 ? (publication.approvals?.[0]?.approval_notes || '') : '',

              teamMember.position || '',
              teamMember.jabatan_anggota || '',
              teamMember.name || '',
              teamMember.researcher_type || '',
              teamMember.study_program || '',
              teamMember.nik || '',
              teamMember.nidn || '',
              teamMember.email || '',
              teamMember.phone || '',
            ]

            const newRow = worksheet.addRow(rowValues)
            newRow.alignment = { vertical: 'middle', horizontal: 'center', wrapText: true }
            currentRow++
          })

          // Merge kolom A–AK jika lebih dari 1 tim
          if (teamList.length > 1) {
            for (let col = 1; col <= 37; col++) {
              worksheet.mergeCells(rowStart, col, currentRow - 1, col)
            }
          }
        })
      })

      // Auto width kolom
      worksheet.columns.forEach(column => {
        let maxLength = 10
        column.eachCell({ includeEmpty: true }, cell => {
          const val = cell.value ? cell.value.toString() : ''
          maxLength = Math.max(maxLength, val.length + 2)
        })
        column.width = maxLength
      })

      const buffer = await workbook.xlsx.writeBuffer()
      const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' })
      saveAs(blob, 'Daftar Penelitian.xlsx')

    } catch (error) {
      console.error('Gagal mengambil data atau mengekspor ke Excel:', error)
    }
  }

// Tahun sekarang, range -5 sampai +5
const currentYear = new Date().getFullYear()
const minYear = currentYear - 5
const maxYear = currentYear + 5

const yearRange = []
for (let i = minYear; i <= maxYear + 1; i++) {
  yearRange.push(i)
}

// Untuk edit
const startYearEdit = ref('')
const endYearEdit = ref('')

// Untuk tambah data baru
const startYearNew = ref('')
const endYearNew = ref('')

// Gabungkan academic_year untuk edit
watch([startYearEdit, endYearEdit], ([start, end]) => {
  if (start && end && end > start) {
    editedResearch.value.academic_year = `${start}/${end}`
  } else {
    editedResearch.value.academic_year = ''
  }
})

// Gabungkan academic_year untuk new
watch([startYearNew, endYearNew], ([start, end]) => {
  if (start && end && end > start) {
    newResearch.value.academic_year = `${start}/${end}`
  } else {
    newResearch.value.academic_year = ''
  }
})

// Inisialisasi dropdown dari academic_year yang sudah ada (EDIT)
function initializeYearsFromEdited() {
  const yearText = editedResearch.value.academic_year
  if (yearText && yearText.includes('/')) {
    const [start, end] = yearText.split('/').map(str => parseInt(str.trim()))
    if (!isNaN(start)) startYearEdit.value = start
    if (!isNaN(end)) endYearEdit.value = end
  }
}

// Inisialisasi dropdown dari academic_year yang sudah ada (NEW)
function initializeYearsFromNew() {
  const yearText = newResearch.value.academic_year
  if (yearText && yearText.includes('/')) {
    const [start, end] = yearText.split('/').map(str => parseInt(str.trim()))
    if (!isNaN(start)) startYearNew.value = start
    if (!isNaN(end)) endYearNew.value = end
  }
}

// Panggil saat komponen di-mount
onMounted(() => {
  initializeYearsFromEdited()
  initializeYearsFromNew()
})

// Sinkronkan juga saat academic_year berubah
watch(() => editedResearch.value.academic_year, () => {
  initializeYearsFromEdited()
})

watch(() => newResearch.value.academic_year, () => {
  initializeYearsFromNew()
})
</script>