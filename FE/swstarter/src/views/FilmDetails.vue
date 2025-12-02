<template>
  <div class="film-details">
    <div v-if="loading" class="loading">Loading...</div>
    
    <div v-else-if="film" class="details">
      
      <div class="main-content">
        <h1 class="title">{{ film.title }}</h1>

        <div class="info-section">
          <div class="film-info">  
            <div class="opening-crawl">
              <h3>Opening Crawl:</h3>
              <p>{{ film.opening_crawl }}</p>
            </div>
          </div>

          <div v-if="characters.length > 0" class="characters-section">
            <h3>Characters:</h3>
            <p>
              <template v-for="(character, index) in characters" :key="character.uid">
                <router-link :to="{ name: 'person', params: { id: character.uid } }">
                  {{ character.name }}
                </router-link><span v-if="index < characters.length - 1">, </span>
              </template>
            </p>
          </div>
        </div>
        <button @click="$router.push('/')" class="back-button">Back to search</button>
      </div>
      
    </div>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue'
import { useRoute } from 'vue-router'
import { API_BASE_URL, MAX_CHARACTERS_DISPLAY } from '../config.js'

export default {
  name: 'FilmDetails',
  setup() {
    const route = useRoute()
    const film = ref(null)
    const characters = ref([])
    const loading = ref(true)

    const fetchFilmDetails = async () => {
      try {
        const response = await fetch(`${API_BASE_URL}/films/${route.params.id}`)
        const data = await response.json()
        film.value = data.result.properties
        
        // Fetch characters
        if (data.result.properties.characters) {
          const characterPromises = data.result.properties.characters.slice(0, MAX_CHARACTERS_DISPLAY).map(async (characterUrl) => {
            const characterId = characterUrl.split('/').pop()
            const characterResponse = await fetch(`${API_BASE_URL}/people/${characterId}`)
            const characterData = await characterResponse.json()
            return {
              uid: characterId,
              name: characterData.result.properties.name
            }
          })
          characters.value = await Promise.all(characterPromises)
        }
      } catch (error) {
        console.error('Error fetching film details:', error)
      } finally {
        loading.value = false
      }
    }

    onMounted(fetchFilmDetails)

    return {
      film,
      characters,
      loading
    }
  }
}
</script>

<style scoped>
.film-details {
  padding: 20px;
  font-family: Montserrat;
  color: #000;
}

.back-button {
  padding: 8px 16px;
  background-color: #0ab463;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  margin: 15px;
  align-items: flex-start;
  width: 200px;
  text-transform: uppercase;
}

.loading {
  text-align: center;
  margin: 50px 0;
}

.details {
  border-radius: 2px;
  box-shadow: 0 0.5px 1px 0 #848484bf;
  border: solid 0.5px #dadada;
  background-color: #fff;
}

.title {
  text-align: left;
  font-size: 16px;
  font-weight: bold;
  margin: 0;
  padding: 15px;
}

.main-content {
  display: flex;
  gap: 0px;
  max-width: 1200px;
  margin: 0 auto;
  flex-direction: column;
  padding: 10px;
  
}
.info-section {
  flex: 1;
  display: flex;
  gap: 20px;
}
.film-info {
  margin: 0;
  padding: 15px;
  background-color: #fff;
  flex: 1;
  text-align: left;
}

.film-info h3 {
  font-size: 15px;
  font-weight: bold;
  border-bottom: solid 1px #c4c4c4;
  margin:  0;
  padding: 0 0 10px 0;
}

.opening-crawl {
  padding: 0px;
  font-size: 14px;
}

.opening-crawl p {
  line-height: 1.6;
  white-space: pre-line;
  margin: 0;
}

.characters-section {
  margin: 0;
  padding: 15px;
  background-color: #fff;
  flex: 0 0 300px;
}

.characters-section h3 {
  font-size: 15px;
  font-weight: bold;
  margin: 0;
  padding: 0 0 10px 0;
  text-align: left;
  border-bottom: solid 1px #c4c4c4;
}

.characters-section p {
  line-height: 1.6;
  text-align: left;
  margin: 0;
}

.characters-section a {
  color: #007bff;
  text-decoration: none;
}

.characters-section a:hover {
  text-decoration: underline;
}
</style>