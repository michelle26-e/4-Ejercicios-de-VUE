<template>
  <div id="app">
    <div class="heading">
      <h1>Cruds</h1>
    </div>

    <crud-component
      v-for="crud in cruds"
      v-bind="crud"
      :key="crud.id"
      @update="update"
      @delete="del"
    ></crud-component>

    <div>
      <button @click="create">Add</button>
    </div>
  </div>
</template>

<script>
import CrudComponent from './components/CrudComponent.vue'

function Crud({ id, color, name }) {
  this.id = id
  this.color = color
  this.name = name
}

export default {
  data() {
    return {
      cruds: [],
      mute: false
    }
  },

  methods: {
    async create() {
      this.mute = true

      try {
        const { data } = await window.axios.get('/api/cruds/create')
        this.cruds.push(new Crud(data))
      } catch (error) {
        console.error('Error al crear:', error)
      } finally {
        this.mute = false
      }
    },

    async read() {
      this.mute = true

      try {
        const { data } = await window.axios.get('/api/cruds')
        this.cruds = []
        data.forEach(crud => this.cruds.push(new Crud(crud)))
      } catch (error) {
        console.error('Error al leer:', error)
      } finally {
        this.mute = false
      }
    },

    async update(id, color) {
      this.mute = true

      try {
        await window.axios.put(`/api/cruds/${id}`, { color })
        this.cruds.find(crud => crud.id === id).color = color
      } catch (error) {
        console.error('Error al actualizar:', error)
      } finally {
        this.mute = false
      }
    },

    async del(id) {
      this.mute = true

      try {
        await window.axios.delete(`/api/cruds/${id}`)
        let index = this.cruds.findIndex(crud => crud.id === id)
        this.cruds.splice(index, 1)
      } catch (error) {
        console.error('Error al eliminar:', error)
      } finally {
        this.mute = false
      }
    }
  },

  created() {
    this.read()
  },

  watch: {
    mute(val) {
      document.getElementById('mute').className = val ? 'on' : ''
    }
  },

  components: {
    CrudComponent
  }
}
</script>