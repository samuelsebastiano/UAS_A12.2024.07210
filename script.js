function loadStatus(){
  fetch("status.php")
  .then(res => res.json())
  .then(data => {
    if(!data) return;

    let warna = 'menunggu';
    if(data.status === 'Dipanggil') warna = 'dipanggil';
    if(data.status === 'Selesai') warna = 'selesai';

    document.getElementById("liveStatus").innerHTML = `
      <p>Status Antrian:</p>
      <div class="status ${warna}">${data.status}</div>
    `;
  });
}

setInterval(loadStatus, 3000);
loadStatus();

function loadAntrian(){
  fetch("list_antrian.php")
    .then(res => res.text())
    .then(data => {
      document.getElementById("listAntrian").innerHTML = data;
    });
}

setInterval(loadAntrian, 3000);
loadAntrian();

