<template>
  <div class="search-page">    
    <div class="main-content">
      <div class="search-form">
        <h1>What are you searching for?</h1>
        <div class="radio-group">
          <label>
            <input type="radio" v-model="searchType" value="people" />
            People
          </label>
          <label>
            <input type="radio" v-model="searchType" value="films" />
            Movies
          </label>
        </div>
        
        <input 
          type="text" 
          v-model="searchQuery" 
          @input="onSearchInput"
          :placeholder="placeholder"
          class="search-input"
        />
        
        <button 
          @click="performSearch" 
          :disabled="!canSearch"
          class="search-button"
        >
          Search
        </button>
      </div>

      <div class="results-section">
        <h2>Results</h2>
        
        <div v-if="loading" class="loading">Searching...</div>
        
        <div v-else-if="results.length > 0" class="results">
          <div v-for="result in results" :key="result.uid" class="result-item">
            <span class="result-name">{{ result.properties.name || result.properties.title }}</span>
            <button @click="viewDetails(result)" class="details-button">
              See Details
            </button>
          </div>
        </div>
        
        <div v-else class="no-results">
          There are zero matches. Use the form to search for people or movies
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, computed, watch, onMounted } from 'vue'
import { useRouter } from 'vue-router'
import { API_BASE_URL, MIN_SEARCH_LENGTH } from '../config.js'
import { searchState } from '../stores/search.js'

export default {
  name: 'SearchPage',
  setup() {
    const router = useRouter()
    const searchQuery = ref(searchState.value.query)
    const searchType = ref(searchState.value.type)
    const results = ref(searchState.value.results)
    const loading = ref(false)
    let searchTimeout = null

    const canSearch = computed(() => {
      return searchQuery.value.length >= MIN_SEARCH_LENGTH
    })

    const placeholder = computed(() => {
      return searchType.value === 'people' ? 'Search for people (e.g. Luke Skywalker)' : 'Search for movies (e.g. A New Hope)'
    })

    const onSearchInput = () => {
      if (searchTimeout) clearTimeout(searchTimeout)
      
      if (canSearch.value) {
        searchTimeout = setTimeout(() => {
          performSearch()
        }, 300)
      } else {
        results.value = []
      }
    }

    const performSearch = async () => {
      if (!canSearch.value) return
      
      loading.value = true
      try {
        const response = await fetch(`${API_BASE_URL}/${searchType.value}?name=${encodeURIComponent(searchQuery.value)}`)
        const data = await response.json()
        results.value = data.result || []
        // Update persistent state
        searchState.value = {
          query: searchQuery.value,
          type: searchType.value,
          results: results.value
        }
      } catch (error) {
        console.error('Search error:', error)
        results.value = []
      } finally {
        loading.value = false
      }
    }

    const viewDetails = (result) => {
      const routeName = searchType.value === 'people' ? 'person' : 'film'
      router.push({ name: routeName, params: { id: result.uid } })
    }

    watch(searchType, () => {
      searchState.value.type = searchType.value
      if (canSearch.value) {
        performSearch()
      }
    })

    watch(searchQuery, () => {
      searchState.value.query = searchQuery.value
    })

    return {
      searchQuery,
      searchType,
      results,
      loading,
      canSearch,
      placeholder,
      onSearchInput,
      performSearch,
      viewDetails
    }
  }
}
</script>

<style scoped>
.search-page {
  padding: 20px;
  font-family: Montserrat;
  color: #000;
}

h1 {
  text-align: left;
  font-size: 14px;
  font-weight: 600;
  margin-bottom: 0px;
}

.main-content {
  display: flex;
  gap: 0;
  max-width: 1200px;
  margin: 0 auto;
}

.search-form {
  margin: 15px 15px 176px 104px;
  padding: 15px;
  border-radius: 2px;
  box-shadow: 0 0.5px 1px 0 #848484bf;
  border: solid 0.5px #dadada;
  background-color: #fff;
  flex: 0 0 300px;
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.results-section {
  margin: 15px 105px 0 15px;
  padding: 15px 15px 136.5px;
  border-radius: 2px;
  box-shadow: 0 0.5px 1px 0 #848484bf;
  border: solid 0.5px #dadada;
  background-color: #fff;
  flex: 1;
  min-width: 500px;
}

.results-section h2 {
  font-family: Montserrat;
  font-size: 20px;
  font-weight: bold;
  margin: 0;
  padding: 0 0 10px 0;
  color: #000;
  text-align: left;
  border-bottom: solid 1px #c4c4c4;
}

.no-results {
  color: #666;
  font-style: italic;
  text-align: center;
  padding: 20px;
}

.radio-group {
  display: flex;
  gap: 20px;
  justify-content: flex-start;
}

.radio-group label {
  margin: 10px 15px 10px 0;
  font-size: 15px;
  font-weight: bold;
  color: #000;
  text-align: left;
}

.search-input {
  width: 100%;
  padding: 10px;
  border-radius: 4px;
  border: solid 1px #383838;
  box-shadow: inset 0 0.5px 1.5px 0 #848484bf;
  border: solid 0.5px #383838;
  background-color: #fff;
  font-size: 16px;
  box-sizing: border-box;
}

.search-button {
  width: 100%;
  height: 34px;
  padding: 4px 20px;
  border-radius: 20px;
  border: solid 1px #0ab463;
  background-color: #0ab463;
  font-size: 14px;
  font-weight: bold;
  color: #fff;
  cursor: pointer;
  text-transform: uppercase;
}

.search-button:disabled {
  background-color: #c4c4c4;
  border: solid 1px #c4c4c4;
  cursor: not-allowed;
}

.loading {
  text-align: center;
  margin: 20px 0;
}

.results {
  margin-top: 0;
}

.result-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-bottom: solid 1px #c4c4c4;
  margin-bottom: 5px;
  border-radius: 4px;
}

.result-name {
  font-weight: bold;
}

.details-button {
  padding: 10px 15px;
  background-color: #28a745;
  color: white;
  border: none;
  border-radius: 20px;
  cursor: pointer;
  font-size: 14px;
  font-weight: bold;
  text-transform: uppercase;
}
</style>