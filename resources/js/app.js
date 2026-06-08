import "./bootstrap";
import { createIcons, icons } from "lucide";
import Alpine from "alpinejs";

window.Alpine = Alpine;

/* ============================================================
   🧩 Lucide Auto Refresh with Alpine
   ============================================================ */
document.addEventListener("alpine:init", () => {
    Alpine.effect(() => {
        queueMicrotask(() => createIcons({ icons, replace: true }));
    });
});

window.notify = function (toast) {
    window.dispatchEvent(
        new CustomEvent("notify", {
            detail: toast,
        }),
    );
};

Alpine.data('registrationForm', () => ({
    showPassword: false,
    showPasswordConfirmation: false,
    countryOpen: false,
    selectedCountry: 'Kenya',
    selectedCountryCode: 'KE',
    countries: window.countries,
}));


Alpine.data("toastManager", () => ({
    toasts: [],
    timers: {},
    intervals: {},
    defaultDuration: 5000,

    add({ type = "info", title = "", message = "" }) {
        const id = Date.now();
        const expiresAt = Date.now() + this.defaultDuration;
        const toast = {
            id,
            type,
            title,
            message,
            visible: true,
            expiresAt,
            progress: 100,
            paused: false,
        };
        this.toasts.push(toast);

        // Force Lucide to render icons after DOM update
        setTimeout(() => {
            createIcons({ icons, replace: true });
        }, 20);

        this.startProgressUpdater(id);
        this.timers[id] = setTimeout(
            () => this.remove(id),
            this.defaultDuration,
        );
    },

    startProgressUpdater(id) {
        this.intervals[id] = setInterval(() => {
            const toast = this.toasts.find((t) => t.id === id);
            if (!toast || !toast.visible || toast.paused) return;
            const remaining = toast.expiresAt - Date.now();
            if (remaining <= 0) return;
            const progress = (remaining / this.defaultDuration) * 100;
            toast.progress = Math.max(0, progress);
        }, 16);
    },

    remove(id) {
        const toast = this.toasts.find((t) => t.id === id);
        if (!toast) return;
        toast.visible = false;
        clearTimeout(this.timers[id]);
        clearInterval(this.intervals[id]);
        delete this.timers[id];
        delete this.intervals[id];
        setTimeout(() => {
            this.toasts = this.toasts.filter((t) => t.id !== id);
        }, 300);
    },

    pause(id) {
        const toast = this.toasts.find((t) => t.id === id);
        if (!toast) return;
        toast.paused = true;
        clearTimeout(this.timers[id]);
        clearInterval(this.intervals[id]);
        toast.remainingMs = toast.expiresAt - Date.now();
    },

    resume(id) {
        const toast = this.toasts.find((t) => t.id === id);
        if (!toast) return;
        toast.paused = false;
        const remaining = toast.remainingMs || this.defaultDuration;
        toast.expiresAt = Date.now() + remaining;
        this.timers[id] = setTimeout(() => this.remove(id), remaining);
        this.startProgressUpdater(id);
    },

    toastClass(type) {
        const classes = {
            success: "bg-green-50 border-green-200 text-green-800",
            error: "bg-red-50 border-red-200 text-red-800",
            warning: "bg-yellow-50 border-yellow-200 text-yellow-800",
            info: "bg-blue-50 border-blue-200 text-blue-800",
        };
        return classes[type] || "bg-white border-gray-200 text-gray-800";
    },

    progressBarClass(type) {
        const classes = {
            success: "bg-green-500",
            error: "bg-red-500",
            warning: "bg-yellow-500",
            info: "bg-blue-500",
        };
        return classes[type] || "bg-gray-500";
    },

    iconClass(type) {
        const classes = {
            success: "text-green-500",
            error: "text-red-500",
            warning: "text-yellow-500",
            info: "text-blue-500",
        };
        return classes[type] || "text-gray-500";
    },

    iconName(type) {
        const icons = {
            success: "check-circle",
            error: "alert-circle",
            warning: "alert-triangle",
            info: "info",
        };
        return icons[type] || "bell";
    },
}));

Alpine.start();