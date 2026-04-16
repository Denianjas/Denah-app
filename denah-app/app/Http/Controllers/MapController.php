<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\MapObject;
use App\Models\Connection; // TAMBAHKAN BARIS INI
use Illuminate\Http\Request;

class MapController extends Controller
{
    // Menampilkan denah berdasarkan ID floor
    public function index($id = null) {
    // 1. Ambil SEMUA lantai untuk sidebar
    $floors = Floor::all();

    // 2. Tentukan lantai mana yang aktif
    $active_floor = $id ? Floor::find($id) : Floor::first();
    
    // 3. Ambil objek di lantai tersebut
    $objects = MapObject::where('floor_id', $active_floor->id)->get();

    // 4. Ambil koneksi kabel
    $active_floor->connections = Connection::where('floor_id', $active_floor->id)->get();

    // 5. PASTIKAN 'floors' DIMASUKKAN KE SINI (Ini yang tadi kurang)
    return view('welcome', compact('active_floor', 'objects', 'floors'));
}
    // --- FITUR LANTAI / DENAH ---
    public function storeFloor(Request $request) {
        Floor::create(['name' => $request->name]);
        return back();
    }

    public function updateFloor(Request $request, $id) {
        Floor::find($id)->update(['name' => $request->name]);
        return back();
    }

    public function deleteFloor($id) {
        Floor::find($id)->delete();
        return redirect('/');
    }

    // --- FITUR OBJEK (MEJA/KURSI) ---
    public function updatePosition(Request $request, $id) {
        MapObject::find($id)->update(['x' => $request->x, 'y' => $request->y]);
        return response()->json(['status' => 'success']);
    }

    public function updateName(Request $request, $id) {
    MapObject::find($id)->update([
        'name' => $request->name,
        'description' => $request->description // Simpan JSON string
    ]);
    return response()->json(['status' => 'success']);
}

    public function destroyObject($id) {
    $object = MapObject::find($id);
    if($object) {
        $object->delete();
        // Berikan respon sukses untuk Axios
        return response()->json(['status' => 'deleted']);
    }
    return response()->json(['status' => 'not found'], 404);
}
    public function storeObject(Request $request) {
    // Validasi sederhana agar tidak error SQL
    $request->validate([
        'floor_id' => 'required',
        'name' => 'required',
        'type' => 'required'
    ]);

    MapObject::create([
        'floor_id' => $request->floor_id,
        'name' => $request->name,
        'type' => $request->type,
        'x' => 100, 
        'y' => 100,
        'width' => 80,
        'height' => 80
    ]);

    return response()->json(['status' => 'success']);
}
public function storeConnection(Request $request) {
    Connection::create([
        'floor_id' => $request->floor_id,
        'from_id' => $request->from_id,
        'to_id' => $request->to_id,
    ]);
    return response()->json(['status' => 'success']);
}
public function destroyConnection($id) {
    $conn = \App\Models\Connection::find($id);
    if($conn) {
        $conn->delete();
        return response()->json(['status' => 'success']);
    }
    return response()->json(['status' => 'failed'], 404);
}

}