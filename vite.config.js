import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/login.js', 
                'resources/js/cadastro_funcionario.js',
                'resources/js/login_gestao.js',
                'resources/js/RegistroOcorrenciasInspetoras.js',
                'resources/js/cadastro_alunos.js',
                'resources/js/DeletarAluno.js',
                'resources/js/editar_alunos.js',
            ],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
