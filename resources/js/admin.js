import Alpine from 'alpinejs';

// Let Vite fingerprint the brand mark and fonts used by the admin.
import.meta.glob(['../images/brand/**', '../fonts/**/*.woff2'], { eager: false });

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    // Sidebar on small screens.
    Alpine.data('adminShell', () => ({
        nav: false,
    }));

    // One shared delete-confirmation <dialog> per page.
    Alpine.data('confirmDelete', () => ({
        action: '',
        name: '',
        hasImage: false,
        open(action, name, hasImage = false) {
            this.action = action;
            this.name = name;
            this.hasImage = hasImage;
            this.$refs.dialog.showModal();
        },
        close() {
            this.$refs.dialog.close();
        },
    }));

    // Image field: live preview of the chosen file, drag-and-drop, clear.
    Alpine.data('imageField', (current = null) => ({
        preview: current,
        fileName: '',
        dragging: false,
        isSvg: false,
        pick(files) {
            const file = files?.[0];
            if (!file) return;
            this.fileName = `${file.name} · ${(file.size / 1024 / 1024).toFixed(2)} MB`;
            this.isSvg = file.type === 'image/svg+xml';
            if (this.preview?.startsWith('blob:')) URL.revokeObjectURL(this.preview);
            this.preview = URL.createObjectURL(file);
        },
        drop(event) {
            this.dragging = false;
            const files = event.dataTransfer?.files;
            if (!files?.length) return;
            this.$refs.input.files = files;
            this.pick(files);
        },
    }));

    // Character counter for limited text fields.
    Alpine.data('counter', (max) => ({
        max,
        count: 0,
        init() {
            const el = this.$el.querySelector('input, textarea');
            const update = () => (this.count = el.value.length);
            el.addEventListener('input', update);
            update();
        },
    }));

    // Flash message that hides itself.
    Alpine.data('flash', () => ({
        show: true,
        init() {
            setTimeout(() => (this.show = false), 6000);
        },
    }));
});

Alpine.start();
