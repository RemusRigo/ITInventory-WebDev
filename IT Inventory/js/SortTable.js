//--------------------------------------------------------------------------------------------------
//   IT Inventory
//      © 2025 Remus Rigo
//         v1.0.20261005
//   Sort Table Columns
//--------------------------------------------------------------------------------------------------

let sortColumn = -1;
let sortAsc = true;

function sortTable(columnIndex) {

   const table = document.getElementById('ItemsTable');

   const rows = Array.from(
      table.querySelectorAll('tbody tr')
   );

   if (sortColumn === columnIndex) {
      sortAsc = !sortAsc;
   } else {
      sortColumn = columnIndex;
      sortAsc = true;
   }

   rows.sort((rowA, rowB) => {

      const a = rowA.cells[columnIndex].textContent.trim();
      const b = rowB.cells[columnIndex].textContent.trim();

      const result = a.localeCompare(
         b,
         undefined,
         {
            numeric: true,
            sensitivity: 'base'
         }
      );

      return sortAsc ? result : -result;

   });

   const tbody = table.querySelector('tbody');

   rows.forEach(row => tbody.appendChild(row));

   updateSortIndicators();

}

function updateSortIndicators() {

   const headers = document.querySelectorAll('#ItemsTable tr:first-child th');

   headers.forEach((th, index) => {

      const text = th.textContent
         .replace(' ▲', '')
         .replace(' ▼', '');

      th.textContent = (index === sortColumn)
         ? text + (sortAsc ? ' ▲' : ' ▼')
         : text;

   });

}

document.addEventListener('DOMContentLoaded', () => {

   document.querySelectorAll('#ItemsTable tr:first-child th')
      .forEach((th, index) => {

         th.style.cursor = 'pointer';

         th.addEventListener('click', () => {
            sortTable(index);
         });

      });

});