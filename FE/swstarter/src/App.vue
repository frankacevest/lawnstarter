<template>
  <div id="app">
    <AppHeader />
    <router-view />
  </div>
</template>

<script setup>
import AppHeader from './components/AppHeader.vue'
</script>

<style>
body {
  margin: 0;
  font-family: 'Montserrat', Arial, sans-serif;
  background-color: #ededed;
}

#app {
  min-height: 100vh;
  padding-top: 80px;
  background-color: #ededed;
}
</style>
