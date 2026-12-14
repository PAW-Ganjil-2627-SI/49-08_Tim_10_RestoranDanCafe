<?php
 
use App\Http\Controllers\RestoranController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PegawaiController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\RestoranController;

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/', function () {
        return view('dashboard');
    });

    Route::get('/dashboard', function () {
        return view('dashboard');
    });

    Route::get('/supplier', function (Request $request) {

        $keyword = $request->query('keyword', '');

        $suppliers = Supplier::query()
            ->when($keyword, function ($query, $keyword) {
                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_supplier', 'like', "%{$keyword}%")
                      ->orWhere('jenis_pasokan', 'like', "%{$keyword}%")
                      ->orWhere('alamat', 'like', "%{$keyword}%");
                });
            })
            ->orderByDesc('id')
            ->get();

        return view('supplier', compact('suppliers', 'keyword'));
    });

    Route::get('/tambah', function () {
        return view('tambah');
    });

    Route::post('/tambah', function (Request $request) {

        $data = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'jenis_pasokan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:30',
        ]);

        Supplier::create($data);

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil ditambahkan!');
    });

    Route::get('/edit/{id}', function ($id) {

        $supplier = Supplier::findOrFail($id);

        return view('edit', compact('supplier'));
    });

    Route::put('/edit/{id}', function (Request $request, $id) {

        $supplier = Supplier::findOrFail($id);

        $data = $request->validate([
            'nama_supplier' => 'required|string|max:255',
            'jenis_pasokan' => 'required|string|max:255',
            'alamat' => 'required|string',
            'no_telepon' => 'required|string|max:30',
        ]);

        $supplier->update($data);

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil diubah!');
    });

    Route::delete('/hapus/{id}', function ($id) {

        $supplier = Supplier::findOrFail($id);

        $supplier->delete();

        return redirect('/supplier')
            ->with('pesan', 'Data supplier berhasil dihapus!');
    });

    Route::resource('pegawai', PegawaiController::class)
        ->except(['show']);

    Route::get('/menu', [MenuController::class, 'index'])
        ->name('menu.index');

    Route::get('/menu/tambah', [MenuController::class, 'create'])
        ->name('menu.create');

    Route::post('/menu', [MenuController::class, 'store'])
        ->name('menu.store');

    Route::get('/menu/{id}/edit', [MenuController::class, 'edit'])
        ->name('menu.edit');

    Route::put('/menu/{id}', [MenuController::class, 'update'])
        ->name('menu.update');

    Route::delete('/menu/{id}', [MenuController::class, 'destroy'])
        ->name('menu.destroy');

    Route::get('/meja', [RestoranController::class, 'index'])
        ->name('meja.index');

    Route::get('/meja/tambah', [RestoranController::class, 'tambah'])
        ->name('meja.tambah');

    Route::post('/meja', [RestoranController::class, 'simpan'])
        ->name('meja.simpan');

    Route::get('/meja/{id}/edit', [RestoranController::class, 'edit'])
        ->whereNumber('id')
        ->name('meja.edit');

    Route::post('/meja/{id}', [RestoranController::class, 'update'])
        ->whereNumber('id')
        ->name('meja.update');

    Route::delete('/meja/{id}', [RestoranController::class, 'hapus'])
        ->whereNumber('id')
        ->name('meja.hapus');

    Route::get('/booking', [RestoranController::class, 'booking'])
        ->name('booking.index');

    Route::post('/booking', [RestoranController::class, 'simpanBooking'])
        ->name('booking.store');

    Route::post('/booking/batal', [RestoranController::class, 'batalBooking'])
        ->name('booking.batal');

});
Route::get('/api/menu', function () {
    return response()->json(\App\Models\Menu::all());
});

Route::get('/api/meja', function () {
    return \Illuminate\Support\Facades\DB::table('meja as m')
        ->join('area as a', 'm.id_area', '=', 'a.id_area')
        ->select('m.id_meja', 'm.nomor_meja', 'a.nama_area', 'm.kapasitas')
        ->orderBy('m.nomor_meja')
        ->get();
});

// Endpoint API publik
