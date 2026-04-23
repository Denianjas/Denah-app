@extends('layouts.app')

@section('title', 'Aplikasi Denah - Canvas')

@section('content')
    <div id="tab-denah" class="tab-content">
        <div id="container"></div>
    </div>

    <div id="tab-data" class="tab-content" style="display: none; padding: 20px; width: 100%; box-sizing: border-box;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #2c3e50; margin: 0;">📋 Data Master: {{ $active_floor->name }}</h2>
            <span style="background: #3498db; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                Total: {{ $objects->count() }} Item
            </span>
        </div>

        <table style="width: 100%; table-layout: fixed; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
            <thead style="background: #34495e; color: white;">
                <tr>
                    <th style="padding: 15px; text-align: left;">Nama Objek</th>
                    <th style="padding: 15px; text-align: left;">Tipe</th>
                    <th style="padding: 15px; text-align: left;">Spesifikasi Detail</th>
                    <th style="padding: 15px; text-align: left;">Lantai</th>
                    <th style="padding: 15px; text-align: left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($objects as $obj)
                
                @if($obj->type == 'wall')
                    @continue
                @endif
                @php $detail = json_decode($obj->description, true); @endphp
                <tr style="border-bottom: 1px solid #eee; transition: 0.3s;" onmouseover="this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 15px; font-weight: bold; color: #34495e;">{{ $obj->name }}</td>
                    <td style="padding: 15px;">
                        <span style="background: {{ $obj->type == 'table' ? '#d1ecf1' : '#fff3cd' }}; color: {{ $obj->type == 'table' ? '#0c5460' : '#856404' }}; padding: 4px 10px; border-radius: 4px; font-size: 11px; text-transform: uppercase;">
                            {{ $obj->type == 'table' ? 'PC' : 'Printer' }}
                        </span>
                    </td>
                    <td style="padding: 15px; font-size: 12px; line-height: 1.6; color: #555;">
                        @if($obj->type == 'table')
                            🖥️ <b>PC:</b> {{ $detail['cpu'] ?? '-' }} | <b>RAM:</b> {{ $detail['ram'] ?? '-' }} | <b>SSD:</b> {{ $detail['ssd'] ?? '-' }}<br>
                            <b>Mobo:</b> {{ $detail['mobo'] ?? '-' }} | <b>Mon:</b> {{ $detail['monitor'] ?? '-' }} | <b>PSU:</b> {{ $detail['psu'] ?? '-' }}<br>
                            🌐 <b>IP:</b> {{ $detail['ip'] ?? '-' }}
                        @elseif($obj->type == 'chair')
                            🖨️ <b>Merk:</b> {{ $detail['merk'] ?? '-' }} | <b>Tipe:</b> {{ $detail['tipe_printer'] ?? '-' }} | <b>No:</b> {{ $detail['no_printer'] ?? '-' }}
                        @else
                            <span style="color: #ccc;">Tidak ada detail</span>
                        @endif
                    </td>
                    <td style="padding: 15px; color: #7f8c8d;">{{ $active_floor->name }}</td>
                    <td style="padding: 15px;">
                        <button onclick="deleteObjectFromTable({{ $obj->id }})" style="background: #e74c3c; color: white; border: none; padding: 6px 12px; border-radius: 4px; cursor: pointer; font-size: 13px;">
                            🗑️ Hapus
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding: 30px; text-align: center;">denah masih kosong.</td></tr>
                @endforelse
            </tbody>
        </table>
        <hr style="margin: 40px 0; border: 0; border-top: 2px dashed #eee;">

<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
    <h2 style="color: #2c3e50; margin: 0;">🔌 Daftar Koneksi Kabel (Topologi)</h2>
    <span style="background: #9b59b6; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px;">
        {{ count($active_floor->connections) }} Koneksi Aktif
    </span>
</div>

<table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <thead style="background: #8e44ad; color: white;">
        <tr>
            <th style="padding: 15px; text-align: left;">Dari Objek</th>
            <th style="padding: 15px; text-align: center;">Hubungan</th>
            <th style="padding: 15px; text-align: left;">Ke Objek</th>
            <th style="padding: 15px; text-align: center;">Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($active_floor->connections as $conn)
            @php
                // Kita cari nama objeknya berdasarkan ID dari koleksi $objects
                $fromObj = $objects->firstWhere('id', $conn->from_id);
                $toObj = $objects->firstWhere('id', $conn->to_id);
            @endphp
            <tr style="border-bottom: 1px solid #eee;">
                <td style="padding: 15px;">
                    <b>{{ $fromObj->name ?? 'Objek Terhapus' }}</b> 
                    <small style="color: #888;">({{ strtoupper($fromObj->type == 'table' ? 'PC' : 'Printer') }})</small>
                </td>
                <td style="padding: 15px; text-align: center; color: #9b59b6;">
                    <span style="font-size: 20px;">⇄</span>
                </td>
                <td style="padding: 15px;">
                    <b>{{ $toObj->name ?? 'Objek Terhapus' }}</b>
                    <small style="color: #888;">({{ strtoupper($toObj->type == 'table' ? 'PC' : 'Printer') }})</small>
                </td>
                <td style="padding: 15px; text-align: center;">
                    <button onclick="deleteConnection({{ $conn->id }})" style="background: #e74c3c; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                        Putus Kabel
                    </button>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" style="padding: 30px; text-align: center; color: #95a5a6;">
                    Belum ada kabel yang terpasang di lantai ini.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>
    </div>
    <div id="custom-edit-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 99999; justify-content: center; align-items: center; backdrop-filter: blur(2px);">
    <div style="background: white; padding: 25px; border-radius: 10px; width: 320px; box-shadow: 0 10px 25px rgba(0,0,0,0.2); text-align: left;">
        
        <h3 style="margin-top: 0; color: #2c3e50; font-size: 18px; border-bottom: 2px solid #eee; padding-bottom: 10px;">✏️ Ubah Nama Denah</h3>
        
        <input type="hidden" id="modal-floor-id">
        
        <label style="font-size: 13px; color: #7f8c8d; font-weight: bold;">NAMA DENAH BARU:</label>
        <input type="text" id="modal-floor-name" style="width: 100%; padding: 10px; margin: 8px 0 20px; border: 1px solid #bdc3c7; border-radius: 5px; box-sizing: border-box; font-size: 14px; outline: none;" onfocus="this.style.borderColor='#3498db'" onblur="this.style.borderColor='#bdc3c7'">
        
        <div style="display: flex; justify-content: flex-end; gap: 10px;">
            <button onclick="closeEditModal()" style="padding: 8px 16px; background: #95a5a6; color: white; border: none; border-radius: 5px; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#7f8c8d'" onmouseout="this.style.background='#95a5a6'">Batal</button>
            <button onclick="saveEditModal()" style="padding: 8px 16px; background: #2ecc71; color: white; border: none; border-radius: 5px; cursor: pointer; transition: 0.2s;" onmouseover="this.style.background='#27ae60'" onmouseout="this.style.background='#2ecc71'">Simpan</button>
        </div>
        
    </div>
</div>

<div id="floor-list-modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 99999; justify-content: center; align-items: center; backdrop-filter: blur(2px);">
    
    <div style="background: white; padding: 25px; border-radius: 10px; width: 500px; max-height: 80vh; display: flex; flex-direction: column; box-shadow: 0 10px 25px rgba(0,0,0,0.2);">

        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 15px;">
            <h3 style="margin: 0; color: #2c3e50; font-size: 18px;">📂 Daftar Semua Denah</h3>
            <button onclick="closeFloorListModal()" style="background: none; border: none; font-size: 24px; cursor: pointer; color: #7f8c8d; line-height: 1;">&times;</button>
        </div>

        <div style="overflow-y: auto; padding-right: 5px; flex-grow: 1;">
            @forelse($floors as $floor)
            <div style="display: flex; align-items: center; padding: 12px; margin-bottom: 8px; background: {{ $active_floor->id == $floor->id ? '#e8f8f5' : '#f8f9fa' }}; border: 1px solid {{ $active_floor->id == $floor->id ? '#1abc9c' : '#dee2e6' }}; border-radius: 5px; transition: 0.2s;" onmouseover="this.style.borderColor='#1abc9c'" onmouseout="this.style.borderColor='{{ $active_floor->id == $floor->id ? '#1abc9c' : '#dee2e6' }}'">

                <a href="/{{ $floor->id }}" title="{{ $floor->name }}" style="color: #2c3e50; text-decoration: none; flex-grow: 1; font-size: 15px; font-weight: {{ $active_floor->id == $floor->id ? 'bold' : 'normal' }}; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-right: 15px;">
                    🏢 {{ $floor->name }} 
                    {!! $active_floor->id == $floor->id ? '<span style="font-size:11px; color:#1abc9c; margin-left:5px;">(Sedang Dibuka)</span>' : '' !!}
                </a>

                <button onclick="closeFloorListModal(); editFloor({{ $floor->id }}, '{{ $floor->name }}')" style="background:#f1c40f; border:none; color: white; cursor:pointer; margin-right: 5px; padding: 6px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;">✏️ Edit</button>

                <form action="/delete-floor/{{ $floor->id }}" method="POST" style="display:inline; margin: 0;" onsubmit="return confirm('Hapus denah ini dan semua isinya?')">
                    @csrf @method('DELETE')
                    <button type="submit" style="background:#e74c3c; border:none; color: white; cursor:pointer; padding: 6px 10px; border-radius: 4px; font-size: 12px; font-weight: bold;">🗑️ Hapus</button>
                </form>
            </div>
            @empty
            <p style="text-align: center; color: #7f8c8d; padding: 20px;">Belum ada denah lain.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // --- VARIABEL GLOBAL ---
    const objectsData = @json($objects);
    const activeFloorId = {{ $active_floor->id }};
    let selectedId = null;

    let connectingMode = false;
    let firstObjectId = null;
    let connections = @json($active_floor->connections ?? []);
    let connectionLines = {}; 

    // --- INISIALISASI KONVA ---
    // --- INISIALISASI KONVA ---
const tabDenah = document.getElementById('tab-denah');

// 1. Kasih nilai cadangan (window.innerWidth - 260) jika clientWidth masih 0 saat refresh
const stage = new Konva.Stage({
    container: 'container',
    width: tabDenah.clientWidth > 0 ? tabDenah.clientWidth : (window.innerWidth - 260),
    height: window.innerHeight,
});

// 2. Beri jeda sepersekian detik agar Canvas memastikan ukurannya 100% pas
setTimeout(() => {
    if (tabDenah.clientWidth > 0) {
        stage.width(tabDenah.clientWidth); // Sesuaikan ulang lebar
        gridLayer.destroyChildren();       // Hapus grid yang ukurannya salah
        drawGrid();                        // Gambar ulang grid sampai full
        stage.draw();                      // Tampilkan semuanya
    }
}, 200);

// 1. Buat Layer Khusus untuk Grid (Paling Bawah)
const gridLayer = new Konva.Layer();
stage.add(gridLayer);

// 2. Buat Layer untuk Objek & Kabel (Di atas Grid)
const layer = new Konva.Layer();
stage.add(layer);

// ==========================================
// 1. TAMBAHKAN ALAT PENARIK TEMBOK DI SINI
// ==========================================
const tr = new Konva.Transformer({
    keepRatio: false,
    enabledAnchors: ['top-left', 'top-right', 'bottom-left', 'bottom-right', 'middle-left', 'middle-right'],
    
    // --- TAMBAHKAN DUA BARIS INI ---
    rotationSnaps: [0, 45, 90, 135, 180, 225, 270, 315], // Sudut magnet (snap)
    rotationSnapTolerance: 5 // Seberapa dekat (pixel) sudut harus berada sebelum "nempel"
});
layer.add(tr);
// ==========================================

// --- FUNGSI MENGGAMBAR GRID ---
function drawGrid() {
    const gridSize = 40; // Ukuran kotak grid (misal 40x40 pixel)
    const width = stage.width();
    const height = stage.height();

    // Gambar Garis Vertikal
    for (let i = 0; i < width / gridSize; i++) {
        gridLayer.add(new Konva.Line({
            points: [i * gridSize, 0, i * gridSize, height],
            stroke: '#000000', 
            strokeWidth: 0.1,
            listening: false, 
        }));
    }

    // Gambar Garis Horizontal
    for (let j = 0; j < height / gridSize; j++) {
        gridLayer.add(new Konva.Line({
            points: [0, j * gridSize, width, j * gridSize],
            stroke: '#000000',
            strokeWidth: 0.1,
            listening: false,
        }));
    }
    gridLayer.draw();
}

// Panggil fungsi grid setelah stage dibuat
drawGrid();

    // --- RENDER KABEL FISIK (LENGKUNG) ---
    // --- RENDER KABEL FISIK (LURUS KAKU) ---
function drawPhysicalCables() {
    Object.values(connectionLines).forEach(line => line.destroy());
    connectionLines = {};

    connections.forEach(conn => {
        const fromNode = stage.findOne('#' + conn.from_id);
        const toNode = stage.findOne('#' + conn.to_id);

        if (fromNode && toNode) {
            // Gunakan Konva.Line untuk garis lurus yang tegas
            const cable = new Konva.Line({
                // +25 agar garis bermula tepat dari titik TENGAH kotak (karena ukuran kotakmu 50x50)
                points: [
                    fromNode.x() + 25, fromNode.y() + 25, 
                    toNode.x() + 25, toNode.y() + 25
                ],
                stroke: '#2c3e50',
                strokeWidth: 4,
                lineCap: 'round',
                shadowColor: 'black',
                shadowBlur: 3,
                shadowOpacity: 0.2
            });

            layer.add(cable);
            cable.moveToBottom(); // Pindahkan kabel ke bawah agar tidak menutupi PC/Printer
            connectionLines[conn.id] = cable;
        }
    });
    layer.draw();
}

    // --- RENDER OBJEK ---
    // --- RENDER OBJEK (DENGAN FITUR TEMBOK) ---
// --- RENDER OBJEK (DENGAN FITUR TEMBOK & LOCK) ---
function renderObjects(data) {
    data.forEach(function(obj) {
        const detail = obj.description ? JSON.parse(obj.description) : {};
        // Baca status lock dari database (default: false)
        const isLocked = detail.isLocked || false;

        const group = new Konva.Group({
            x: obj.x, 
            y: obj.y, 
            // Kalau tembok dikunci, matikan fitur drag
            draggable: obj.type === 'wall' ? !isLocked : true, 
            id: obj.id.toString(),
            rotation: detail.rotation || 0,
            scaleX: detail.scaleX || 1,
            scaleY: detail.scaleY || 1
        });

        let shape;
        if (obj.type === 'circle') {
            shape = new Konva.Circle({ radius: 20, fill: '#f1c40f', stroke: '#f39c12', strokeWidth: 2 });
        } else if (obj.type === 'wall') {
            // BENTUK TEMBOK (Warnanya beda kalau dilock)
            shape = new Konva.Rect({ 
                width: 100, height: 12, 
                fill: isLocked ? '#95a5a6' : '#7f8c8d', 
                stroke: isLocked ? '#e74c3c' : '#34495e', // Garis merah kalau dilock
                strokeWidth: isLocked ? 2 : 1 
            });
        } else {
            shape = new Konva.Rect({ width: 50, height: 50, fill: obj.type === 'chair' ? '#e67e22' : '#3498db', stroke: '#2c3e50', strokeWidth: 2, cornerRadius: 5 });
        }

        const label = new Konva.Text({
            text: obj.name, fontSize: 11, width: 50, align: 'center', 
            y: obj.type === 'circle' ? -6 : 20, fill: obj.type === 'circle' ? '#333' : 'white'
        });

        group.add(shape);
        if (obj.type !== 'wall') group.add(label);
        
        layer.add(group);

        group.on('dragmove', () => drawPhysicalCables());
        group.on('dragend', function() {
            axios.post('/update-position/' + obj.id, {
                x: group.x(), y: group.y(), _token: '{{ csrf_token() }}'
            });
        });

        group.on('transformend', function() {
            detail.scaleX = group.scaleX();
            detail.scaleY = group.scaleY();
            detail.rotation = group.rotation();

            axios.post('/update-name/' + obj.id, { 
                name: obj.name, description: JSON.stringify(detail), _token: '{{ csrf_token() }}' 
            });
            axios.post('/update-position/' + obj.id, {
                x: group.x(), y: group.y(), _token: '{{ csrf_token() }}'
            });
        });

        // --- FITUR DOUBLE CLICK UNTUK LOCK/UNLOCK TEMBOK ---
        group.on('dblclick dbltap', function(e) {
            if (obj.type === 'wall') {
                e.cancelBubble = true;
                
                // Balikkan status (jika true jadi false, jika false jadi true)
                detail.isLocked = !detail.isLocked; 
                
                // Ganti warna & garis pinggir
                shape.fill(detail.isLocked ? '#95a5a6' : '#7f8c8d');
                shape.stroke(detail.isLocked ? '#e74c3c' : '#34495e'); // Merah = Lock
                shape.strokeWidth(detail.isLocked ? 2 : 1);
                
                // Matikan/Nyalakan fitur geser
                group.draggable(!detail.isLocked);

                // Copot/Pasang alat penarik
                if (detail.isLocked) {
                    tr.nodes([]); 
                    selectedId = null; // Biar nggak bisa di-delete pas dilock
                } else {
                    tr.nodes([group]);
                    selectedId = obj.id;
                }
                layer.draw();

                // Simpan status lock ke database
                axios.post('/update-name/' + obj.id, {
                    name: obj.name, description: JSON.stringify(detail), _token: '{{ csrf_token() }}'
                });
            }
        });

        group.on('click tap', function(e) {
            e.cancelBubble = true;

            if (connectingMode) {
                if (obj.type === 'wall') return; 
                if (firstObjectId === null) {
                    firstObjectId = obj.id;
                    shape.stroke('#e67e22'); shape.strokeWidth(5); layer.draw();
                } else {
                    if (firstObjectId == obj.id) return;
                    axios.post('/add-connection', {
                        floor_id: activeFloorId, from_id: firstObjectId, to_id: obj.id, _token: '{{ csrf_token() }}'
                    }).then(() => window.location.reload());
                    firstObjectId = null;
                }
                return; 
            }

            // KLIK TEMBOK
            if (obj.type === 'wall') {
                // JIKA DILOCK, TOLAK KLIKNYA (Alat tarik nggak akan muncul)
                if (detail.isLocked) return; 

                selectedId = obj.id; 
                tr.nodes([group]);   
                document.getElementById('object-menu').style.display = 'none'; 
                layer.draw();
                return;
            }

            // KLIK PC / PRINTER
            tr.nodes([]); 
            layer.draw();
            selectedId = obj.id;
            
            const menu = document.getElementById('object-menu');
            menu.style.display = 'block';
            menu.style.left = (group.x() + 260) + 'px';
            menu.style.top = group.y() + 'px';
            
            document.getElementById('form-pc').style.display = 'none';
            document.getElementById('form-printer').style.display = 'none';

            if(obj.type === 'table') {
                document.getElementById('form-pc').style.display = 'block';
                document.getElementById('in-monitor').value = detail.monitor || '';
                document.getElementById('in-mobo').value = detail.mobo || '';
                document.getElementById('in-ram').value = detail.ram || '';
                document.getElementById('in-ssd').value = detail.ssd || '';
                document.getElementById('in-cpu').value = detail.cpu || '';
                document.getElementById('in-psu').value = detail.psu || '';
                document.getElementById('in-ip').value = detail.ip || '';
            } else if(obj.type === 'chair') {
                document.getElementById('form-printer').style.display = 'block';
                document.getElementById('in-merk').value = detail.merk || '';
                document.getElementById('in-tipe').value = detail.tipe_printer || '';
                document.getElementById('in-no').value = detail.no_printer || '';
            }
            document.getElementById('edit-name-input').value = obj.name;
        });
    });
    layer.draw();
}

// --- KLIK AREA KOSONG (HILANGKAN MENU & PENARIK) ---
stage.on('click tap', (e) => { 
    if (e.target === stage || e.target === gridLayer) { 
        document.getElementById('object-menu').style.display = 'none'; 
        tr.nodes([]); 
        selectedId = null; // Kosongkan ID biar aman dari salah hapus
        layer.draw();
    } 
});

// --- RESIZE CANVAS OTOMATIS ---
window.addEventListener('resize', () => { 
    const tabDenah = document.getElementById('tab-denah');
    if(tabDenah.clientWidth > 0) {
        stage.width(tabDenah.clientWidth); 
        layer.draw(); 
    }
});

// --- FITUR HAPUS PAKAI TOMBOL DELETE DI KEYBOARD ---
window.addEventListener('keydown', function(e) {
    if (e.key === 'Delete' || e.key === 'Backspace') {
        // Jangan hapus kalau lagi ngetik di form edit
        if (e.target.tagName === 'INPUT' || e.target.tagName === 'TEXTAREA') return; 

        if (selectedId) {
            deleteObject(); // Panggil fungsi hapusmu
        }
    }
});
    // --- MODE KABEL TOGGLE ---
    function toggleCableMode() {
        connectingMode = !connectingMode;
        const btn = document.getElementById('btn-cable');
        if(btn) {
            btn.innerHTML = connectingMode ? "⚡ Mode Kabel: ON" : "⚡ Mode Kabel: OFF";
            btn.style.background = connectingMode ? "#e67e22" : "#9b59b6";
        }
        if(!connectingMode) { firstObjectId = null; window.location.reload(); }
    }

    // --- OTHER FUNCTIONS ---
    function addNewObject(name, type, floorId) {
        axios.post('/add-object', { name, type, floor_id: floorId, _token: '{{ csrf_token() }}' })
        .then(() => window.location.reload());
    }

    function saveDetail() {
        if (!selectedId) return;
        const newName = document.getElementById('edit-name-input').value;
        let dataDetail = {};
        if (document.getElementById('form-pc').style.display === 'block') {
            dataDetail = {
                monitor: document.getElementById('in-monitor').value,
                mobo: document.getElementById('in-mobo').value,
                ram: document.getElementById('in-ram').value,
                ssd: document.getElementById('in-ssd').value,
                cpu: document.getElementById('in-cpu').value,
                psu: document.getElementById('in-psu').value,
                ip: document.getElementById('in-ip').value,
                
            };
        } else {
            dataDetail = {
                merk: document.getElementById('in-merk').value,
                tipe_printer: document.getElementById('in-tipe').value,
                no_printer: document.getElementById('in-no').value,
            };
        }
        axios.post('/update-name/' + selectedId, { name: newName, description: JSON.stringify(dataDetail), _token: '{{ csrf_token() }}' })
        .then(() => window.location.reload());
    }

    function deleteObject() {
        if (selectedId && confirm("Hapus?")) {
            axios.delete('/delete-object/' + selectedId, { data: { _token: '{{ csrf_token() }}' } })
            .then(() => window.location.reload());
        }
    }

    function deleteObjectFromTable(id) {
        if(confirm('Hapus permanen?')) {
            axios.delete('/delete-object/' + id, { data: { _token: '{{ csrf_token() }}' } })
            .then(() => window.location.reload());
        }
    }

    function showTab(tabId) {
    // 1. Sembunyikan semua konten tab
    document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
    
    // 2. Tampilkan konten tab yang diklik
    document.getElementById(tabId).style.display = 'block';

    // 3. --- UPDATE WARNA TOMBOL SIDEBAR ---
    const btnDenah = document.getElementById('btn-denah');
    const btnData = document.getElementById('btn-data');
    
    if (btnDenah && btnData) {
        // Jika tab-denah yang aktif, birukan btn-denah. Kalau tidak, kembalikan ke warna gelap.
        btnDenah.style.background = (tabId === 'tab-denah') ? '#3498db' : '#34495e';
        btnDenah.style.fontWeight = (tabId === 'tab-denah') ? 'bold' : 'normal';
        
        // Jika tab-data yang aktif, birukan btn-data. Kalau tidak, kembalikan ke warna gelap.
        btnData.style.background = (tabId === 'tab-data') ? '#3498db' : '#34495e';
        btnData.style.fontWeight = (tabId === 'tab-data') ? 'bold' : 'normal';
    }

    // 4. Atur menu spawn & resize canvas (Kode bawaanmu)
    const subMenuSpawn = document.getElementById('sub-menu-spawn');
    if(subMenuSpawn) subMenuSpawn.style.display = (tabId === 'tab-denah' ? 'block' : 'none');
    
    if(tabId === 'tab-denah') { 
        stage.width(document.getElementById('tab-denah').clientWidth); 
        layer.draw(); 
    }
}

    renderObjects(objectsData);
    drawPhysicalCables();

    // 1. UPDATE KLIK AREA KOSONG
stage.on('click tap', (e) => {
    // Tambah e.target === gridLayer supaya klik di garis grid juga dihitung klik lantai kosong
    if (e.target === stage || e.target === gridLayer) { 
        document.getElementById('object-menu').style.display = 'none'; 
        tr.nodes([]); // <-- Ini fungsinya untuk melepas kotak biru penarik tembok
        layer.draw();
    } 
});

// 2. UPDATE SAAT BROWSER DI-RESIZE (DIBESAR/KECILKAN)
window.addEventListener('resize', () => {
    const tabDenah = document.getElementById('tab-denah');
    // Kita tinggalkan hitungan -250, suruh dia ngikutin lebar div tab-denah aja
    if(tabDenah.clientWidth > 0) {
        stage.width(tabDenah.clientWidth);
        layer.draw(); 
    }
});
    function deleteConnection(id) {
    if(confirm('Yakin ingin memutus hubungan kabel ini?')) {
        // Kita butuh route delete untuk ini
        axios.delete('/delete-connection/' + id, {
            data: { _token: '{{ csrf_token() }}' }
        })
        .then(() => {
            window.location.reload();
        })
        .catch(err => {
            console.error(err);
            alert("Gagal memutus kabel.");
        });
    }
}

// --- FUNGSI BUKA MODAL KUSTOM ---
    window.editFloor = function(id, oldName) {
        // Tampilkan modal (ubah display jadi flex agar di tengah)
        document.getElementById('custom-edit-modal').style.display = 'flex';
        
        // Masukkan ID dan Nama Lama ke dalam inputan modal
        document.getElementById('modal-floor-id').value = id;
        document.getElementById('modal-floor-name').value = oldName;
    };

    // --- FUNGSI TUTUP MODAL ---
    window.closeEditModal = function() {
        document.getElementById('custom-edit-modal').style.display = 'none';
    };

    // --- FUNGSI SIMPAN DARI MODAL ---
    window.saveEditModal = function() {
        const id = document.getElementById('modal-floor-id').value;
        const newName = document.getElementById('modal-floor-name').value;

        // Cek apakah nama diisi dan beda dengan yang lama
        if (newName && newName.trim() !== "") {
            axios.post('/update-floor/' + id, { 
                name: newName, 
                _token: '{{ csrf_token() }}' 
            })
            .then(() => {
                window.location.reload();
            })
            .catch(err => {
                console.error(err);
                alert("Gagal mengubah nama denah!");
            });
        } else {
            alert("Nama denah tidak boleh kosong!");
        }
    };

    // --- FUNGSI MODAL DAFTAR DENAH ---
    window.openFloorListModal = function() {
        document.getElementById('floor-list-modal').style.display = 'flex';
    };
    window.closeFloorListModal = function() {
        document.getElementById('floor-list-modal').style.display = 'none';
    };
</script>
@endpush