<template>
  <div class="container mt-4">
    <h2 class="mb-4">Gestión de Cursos</h2>

    <input v-model="filtro" placeholder="Buscar curso..." class="form-control mb-3">

    <ul class="list-group mb-4">
      <li v-for="c in cursosFiltrados" :key="c.id" class="list-group-item d-flex justify-content-between align-items-center">
        <div>
            <strong>{{ c.name }}</strong> - {{ c.description }}
        </div>
        <div>
            <button @click="editar(c)" class="btn btn-sm btn-warning me-2">Editar</button>
            <button @click="borrar(c.id)" class="btn btn-sm btn-danger me-2">Eliminar</button>
            <button @click="listaEstudiantes(c)" class ="btn btn-sm btn-info">Lista de estudiantes</button>
        </div>
      </li>
    </ul>

    <div v-if="mostrarPanelEstudiantes" class="card border-info mb-4 shadow-sm">
      <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">
        <span>Estudiantes inscritos en: <strong>{{ cursoSeleccionadoNombre }}</strong></span>
        <button @click="mostrarPanelEstudiantes = false" class="btn btn-sm btn-light">✖ Cerrar</button>
      </div>
      <div class="card-body">
        <ul v-if="estudiantesDelCurso.length > 0" class="list-group list-group-flush">
          <li v-for="est in estudiantesDelCurso" :key="est.id" class="list-group-item">
            {{ est.name }} {{ est.lastname }} </li>
        </ul>
        <p v-else class="text-muted mb-0">No hay estudiantes en este curso.</p>
      </div>
    </div>

    

    <div class="card p-3 shadow-sm">
        <h3>{{ editando ? 'Editar curso' : 'Nuevo curso' }}</h3>
        <input v-model="form.name" placeholder="Nombre del curso" class="form-control mb-2">
        <textarea v-model="form.description" placeholder="Descripción" class="form-control mb-2"></textarea>
        
        <div class="d-flex gap-2">
            <button @click="guardar" class="btn btn-primary">{{ editando ? 'Actualizar' : 'Crear Curso' }}</button>
            <button v-if="editando" @click="resetForm" class="btn btn-secondary">Cancelar</button>
        </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'CourseList',
  data() {
    return {
      courses: [],
      form: { id: null, name: '', description: '' },
      filtro: '',
      editando: false,
      apiBase: 'http://localhost:8080/api/courses', // Tu puerto 8080

      // variables para lista de estudiantes especificos
      mostrarPanelEstudiantes: false,
      estudiantesDelCurso:[],
      cursoSeleccionadoNombre: ''
    };
  },
  computed: {
    cursosFiltrados() {
      return this.courses.filter(c =>
        c.name.toLowerCase().includes(this.filtro.toLowerCase())
      );
    },
  },
  methods: {
    async cargarCursos() {
      const res = await fetch(this.apiBase, { headers: { 'Accept': 'application/json' } });
      this.courses = await res.json();
    },
    async guardar() {
      const method = this.editando ? 'PUT' : 'POST';
      const url = this.editando ? `${this.apiBase}/${this.form.id}` : this.apiBase;

      await fetch(url, {
        method: method,
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(this.form)
      });

      this.resetForm();
      this.cargarCursos();
    },
    editar(curso) {
      this.form = { ...curso }; // Copia el curso al formulario
      this.editando = true;
    },
    async borrar(id) {
      if(confirm('¿Seguro?')) {
          await fetch(`${this.apiBase}/${id}`, { method: 'DELETE' });
          this.cargarCursos();
      }
    },
    resetForm() {
      this.form = { id: null, name: '', description: '' };
      this.editando = false;
    },
    async listaEstudiantes(curso) {
      try {
        // 1. Llamada a tu API (ajusta la URL según tu backend)
        const res = await fetch(`http://localhost:8080/api/courses/${curso.id}/students`);
        this.estudiantesDelCurso = await res.json();
        
        // 2. Guardamos el nombre para el título y mostramos el div
        this.cursoSeleccionadoNombre = curso.name;
        this.mostrarPanelEstudiantes = true;
      } catch (error) {
        console.error("Error cargando estudiantes:", error);
      }
    }
  },
  mounted() {
    this.cargarCursos();
  },
};
</script>