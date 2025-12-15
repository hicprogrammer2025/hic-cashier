import './bootstrap';

import Alpine from 'alpinejs';
import mask from '@alpinejs/mask'
import jQuery from "jquery";
import DataTable from 'datatables.net-dt';
import 'datatables.net-buttons-dt';
import 'datatables.net-fixedcolumns-dt';
import 'datatables.net-responsive-dt';

window.Alpine = Alpine;
window.$ = window.jQuery = jQuery;
window.DataTable = DataTable;

Alpine.plugin(mask);
Alpine.start();
