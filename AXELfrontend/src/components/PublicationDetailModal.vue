<template>
    <CModal :visible="visible" @close="$emit('close')" size="xl">
      <CModalHeader>
        <CModalTitle>Detail Publikasi Penelitian</CModalTitle>
      </CModalHeader>
      <CModalBody>
        <div v-if="publication">
          <h5>Judul: {{ publication.title }}</h5>
          <p><strong>Tipe:</strong> {{ publication.publication_type }}</p>
          <p><strong>Subjek:</strong> {{ publication.subject }}</p>
          <p><strong>Tanggal Publikasi:</strong> {{ formatDate(publication.publication_date) }}</p>
          <p><strong>Link:</strong> <a :href="publication.link" target="_blank">{{ publication.link }}</a></p>
          <p><strong>Indexed In:</strong> {{ publication.indexed_in }}</p>
  
          <!-- Tambahan berdasarkan tipe publikasi -->
          <div v-if="publication.publication_type === 'Approval'">
            <p><strong>Status Approval:</strong> {{ publication.status }}</p>
          </div>
          <div v-if="publication.publication_type === 'Journal'">
            <p><strong>Impact Factor:</strong> {{ publication.impact_factor }}</p>
          </div>
          <div v-if="publication.publication_type === 'Book Chapter'">
            <p><strong>Judul Buku:</strong> {{ publication.book_title }}</p>
          </div>
          <div v-if="publication.publication_type === 'Proceeding'">
            <p><strong>Nama Konferensi:</strong> {{ publication.conference_name }}</p>
          </div>
        </div>
      </CModalBody>
    </CModal>
  </template>
  
  <script setup>
  import { defineProps, defineEmits } from "vue";
  
  defineProps({
    visible: Boolean,       // Visibility modal
    publication: Object,    // Data publikasi yang dikirim dari parent
  });
  
  defineEmits(["close"]); // Emit event untuk menutup modal
  
  const formatDate = (date) => {
    return new Date(date).toLocaleDateString("id-ID", { year: "numeric", month: "long", day: "numeric" });
  };
  </script>
  