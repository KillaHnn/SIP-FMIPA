import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

console.log("Vite config loaded...");

export default defineConfig({
    plugins: [
        laravel({
            input: ["resources/css/app.css", "resources/js/app.js"],
            refresh: true,
        }),
    ],
    css: {
        preprocessorOptions: {
            scss: {
                additionalData: `@import "resources/css/app.scss";`,
            },
        },
    },
    build: {
	outDir: 'public/build',
	manifest: true,
	rollupOptions: {
	    input: [
		'resources/css/app.css',
		'resources/js/app.js',
	    ],
	},
	emptyOutDir: true,
    },
});
