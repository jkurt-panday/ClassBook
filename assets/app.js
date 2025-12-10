import "./bootstrap.js";
/*
 * Welcome to your app's main JavaScript file!
 *
 * We recommend including the built version of this JavaScript file
 * (and its CSS file) in your base layout (base.html.twig).
 */

// any CSS you import will output into a single css file (app.css in this case)
import "./styles/app.css";
import "./hamburgerscript.js";
import DataTable from "datatables.net-dt";
import $ from "jquery";
window.$ = $; // make it globally accessible

// TODO change to DOMContentLoad
document.addEventListener("turbo:load", () => {
    document.querySelectorAll("table.data-table").forEach((table) => {
        new DataTable(table);
        // dre mo design sa component sa table, like pagination, searchbar
    });
});
