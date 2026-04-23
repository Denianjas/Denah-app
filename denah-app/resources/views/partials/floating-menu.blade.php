<div id="object-menu">
    <h4>🛠️ Edit Detail</h4>
    
    <div class="form-group">
        <label>Nama Aset:</label>
        <input type="text" id="edit-name-input" class="form-input" placeholder="Contoh: PC-01">
    </div>

    <div id="form-pc" style="display:none;">
        <div class="form-group">
    <label>IP Address:</label>
    <input type="text" id="in-ip" class="form-input" placeholder="Contoh: 192.168.1.50">
    </div>
        <div class="form-group">
            <label>Monitor:</label>
            <input type="text" id="in-monitor" class="form-input">
        </div>
        <div class="form-group">
            <label>Motherboard:</label>
            <input type="text" id="in-mobo" class="form-input">
        </div>
        <div style="display: flex; gap: 10px;">
            <div class="form-group" style="flex:1;">
                <label>RAM:</label>
                <input type="text" id="in-ram" class="form-input">
            </div>
            <div class="form-group" style="flex:1;">
                <label>SSD/HDD:</label>
                <input type="text" id="in-ssd" class="form-input">
            </div>
        </div>
        <div class="form-group">
            <label>Processor:</label>
            <input type="text" id="in-cpu" class="form-input">
        </div>
        <div class="form-group">
            <label>PSU:</label>
            <input type="text" id="in-psu" class="form-input">
        </div>
    </div>

    <div id="form-printer" style="display:none;">
        <div class="form-group">
            <label>Merk:</label>
            <input type="text" id="in-merk" class="form-input">
        </div>
        <div class="form-group">
            <label>Tipe Printer:</label>
            <input type="text" id="in-tipe" class="form-input">
        </div>
        <div class="form-group">
            <label>No Printer:</label>
            <input type="text" id="in-no" class="form-input">
        </div>
    </div>

    <div class="btn-action-group">
        <button onclick="saveDetail()" class="btn-save">Simpan</button>
        <button onclick="deleteObject()" class="btn-delete">Hapus</button>
    </div>
</div>