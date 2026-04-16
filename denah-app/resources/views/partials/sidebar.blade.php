<div id="sidebar">
    <h3>🏢 Management Denah</h3>
    <hr style="border: 0.5px solid #444;">

    <div style="margin-bottom: 20px;">
        <div class="nav-item active" onclick="showTab('tab-denah')" id="btn-denah" style="padding: 10px; background: #3498db; border-radius: 5px; cursor: pointer; margin-bottom: 5px; text-align: center;">
            📍 Editor Denah
        </div>
        <div class="nav-item" onclick="showTab('tab-data')" id="btn-data" style="padding: 10px; background: #34495e; border-radius: 5px; cursor: pointer; text-align: center;">
            📊 Data Master
        </div>
    </div>

    <hr style="border: 0.5px solid #444;">

    <form action="/add-floor" method="POST" style="margin-bottom: 15px; display: flex; gap: 5px;">
        @csrf
        <input type="text" name="name" placeholder="Lantai Baru..." style="width: 100%; padding: 5px; border-radius: 3px; border: none;">
        <button type="submit" style="background: #2ecc71; color: white; border: none; padding: 0 10px; border-radius: 3px; cursor: pointer;">+</button>
    </form>


    <div style="max-height: 200px; overflow-y: auto; margin-bottom: 15px;">
        @foreach($floors as $floor)
        <div style="display: flex; align-items: center; padding: 8px; margin-bottom: 5px; background: {{ $active_floor->id == $floor->id ? '#1abc9c' : '#34495e' }}; border-radius: 5px;">
            <a href="/{{ $floor->id }}" style="color: white; text-decoration: none; flex-grow: 1; font-size: 14px;">
                🏢 {{ $floor->name }}
            </a>
            <button onclick="editFloor({{ $floor->id }}, '{{ $floor->name }}')" style="background:none; border:none; color: #f1c40f; cursor:pointer; margin-right: 5px;">✏️</button>
            <form action="/delete-floor/{{ $floor->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus denah ini dan semua isinya?')">
                @csrf @method('DELETE')
                <button type="submit" style="background:none; border:none; color: #e74c3c; cursor:pointer;">X</button>
            </form>
        </div>
        @endforeach
    </div>

    <hr style="border: 0.5px solid #444;">
    
    <div id="sub-menu-spawn">
        <p style="font-size: 11px; color: #aaa; margin-bottom: 10px;">SPAWN DI: {{ $active_floor->name }}</p>
        <div class="item-card" onclick="addNewObject('Meja', 'table', {{ $active_floor->id }})" style="background: #34495e; padding: 12px; border-radius: 8px; cursor: pointer; text-align: center; margin-bottom: 8px;">
            🔲 + Meja
        </div>
        <div class="item-card" onclick="addNewObject('Kursi', 'chair', {{ $active_floor->id }})" style="background: #34495e; padding: 12px; border-radius: 8px; cursor: pointer; text-align: center;">
            🪑 + Kursi
        </div>
        <button onclick="toggleCableMode()" id="btn-cable" style="width:100%; margin-top: 10px; padding: 10px; background: #9b59b6; color: white; border: none; border-radius: 8px; cursor: pointer;">
    ⚡ Mode Pasang Kabel: OFF
</button>
    </div>
</div>
<style>
    .nav-item {
        padding: 12px; margin-bottom: 5px; border-radius: 5px;
        cursor: pointer; background: #34495e; transition: 0.3s;
    }
    .nav-item.active { background: #3498db; font-weight: bold; }
    .nav-item:hover { background: #1abc9c; }
</style>