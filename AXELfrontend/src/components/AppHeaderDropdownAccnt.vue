<script setup>
import { useRouter } from "vue-router";
import avatar from "@/assets/images/avatars/8.jpg";
import axios from "axios";

const router = useRouter();

const logout = async () => {
  const token = localStorage.getItem("token");

  if (!token) {
    router.push("/pages/login");
    return;
  }

  try {
    await axios.post("http://localhost:8000/api/logout", null, {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    });

    // Hapus token dan arahkan ke login
    localStorage.removeItem("token");
    localStorage.removeItem('user_role')
    window.location.reload();
    // router.push("/pages/login");
  } catch (error) {
    console.error("Logout gagal:", error);
    alert("Logout gagal, coba lagi.");
  }
};
</script>

<template>
  <CDropdown placement="bottom-end" variant="nav-item">
    <CDropdownToggle class="py-0 pe-0" :caret="false">
      <CAvatar :src="avatar" size="md" />
    </CDropdownToggle>
    <CDropdownMenu class="pt-0">
      <CDropdownItem @click="logout">
        <CIcon icon="cil-lock-locked" /> Logout
      </CDropdownItem>
    </CDropdownMenu>
  </CDropdown>
</template>
