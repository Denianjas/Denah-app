<div id="sidebar">
    <h1 align="center">NetVis</h1>
    <h3 align="center" style="color: #1abc9c; margin-top: -10px; margin-bottom: 20px;">NodeFinder Asset Tracker</h3>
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
        <input type="text" name="name" placeholder="Denah Baru..." style="width: 100%; padding: 5px; border-radius: 3px; border: none;">
        <button type="submit" style="background: #2ecc71; color: white; border: none; padding: 0 10px; border-radius: 3px; cursor: pointer;">+</button>
    </form>


    <button onclick="openFloorListModal()" style="width: 100%; padding: 12px; background: transparent; color: #1abc9c; border: 1px solid #1abc9c; border-radius: 5px; cursor: pointer; transition: 0.3s; font-weight: bold; margin-bottom: 15px;" onmouseover="this.style.background='#1abc9c'; this.style.color='white';" onmouseout="this.style.background='transparent'; this.style.color='#1abc9c';">
        📂 Lihat Semua Denah ({{ count($floors) }})
    </button>

    <hr style="border: 0.5px solid #444;">
    
    <div id="sub-menu-spawn">
        <p style="font-size: 11px; color: #aaa; margin-bottom: 10px;">SPAWN DI: {{ $active_floor->name }}</p>
        <div class="item-card" onclick="addNewObject('PC', 'table', {{ $active_floor->id }})" style="background: #34495e; padding: 12px; border-radius: 8px; cursor: pointer; text-align: center; margin-bottom: 8px;">
            🖥️ + PC
        </div>
        <div class="item-card" onclick="addNewObject('Tembok', 'wall', {{ $active_floor->id }})" style="background: #34495e; padding: 12px; border-radius: 8px; cursor: pointer; text-align: center; margin-bottom: 8px;">
                🧱 + Tembok
        </div>
        <div class="item-card" onclick="addNewObject('Printer', 'chair', {{ $active_floor->id }})" style="background: #34495e; padding: 12px; border-radius: 8px; cursor: pointer; text-align: center;">
            🖨️ + Printer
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