<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Portal Konsumen RESTful API Katalog Buku E-Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
        }

        .card {
            max-width: 900px;
            margin: auto;
            background: white;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #eee;
            padding-bottom: 12px;
        }

        h2 {
            margin: 0;
            color: #2c3e50;
        }

        .badge-status {
            background: #27ae60;
            color: white;
            padding: 6px 14px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .alert {
            display: none;
            padding: 10px 14px;
            border-radius: 5px;
            font-size: 13px;
            margin-top: 15px;
        }

        .alert-sukses {
            background: #d4edda;
            color: #155724;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
        }

        .form-row {
            display: flex;
            gap: 10px;
            margin-top: 18px;
        }

        .form-row input {
            flex: 1;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        .btn-simpan {
            background: #3498db;
            color: white;
            border: none;
            padding: 9px 18px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            font-size: 14px;
        }

        th {
            background: #2c3e50;
            color: white;
            text-align: left;
            padding: 10px;
        }

        td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .btn-hapus {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>

<body>
    <div class="card">
        <div class="header-row">
            <h2>Portal Katalog Buku E-Perpustakaan API</h2>
            <span class="badge-status" id="indikatorApi">API STATUS: 200 OK</span>
        </div>

        <div id="kotakPesan" class="alert"></div>

        <!-- Form Input untuk Mengirim Request POST ke /api/buku -->
        <form id="formApiBuku" class="form-row">
            <input type="text" id="kode_buku" placeholder="Kode Buku (Contoh: KB-001)" required>
            <input type="text" id="judul_buku" placeholder="Judul Buku" required>
            <input type="text" id="penulis" placeholder="Penulis" required>
            <input type="number" id="stok" placeholder="Stok Buku" min="0" required>
            <button type="submit" class="btn-simpan">+ Simpan Buku</button>
        </form>

        <!-- Tabel Menampilkan Data dari GET /api/buku -->
        <table>
            <thead>
                <tr>
                    <th>Kode Buku</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Stok</th>
                    <th>Aksi API</th>
                </tr>
            </thead>
            <tbody id="tabelBodyApi">
                <tr>
                    <td colspan="5">Memuat data katalog buku dari endpoint /api/buku...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <script>
        const API_URL = '/api/buku';

        function tampilkanPesan(teks, sukses = true) {
            const box = document.getElementById('kotakPesan');
            box.style.display = 'block';
            box.className = 'alert ' + (sukses ? 'alert-sukses' : 'alert-error');
            box.innerText = (sukses ? '✓ ' : '✗ ') + teks;
        }

        // 1. Fungsi GET /api/buku
        // async function muatDataBuku() {
        //     try {
        //         const res = await fetch(API_URL, {
        //             headers: {
        //                 'Accept': 'application/json'
        //             }
        //         });
        //         const json = await res.json();
        //         const tbody = document.getElementById('tabelBodyApi');
        //         tbody.innerHTML = '';

        //         if (!json.data || json.data.length === 0) {
        //             tbody.innerHTML = '<tr><td colspan="5">Belum ada data buku di dalam API.</td></tr>';
        //             return;
        //         }

        //         json.data.forEach(buku => {
        //             tbody.innerHTML += `
        //         <tr>
        //             <td>${buku.kode_buku}</td>
        //             <td>${buku.judul_buku}</td>
        //             <td>${buku.penulis}</td>
        //             <td>${buku.stok}</td>
        //             <td>
        //                 <button class="btn-hapus" onclick="hapusBuku(${buku.id})">Hapus (DELETE)</button>
        //             </td>
        //         </tr>
        //     `;
        //         });
        //     } catch (err) {
        //         console.error(err);
        //     }
        // }

        // 1. Fungsi GET /api/buku (Aman dari DOM XSS dengan textContent)
        async function muatDataBuku() {
            try {
                const res = await fetch(API_URL, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const json = await res.json();
                const tbody = document.getElementById('tabelBodyApi');
                tbody.innerHTML = '';

                if (!json.data || json.data.length === 0) {
                    const trKosong = document.createElement('tr');
                    const tdKosong = document.createElement('td');
                    tdKosong.colSpan = 5;
                    tdKosong.textContent = 'Belum ada data buku di dalam API.';
                    trKosong.appendChild(tdKosong);
                    tbody.appendChild(trKosong);
                    return;
                }

                json.data.forEach(buku => {
                    const tr = document.createElement('tr');

                    const tdKode = document.createElement('td');
                    tdKode.textContent = buku.kode_buku;

                    const tdJudul = document.createElement('td');
                    tdJudul.textContent = buku.judul_buku;

                    const tdPenulis = document.createElement('td');
                    tdPenulis.textContent = buku.penulis;

                    const tdStok = document.createElement('td');
                    tdStok.textContent = buku.stok;

                    const tdAksi = document.createElement('td');
                    const btnHapus = document.createElement('button');
                    btnHapus.className = 'btn-hapus';
                    btnHapus.type = 'button';
                    btnHapus.textContent = 'Hapus (DELETE)';
                    btnHapus.addEventListener('click', () => hapusBuku(buku.id));
                    tdAksi.appendChild(btnHapus);

                    tr.appendChild(tdKode);
                    tr.appendChild(tdJudul);
                    tr.appendChild(tdPenulis);
                    tr.appendChild(tdStok);
                    tr.appendChild(tdAksi);

                    tbody.appendChild(tr);
                });
            } catch (err) {
                console.error(err);
            }
        }

        // 2. Fungsi POST /api/buku
        document.getElementById('formApiBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: document.getElementById('stok').value
            };

            try {
                const res = await fetch(API_URL, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });
                const json = await res.json();

                if (res.status === 201) {
                    tampilkanPesan(json.pesan, true);
                    this.reset();
                    muatDataBuku();
                } else {
                    let errMsg = json.pesan || 'Gagal menyimpan data buku!';
                    if (json.errors) {
                        const firstKey = Object.keys(json.errors)[0];
                        errMsg = json.errors[firstKey][0];
                    }
                    tampilkanPesan(errMsg, false);
                }
            } catch (err) {
                tampilkanPesan('Terjadi kesalahan koneksi ke server API!', false);
            }
        });

        // 3. Fungsi DELETE /api/buku/{id}
        async function hapusBuku(id) {
            if (!confirm('Yakin ingin menghapus data buku ini?')) return;

            try {
                const res = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                const json = await res.json();
                tampilkanPesan(json.pesan, res.ok);
                muatDataBuku();
            } catch (err) {
                tampilkanPesan('Gagal menghapus data buku!', false);
            }
        }

        // Panggil fungsi GET saat halaman pertama kali dibuka
        muatDataBuku();
    </script>
</body>

</html>