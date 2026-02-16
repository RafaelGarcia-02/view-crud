<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión Académica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Esto hace que digas que el blade trabaja con vite y le pones el motor que en este caso es app.js  -->
    @vite(['resources/js/app.js'])
</head>
<body class="bg-light">
    <div id="app">
        <nav class="navbar navbar-dark bg-dark mb-4">
            <div class="container">
                <span class="navbar-brand">Panel de Control</span>
            </div>
        </nav>

        <div class="container text-center mb-4">
            <div class="btn-group shadow-sm" role="group">
                <button 
                    class="btn btn-primary" 
                    :class="{ active: currentView === 'courses' }" 
                    @click="currentView = 'courses'">
                    📚 Gestionar Cursos
                </button>
                <button 
                    class="btn btn-primary" 
                    :class="{ active: currentView === 'students' }" 
                    @click="currentView = 'students'">
                    🎓 Gestionar Estudiantes
                </button>
            </div>
        </div>

        <div class="container">
            <div v-if="currentView === 'courses'">
                <course-list></course-list>
            </div>
            <div v-else-if="currentView === 'students'">
                <student-list></student-list>
            </div>
        </div>
    </div>
</body>
</html>