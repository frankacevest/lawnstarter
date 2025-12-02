<template>
  <div class="person-details">
    <div v-if="loading" class="loading">Loading...</div>
    
    <div v-else-if="person" class="details">
      
      <div class="main-content">
        <h1 class="title">{{ person.name }}</h1>

        <div class="info-section">
          <div class="person-info">
            <div class="person-data">
              <h3>Details:</h3>
              <div class="info-grid">
                <div class="info-item">
                  <strong>Birth Year:</strong> {{ person.birth_year }}
                </div>
                <div class="info-item">
                  <strong>Gender:</strong> {{ person.gender }}
                </div>
                <div class="info-item">
                  <strong>Eye Color:</strong> {{ person.eye_color }}
                </div>
                <div class="info-item">
                  <strong>Hair Color:</strong> {{ person.hair_color }}
                </div>
                <div class="info-item">
                  <strong>Height:</strong> {{ person.height }}cm
                </div>
                <div class="info-item">
                  <strong>Mass:</strong> {{ person.mass }}kg
                </div>
              </div>
            </div>
          </div>

          <div v-if="films.length > 0" class="films-section">
            <h3>Movies:</h3>
            <p>
              <template v-for="(film, index) in films" :key="film.uid">
                <router-link :to="{ name: 'film', params: { id: film.uid } }">
                  {{ film.title }}
                </router-link><span v-if="index < films.length - 1">, </span>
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
import { API_BASE_URL, MAX_FILMS_DISPLAY } from '../config.js'

export default {
  name: 'PersonDetails',
  setup() {
    const route = useRoute()
    const person = ref(null)
    const films = ref([])
    const loading = ref(true)

    const fetchPersonDetails = async () => {
      try {
        const response = await fetch(`${API_BASE_URL}/people/${route.params.id}`)
        const data = await response.json()
        person.value = data.result.properties
        
        // Fetch films
        if (data.result.properties.films) {
          const filmPromises = data.result.properties.films.slice(0, MAX_FILMS_DISPLAY).map(async (filmUrl) => {
            const filmId = filmUrl.split('/').pop()
            const filmResponse = await fetch(`${API_BASE_URL}/films/${filmId}`)
            const filmData = await filmResponse.json()
            return {
              uid: filmId,
              title: filmData.result.properties.title
            }
          })
          films.value = await Promise.all(filmPromises)
        }
      } catch (error) {
        console.error('Error fetching person details:', error)
      } finally {
        loading.value = false
      }
    }

    onMounted(fetchPersonDetails)

    return {
      person,
      films,
      loading
    }
  }
}
</script>

<style scoped>
.person-details {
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

.person-info {
  margin: 0;
  padding: 15px;
  background-color: #fff;
  flex: 1;
  text-align: left;
}

.person-info h3 {
  font-size: 15px;
  font-weight: bold;
  border-bottom: solid 1px #c4c4c4;
  margin: 0;
  padding: 0 0 10px 0;
}

.person-data {
  padding: 0px;
  font-size: 14px;
}

.info-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
  gap: 1px;
}

.info-item {
  padding: 0px;
}

.films-section {
  margin: 0;
  padding: 15px;
  background-color: #fff;
  flex: 0 0 300px;
}

.films-section h3 {
  font-size: 15px;
  font-weight: bold;
  margin: 0;
  padding: 0 0 10px 0;
  text-align: left;
  border-bottom: solid 1px #c4c4c4;
}

.films-section p {
  line-height: 1.6;
  text-align: left;
  margin: 0;
}

.films-section ul {
  list-style: none;
  padding: 0;
}

.films-section li {
  margin: 10px 0;
}

.films-section a {
  color: #007bff;
  text-decoration: none;
}

.films-section a:hover {
  text-decoration: underline;
}
</style>