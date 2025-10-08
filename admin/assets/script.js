
function filterTable(inputId, tableId) {
  const input = document.getElementById(inputId).value.toUpperCase();
  const table = document.getElementById(tableId);
  const rows = table.getElementsByTagName("tr");
  for (let i = 1; i < rows.length; i++) {
    const cells = rows[i].getElementsByTagName("td");
    let showRow = false;
    for (let j = 0; j < cells.length; j++) {
      if (cells[j].innerText.toUpperCase().indexOf(input) > -1) {
        showRow = true;
        break;
      }
    }
    rows[i].style.display = showRow ? "" : "none";
  }
}

function exportTableToCSV(tableId, filename) {
  let csv = [];
  const rows = document.querySelectorAll(`#${tableId} tr`);
  for (let row of rows) {
    const cols = row.querySelectorAll("td, th");
    let csvRow = [];
    for (let col of cols) {
      csvRow.push(col.innerText);
    }
    csv.push(csvRow.join(","));
  }
  const blob = new Blob([csv.join("\n")], { type: "text/csv" });
  const link = document.createElement("a");
  link.href = URL.createObjectURL(blob);
  link.download = filename;
  link.click();
}
