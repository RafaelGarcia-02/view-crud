import './bootstrap';
import { createApp, ref } from 'vue'; // Importamos ref
import CourseList from './components/CourseList.vue';
import StudentList from './components/StudentList.vue';

const app = createApp({
    setup() {
        // Creamos la variable reactiva que controla qué vemos
        const currentView = ref('courses'); 

        return {
            currentView
        };
    }
});

app.component('course-list', CourseList);
app.component('student-list', StudentList);

app.mount('#app');