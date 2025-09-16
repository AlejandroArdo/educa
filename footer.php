<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @package Edilberto_Hub
 */
?>

    </div><!-- #content -->

    <footer id="colophon" class="site-footer bg-secondary text-secondary-foreground">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-lg font-semibold mb-4">Edilberto.pe</h3>
                    <p class="text-sm text-muted-foreground">Impulsando tu carrera con educación de calidad.</p>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Navegación</h3>
                    <ul class="space-y-2">
                        <li><a href="/cursos" class="text-sm text-muted-foreground hover:text-primary">Cursos</a></li>
                        <li><a href="/certificados" class="text-sm text-muted-foreground hover:text-primary">Certificados</a></li>
                        <li><a href="/contacto" class="text-sm text-muted-foreground hover:text-primary">Contacto</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Legal</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-sm text-muted-foreground hover:text-primary">Términos y Condiciones</a></li>
                        <li><a href="#" class="text-sm text-muted-foreground hover:text-primary">Política de Privacidad</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-lg font-semibold mb-4">Síguenos</h3>
                    <div class="flex space-x-4">
                        <a href="#" class="text-muted-foreground hover:text-primary">
                            <span class="sr-only">Facebook</span>
                            <!-- Placeholder for an icon -->
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z" clip-rule="evenodd" /></svg>
                        </a>
                        <a href="#" class="text-muted-foreground hover:text-primary">
                            <span class="sr-only">LinkedIn</span>
                            <!-- Placeholder for an icon -->
                            <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path fill-rule="evenodd" d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z" clip-rule="evenodd" /></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-8 border-t border-muted pt-8 text-center">
                <p class="text-sm text-muted-foreground">&copy; <?php echo date('Y'); ?> Edilberto.pe. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
