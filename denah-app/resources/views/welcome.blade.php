@extends('layouts.app')

@section('title', 'Aplikasi Denah - Canvas')

@section('content')
    <div id="tab-denah" class="tab-content">
        <div id="container"></div>
    </div>

    <div id="tab-data" class="tab-content" style="display: none; padding: 30px; overflow-y: auto; width: 100%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h2 style="color: #2c3e50; margin: 0;">📋 Data Master: {{ $active_floor->name }}</h2>
            <span style="background: #3498db; color: white; padding: 5px 15px; border-radius: 20px; font-size: 14px;">
                Total: {{ $objects->count() }} Item
            </span>
        </div>

        <table style="width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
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
                @php $detail = json_decode($obj->description, true); @endphp
                <tr style="border-bottom: 1px solid #eee; transition: 0.3s;" onmouseover="this.style.backgroundColor='#f9f9f9'" onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 15px; font-weight: bold; color: #34495e;">{{ $obj->name }}</td>
                    <td style="padding: 15px;">
                        <span style="background: {{ $obj->type == 'table' ? '#d1ecf1' : '#fff3cd' }}; color: {{ $obj->type == 'table' ? '#0c5460' : '#856404' }}; padding: 4px 10px; border-radius: 4px; font-size: 11px; text-transform: uppercase;">
                            {{ $obj->type }}
                        </span>
                    </td>
                    <td style="padding: 15px; font-size: 12px; line-height: 1.6; color: #555;">
                        @if($obj->type == 'table')
                            🖥️ <b>PC:</b> {{ $detail['cpu'] ?? '-' }} | <b>RAM:</b> {{ $detail['ram'] ?? '-' }} | <b>SSD:</b> {{ $detail['ssd'] ?? '-' }}<br>
                            <b>Mobo:</b> {{ $detail['mobo'] ?? '-' }} | <b>Mon:</b> {{ $detail['monitor'] ?? '-' }} | <b>PSU:</b> {{ $detail['psu'] ?? '-' }}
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
                <tr><td colspan="5" style="padding: 30px; text-align: center;">Lantai masih kosong.</td></tr>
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
                    <small style="color: #888;">({{ strtoupper($fromObj->type ?? '-') }})</small>
                </td>
                <td style="padding: 15px; text-align: center; color: #9b59b6;">
                    <span style="font-size: 20px;">⇄</span>
                </td>
                <td style="padding: 15px;">
                    <b>{{ $toObj->name ?? 'Objek Terhapus' }}</b>
                    <small style="color: #888;">({{ strtoupper($toObj->type ?? '-') }})</small>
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
    const stage = new Konva.Stage({
        container: 'container',
        width: window.innerWidth - 250,
        height: window.innerHeight,
    });
    const layer = new Konva.Layer();
    stage.add(layer);

    // --- RENDER KABEL FISIK (LENGKUNG) ---
    function drawPhysicalCables() {
        Object.values(connectionLines).forEach(line => line.destroy());
        connectionLines = {};

        connections.forEach(conn => {
            const fromNode = stage.findOne('#' + conn.from_id);
            const toNode = stage.findOne('#' + conn.to_id);

            if (fromNode && toNode) {
                const midX = (fromNode.x() + toNode.x()) / 2;
                const midY = ((fromNode.y() + toNode.y()) / 2) + 60;

                const cable = new Konva.Shape({
                    sceneFunc: (context, shape) => {
                        context.beginPath();
                        context.moveTo(fromNode.x() + 40, fromNode.y() + 40);
                        context.quadraticCurveTo(midX + 40, midY + 40, toNode.x() + 40, toNode.y() + 40);
                        context.fillStrokeShape(shape);
                    },
                    stroke: '#2c3e50',
                    strokeWidth: 4,
                    lineCap: 'round',
                    shadowColor: 'black',
                    shadowBlur: 3,
                    shadowOpacity: 0.2
                });
                layer.add(cable);
                cable.moveToBottom();
                connectionLines[conn.id] = cable;
            }
        });
        layer.draw();
    }

    // --- RENDER OBJEK ---
    function renderObjects(data) {
        data.forEach(function(obj) {
            const group = new Konva.Group({
                x: obj.x, y: obj.y, draggable: true, id: obj.id.toString()
            });

            let shape;
            if (obj.type === 'circle') {
                shape = new Konva.Circle({ radius: 40, fill: '#f1c40f', stroke: '#f39c12', strokeWidth: 2 });
            } else {
                shape = new Konva.Rect({ width: 80, height: 80, fill: obj.type === 'chair' ? '#e67e22' : '#3498db', stroke: '#2c3e50', strokeWidth: 2, cornerRadius: 5 });
            }

            const label = new Konva.Text({
                text: obj.name, fontSize: 12, width: 80, align: 'center', 
                y: obj.type === 'circle' ? -6 : 32, fill: obj.type === 'circle' ? '#333' : 'white'
            });

            group.add(shape, label);
            layer.add(group);

            group.on('dragmove', () => drawPhysicalCables());
            group.on('dragend', function() {
                axios.post('/update-position/' + obj.id, {
                    x: group.x(), y: group.y(), _token: '{{ csrf_token() }}'
                });
            });

            group.on('click tap', function(e) {
                e.cancelBubble = true;

                // LOGIC MODE KABEL
                if (connectingMode) {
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

                // LOGIC MENU EDIT
                selectedId = obj.id;
                const menu = document.getElementById('object-menu');
                menu.style.display = 'block';
                menu.style.left = (group.x() + 260) + 'px';
                menu.style.top = group.y() + 'px';
                
                document.getElementById('form-pc').style.display = 'none';
                document.getElementById('form-printer').style.display = 'none';
                const detail = obj.description ? JSON.parse(obj.description) : {};

                if(obj.type === 'table') {
                    document.getElementById('form-pc').style.display = 'block';
                    document.getElementById('in-monitor').value = detail.monitor || '';
                    document.getElementById('in-mobo').value = detail.mobo || '';
                    document.getElementById('in-ram').value = detail.ram || '';
                    document.getElementById('in-ssd').value = detail.ssd || '';
                    document.getElementById('in-cpu').value = detail.cpu || '';
                    document.getElementById('in-psu').value = detail.psu || '';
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
        document.querySelectorAll('.tab-content').forEach(el => el.style.display = 'none');
        document.getElementById(tabId).style.display = 'block';
        const subMenuSpawn = document.getElementById('sub-menu-spawn');
        if(subMenuSpawn) subMenuSpawn.style.display = (tabId === 'tab-denah' ? 'block' : 'none');
        if(tabId === 'tab-denah') { stage.width(window.innerWidth - 250); layer.draw(); }
    }

    renderObjects(objectsData);
    drawPhysicalCables();

    stage.on('click tap', (e) => { if (e.target === stage) document.getElementById('object-menu').style.display = 'none'; });
    window.addEventListener('resize', () => { stage.width(window.innerWidth - 250); layer.draw(); });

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
</script>
@endpush