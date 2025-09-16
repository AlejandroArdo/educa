<?php
/**
 * The template for displaying the front page
 *
 * @package Edilberto_Hub
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    $stats = [
        ['label' => "Estudiantes Activos", 'value' => "3,500+"],
        ['label' => "Cursos Disponibles", 'value' => "12"],
        ['label' => "Rating Promedio", 'value' => "4.8/5"],
        ['label' => "Tasa de Completación", 'value' => "94%"]
    ];
    ?>

    <!-- Hero Section -->
    <section class="bg-gray-900 text-white py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    <h1 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                        Impulsa tu carrera con
                        <span class="block text-yellow-300">educación de calidad</span>
                    </h1>
                    <p class="text-xl lg:text-2xl mb-8 text-gray-300 leading-relaxed">
                        Cursos profesionales diseñados por expertos para desarrollar las habilidades que realmente necesitas en el mundo laboral actual.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="#" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-bold py-3 px-6 rounded-lg">Explorar Cursos</a>
                        <a href="#" class="bg-transparent border border-white hover:bg-white hover:text-gray-900 text-white font-bold py-3 px-6 rounded-lg">Ver Certificados</a>
                    </div>
                </div>
                <div class="relative">
                    <img src="<?php echo get_template_directory_uri() . '/assets/images/profesor-edilberto.jpg'; ?>" alt="Prof. Edilberto Reinoso Nuñez" class="rounded-2xl shadow-lg w-full max-w-md mx-auto">
                    <div class="absolute -bottom-4 -right-4 bg-white text-gray-900 p-4 rounded-xl shadow-md">
                        <p class="font-semibold text-sm">Prof. Edilberto Reinoso</p>
                        <p class="text-xs text-gray-600">+10 años de experiencia</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-16 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
                <?php foreach ($stats as $stat) : ?>
                    <div class="text-center">
                        <h3 class="text-3xl font-bold text-gray-900 mb-2"><?php echo $stat['value']; ?></h3>
                        <p class="text-gray-600"><?php echo $stat['label']; ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Featured Courses Section (Placeholder) -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl font-bold text-gray-900 mb-6">Cursos Destacados</h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto">Programas de capacitación diseñados para profesionales que buscan destacar en sus carreras</p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php
                $args = array(
                    'post_type' => 'curso',
                    'posts_per_page' => 3,
                    'orderby' => 'date',
                    'order' => 'DESC',
                );
                $featured_courses_query = new WP_Query($args);

                if ($featured_courses_query->have_posts()) :
                    while ($featured_courses_query->have_posts()) : $featured_courses_query->the_post();
                        // Get custom fields
                        $level = get_post_meta(get_the_ID(), 'level', true);
                        $duration = get_post_meta(get_the_ID(), 'duration', true);
                        $rating = get_post_meta(get_the_ID(), 'rating', true);
                ?>
                        <div class="bg-white rounded-lg shadow-md overflow-hidden transform hover:-translate-y-2 transition-transform duration-300">
                            <?php if (has_post_thumbnail()) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('medium_large', ['class' => 'w-full h-48 object-cover']); ?>
                                </a>
                            <?php endif; ?>
                            <div class="p-6">
                                <?php if ($level) : ?>
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded-full mb-2"><?php echo esc_html($level); ?></span>
                                <?php endif; ?>
                                <h3 class="text-xl font-bold mb-2 h-16"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <div class="text-gray-600 text-sm mb-4 h-20"><?php the_excerpt(); ?></div>
                                <div class="flex justify-between items-center text-sm text-gray-500">
                                    <?php if ($duration) : ?>
                                        <span><?php echo esc_html($duration); ?></span>
                                    <?php endif; ?>
                                    <?php if ($rating) : ?>
                                        <span><?php echo esc_html($rating); ?> ★</span>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                <?php
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <p class="col-span-3 text-center">No se encontraron cursos destacados.</p>
                <?php
                endif;
                ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-blue-600 text-white">
        <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
            <h2 class="text-4xl font-bold mb-6">¿Listo para transformar tu carrera?</h2>
            <p class="text-xl mb-8 opacity-90">Únete a miles de profesionales que ya han potenciado sus carreras con nuestros cursos</p>
            <a href="#" class="bg-white text-blue-600 font-bold py-3 px-8 rounded-lg hover:bg-gray-100">Comenzar Ahora</a>
        </div>
    </section>

</main><!-- #main -->

<?php
get_footer();
