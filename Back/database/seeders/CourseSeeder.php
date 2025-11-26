<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Version;
use App\Models\Module;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CourseSeeder extends Seeder
{
    /**
     * Crear 20 cursos con datos realistas, versiones y relaciones
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener entidades relacionadas existentes
            $modules = Module::all();
            $academicAreas = AcademicArea::all();
            $topics = Topic::all();
            $authors = Author::all();
            $materials = Material::all();

            // Datos realistas para 25 cursos
            $courseData = [
                [
                    'title' => 'Desarrollo Full Stack Web',
                    'introduction' => 'Conviértete en desarrollador completo frontend y backend',
                    'description' => 'Aprende a crear aplicaciones web completas desde la interfaz de usuario hasta la base de datos.',
                    'contenido' => 'Módulo 1: HTML/CSS/JS. Módulo 2: React.js. Módulo 3: Node.js/Express. Módulo 4: Bases de datos. Módulo 5: Despliegue.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Conocimientos básicos de computación',
                    'certification_requirements' => 'Proyecto final: aplicación web funcional',
                    'notes' => 'Incluye mentorías 1:1 semanales'
                ],
                [
                    'title' => 'Data Science y Analytics',
                    'introduction' => 'Domina el análisis de datos y machine learning',
                    'description' => 'Extrae insights valiosos de los datos usando Python, estadística y algoritmos de ML.',
                    'contenido' => 'Módulo 1: Python para datos. Módulo 2: Estadística aplicada. Módulo 3: Visualización. Módulo 4: Machine Learning. Módulo 5: Proyectos reales.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Matemáticas nivel universitario',
                    'certification_requirements' => 'Portfolio con 3 proyectos de análisis',
                    'notes' => 'Acceso a datasets empresariales reales'
                ],
                [
                    'title' => 'Desarrollo Mobile React Native',
                    'introduction' => 'Crea apps móviles multiplataforma con React Native',
                    'description' => 'Desarrollo profesional de aplicaciones móviles para iOS y Android usando React Native.',
                    'contenido' => 'Módulo 1: Fundamentos React Native. Módulo 2: Navigation. Módulo 3: State management. Módulo 4: Native modules. Módulo 5: Publishing.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'JavaScript intermedio',
                    'certification_requirements' => 'App publicada en stores',
                    'notes' => 'Dispositivos de desarrollo incluidos'
                ],
                [
                    'title' => 'DevOps Engineering',
                    'introduction' => 'Domina la cultura DevOps y automatización',
                    'description' => 'Aprende Docker, Kubernetes, CI/CD y prácticas DevOps modernas.',
                    'contenido' => 'Módulo 1: Docker containers. Módulo 2: Kubernetes. Módulo 3: CI/CD pipelines. Módulo 4: Monitoring. Módulo 5: Cloud platforms.',
                    'duration' => '4 meses',
                    'enrollment_requirements' => 'Experiencia en desarrollo o sysadmin',
                    'certification_requirements' => 'Pipeline de despliegue automatizado',
                    'notes' => 'Créditos AWS/Azure incluidos'
                ],
                [
                    'title' => 'Python para Ciencia de Datos',
                    'introduction' => 'Especialízate en Python para análisis de datos',
                    'description' => 'Domina pandas, NumPy, scikit-learn y otras librerías esenciales.',
                    'contenido' => 'Módulo 1: Python basics. Módulo 2: Pandas/NumPy. Módulo 3: Data visualization. Módulo 4: Machine learning. Módulo 5: Deep learning.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Programación básica',
                    'certification_requirements' => 'Proyecto de ML completo',
                    'notes' => 'Jupyter notebooks interactivos'
                ],
                [
                    'title' => 'JavaScript Avanzado y Frameworks',
                    'introduction' => 'Domina JavaScript moderno y sus frameworks',
                    'description' => 'ES6+, TypeScript, React, Vue.js y mejores prácticas de desarrollo.',
                    'contenido' => 'Módulo 1: ES6+ features. Módulo 2: TypeScript. Módulo 3: React avanzado. Módulo 4: Vue.js. Módulo 5: Testing.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'JavaScript básico',
                    'certification_requirements' => 'Aplicación SPA completa',
                    'notes' => 'Proyectos reales de empresas'
                ],
                [
                    'title' => 'Cybersecurity Fundamentals',
                    'introduction' => 'Fundamentos sólidos de ciberseguridad',
                    'description' => 'Aprende los principios básicos de seguridad informática y ethical hacking.',
                    'contenido' => 'Módulo 1: Security basics. Módulo 2: Network security. Módulo 3: Web vulnerabilities. Módulo 4: Penetration testing. Módulo 5: Incident response.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Conocimientos de redes',
                    'certification_requirements' => 'Audit de seguridad completo',
                    'notes' => 'Lab de hacking ético'
                ],
                [
                    'title' => 'UI/UX Design Profesional',
                    'introduction' => 'Diseña experiencias digitales memorables',
                    'description' => 'User research, prototipado, diseño visual y testing de usabilidad.',
                    'contenido' => 'Módulo 1: User research. Módulo 2: Wireframing. Módulo 3: Visual design. Módulo 4: Prototyping. Módulo 5: Usability testing.',
                    'duration' => '4 meses',
                    'enrollment_requirements' => 'Interés en diseño',
                    'certification_requirements' => 'Portfolio profesional',
                    'notes' => 'Figma y Adobe Creative Suite'
                ],
                [
                    'title' => 'Blockchain Development',
                    'introduction' => 'Desarrolla en la blockchain y Web3',
                    'description' => 'Smart contracts, DApps y desarrollo en ecosistemas blockchain.',
                    'contenido' => 'Módulo 1: Blockchain basics. Módulo 2: Solidity programming. Módulo 3: DApp development. Módulo 4: DeFi protocols. Módulo 5: NFT marketplaces.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Programación intermedia',
                    'certification_requirements' => 'DApp deployada en mainnet',
                    'notes' => 'ETH para gas fees incluido'
                ],
                [
                    'title' => 'Digital Marketing Mastery',
                    'introduction' => 'Marketing digital integral y growth hacking',
                    'description' => 'SEO, SEM, social media, email marketing y analytics para growth.',
                    'contenido' => 'Módulo 1: SEO/SEM. Módulo 2: Social media marketing. Módulo 3: Content marketing. Módulo 4: Email marketing. Módulo 5: Growth hacking.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'Conocimientos básicos de marketing',
                    'certification_requirements' => 'Campaña con ROI positivo',
                    'notes' => 'Budget para ads reales'
                ],
                [
                    'title' => 'Cloud Computing AWS',
                    'introduction' => 'Especialízate en Amazon Web Services',
                    'description' => 'Arquitectura, servicios y mejores prácticas en AWS.',
                    'contenido' => 'Módulo 1: AWS fundamentals. Módulo 2: EC2 y networking. Módulo 3: Storage y databases. Módulo 4: Serverless. Módulo 5: Security.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Conocimientos de sistemas',
                    'certification_requirements' => 'AWS Solutions Architect Associate',
                    'notes' => 'Créditos AWS para laboratorios'
                ],
                [
                    'title' => 'Artificial Intelligence Fundamentals',
                    'introduction' => 'Introducción práctica a la inteligencia artificial',
                    'description' => 'Conceptos, algoritmos y aplicaciones prácticas de IA.',
                    'contenido' => 'Módulo 1: AI history y concepts. Módulo 2: Machine learning. Módulo 3: Neural networks. Módulo 4: Computer vision. Módulo 5: NLP.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Matemáticas y programación',
                    'certification_requirements' => 'Modelo de IA funcional',
                    'notes' => 'GPUs para entrenamiento'
                ],
                [
                    'title' => 'Product Management Digital',
                    'introduction' => 'Gestiona productos digitales exitosos',
                    'description' => 'Strategy, roadmaps, user research y métricas de producto.',
                    'contenido' => 'Módulo 1: Product strategy. Módulo 2: User research. Módulo 3: Roadmap planning. Módulo 4: Analytics. Módulo 5: Leadership.',
                    'duration' => '4 meses',
                    'enrollment_requirements' => 'Experiencia en productos digitales',
                    'certification_requirements' => 'Feature launch exitoso',
                    'notes' => 'Casos de estudio reales'
                ],
                [
                    'title' => 'Game Development Unity',
                    'introduction' => 'Crea videojuegos con Unity 3D',
                    'description' => 'Desarrollo completo de videojuegos usando Unity y C#.',
                    'contenido' => 'Módulo 1: Unity basics. Módulo 2: C# scripting. Módulo 3: Game mechanics. Módulo 4: 2D/3D graphics. Módulo 5: Publishing.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Programación básica',
                    'certification_requirements' => 'Juego publicado',
                    'notes' => 'Assets y herramientas premium'
                ],
                [
                    'title' => 'Database Administration',
                    'introduction' => 'Administra bases de datos empresariales',
                    'description' => 'SQL avanzado, optimización y administración de bases de datos.',
                    'contenido' => 'Módulo 1: SQL avanzado. Módulo 2: Database design. Módulo 3: Performance tuning. Módulo 4: Backup/recovery. Módulo 5: Security.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'SQL básico',
                    'certification_requirements' => 'DB optimizada en producción',
                    'notes' => 'Acceso a DBs empresariales'
                ],
                [
                    'title' => 'Quality Assurance Automation',
                    'introduction' => 'Automatiza el testing de software',
                    'description' => 'Testing frameworks, CI/CD testing y estrategias de QA.',
                    'contenido' => 'Módulo 1: Testing fundamentals. Módulo 2: Test automation. Módulo 3: API testing. Módulo 4: Performance testing. Módulo 5: CI/CD integration.',
                    'duration' => '4 meses',
                    'enrollment_requirements' => 'Programación básica',
                    'certification_requirements' => 'Test suite automatizada',
                    'notes' => 'Herramientas QA profesionales'
                ],
                [
                    'title' => 'Business Intelligence',
                    'introduction' => 'Convierte datos en insights de negocio',
                    'description' => 'ETL, data warehousing y dashboards ejecutivos.',
                    'contenido' => 'Módulo 1: Data warehousing. Módulo 2: ETL processes. Módulo 3: Power BI. Módulo 4: Tableau. Módulo 5: Executive reporting.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'SQL y estadística básica',
                    'certification_requirements' => 'Dashboard ejecutivo',
                    'notes' => 'Licencias BI empresariales'
                ],
                [
                    'title' => 'E-commerce Development',
                    'introduction' => 'Desarrolla plataformas de comercio electrónico',
                    'description' => 'Shopify, WooCommerce, payments y optimización de conversión.',
                    'contenido' => 'Módulo 1: E-commerce platforms. Módulo 2: Payment integration. Módulo 3: Inventory management. Módulo 4: SEO e-commerce. Módulo 5: Conversion optimization.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'Desarrollo web básico',
                    'certification_requirements' => 'Tienda online funcional',
                    'notes' => 'Créditos para plataformas'
                ],
                [
                    'title' => 'IoT Development',
                    'introduction' => 'Desarrolla soluciones Internet of Things',
                    'description' => 'Arduino, Raspberry Pi, sensores y plataformas IoT.',
                    'contenido' => 'Módulo 1: IoT fundamentals. Módulo 2: Hardware programming. Módulo 3: Sensors/actuators. Módulo 4: Communication protocols. Módulo 5: Cloud integration.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Programación y electrónica básica',
                    'certification_requirements' => 'Sistema IoT completo',
                    'notes' => 'Kit IoT completo incluido'
                ],
                [
                    'title' => 'Agile Project Management',
                    'introduction' => 'Gestión ágil de proyectos tecnológicos',
                    'description' => 'Scrum, Kanban y scaled agile para equipos de desarrollo.',
                    'contenido' => 'Módulo 1: Agile principles. Módulo 2: Scrum framework. Módulo 3: Kanban method. Módulo 4: Scaled agile. Módulo 5: Team coaching.',
                    'duration' => '3 meses',
                    'enrollment_requirements' => 'Experiencia en proyectos',
                    'certification_requirements' => 'Certificación Scrum Master',
                    'notes' => 'Simulaciones con equipos reales'
                ],
                [
                    'title' => 'Microservices Architecture',
                    'introduction' => 'Arquitectura de microservicios escalable',
                    'description' => 'Diseño, implementación y orquestación de microservicios.',
                    'contenido' => 'Módulo 1: Microservices patterns. Módulo 2: API design. Módulo 3: Service mesh. Módulo 4: Event-driven architecture. Módulo 5: Monitoring.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'Desarrollo backend avanzado',
                    'certification_requirements' => 'Arquitectura microservicios',
                    'notes' => 'Casos de Netflix, Uber, Airbnb'
                ],
                [
                    'title' => 'Computer Vision',
                    'introduction' => 'Visión artificial y procesamiento de imágenes',
                    'description' => 'OpenCV, deep learning para visión y aplicaciones prácticas.',
                    'contenido' => 'Módulo 1: Image processing. Módulo 2: Feature detection. Módulo 3: Deep learning vision. Módulo 4: Object detection. Módulo 5: Real-world applications.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Python y matemáticas',
                    'certification_requirements' => 'Sistema de visión funcional',
                    'notes' => 'Datasets especializados y GPUs'
                ],
                [
                    'title' => 'Natural Language Processing',
                    'introduction' => 'Procesamiento de lenguaje natural aplicado',
                    'description' => 'NLP, transformers, chatbots y análisis de texto.',
                    'contenido' => 'Módulo 1: NLP fundamentals. Módulo 2: Text preprocessing. Módulo 3: Transformers. Módulo 4: Chatbot development. Módulo 5: Sentiment analysis.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Python y machine learning',
                    'certification_requirements' => 'Chatbot inteligente',
                    'notes' => 'APIs de OpenAI incluidas'
                ],
                [
                    'title' => 'Serverless Architecture',
                    'introduction' => 'Arquitectura serverless y functions as a service',
                    'description' => 'AWS Lambda, Azure Functions y arquitectura serverless.',
                    'contenido' => 'Módulo 1: Serverless concepts. Módulo 2: AWS Lambda. Módulo 3: API Gateway. Módulo 4: Event-driven patterns. Módulo 5: Cost optimization.',
                    'duration' => '4 meses',
                    'enrollment_requirements' => 'Desarrollo cloud',
                    'certification_requirements' => 'App serverless en producción',
                    'notes' => 'Créditos cloud incluidos'
                ],
                [
                    'title' => 'Digital Transformation Strategy',
                    'introduction' => 'Estrategia de transformación digital empresarial',
                    'description' => 'Change management, technology adoption y ROI digital.',
                    'contenido' => 'Módulo 1: Digital strategy. Módulo 2: Technology trends. Módulo 3: Change management. Módulo 4: ROI measurement. Módulo 5: Implementation.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'Experiencia empresarial',
                    'certification_requirements' => 'Plan transformación digital',
                    'notes' => 'Casos Fortune 500'
                ]
            ];

            // Solo dos estados válidos: published y archived
            $statusOptions = ['published', 'archived'];
            $createdCourses = [];

            // Crear cursos
            foreach ($courseData as $index => $data) {
                $course = Course::create([
                    'title' => $data['title'],
                    'introduction' => $data['introduction'],
                    'description' => $data['description'],
                    'contenido' => $data['contenido'],
                    'duration' => $data['duration'],
                    'enrollment_requirements' => $data['enrollment_requirements'],
                    'certification_requirements' => $data['certification_requirements'],
                    'notes' => $data['notes'],
                    'creation_date' => now()->subDays(rand(1, 250)),
                    'start_date' => now()->addDays(rand(15, 150)),
                    'foto' => null,
                    'topic_id' => $topics->count() > 0 ? $topics->random()->id : null
                ]);

                // Crear versión inicial (base)
                $initialStatus = $statusOptions[array_rand($statusOptions)];
                $baseVersion = Version::create([
                    'entity_type' => 'course',
                    'entity_id' => $course->id,
                    'parent_version_id' => null,
                    'base_version_id' => null,
                    'version_number' => '1.0',
                    'status' => $initialStatus,
                    'created_at' => $course->creation_date,
                ]);

                $baseVersion->update(['base_version_id' => $baseVersion->id]);
                $createdCourses[] = ['course' => $course, 'baseVersion' => $baseVersion];

            // Crear versiones adicionales como entidades separadas (25% probabilidad)
            if (rand(1, 100) <= 25) {
                $numChildVersions = rand(1, 2);
                $parentVersion = $baseVersion;
                
                for ($v = 1; $v <= $numChildVersions; $v++) {
                    // Crear nueva entidad curso para la versión hijo
                    $childCourse = Course::create([
                        'title' => $data['title'] . " v1.$v",
                        'introduction' => $data['introduction'] . " (Actualizado)",
                        'description' => $data['description'] . " Versión mejorada con contenido actualizado.",
                        'contenido' => $data['contenido'] . " Sección adicional: Últimas tendencias.",
                        'duration' => $data['duration'],
                        'enrollment_requirements' => $data['enrollment_requirements'],
                        'certification_requirements' => $data['certification_requirements'],
                        'notes' => $data['notes'] . " - Versión mejorada",
                        'creation_date' => $parentVersion->created_at->addDays(rand(20, 60)),
                        'start_date' => now()->addDays(rand(15, 150)),
                        'foto' => null,
                        'topic_id' => $topics->count() > 0 ? $topics->random()->id : null
                    ]);

                    // Crear versión para el nuevo curso
                    $childStatus = $statusOptions[array_rand($statusOptions)];
                    $childVersion = Version::create([
                        'entity_type' => 'course',
                        'entity_id' => $childCourse->id,
                        'parent_version_id' => $parentVersion->id,
                        'base_version_id' => $baseVersion->id,
                        'version_number' => "1.$v",
                        'status' => $childStatus,
                        'created_at' => $childCourse->creation_date,
                    ]);

                    $childVersion->update(['base_version_id' => $baseVersion->id]);

                    // Asignar relaciones M:M similares al padre
                    if ($modules->count() > 0) {
                        $numModules = rand(2, min(8, $modules->count()));
                        $childCourse->modules()->attach(
                            $modules->random($numModules)->pluck('id')
                        );
                    }

                    if ($academicAreas->count() > 0) {
                        $numAreas = rand(1, min(3, $academicAreas->count()));
                        $childCourse->academicAreas()->attach(
                            $academicAreas->random($numAreas)->pluck('id')
                        );
                    }

                    if ($authors->count() > 0) {
                        $numAuthors = rand(1, min(4, $authors->count()));
                        $childCourse->authors()->attach(
                            $authors->random($numAuthors)->pluck('id')
                        );
                    }

                    if ($materials->count() > 0) {
                        $numMaterials = rand(3, min(8, $materials->count()));
                        $childCourse->materials()->attach(
                            $materials->random($numMaterials)->pluck('id')
                        );
                    }

                    $parentVersion = $childVersion;
                    $createdCourses[] = ['course' => $childCourse, 'baseVersion' => $childVersion];
                }
            }                // Asignar relaciones M:M más ricas
                if ($modules->count() > 0) {
                    $numModules = rand(2, min(8, $modules->count()));
                    $course->modules()->attach(
                        $modules->random($numModules)->pluck('id')
                    );
                }

                if ($academicAreas->count() > 0) {
                    $numAreas = rand(1, min(3, $academicAreas->count()));
                    $course->academicAreas()->attach(
                        $academicAreas->random($numAreas)->pluck('id')
                    );
                }

                if ($authors->count() > 0) {
                    $numAuthors = rand(1, min(4, $authors->count()));
                    $course->authors()->attach(
                        $authors->random($numAuthors)->pluck('id')
                    );
                }

                if ($materials->count() > 0) {
                    $numMaterials = rand(3, min(8, $materials->count()));
                    $course->materials()->attach(
                        $materials->random($numMaterials)->pluck('id')
                    );
                }
            }

            echo "✅ Creados 25 cursos con múltiples versiones y relaciones completas\n";
        });
    }
}
