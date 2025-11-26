<?php

namespace Database\Seeders;

use App\Models\Diploma;
use App\Models\Version;
use App\Models\Course;
use App\Models\Module;
use App\Models\AcademicArea;
use App\Models\Topic;
use App\Models\Author;
use App\Models\Material;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DiplomaSeeder extends Seeder
{
    /**
     * Crear diplomas con datos realistas, versiones y relaciones
     */
    public function run(): void
    {
        DB::transaction(function () {
            // Obtener entidades relacionadas existentes
            $courses = Course::all();
            $modules = Module::all();
            $academicAreas = AcademicArea::all();
            $topics = Topic::all();
            $authors = Author::all();
            $materials = Material::all();

            // Datos realistas para 22 diplomas
            $diplomaData = [
                [
                    'title' => 'Diplomado en Transformación Digital',
                    'introduction' => 'Lidera la transformación digital en tu organización',
                    'description' => 'Programa integral para profesionales que buscan liderar procesos de transformación digital en empresas modernas.',
                    'contenido' => 'Módulo 1: Estrategia digital. Módulo 2: Tecnologías emergentes. Módulo 3: Change management. Módulo 4: Data-driven decisions.',
                    'duration' => '12 meses',
                    'enrollment_requirements' => 'Experiencia profesional de 3+ años',
                    'certification_requirements' => 'Proyecto de transformación digital implementado',
                    'notes' => 'Incluye mentorías ejecutivas y networking'
                ],
                [
                    'title' => 'Diplomado en Inteligencia Artificial Aplicada',
                    'introduction' => 'Implementa soluciones de IA en contextos empresariales',
                    'description' => 'Formación avanzada en IA enfocada en aplicaciones prácticas y casos de uso empresariales reales.',
                    'contenido' => 'Módulo 1: ML fundamentals. Módulo 2: Deep Learning. Módulo 3: NLP. Módulo 4: Computer Vision. Módulo 5: AI Ethics.',
                    'duration' => '10 meses',
                    'enrollment_requirements' => 'Programación avanzada y matemáticas',
                    'certification_requirements' => 'Portfolio con 3 proyectos de IA en producción',
                    'notes' => 'Acceso a GPUs empresariales y datasets exclusivos'
                ],
                [
                    'title' => 'Diplomado en Gestión de Proyectos Ágiles',
                    'introduction' => 'Domina las metodologías ágiles para proyectos exitosos',
                    'description' => 'Especialización en Scrum, Kanban y scaled agile para liderar equipos de alto rendimiento.',
                    'contenido' => 'Módulo 1: Fundamentos ágiles. Módulo 2: Scrum Master. Módulo 3: Product Owner. Módulo 4: Scaled Agile. Módulo 5: Team coaching.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Experiencia en gestión de equipos',
                    'certification_requirements' => 'Certificaciones PSM I y PSPO I',
                    'notes' => 'Incluye simulaciones con equipos reales'
                ],
                [
                    'title' => 'Diplomado en Cybersecurity Executive',
                    'introduction' => 'Protege tu organización contra amenazas cibernéticas',
                    'description' => 'Programa ejecutivo en ciberseguridad enfocado en governance, risk y compliance empresarial.',
                    'contenido' => 'Módulo 1: Cyber governance. Módulo 2: Risk assessment. Módulo 3: Incident response. Módulo 4: Compliance frameworks. Módulo 5: Business continuity.',
                    'duration' => '9 meses',
                    'enrollment_requirements' => 'Experiencia directiva o en IT',
                    'certification_requirements' => 'Plan de cybersecurity organizacional',
                    'notes' => 'Incluye war games y crisis simulation'
                ],
                [
                    'title' => 'Diplomado en Fintech y Blockchain',
                    'introduction' => 'Innova el sector financiero con tecnología',
                    'description' => 'Especialización en tecnologías financieras, blockchain y criptomonedas para el sector bancario.',
                    'contenido' => 'Módulo 1: Fintech landscape. Módulo 2: Blockchain fundamentals. Módulo 3: Smart contracts. Módulo 4: DeFi protocols. Módulo 5: Regulatory compliance.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Experiencia en finanzas o tecnología',
                    'certification_requirements' => 'Desarrollo de producto fintech',
                    'notes' => 'Sandbox con APIs bancarias y testnets'
                ],
                [
                    'title' => 'Diplomado en Data Science para Ejecutivos',
                    'introduction' => 'Toma decisiones basadas en datos',
                    'description' => 'Programa ejecutivo para líderes que buscan implementar estrategias data-driven en sus organizaciones.',
                    'contenido' => 'Módulo 1: Data strategy. Módulo 2: Analytics frameworks. Módulo 3: Machine learning aplicado. Módulo 4: Data governance. Módulo 5: ROI de proyectos de datos.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Experiencia gerencial',
                    'certification_requirements' => 'Implementación de estrategia de datos',
                    'notes' => 'Casos de estudio de Fortune 500'
                ],
                [
                    'title' => 'Diplomado en UX/UI Design Avanzado',
                    'introduction' => 'Crea experiencias digitales excepcionales',
                    'description' => 'Especialización avanzada en diseño de experiencia de usuario para productos digitales complejos.',
                    'contenido' => 'Módulo 1: Advanced research methods. Módulo 2: Design systems. Módulo 3: Accessibility design. Módulo 4: Conversion optimization. Módulo 5: Design leadership.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Portfolio de diseño UX/UI',
                    'certification_requirements' => 'Rediseño completo de producto digital',
                    'notes' => 'Mentorías con design leaders de FAANG'
                ],
                [
                    'title' => 'Diplomado en Marketing Digital Avanzado',
                    'introduction' => 'Domina el marketing digital de nueva generación',
                    'description' => 'Especialización en marketing automation, growth hacking y analytics avanzados para CMOs y directores de marketing.',
                    'contenido' => 'Módulo 1: Advanced SEO/SEM. Módulo 2: Marketing automation. Módulo 3: Growth hacking. Módulo 4: Attribution modeling. Módulo 5: Customer journey optimization.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Experiencia en marketing digital',
                    'certification_requirements' => 'Campaña con ROI >300%',
                    'notes' => 'Presupuesto de $10K para campañas reales'
                ],
                [
                    'title' => 'Diplomado en Cloud Architecture',
                    'introduction' => 'Arquitecto de soluciones cloud empresariales',
                    'description' => 'Especialización en arquitectura de soluciones multi-cloud para empresas enterprise.',
                    'contenido' => 'Módulo 1: Multi-cloud strategy. Módulo 2: Microservices architecture. Módulo 3: Serverless computing. Módulo 4: DevSecOps. Módulo 5: Cost optimization.',
                    'duration' => '9 meses',
                    'enrollment_requirements' => 'Experiencia en desarrollo y operations',
                    'certification_requirements' => 'Certificaciones AWS/Azure/GCP',
                    'notes' => 'Labs con infraestructura enterprise real'
                ],
                [
                    'title' => 'Diplomado en Digital Innovation',
                    'introduction' => 'Lidera la innovación digital en tu industria',
                    'description' => 'Programa para ejecutivos que buscan implementar cultura de innovación y disrupción digital.',
                    'contenido' => 'Módulo 1: Innovation frameworks. Módulo 2: Design thinking avanzado. Módulo 3: Lean startup. Módulo 4: Digital disruption. Módulo 5: Innovation culture.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Experiencia ejecutiva',
                    'certification_requirements' => 'Lanzamiento de producto innovador',
                    'notes' => 'Inmersión en Silicon Valley'
                ],
                [
                    'title' => 'Diplomado en E-commerce Strategy',
                    'introduction' => 'Domina el comercio electrónico global',
                    'description' => 'Especialización en estrategias de e-commerce omnicanal para retailers y marcas digitales.',
                    'contenido' => 'Módulo 1: Omnichannel strategy. Módulo 2: Marketplace optimization. Módulo 3: Conversion rate optimization. Módulo 4: International expansion. Módulo 5: Customer retention.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Experiencia en retail o e-commerce',
                    'certification_requirements' => 'Estrategia de expansión internacional',
                    'notes' => 'Partnerships con Amazon, Shopify, MercadoLibre'
                ],
                [
                    'title' => 'Diplomado en Business Intelligence',
                    'introduction' => 'Convierte datos en ventaja competitiva',
                    'description' => 'Especialización en BI, data warehousing y analytics para directores y gerentes de datos.',
                    'contenido' => 'Módulo 1: Data warehousing. Módulo 2: ETL optimization. Módulo 3: Advanced analytics. Módulo 4: Self-service BI. Módulo 5: Data monetization.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Experiencia en análisis de datos',
                    'certification_requirements' => 'Dashboard ejecutivo en producción',
                    'notes' => 'Acceso a herramientas enterprise: Tableau, PowerBI, Qlik'
                ],
                [
                    'title' => 'Diplomado en IoT y Industry 4.0',
                    'introduction' => 'Lidera la cuarta revolución industrial',
                    'description' => 'Especialización en Internet of Things y transformación digital industrial para manufactura.',
                    'contenido' => 'Módulo 1: IoT architecture. Módulo 2: Industrial sensors. Módulo 3: Edge computing. Módulo 4: Predictive maintenance. Módulo 5: Digital twin.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Experiencia en manufactura o ingeniería',
                    'certification_requirements' => 'Implementación IoT en planta industrial',
                    'notes' => 'Visitas a fábricas 4.0 y laboratorios especializados'
                ],
                [
                    'title' => 'Diplomado en Product Management',
                    'introduction' => 'Lidera productos digitales exitosos',
                    'description' => 'Especialización en product management para directores de producto y product owners senior.',
                    'contenido' => 'Módulo 1: Product strategy. Módulo 2: User research avanzado. Módulo 3: Roadmap planning. Módulo 4: Metrics y KPIs. Módulo 5: Product leadership.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Experiencia en productos digitales',
                    'certification_requirements' => 'Lanzamiento exitoso de feature mayor',
                    'notes' => 'Mentoría con PMs de unicornios'
                ],
                [
                    'title' => 'Diplomado en Startup Leadership',
                    'introduction' => 'Construye y escala startups exitosas',
                    'description' => 'Programa integral para fundadores y C-level de startups en crecimiento.',
                    'contenido' => 'Módulo 1: Lean startup avanzado. Módulo 2: Fundraising strategy. Módulo 3: Scaling operations. Módulo 4: Team building. Módulo 5: Exit strategies.',
                    'duration' => '9 meses',
                    'enrollment_requirements' => 'Startup en operación o experiencia fundacional',
                    'certification_requirements' => 'Ronda de inversión exitosa',
                    'notes' => 'Red de VCs y angel investors'
                ],
                [
                    'title' => 'Diplomado en Digital Health',
                    'introduction' => 'Transforma el sector salud con tecnología',
                    'description' => 'Especialización en healthtech, telemedicina y digital therapeutics para profesionales de salud.',
                    'contenido' => 'Módulo 1: Healthtech landscape. Módulo 2: Telemedicine platforms. Módulo 3: Health data analytics. Módulo 4: Regulatory compliance. Módulo 5: Patient engagement.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Experiencia en sector salud',
                    'certification_requirements' => 'Solución digital de salud implementada',
                    'notes' => 'Partnerships con hospitales y healthtech startups'
                ],
                [
                    'title' => 'Diplomado en EdTech Innovation',
                    'introduction' => 'Revoluciona la educación con tecnología',
                    'description' => 'Especialización en tecnología educativa, learning analytics y personalized learning.',
                    'contenido' => 'Módulo 1: EdTech trends. Módulo 2: Learning management systems. Módulo 3: Adaptive learning. Módulo 4: Assessment innovation. Módulo 5: Educational data mining.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Experiencia en educación o tecnología',
                    'certification_requirements' => 'Plataforma educativa funcional',
                    'notes' => 'Colaboración con universidades top tier'
                ],
                [
                    'title' => 'Diplomado en Sustainability Tech',
                    'introduction' => 'Lidera la tecnología sostenible',
                    'description' => 'Especialización en cleantech, carbon tech y ESG digital para ejecutivos sostenibles.',
                    'contenido' => 'Módulo 1: Cleantech innovation. Módulo 2: Carbon tracking. Módulo 3: ESG reporting. Módulo 4: Circular economy. Módulo 5: Impact measurement.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Experiencia en sostenibilidad o C-level',
                    'certification_requirements' => 'Estrategia net-zero implementada',
                    'notes' => 'Partnerships con B-Corps y organizaciones ambientales'
                ],
                [
                    'title' => 'Diplomado en Gaming Industry',
                    'introduction' => 'Lidera la industria de videojuegos',
                    'description' => 'Especialización en game development, monetization y esports para la industria gaming.',
                    'contenido' => 'Módulo 1: Game design avanzado. Módulo 2: Monetization strategies. Módulo 3: Esports ecosystem. Módulo 4: Gaming analytics. Módulo 5: Industry trends.',
                    'duration' => '7 meses',
                    'enrollment_requirements' => 'Experiencia en gaming o entretenimiento digital',
                    'certification_requirements' => 'Juego publicado con monetización',
                    'notes' => 'Studios partnerships y eventos de gaming'
                ],
                [
                    'title' => 'Diplomado en Legal Tech',
                    'introduction' => 'Moderniza el sector legal con tecnología',
                    'description' => 'Especialización en legaltech, contract automation y legal analytics para abogados innovadores.',
                    'contenido' => 'Módulo 1: Legaltech landscape. Módulo 2: Contract automation. Módulo 3: Legal research AI. Módulo 4: Compliance automation. Módulo 5: Legal project management.',
                    'duration' => '6 meses',
                    'enrollment_requirements' => 'Título de abogado o experiencia legal',
                    'certification_requirements' => 'Automatización de proceso legal',
                    'notes' => 'Partnerships con law firms y legaltech startups'
                ],
                [
                    'title' => 'Diplomado en Quantum Computing',
                    'introduction' => 'Prepárate para la era cuántica',
                    'description' => 'Introducción ejecutiva a quantum computing y sus aplicaciones empresariales futuras.',
                    'contenido' => 'Módulo 1: Quantum fundamentals. Módulo 2: Quantum algorithms. Módulo 3: Industry applications. Módulo 4: Quantum advantage. Módulo 5: Strategic implications.',
                    'duration' => '5 meses',
                    'enrollment_requirements' => 'Background técnico o científico',
                    'certification_requirements' => 'Estrategia quantum readiness',
                    'notes' => 'Acceso a simuladores cuánticos y partnerships con IBM Quantum'
                ],
                [
                    'title' => 'Diplomado en Space Technology',
                    'introduction' => 'Lidera la nueva economía espacial',
                    'description' => 'Especialización en space tech, satellite technology y new space economy para la industria espacial.',
                    'contenido' => 'Módulo 1: New space economy. Módulo 2: Satellite technology. Módulo 3: Earth observation. Módulo 4: Space communications. Módulo 5: Commercial spaceflight.',
                    'duration' => '8 meses',
                    'enrollment_requirements' => 'Background en ingeniería o tecnología',
                    'certification_requirements' => 'Business case para misión espacial',
                    'notes' => 'Partnerships con SpaceX, Planet Labs y agencias espaciales'
                ]
            ];

            // Solo dos estados válidos: published y archived
            $statusOptions = ['published', 'archived'];
            $createdDiplomas = [];

            // Crear diplomas
            foreach ($diplomaData as $index => $data) {
                $diploma = Diploma::create([
                    'title' => $data['title'],
                    'introduction' => $data['introduction'],
                    'description' => $data['description'],
                    'contenido' => $data['contenido'],
                    'duration' => $data['duration'],
                    'enrollment_requirements' => $data['enrollment_requirements'],
                    'certification_requirements' => $data['certification_requirements'],
                    'notes' => $data['notes'],
                    'creation_date' => now()->subDays(rand(1, 300)),
                    'start_date' => now()->addDays(rand(30, 180)),
                    'foto' => null,
                    'topic_id' => $topics->count() > 0 ? $topics->random()->id : null
                ]);

                // Crear versión inicial (base)
                $initialStatus = $statusOptions[array_rand($statusOptions)];
                $baseVersion = Version::create([
                    'entity_type' => 'diploma',
                    'entity_id' => $diploma->id,
                    'parent_version_id' => null,
                    'base_version_id' => null,
                    'version_number' => '1.0',
                    'status' => $initialStatus,
                    'created_at' => $diploma->creation_date,
                ]);

                $baseVersion->update(['base_version_id' => $baseVersion->id]);
                $createdDiplomas[] = ['diploma' => $diploma, 'baseVersion' => $baseVersion];

            // Crear versiones adicionales como entidades separadas (30% probabilidad)
            if (rand(1, 100) <= 30) {
                $numChildVersions = rand(1, 2);
                $parentVersion = $baseVersion;
                
                for ($v = 1; $v <= $numChildVersions; $v++) {
                    // Crear nueva entidad diploma para la versión hijo
                    $childDiploma = Diploma::create([
                        'title' => $data['title'] . " v1.$v",
                        'introduction' => $data['introduction'] . " (Versión actualizada)",
                        'description' => $data['description'] . " Incluye mejoras y contenido actualizado.",
                        'contenido' => $data['contenido'] . " Módulo adicional: Tendencias actuales.",
                        'duration' => $data['duration'],
                        'enrollment_requirements' => $data['enrollment_requirements'],
                        'certification_requirements' => $data['certification_requirements'],
                        'notes' => $data['notes'] . " - Versión mejorada",
                        'creation_date' => $parentVersion->created_at->addDays(rand(30, 90)),
                        'start_date' => now()->addDays(rand(15, 120)),
                        'foto' => null,
                        'topic_id' => $topics->count() > 0 ? $topics->random()->id : null
                    ]);

                    // Crear versión para el nuevo diploma
                    $childStatus = $statusOptions[array_rand($statusOptions)];
                    $childVersion = Version::create([
                        'entity_type' => 'diploma',
                        'entity_id' => $childDiploma->id,
                        'parent_version_id' => $parentVersion->id,
                        'base_version_id' => $baseVersion->id,
                        'version_number' => "1.$v",
                        'status' => $childStatus,
                        'created_at' => $childDiploma->creation_date,
                    ]);

                    $childVersion->update(['base_version_id' => $baseVersion->id]);

                    // Asignar relaciones M:M similares al padre
                    if ($courses->count() > 0) {
                        $numCourses = rand(1, min(4, $courses->count()));
                        $childDiploma->courses()->attach(
                            $courses->random($numCourses)->pluck('id')
                        );
                    }

                    if ($modules->count() > 0) {
                        $numModules = rand(3, min(12, $modules->count()));
                        $childDiploma->modules()->attach(
                            $modules->random($numModules)->pluck('id')
                        );
                    }

                    if ($academicAreas->count() > 0) {
                        $numAreas = rand(1, min(3, $academicAreas->count()));
                        $childDiploma->academicAreas()->attach(
                            $academicAreas->random($numAreas)->pluck('id')
                        );
                    }

                    if ($authors->count() > 0) {
                        $numAuthors = rand(2, min(6, $authors->count()));
                        $childDiploma->authors()->attach(
                            $authors->random($numAuthors)->pluck('id')
                        );
                    }

                    if ($materials->count() > 0) {
                        $numMaterials = rand(4, min(10, $materials->count()));
                        $childDiploma->materials()->attach(
                            $materials->random($numMaterials)->pluck('id')
                        );
                    }

                    $parentVersion = $childVersion;
                    $createdDiplomas[] = ['diploma' => $childDiploma, 'baseVersion' => $childVersion];
                }
            }                // Asignar relaciones M:M más ricas
                if ($courses->count() > 0) {
                    $numCourses = rand(1, min(4, $courses->count()));
                    $diploma->courses()->attach(
                        $courses->random($numCourses)->pluck('id')
                    );
                }

                if ($modules->count() > 0) {
                    $numModules = rand(3, min(12, $modules->count()));
                    $diploma->modules()->attach(
                        $modules->random($numModules)->pluck('id')
                    );
                }

                if ($academicAreas->count() > 0) {
                    $numAreas = rand(1, min(3, $academicAreas->count()));
                    $diploma->academicAreas()->attach(
                        $academicAreas->random($numAreas)->pluck('id')
                    );
                }

                if ($authors->count() > 0) {
                    $numAuthors = rand(2, min(6, $authors->count()));
                    $diploma->authors()->attach(
                        $authors->random($numAuthors)->pluck('id')
                    );
                }

                if ($materials->count() > 0) {
                    $numMaterials = rand(4, min(10, $materials->count()));
                    $diploma->materials()->attach(
                        $materials->random($numMaterials)->pluck('id')
                    );
                }
            }

            echo "✅ Creados 22 diplomas con múltiples versiones y relaciones completas\n";
        });
    }
}
