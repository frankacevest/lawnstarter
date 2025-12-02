<template>
  <header class="app-header">
    <h1>SWStarter</h1>
  </header>
</template>

<script>
export default {
  name: 'AppHeader'
}
</script>

<style scoped>
.app-header {
  background-color: #fff;
  padding: 20px;
  text-align: center;
  width: 100%;
  position: fixed;
  top: 0;
  left: 0;
  z-index: 1000;
  box-sizing: border-box;
}

.app-header h1 {
  color: #0ab463;
  margin: 0;
  font-size: 24px;
  font-weight: bold;
}
</style>