const jsdom = require('jsdom');
const { JSDOM } = jsdom;
const fs = require('fs');
const path = require('path');

const htmlPath = path.join(__dirname, 'public/employee/dashboard.html');
const jsPath = path.join(__dirname, 'public/js/employeeDashboard.js');

const htmlContent = fs.readFileSync(htmlPath, 'utf8');
const jsContent = fs.readFileSync(jsPath, 'utf8');

const dom = new JSDOM(htmlContent, { runScripts: "outside-only" });
const window = dom.window;
const document = window.document;

// Mock apiFetch
window.apiFetch = async function (url, method = 'GET', data = null) {
    if (url === '/employee/dashboard.php') return { success: true, user: { full_name: 'Test' } };
    if (url === '/employee/my_applications.php') return { success: true, data: [] };
    if (url.includes('/jobs/list.php')) {
        return {
            success: true, data: [
                { id: 1, title: 'Job A', salary: '1000', created_at: '2025-01-01', category: 'Catering' },
                { id: 2, title: 'Job B', salary: '2000', created_at: '2025-01-02', category: 'Catering' }
            ]
        };
    }
    return { success: false };
};

console.log("DOM loaded");
try {
    dom.window.eval(jsContent);
    console.log("JS loaded without syntax error");

    // Test filterJobs
    typeof window.filterJobs === 'function' ? console.log("filterJobs exists") : console.log("filterJobs MISSING");

} catch (e) {
    console.error("Error executing JS:", e);
}
