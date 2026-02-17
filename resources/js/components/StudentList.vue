<template>
  <div class="container mt-4">
    <h2 class="mb-4">Gestión de Estudiantes</h2>

    <input v-model="filtro" placeholder="Buscar por nombre..." class="form-control mb-3">

    <table class="table table-striped shadow-sm">
      <thead class="table-dark">
        <tr>
          <th>Nombre</th>
          <th>Email</th>
          <th>Curso</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="s in estudiantesFiltrados" :key="s.id">
          <td>{{ s.name }}</td>
          <td>{{ s.email }}</td>
          <td>
            <span class="badge bg-info text-dark">
                {{ s.course ? s.course.name : 'Sin curso' }}
            </span>
          </td>
          <td>
            <button @click="editar(s)" class="btn btn-sm btn-warning me-2">Editar</button>
            <button @click="borrar(s.id)" class="btn btn-sm btn-danger">Borrar</button>
          </td>
        </tr>
      </tbody>
    </table>

    <div class="card p-4 mt-4 shadow">
      <h3>{{ editando ? 'Editar Estudiante' : 'Nuevo Estudiante' }}</h3>
      <div class="row">
        <div class="col-md-4 mb-2">
          <input v-model="form.name" placeholder="Nombre completo" class="form-control">
        </div>
        <div class="col-md-4 mb-2">
          <input v-model="form.email" placeholder="Email" class="form-control">
        </div>
        <div class="col-md-4 mb-2">
          <select v-model="form.course_id" class="form-select">
            <option :value="null">Selecciona un curso</option>
            <!-- Nuevo para examen-->
            <option v-for="c in cursosActivos" :key="c.id" :value="c.id">
              {{ c.name }}
            </option>
          </select>
        </div>
      </div>
      <div class="mt-2">
        <button @click="guardar" class="btn btn-success me-2">
          {{ editando ? 'Actualizar' : 'Guardar Estudiante' }}
        </button>
        <button v-if="editando" @click="resetForm" class="btn btn-secondary">Cancelar</button>
      </div>
    </div>
  </div>
</template>

<script>
import { transformWithEsbuild } from 'vite';

export default {
  data() {
    return {
      students: [],
      courses: [], // Aquí guardamos los cursos para el select
      form: { id: null, name: '', email: '', course_id: null },
      filtro: '',
      editando: false,
      apiStudents: 'http://localhost:8080/api/students',
      apiCourses: 'http://localhost:8080/api/courses'
    };
  },
  computed: {
    estudiantesFiltrados() {
      return this.students.filter(s =>
        s.name.toLowerCase().includes(this.filtro.toLowerCase())
      );
    },
    cursosActivos(){ // nuevo para eexamen
      return this.courses.filter(c=>c.estado==='active');
    }
  },
  methods: {
    async cargarTodo() {
      // Cargamos estudiantes y cursos al mismo tiempo
      const [resS, resC] = await Promise.all([
        fetch(this.apiStudents),
        fetch(this.apiCourses)
      ]);
      this.students = await resS.json();
      this.courses = await resC.json();
    },
    async guardar() {
      if (!this.form.course_id) return alert("Selecciona un curso");

      const method = this.editando ? 'PUT' : 'POST';
      const url = this.editando ? `${this.apiStudents}/${this.form.id}` : this.apiStudents;

      await fetch(url, {
        method: method,
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(this.form)
      });

      this.resetForm();
      this.cargarTodo();
    },
    editar(s) {
      this.form = { ...s };
      this.editando = true;
    },
    async borrar(id) {
      if (confirm('¿Borrar estudiante?')) {
        await fetch(`${this.apiStudents}/${id}`, { method: 'DELETE' });
        this.cargarTodo();
      }
    },
    resetForm() {
      this.form = { id: null, name: '', email: '', course_id: null };
      this.editando = false;
    }
  },
  mounted() {
    this.cargarTodo();
  }
};
</script>