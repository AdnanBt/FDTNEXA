
import Alpine from 'alpinejs';
import { registerSW } from 'virtual:pwa-register';

import {
    calculateFieldResults,
    loadFieldToolTemplate,
    generateFieldToolExcel
} from './field-tool-offline.js';

import {
    saveReport,
    getAllReports,
    getReport,
    deleteReport
} from './offline-report-store.js';

window.Alpine = Alpine;

// Expose offline Field Tool functions.
window.FDTNexaOfflineFieldTool = {
    calculateFieldResults,
    loadFieldToolTemplate,
    generateFieldToolExcel,

    // Local report storage
    saveReport,
    getAllReports,
    getReport,
    deleteReport
};

Alpine.start();

// Register FDTNexa service worker
registerSW({
    immediate: true,
});
