<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>💰 Aplikasi Tabungan</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>

body {
  font-family: 'Poppins', sans-serif;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  min-height: 100vh;
  margin: 0;
  padding: 20px;
  display: flex;
  align-items: center;
  justify-content: center;
}

.container {
  max-width: 800px;
  width: 100%;
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(20px);
  padding: 40px;
  border-radius: 20px;
  box-shadow: 0 20px 40px rgba(0,0,0,0.1);
  border: 1px solid rgba(255,255,255,0.2);
}

input, select {
  padding: 15px;
  margin: 10px 0;
  width: 100%;
  border: 2px solid #e1e5e9;
  border-radius: 12px;
  font-size: 16px;
  font-family: 'Poppins', sans-serif;
  transition: all 0.3s ease;
  box-sizing: border-box;
}

input:focus, select:focus {
  outline: none;
  border-color: #667eea;
  box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
}

button {
  padding: 15px 30px;
  margin: 10px 0;
  width: 100%;
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  border: none;
  border-radius: 12px;
  font-size: 16px;
  font-weight: 500;
  font-family: 'Poppins', sans-serif;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
}

button:hover {
  transform: translateY(-2px);
  box-shadow: 0 8px 25px rgba(102, 126, 234, 0.5);
}

.progress {
  background: rgba(0,0,0,0.1);
  height: 12px;
  border-radius: 20px;
  overflow: hidden;
  margin: 20px 0;
  box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);
}

.bar {
  height: 100%;
  background: linear-gradient(90deg, #4ade80, #22c55e, #16a34a);
  width: 0%;
  transition: width 1s ease, background 0.5s ease;
  box-shadow: 0 0 20px rgba(34, 197, 94, 0.5);
}

.bar.low { background: linear-gradient(90deg, #f59e0b, #d97706); }
.bar.high { background: linear-gradient(90deg, #ef4444, #dc2626); }

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 30px;
  background: white;
  border-radius: 16px;
  overflow: hidden;
  box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}

th {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  color: white;
  padding: 18px 12px;
  text-align: left;
  font-weight: 600;
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

td {
  padding: 16px 12px;
  text-align: left;
  border-bottom: 1px solid #f1f5f9;
  transition: background 0.2s ease;
}

tr:hover td {
  background: #f8fafc;
}

tr:nth-child(even) {
  background: #f8fafc;
}

.icon-tabungan { color: #10b981; }
.icon-pengeluaran { color: #ef4444; }

.text-green { color: #10b981 !important; }
.text-red { color: #ef4444 !important; }

@keyframes fadeInUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

.container > * {
  animation: fadeInUp 0.6s ease forwards;
}

.container > *:nth-child(1) { animation-delay: 0.1s; }
.container > *:nth-child(2) { animation-delay: 0.2s; }
.container > *:nth-child(3) { animation-delay: 0.3s; }
.container > *:nth-child(4) { animation-delay: 0.4s; }

@media (max-width: 768px) {
  body { padding: 10px; }
  .container { padding: 20px; margin: 10px; }
  [style*="grid-template-columns"] { grid-template-columns: 1fr !important; }
  th, td { padding: 12px 8px; font-size: 14px; }
}

@media (max-width: 480px) {
  h2 { font-size: 24px; }
  h3 { font-size: 18px; }
}

</style>

</head>

<body>

<div class="container">

<h2><i class="fas fa-piggy-bank"></i> Aplikasi Tabungan</h2>
<p style="color: #666; text-align: center; margin-bottom: 30px;">Kelola tabunganmu dengan mudah dan lihat progresmu!</p>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 30px 0;">
  <div>
    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;"><i class="fas fa-bullseye"></i> Target Tabungan</label>
    <input type="number" id="target" placeholder="Masukkan target (Rp)">
    <button onclick="setTarget()"><i class="fas fa-save"></i> Simpan Target</button>
  </div>
  <div>
    <label style="display: block; margin-bottom: 8px; font-weight: 500; color: #333;"><i class="fas fa-plus-circle"></i> Tambah Transaksi</label>
    <select id="tipe">
      <option value="tabungan"><i class="fas fa-arrow-up text-green"></i> Tabungan</option>
      <option value="pengeluaran"><i class="fas fa-arrow-down text-red"></i> Pengeluaran</option>
    </select>
    <input type="number" id="jumlah" placeholder="Jumlah (Rp)">
    <button onclick="tambah()"><i class="fas fa-plus"></i> Tambah</button>
  </div>
</div>

<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin: 20px 0;">
  <div style="background: linear-gradient(135deg, #10b981, #059669); color: white; padding: 20px; border-radius: 16px; text-align: center;">
    <i class="fas fa-wallet" style="font-size: 24px; margin-bottom: 10px;"></i>
    <h3 style="margin: 0 0 10px 0; font-size: 28px;">Rp <span id="total">0</span></h3>
    <div>Total Tabungan</div>
  </div>
  <div style="background: linear-gradient(135deg, #f59e0b, #d97706); color: white; padding: 20px; border-radius: 16px; text-align: center;">
    <i class="fas fa-clock" style="font-size: 24px; margin-bottom: 10px;"></i>
    <h3 style="margin: 0 0 10px 0; font-size: 28px;">Rp <span id="sisa">0</span></h3>
    <div>Sisa Target</div>
  </div>
</div>

<div class="progress">
<div class="bar" id="progress"></div>
</div>

<h3 style="margin-top: 0;"><i class="fas fa-history"></i> Riwayat Transaksi</h3>

<div style="overflow-x: auto;">
<table>
<thead>
<tr>
<th><i class="fas fa-calendar"></i> Tanggal</th>
<th><i class="fas fa-exchange-alt"></i> Tipe</th>
<th><i class="fas fa-money-bill-wave"></i> Jumlah</th>
</tr>
</thead>
<tbody id="history"></tbody>
</table>
</div>

</div>

<script>

function setTarget(){

let target=document.getElementById("target").value

fetch("tambah_transaksi.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"settarget=1&jumlah="+target
}).then(()=>load())

}

function tambah(){

let tipe=document.getElementById("tipe").value
let jumlah=document.getElementById("jumlah").value

fetch("tambah_transaksi.php",{
method:"POST",
headers:{"Content-Type":"application/x-www-form-urlencoded"},
body:"tipe="+tipe+"&jumlah="+jumlah
}).then(()=>load())

}

function formatRupiah(angka) {
  return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(angka).replace('Rp', 'Rp ');
}

function load(){
  fetch("get_data.php")
  .then(res=>res.json())
  .then(data=>{
    document.getElementById("total").innerText=formatRupiah(data.total);
    document.getElementById("sisa").innerText=formatRupiah(data.sisa);

    let persen = Math.min((data.total / data.target) * 100, 100);
    let bar = document.getElementById("progress");
    bar.style.width = persen + "%";
    
    if (persen < 30) bar.classList.add('low');
    else if (persen > 80) bar.classList.add('high');
    else bar.classList.remove('low', 'high');

    let html = "";
    data.history.forEach(h=>{
      let iconClass = h.tipe === 'tabungan' ? 'icon-tabungan' : 'icon-pengeluaran';
      html += `
      <tr>
        <td><i class="fas fa-calendar-alt"></i> ${h.tanggal}</td>
        <td><i class="fas fa-${h.tipe === 'tabungan' ? 'arrow-up' : 'arrow-down'} ${iconClass}"></i> ${h.tipe}</td>
        <td><i class="fas fa-money-bill"></i> ${formatRupiah(h.jumlah)}</td>
      </tr>
      `;
    });
    document.getElementById("history").innerHTML = html;
  })
}

load()

</script>

</body>
</html>