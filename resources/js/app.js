import './bootstrap';
import 'preline';
import 'flowbite';

// Import Chart.js (Optional global setup)
import Chart from 'chart.js/auto';
window.Chart = Chart;

// Import List.js
import List from 'list.js';
window.List = List;

// Import SweetAlert2
import Swal from 'sweetalert2';
window.Swal = Swal;

// Import TomSelect
import TomSelect from 'tom-select';
window.TomSelect = TomSelect;

// Import FilePond
import * as FilePond from 'filepond';
window.FilePond = FilePond;

// Trigger Preline initialization on Turbolinks/Livewire/Vanilla load
document.addEventListener('DOMContentLoaded', () => {
    window.HSStaticMethods.autoInit();
});
