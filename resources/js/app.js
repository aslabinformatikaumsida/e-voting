import './bootstrap';
import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import ApexCharts from 'apexcharts';
window.ApexCharts = ApexCharts;

// Membuat jQuery dan DataTable tersedia secara global di window browser
window.$ = window.jQuery = $;
window.DataTable = DataTable;