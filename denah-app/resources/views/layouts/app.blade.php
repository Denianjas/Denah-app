<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Denah App')</title>
    <script src="https://unpkg.com/konva@9/konva.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <style>
    /* Container Menu Floating */
#object-menu {
    position: absolute;
    display: none;
    background: white;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    z-index: 1000;
    width: 280px;
    border: 1px solid #eee;
}

#object-menu h4 {
    margin: 0 0 15px 0;
    color: #2c3e50;
    border-bottom: 2px solid #3498db;
    padding-bottom: 8px;
    font-size: 16px;
}

/* Styling Group Input */
.form-group {
    margin-bottom: 12px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: bold;
    color: #7f8c8d;
    margin-bottom: 4px;
    text-transform: uppercase;
}

.form-input {
    width: 100%;
    padding: 8px 10px;
    border: 1px solid #dcdde1;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box; /* Biar padding gak ngerusak lebar */
    transition: 0.3s;
}

.form-input:focus {
    outline: none;
    border-color: #3498db;
    box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
}

/* Styling Tombol */
.btn-action-group {
    display: flex;
    gap: 10px;
    margin-top: 15px;
}

.btn-save {
    flex: 2;
    background: #27ae60;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.btn-delete {
    flex: 1;
    background: #e74c3c;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 6px;
    cursor: pointer;
    font-weight: bold;
}

.btn-save:hover { background: #219150; }
.btn-delete:hover { background: #c0392b; }

        body { margin: 0; padding: 0; overflow: hidden; display: flex; height: 100vh; font-family: 'Segoe UI', sans-serif; }
        #sidebar { width: 250px; background: #2c3e50; color: white; padding: 20px; display: flex; flex-direction: column; gap: 15px; z-index: 10; }
        .item-card { background: #34495e; padding: 15px; border-radius: 10px; cursor: pointer; text-align: center; }
        .item-card:hover { background: #3498db; }
        #container { flex-grow: 1; background: #ecf0f1; position: relative; }
        #object-menu { position: absolute; display: none; background: white; padding: 15px; border-radius: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); z-index: 100; min-width: 150px; }
        
        /* Style Khusus Tabel Data Master */
.table-denah {
    width: 100%;
    border-collapse: collapse;
    background-color: white;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.table-denah thead {
    background-color: #34495e;
    color: white;
}

.table-denah th, .table-denah td {
    padding: 15px;
    text-align: left;
    border-bottom: 1px solid #eee;
}

.table-denah tr:hover {
    background-color: #f8f9fa;
}

.badge-pc { background: #e1f5fe; color: #01579b; padding: 4px 8px; border-radius: 4px; }
.badge-printer { background: #f3e5f5; color: #4a148c; padding: 4px 8px; border-radius: 4px; }
    </style>
</head>
<body>
    
    @include('partials.sidebar')

    @yield('content')

    @include('partials.floating-menu')

    @stack('scripts')
</body>
</html>