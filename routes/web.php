<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClsController;
use App\Http\Controllers\DepoController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CinduController;
use App\Http\Controllers\FormCodeController;
use App\Http\Controllers\ItypeController;
use App\Http\Controllers\PgrupController;
use App\Http\Controllers\MsgrupController;
use App\Http\Controllers\SrenoController;
use App\Http\Controllers\BranchController;
use App\Http\Controllers\CusmasController;
use App\Http\Controllers\Cusmas;
use App\Http\Controllers\PromasController;
use App\Http\Controllers\MssgrupController;
use App\Http\Controllers\SsgrupController;
use App\Http\Controllers\TcorehController;
use App\Http\Controllers\SgrupController;
use App\Http\Controllers\StmasController;
use App\Http\Controllers\CusmasCabController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\OcController;
use App\Http\Controllers\TpoController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\BlawbController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\BbmController;
use App\Http\Controllers\BbkController;
use App\Http\Controllers\SmsController;
use App\Http\Controllers\BpbController;
use App\Http\Controllers\TaController;
use App\Http\Controllers\StockStatusController;
use App\Http\Controllers\OsrController;
use App\Http\Controllers\WoController;
use App\Http\Controllers\MstmasController;
use App\Http\Controllers\OcSbController;
use App\Http\Controllers\MktController;
use App\Http\Controllers\DoController;
use App\Http\Controllers\ScController;
use App\Http\Controllers\CnDpProjectController;
use App\Http\Controllers\CnRetailController;
use App\Http\Controllers\CnTeknikController;
use App\Http\Controllers\DpInvRelController;
use App\Http\Controllers\ProjectInvRelController;
use App\Http\Controllers\RetailInvRelController;
use App\Http\Controllers\InvoicePaymentController;
use App\Http\Controllers\WoffController;
use App\Http\Controllers\BukuPenjualanController;
use App\Http\Controllers\PaymentListController;
use App\Http\Controllers\ArWoffListController;
use App\Http\Controllers\AgingArByInvoiceController;
use App\Http\Controllers\CustTransHistoryController;
use App\Http\Controllers\DeliveryNoteController;
use App\Http\Controllers\MaintenanceContractController;
use App\Http\Controllers\ServiceInvoiceReleaseController;
use App\Http\Controllers\McInvoiceReleaseController;
use App\Http\Controllers\ReportOutstandingPOController;
use App\Http\Controllers\ReportOutstandingWOController;
use App\Http\Controllers\NationalStockPositionController;
use App\Http\Controllers\ClosePeriodController;
use App\Http\Controllers\GarantieCardReleaseController;
use App\Http\Controllers\ApPaymentController;
use App\Http\Controllers\ReportOutstandingApPaymentController;
use App\Http\Controllers\RolePermissionController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ==================== PUBLIC / GUEST ROUTES ====================
// Route::get('/', function () { return view('login/index'); });
Route::get('/', [LoginController::class, 'index'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'auth']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/cekUsername', [LoginController::class, 'cekUsername']);

// ==================== PROTECTED ERP ROUTES ====================
Route::middleware(['auth', 'menu.access'])->group(function () {

    Route::get('/dashboard', function () { return view('home'); })->name('dashboard');

    // API & Global Helper (Otomatis lolos karena tidak ada di tabel menus)
    Route::get('/api/products', [ProductController::class, 'getProducts'])->name('api.products');
    Route::get('/api/spareparts', [ProductController::class, 'getSpareparts'])->name('api.spareparts');
    Route::get('/api/mstmas', [MstmasController::class, 'getMstmas'])->name('api.mstmas');

    // User & Role Permission
    Route::get('/register', [LoginController::class, 'registerUser'])->name('register');
    Route::post('/register', [LoginController::class, 'insertUser'])->name('register.store');
    Route::post('/register/{id}', [LoginController::class, 'updateUser'])->name('register.update');
    Route::delete('/register/{id}', [LoginController::class, 'deleteUser'])->name('register.delete');

    Route::post('/roles-permissions/menu', [RolePermissionController::class, 'storeMenu'])->name('roles.menu.store');
    Route::get('/roles-permissions', [RolePermissionController::class, 'index'])->name('roles.index');
    Route::post('/roles-permissions/store', [RolePermissionController::class, 'store'])->name('roles.store');

    // Master Data
    // Route::get('/mssgrup',[MssgrupController::class,'index']);
    // Route::post('/mssgrup',[MssgrupController::class,'store']);
    // Route::delete('/mssgrup/{ssgrup_id}',[MssgrupController::class,'destroy']);

    Route::resource('/ssgrup', SsgrupController::class);
    Route::resource('/msgrup', SgrupController::class);
    Route::resource('/mpgrup', PgrupController::class);
    Route::resource('/mbrand', BrandController::class);
    Route::resource('/mitype', ItypeController::class);
    Route::resource('/mcls', ClsController::class);
    Route::resource('/msreno', SrenoController::class);
    Route::resource('/mcindu', CinduController::class);
    Route::resource('/mbranch', BranchController::class);

    // Form Code
    Route::get('/formc', [FormCodeController::class, 'index'])->name('formc.index');
    Route::get('/formc/create', [FormCodeController::class, 'create'])->name('formc.create');
    Route::post('/formc/store', [FormCodeController::class, 'store'])->name('formc.store');
    Route::get('/formc/detail/{id}', [FormCodeController::class, 'show'])->name('formc.show');
    Route::get('/formc/edit/{id}', [FormCodeController::class, 'edit'])->name('formc.edit');
    Route::put('/formc/update/{id}', [FormCodeController::class, 'update'])->name('formc.update');
    Route::delete('/formc/delete/{id}', [FormCodeController::class, 'destroy'])->name('formc.delete');

    // Product Master
    // Route::get('/mpromas',[PromasController::class,'index']);
    // Route::post('/mpromas',[PromasController::class,'store']);
    // Route::put('/mpromas/{mproma}',[PromasController::class,'update']);
    // Route::delete('/mpromas/{mproma}',[PromasController::class,'destroy']);
    Route::get('/mpromas/data', [PromasController::class, 'data'])->name('mpromas.data');
    Route::resource('/mpromas', PromasController::class);
    Route::get('/mpromas/detail/{opron}', [PromasController::class, 'show'])->name('mpromas.detail')->where('opron', '.*');
    Route::get('/mpromas/edit/{opron}', [PromasController::class, 'edit'])->name('mpromas.edit')->where('opron', '.*');
    Route::put('/mpromas/{opron}', [PromasController::class, 'update'])->name('mpromas.update')->where('opron', '.*');
    Route::delete('/mpromas/delete/{opron}', [PromasController::class, 'destroy'])->name('mpromas.delete')->where('opron', '.*');
    // Route::post('/mpromas/cekOpron',[PromasController::class,'cekOpron'])->middleware('auth');
    // Route::get('/mpromas/listJson',[PromasController::class,'listJson'])->middleware('auth');

    // Shipment Master
    Route::get('/mstmas/data', [StmasController::class, 'data'])->name('mstmas.data');
    Route::get('/mstmas/provinsii', [StmasController::class, 'provinsii']);
    Route::resource('/mstmas', StmasController::class);
    Route::get('/mstmas/detail/{braco}/{cusno}', [StmasController::class, 'show'])->name('mstmas.detail');
    Route::get('/mstmas/edit/{braco}/{cusno}', [StmasController::class, 'edit'])->name('mstmas.edit');
    Route::put('/mstmas/{braco}/{cusno}', [StmasController::class, 'update'])->name('mstmas.update');
    Route::delete('/mstmas/delete/{braco}/{cusno}', [StmasController::class, 'destroy'])->name('mstmas.delete');
    Route::get('/mstmas/kabkot/{id}', [StmasController::class, 'kabkot']);
    Route::get('/mstmas/getProvinsi/{id}', [StmasController::class, 'getProvinsi']);
    Route::get('/mstmas/getKabKot/{id}', [StmasController::class, 'getKabKot']);

    // Customer Master
    Route::get('/mcusmas/provinsi', [CusmasController::class, 'provinsi']);
    Route::get('/mcusmas/grup', [CusmasController::class, 'grup']);
    Route::get('/mcusmas/customer', [CusmasController::class, 'customer']);
    Route::get('/mcusmas/getDepo/{id}', [CusmasController::class, 'getDepo']);
    Route::get('/mcusmas/getSite/{id}', [CusmasController::class, 'getSite']);
    Route::get('/mcusmas/getMesin/{id}', [CusmasController::class, 'getMesin']);
    Route::get('/mcusmas/getKabKota', [Cusmas::class, 'getKabKota'])->name('cusmas.getKabKota');
    Route::resource('/mcusmas', CusmasController::class);
    Route::resource('/mcusmascab', CusmasCabController::class);

    Route::get('/cusmas/titleCusmas', [Cusmas::class, 'titleCusmas']);
    Route::get('/cusmas/cinduCusmas', [Cusmas::class, 'cinduCusmas']);
    Route::get('/cusmas/czoneCusmas', [Cusmas::class, 'czoneCusmas']);
    Route::get('/cusmas/careaCusmas', [Cusmas::class, 'careaCusmas']);
    Route::resource('/cusmas', Cusmas::class);
    Route::get('/cust/{id}/detail', [Cusmas::class, 'show'])->name('cusmas.detail');
    Route::get('/cust/{id}/edit', [Cusmas::class, 'edit'])->name('cusmas.edit');
    Route::put('/cust/{id}', [Cusmas::class, 'update'])->name('cusmas.update');
    Route::delete('/cust/{id}/delete', [Cusmas::class, 'destroy'])->name('cusmas.delete');

    // Depo & Order
    Route::get('/mdepo/branche', [DepoController::class, 'branche']);
    Route::resource('/mdepo', DepoController::class);
    Route::get('/mdepo/getBranch/{id}', [DepoController::class, 'getBranch']);
    Route::get('/order', [TcorehController::class, 'index']);

    // ROCE
    Route::get('/roce/clsOc', [OcController::class, 'clsOc']);
    Route::get('/roce/pgrupOc', [OcController::class, 'pgrupOc']);
    Route::get('/roce/renoOc', [OcController::class, 'renoOc']);
    Route::get('/roce/customerOc', [OcController::class, 'customerOc']);
    Route::resource('/roce', OcController::class);

    // Purchasing (PO, BL/AWB, Invoice)
    Route::get('/tpo', [TpoController::class, 'index'])->name('tpo.index');
    Route::get('/get-vendors-by-potype/{potype}', [TpoController::class, 'getVendorsByPotype']);
    Route::get('/get-currency-rate/{curco}', [TpoController::class, 'getCurrencyRate']);
    Route::get('/tpo/create', [TpoController::class, 'create'])->name('tpo.create');
    Route::post('/tpo/store', [TpoController::class, 'store'])->name('tpo.store');
    Route::get('/tpo/{id}/detail', [TpoController::class, 'show'])->name('tpo.detail');
    Route::get('/tpo/{id}/edit', [TpoController::class, 'edit'])->name('tpo.edit');
    Route::put('/tpo/{id}', [TpoController::class, 'update'])->name('tpo.update');
    Route::delete('/tpo/{id}/delete', [TpoController::class, 'destroy'])->name('tpo.delete');

    Route::get('/pdf/preview/{id}', [PdfController::class, 'preview'])->name('pdf.preview'); // sementara dinonaktifkan
    Route::get('/pdf/print/{pono}', [PdfController::class, 'print'])->name('pdf.print');
    Route::get('/pdf/previewPi/{id}', [PdfController::class, 'previewPi'])->name('pdf_pi.preview'); // sementara dinonaktifkan
    Route::get('/pdf/printPi/{pono}', [PdfController::class, 'printPi'])->name('pdf_pi.print');

    Route::get('/blawb', [BlawbController::class, 'index'])->name('blawb.index');
    Route::get('/blawb/create', [BlawbController::class, 'create'])->name('blawb.create');
    Route::post('/blawb/store', [BlawbController::class, 'store'])->name('blawb.store');
    Route::get('/blawb/{id}/detail', [BlawbController::class, 'show'])->name('blawb.detail');
    Route::get('/blawb/{id}/edit', [BlawbController::class, 'edit'])->name('blawb.edit');
    Route::put('/blawb/{id}', [BlawbController::class, 'update'])->name('blawb.update');
    Route::delete('/blawb/{id}/delete', [BlawbController::class, 'destroy'])->name('blawb.delete');

    Route::get('/invoice', [InvoiceController::class, 'index'])->name('invoice.index');
    Route::get('/invoice/create', [InvoiceController::class, 'create'])->name('invoice.create');
    Route::get('/get-rinum-by-supplier/{supno}', [InvoiceController::class, 'getRinumBySupplier']);
    Route::get('/get-po-by-supplier/{supno}', [InvoiceController::class, 'getPoBySupplier']);
    Route::get('/get-items-by-po/{pono}', [InvoiceController::class, 'getItemsByPo']);
    Route::post('/invoice/store', [InvoiceController::class, 'store'])->name('invoice.store');
    Route::get('/invoice/{id}/detail', [InvoiceController::class, 'show'])->name('invoice.detail');
    Route::get('/invoice/{id}/edit', [InvoiceController::class, 'edit'])->name('invoice.edit');
    Route::put('/invoice/{id}', [InvoiceController::class, 'update'])->name('invoice.update');
    Route::delete('/invoice/{id}/delete', [InvoiceController::class, 'destroy'])->name('invoice.delete');

    // BBM (Masuk)
    Route::get('/bbm', [BbmController::class, 'index'])->name('bbm.index');
    Route::get('/bbm/create', [BbmController::class, 'create'])->name('bbm.create');
    Route::get('/get-warco-bbm', [BbmController::class, 'getWarco'])->name('bbm.get-warco');
    Route::get('/generate-trano-bbm', [BbmController::class, 'generateTrano'])->name('generate-trano-bbm');
    Route::get('/get-invoice/{rinum}', [BbmController::class, 'getInvoice'])->name('bbm.getInvoice');
    Route::get('/get-barang/{invno}', [BbmController::class, 'getBarang'])->name('bbm.getBarang');
    Route::get('/get-supplier-items/{supno}', [BbmController::class, 'getSupplierItems']);
    Route::get('/get-locco/{warco}', [BbmController::class, 'getLocco'])->name('bbm.getLocco');
    Route::get('/get-po-list', [BbmController::class, 'getPoList'])->name('bbm.getPoList');
    Route::get('/get-po-supplier/{pono}', [BbmController::class, 'getPoSupplier'])->name('bbm.getPoSupplier');
    Route::get('/get-ra', [BbmController::class, 'getRa'])->name('get.ra');
    Route::get('/get-ta', [BbmController::class, 'getTa'])->name('get.ta');
    Route::get('/get-opron-ta', [BbmController::class, 'getOpronByTa'])->name('get.opron.by.ta');
    Route::get('/get-oc', [BbmController::class, 'getOc'])->name('get.oc');
    Route::get('/get-ob', [BbmController::class, 'getOb'])->name('get.ob');
    Route::get('/get-opron-by-ob', [BbmController::class, 'getOpronByOb'])->name('get.opron.by.ob');
    Route::get('/get-oa', [BbmController::class, 'getOa'])->name('get.oa');
    Route::get('/get-opron-by-oa', [BbmController::class, 'getOpronByOa'])->name('get.opron.by.oa');
    Route::get('/get-oe', [BbmController::class, 'getOe'])->name('get.oe');
    Route::get('/get-opron-by-oe', [BbmController::class, 'getOpronByOe'])->name('get.opron.by.oe');
    Route::get('/get-wo', [BbmController::class, 'getWo'])->name('get.wo');
    Route::get('/get-opron-by-wo', [BbmController::class, 'getOpronByWo'])->name('get.opron.by.wo');
    Route::get('/get-do-bbm-in', [BbmController::class, 'getDoIn'])->name('get.do.bbmIn');
    Route::get('/get-opron-by-do-bbm-in', [BbmController::class, 'getOpronByDoIn'])->name('get.opron.by.do.bbmIn');
    Route::get('/get-do-bbm-ic', [BbmController::class, 'getDoIc'])->name('get.do.bbmIc');
    Route::get('/get-opron-by-do-bbm-ic', [BbmController::class, 'getOpronByDoIc'])->name('get.opron.by.do.bbmIc');
    Route::post('/bbm/store', [BbmController::class, 'store'])->name('bbm.store');
    Route::get('/bbm/{id}/detail', [BbmController::class, 'show'])->name('bbm.detail');
    Route::get('/bbm/{id}/edit', [BbmController::class, 'edit'])->name('bbm.edit');
    Route::put('/bbm/{bbmid}', [BbmController::class, 'update'])->name('bbm.update');
    Route::delete('/bbm/{id}/delete', [BbmController::class, 'destroy'])->name('bbm.delete');
    Route::get('/bbm/previewBbm/{id}', [PdfController::class, 'previewBbm'])->name('bbm.previewBbm');
    Route::get('/bbm/printBbm/{id}', [PdfController::class, 'printBbm'])->name('bbm.printBbm');
    Route::get('/bbm/previewBbm2/{id}', [PdfController::class, 'previewBbm2'])->name('bbm.previewBbm2');
    Route::get('/bbm/printBbm2/{id}', [PdfController::class, 'printBbm2'])->name('bbm.printBbm2');

    // BBK (Keluar)
    Route::get('/bbk', [BbkController::class, 'index'])->name('bbk.index');
    Route::get('/bbk/create', [BbkController::class, 'create'])->name('bbk.create');
    Route::get('/get-warco-bbk', [BbkController::class, 'getWarco'])->name('bbk.get-warco');
    Route::get('/get-work-orders', [BbkController::class, 'getWorkOrders'])->name('bbk.get-wo');
    Route::get('/get-barang/{braco}/{warco}/{locco}', [BbkController::class, 'getBarangOF']); //get barang untuk OF
    Route::get('/get-stobl/{braco}/{warco}/{opron}', [BbkController::class, 'getStobl'])->where('opron', '.*');
    Route::get('/get-stobl-ob/{braco}/{warco}/{opron}', [BbkController::class, 'getStoblOb'])->where('opron', '.*');
    Route::post('/reduce-stock', [BbkController::class, 'reduceStock']); //mengurangi stok jika OF
    Route::post('/bbk/store', [BbkController::class, 'store'])->name('bbk.store');
    Route::get('/bbk/{id}/detail', [BbkController::class, 'show'])->name('bbk.detail');
    Route::get('/bbk/{id}/edit', [BbkController::class, 'edit'])->name('bbk.edit');
    Route::put('/bbk/{bbkid}', [BbkController::class, 'update'])->name('bbk.update');
    Route::delete('/bbk/{id}/delete', [BbkController::class, 'destroy'])->name('bbk.delete');
    Route::get('/bbk/previewBbk/{id}', [PdfController::class, 'previewBbk'])->name('bbk.previewBbk');
    Route::get('/bbk/printBbk/{id}', [PdfController::class, 'printBbk'])->name('bbk.printBbk');

    // Logistic Reports & BPB / TA / WO / DO
    Route::get('/sms/create', [SmsController::class, 'create'])->name('sms.create');
    Route::get('/stock/preview', [SmsController::class, 'preview'])->name('sms.preview');

    Route::get('/bpb', [BpbController::class, 'index'])->name('bpb.index');
    Route::get('/bpb/create', [BpbController::class, 'create'])->name('bpb.create');
    Route::get('/get-warco-detail/{code}', [BpbController::class, 'getWarcoDetail']);
    Route::post('/bpb/store', [BpbController::class, 'store'])->name('bpb.store');
    Route::get('/bpb/{id}/detail', [BpbController::class, 'show'])->name('bpb.detail');
    Route::get('/bpb/{id}/edit', [BpbController::class, 'edit'])->name('bpb.edit');
    Route::put('/bpb/{bpbid}', [BpbController::class, 'update'])->name('bpb.update');
    Route::delete('/bpb/{id}/delete', [BpbController::class, 'destroy'])->name('bpb.delete');
    Route::get('/bpb/previewBpb/{id}', [PdfController::class, 'previewBpb'])->name('bpb.previewBpb');
    Route::get('/bpb/printBpb/{id}', [PdfController::class, 'printBpb'])->name('bpb.printBpb');

    Route::get('/ta', [TaController::class, 'index'])->name('ta.index');
    Route::get('/ta/create', [TaController::class, 'create'])->name('ta.create');
    Route::post('/ta/store', [TaController::class, 'store'])->name('ta.store');
    Route::get('/generate-trano-ta', [TaController::class, 'generateTrano'])->name('generate-trano-ta');
    Route::get('/get-sa', [TaController::class, 'getSa'])->name('get-sa');
    Route::get('/get-barang-ra/{ra_id}', [TaController::class, 'getBarangByRA']);
    Route::get('/get-lotno/{ra_id}/{opron}', [TaController::class, 'getLotByRA'])->where('opron', '.*');
    Route::get('/ta/{id}/detail', [TaController::class, 'show'])->name('ta.detail');
    Route::get('/ta/{id}/edit', [TaController::class, 'edit'])->name('ta.edit');
    Route::get('/get-rqqty/{sano}/{opron}', [TaController::class, 'getRqqty']);
    Route::put('/ta/{id}', [TaController::class, 'update'])->name('ta.update');
    Route::delete('/ta/{id}/delete', [TaController::class, 'destroy'])->name('ta.delete');
    Route::get('/ta/previewTa/{id}', [PdfController::class, 'previewTa'])->name('ta.previewTa');
    Route::get('/ta/printTa/{id}', [PdfController::class, 'printTa'])->name('ta.printTa');

    Route::get('/stock-status', [StockStatusController::class, 'index'])->name('ss.index');
    Route::get('/stock-status/lot/{opron}', [StockStatusController::class, 'getLot'])->where('opron', '.*');

    Route::get('/outstanding-stock-requisition', [OsrController::class, 'index'])->name('osr.create');
    Route::get('/osr/print', [OsrController::class, 'print'])->name('osr.print');

    Route::get('/wo', [WoController::class, 'index'])->name('wo.index');
    Route::get('/wo/create', [WoController::class, 'create'])->name('wo.create');
    Route::get('/generate-wonum', [WoController::class, 'generateWonum'])->name('generate-wonum');
    Route::get('/get-ra-wo/{braco}', [WoController::class, 'getRa']);
    Route::get('/get-barang-ra-wo/{bpbid}', [WoController::class, 'getBarangByRA']);
    Route::post('/wo/store', [WoController::class, 'store'])->name('wo.store');
    Route::get('/wo/{id}/detail', [WoController::class, 'show'])->name('wo.detail');
    Route::get('/wo/{id}/edit', [WoController::class, 'edit'])->name('wo.edit');
    Route::put('/wo/{id}', [WoController::class, 'update'])->name('wo.update');
    Route::delete('/wo/{id}/delete', [WoController::class, 'destroy'])->name('wo.delete');
    Route::get('/wo/previewWo/{id}', [PdfController::class, 'previewWo'])->name('wo.previewWo');
    Route::get('/wo/printWo/{id}', [PdfController::class, 'printWo'])->name('wo.printWo');

    // Marketing (OC Retail & Project)
    Route::get('/oc', [OcController::class, 'index'])->name('oc.index');
    Route::get('/oc/create', [OcController::class, 'create'])->name('oc.create');
    Route::get('/generate-ocnum', [OcController::class, 'generateOcnum'])->name('generate-ocnum');
    Route::get('/get-currency-rate-oc/{curco}', [OcController::class, 'getCurrencyRate'])->name('get-currency-rate');
    Route::get('/get-sales-split/{sqtbr}', [OcController::class, 'getSalesSplit'])->name('get-sales-split');
    Route::get('/get-mstmas-delto', [OcController::class, 'getMstmasDelto'])->name('get-mstmas-delto');
    Route::get('/get-mstmas-detail', [OcController::class, 'getMstmasDetail'])->name('get-mstmas-detail');
    Route::post('/oc/store', [OcController::class, 'store'])->name('oc.store');
    Route::get('/oc/{id}/detail', [OcController::class, 'show'])->name('oc.detail');
    Route::get('/oc/{id}/edit', [OcController::class, 'edit'])->name('oc.edit');
    Route::put('/oc/{id}', [OcController::class, 'update'])->name('oc.update');
    Route::put('/oc/{id}/cancel', [OcController::class, 'cancel'])->name('oc.cancel');
    Route::delete('/oc/{id}/delete', [OcController::class, 'destroy'])->name('oc.delete');
    Route::get('/oc/previewOc/{id}', [PdfController::class, 'previewOc'])->name('oc.previewOc');
    Route::get('/oc/printOc/{id}', [PdfController::class, 'printOc'])->name('oc.printOc');

    Route::get('/oc-sb', [OcSbController::class, 'index'])->name('oc_sb.index');
    Route::get('/oc-sb/create', [OcSbController::class, 'create'])->name('oc_sb.create');
    Route::get('/get-sub-product', [OcSbController::class, 'getSubProduct'])->name('get-sub-product');
    Route::get('/get-sales-by-branch', [OcSbController::class, 'getSalesByBranch']);
    Route::post('/oc-sb/store', [OcSbController::class, 'store'])->name('oc_sb.store');
    Route::get('/oc-sb/{id}/detail', [OcSbController::class, 'show'])->name('oc_sb.detail');
    Route::get('/oc-sb/{id}/edit', [OcSbController::class, 'edit'])->name('oc_sb.edit');
    Route::get('/get-bom-by-oc', [OcSbController::class, 'getBomByOc'])->name('get-bom-by-oc');
    Route::put('/oc-sb/{id}', [OcSbController::class, 'update'])->name('oc_sb.update');
    Route::put('/oc-sb/{id}/cancel', [OcSbController::class, 'cancel'])->name('oc_sb.cancel');
    Route::delete('/oc-sb/{id}/delete', [OcSbController::class, 'destroy'])->name('oc_sb.delete');
    Route::get('/oc/previewOcSb/{id}', [PdfController::class, 'previewOcSb'])->name('oc_sb.previewOcSb');
    Route::get('/oc/printOcSb/{id}', [PdfController::class, 'printOcSb'])->name('oc_sb.printOcSb');

    Route::get('/mkt', [MktController::class, 'create'])->name('mkt.createMkt');
    Route::get('/mkt/preview', [MktController::class, 'previewMkt'])->name('mkt.previewMkt');
    Route::get('/mkt-ss', [MktController::class, 'createSs'])->name('mkt.createMktSs');
    Route::get('/mkt-ss/preview', [MktController::class, 'previewMktSs'])->name('mkt.previewMktSs');

    // DO & Stock Card
    Route::get('/do', [DoController::class, 'index'])->name('do.index');
    Route::get('/do/create', [DoController::class, 'create'])->name('do.create');
    Route::post('/do/store', [DoController::class, 'store'])->name('do.store');
    Route::get('/generate-trano-do', [DoController::class, 'generateTrano'])->name('generate-trano-do');
    Route::get('/get-shipto', [DoController::class, 'getShiptoByCusno'])->name('get-shipto-by-cusno');
    Route::get('/get-oc/do', [DoController::class, 'getOc'])->name('get-oc');
    Route::get('/get-barang-oc', [DoController::class, 'getBarangByOC'])->name('get-barang-oc');
    Route::get('/get-lot-oc', [DoController::class, 'getLotByOC'])->name('get-lot-oc');
    Route::get('/do/{id}/detail', [DoController::class, 'show'])->name('do.detail');
    Route::get('/do/{id}/edit', [DoController::class, 'edit'])->name('do.edit');
    Route::put('/do/{id}', [DoController::class, 'update'])->name('do.update');
    Route::delete('/do/{id}/delete', [DoController::class, 'destroy'])->name('do.delete');
    Route::get('/do/previewDo/{id}', [PdfController::class, 'previewDo'])->name('do.previewDo');
    Route::get('/do/printDo/{id}', [PdfController::class, 'printDo'])->name('do.printDo');

    Route::get('/sc/create', [ScController::class, 'create'])->name('sc.create');
    Route::get('/sc/preview', [ScController::class, 'preview'])->name('sc.preview');

    // F & A (CN, Invoice Release, Payment, Write Off, Reports)
    Route::get('/cn-dp-project/index', [CnDpProjectController::class, 'index'])->name('cn_dp_project.index');
    Route::get('/cn-dp-project/create', [CnDpProjectController::class, 'create'])->name('cn_dp_project.create');
    Route::get('/get-listic-cn-dp-project', [CnDpProjectController::class, 'getIC'])->name('get-listic-cn-dp-project');
    Route::get('/get-listsc-cn-dp-project', [CnDpProjectController::class, 'getSC'])->name('get-listsc-cn-dp-project');
    Route::get('/get-detail-sc-cn-dp-project', [CnDpProjectController::class, 'getDetailSc'])->name('get-detail-by-sc-cn-dp-project');
    Route::get('/check-invoice-cn-dp-project', [CnDpProjectController::class, 'checkInvoice'])->name('check-invoice-cn-dp-project');
    Route::post('/cn-dp-project/store', [CnDpProjectController::class, 'store'])->name('cn_dp_project.store');

    Route::get('/cn-retail/index', [CnRetailController::class, 'index'])->name('cn_retail.index');
    Route::get('/cn-retail/create', [CnRetailController::class, 'create'])->name('cn_retail.create');
    Route::get('/get-listic-cn-retail', [CnRetailController::class, 'getIC'])->name('get-listic-cn-retail');
    Route::get('/get-listsc-cn-retail', [CnRetailController::class, 'getSC'])->name('get-listsc-cn-retail');
    Route::get('/check-invoice-cn-retail', [CnRetailController::class, 'checkInvoice'])->name('check-invoice-cn-retail');
    Route::get('/get-detail-sc-cn-retail', [CnRetailController::class, 'getDetailSc'])->name('get-detail-by-sc-cn-retail');
    Route::post('/cn-retail/store', [CnRetailController::class, 'store'])->name('cn_retail.store');

    Route::get('/cn-teknik/index', [CnTeknikController::class, 'index'])->name('cn_teknik.index');
    Route::get('/cn-teknik/create', [CnTeknikController::class, 'create'])->name('cn_teknik.create');
    Route::get('/get-listsc-cn-teknik', [CnTeknikController::class, 'getSD'])->name('get-listsd-cn-teknik');
    Route::get('/get-detail-sd-cn-teknik', [CnTeknikController::class, 'getDetailSd'])->name('get-detail-by-sd-cn-teknik');
    Route::get('/check-invoice-cn-teknik', [CnTeknikController::class, 'checkInvoice'])->name('check-invoice-cn-teknik');
    Route::post('/cn-teknik/store', [CnTeknikController::class, 'store'])->name('cn_teknik.store');

    Route::get('/dp-inv-rel/index', [DpInvRelController::class, 'index'])->name('dp_inv_rel.index');
    Route::get('/dp-inv-rel/create', [DpInvRelController::class, 'create'])->name('dp_inv_rel.create');
    Route::get('/generate-invno-sc-dp', [DpInvRelController::class, 'generateInvno'])->name('generate-invno-sc-dp');
    Route::get('/get-oc/sc-sa', [DpInvRelController::class, 'getOcSa'])->name('get-oc-sa');
    Route::get('/get-main-address', [DpInvRelController::class, 'getMainAddress'])->name('get-main-address-dp');
    Route::get('/get-opron-by-oc-sa', [DpInvRelController::class, 'getOpronByOcSa'])->name('get-opron-by-oc-sa');
    Route::post('/dp-inv-rel/store', [DpInvRelController::class, 'store'])->name('dp_inv_rel.store');
    Route::put('/dp-inv-rel/release/{invid}', [DpInvRelController::class, 'release'])->name('dp_inv_rel.release');
    Route::get('/dp-inv-rel/preview/{invid}', [DpInvRelController::class, 'preview'])->name('dp_inv_rel.preview');
    Route::get('/dp-inv-rel/print/{invid}', [DpInvRelController::class, 'print'])->name('dp_inv_rel.print');

    Route::get('/project-inv-rel/index', [ProjectInvRelController::class, 'index'])->name('project_inv_rel.index');
    Route::get('/project-inv-rel/create', [ProjectInvRelController::class, 'create'])->name('project_inv_rel.create');
    Route::get('/generate-invno-sc-project', [ProjectInvRelController::class, 'generateInvno'])->name('generate-invno-sc-project');
    Route::get('/get-oc/sc-sb', [ProjectInvRelController::class, 'getOcSb'])->name('get-oc-sb');
    Route::get('/get-main-address', [ProjectInvRelController::class, 'getMainAddress'])->name('get-main-address-project');
    Route::get('/get-phase-by-oc', [ProjectInvRelController::class, 'getPhaseByOc'])->name('get-phase-by-oc');
    Route::get('/get-opron-by-oc-sb', [ProjectInvRelController::class, 'getOpronByOcSb'])->name('get-opron-by-oc-sb');
    Route::post('/project-inv-rel/store', [ProjectInvRelController::class, 'store'])->name('project_inv_rel.store');
    Route::put('/project-inv-rel/release/{invid}', [ProjectInvRelController::class, 'release'])->name('project_inv_rel.release');
    Route::get('/project-inv-rel/preview/{invid}', [ProjectInvRelController::class, 'preview'])->name('project_inv_rel.preview');
    Route::get('/project-inv-rel/print/{invid}', [ProjectInvRelController::class, 'print'])->name('project_inv_rel.print');

    Route::get('/retail-inv-rel/index', [RetailInvRelController::class, 'index'])->name('retail_inv_rel.index');
    Route::get('/retail-inv-rel/create', [RetailInvRelController::class, 'create'])->name('retail_inv_rel.create');
    Route::get('/generate-invno-sc-retail', [RetailInvRelController::class, 'generateInvno'])->name('generate-invno-sc-retail');
    Route::get('/get-oc/sc-do', [RetailInvRelController::class, 'getDo'])->name('get-do');
    Route::get('/get-main-address', [RetailInvRelController::class, 'getMainAddress'])->name('get-main-address-retail');
    Route::get('/get-opron-by-do-sa', [RetailInvRelController::class, 'getOpronByDoSa'])->name('get-opron-by-do-sa');
    Route::post('/retail-inv-rel/store', [RetailInvRelController::class, 'store'])->name('retail_inv_rel.store');
    Route::put('/retail-inv-rel/release/{invid}', [RetailInvRelController::class, 'release'])->name('retail_inv_rel.release');
    Route::get('/retail-inv-rel/preview/{invid}', [RetailInvRelController::class, 'preview'])->name('retail_inv_rel.preview');
    Route::get('/retail-inv-rel/print/{invid}', [RetailInvRelController::class, 'print'])->name('retail_inv_rel.print');

    Route::get('/invoice-payment/index', [InvoicePaymentController::class, 'index'])->name('invoice_payment.index');
    Route::get('/invoice-payment/create', [InvoicePaymentController::class, 'create'])->name('invoice_payment.create');
    Route::get('/generate-invoice-payment-no', [InvoicePaymentController::class, 'generateInvoicePaymentNo'])->name('generate-invoice-payment-no');
    Route::get('/get-invoice', [InvoicePaymentController::class, 'getInvoice'])->name('get-invoice');
    Route::post('/invoice-payment/store', [InvoicePaymentController::class, 'store'])->name('invoice_payment.store');
    Route::get('/invoice-payment/detail/{id}', [InvoicePaymentController::class, 'show'])->where('id', '.*')->name('invoice_payment.detail');
    Route::get('/invoice-payment/edit/{id}', [InvoicePaymentController::class, 'edit'])->where('id', '.*')->name('invoice_payment.edit');
    Route::put('/invoice-payment/update/{id}', [InvoicePaymentController::class, 'update'])->where('id', '.*')->name('invoice_payment.update');

    Route::get('/writeoff-ar/index', [WoffController::class, 'index'])->name('writeoff_ar.index');
    Route::get('/writeoff-ar/create', [WoffController::class, 'create'])->name('writeoff_ar.create');
    Route::get('/generate-writeoff-ar-no', [WoffController::class, 'generateWoffNo'])->name('generate-writeoff-ar-no');
    Route::get('/get-invoice-writeoff', [WoffController::class, 'getInvoice'])->name('get-invoice-writeoff');
    Route::post('/writeoff-ar/store', [WoffController::class, 'store'])->name('writeoff_ar.store');
    Route::get('/writeoff-ar/detail/{id}', [WoffController::class, 'show'])->name('writeoff_ar.detail');
    Route::get('/writeoff-ar/edit/{id}', [WoffController::class, 'edit'])->name('writeoff_ar.edit');
    Route::put('/writeoff-ar/update/{id}', [WoffController::class, 'update'])->name('writeoff_ar.update');

    Route::get('/payment-list/create', [PaymentListController::class, 'create'])->name('payment_list.create');
    Route::get('/payment-list/preview', [PaymentListController::class, 'previewPaymentList'])->name('payment_list.preview');

    Route::get('/buku-penjualan/create', [BukuPenjualanController::class, 'create'])->name('buku_penjualan.create');
    Route::get('/buku-penjualan/preview', [BukuPenjualanController::class, 'previewBukuPenjualan'])->name('buku_penjualan.preview');

    Route::get('/ar-woff-list/create', [ArWoffListController::class, 'create'])->name('ar_woff_list.create');
    Route::get('/ar-woff-list/preview', [ArWoffListController::class, 'previewArWoffList'])->name('ar_woff_list.preview');

    Route::get('/aging-ar-by-invoice/create', [AgingArByInvoiceController::class, 'create'])->name('aging_ar_by_invoice.create');
    Route::get('/aging-ar-by-invoice/customer', [AgingArByInvoiceController::class, 'getCustomer'])->name('aging_ar_by_invoice.customer');
    Route::get('/aging-ar-by-invoice/preview', [AgingArByInvoiceController::class, 'previewAgingArByInvoiceList'])->name('aging_ar_by_invoice.preview');

    Route::get('/cust-trans-history/create', [CustTransHistoryController::class, 'create'])->name('cust_trans_history.create');
    Route::get('/cust-trans-history/customer', [CustTransHistoryController::class, 'getCustomer'])->name('cust_trans_history.customer');
    Route::get('/cust-trans-history/preview', [CustTransHistoryController::class, 'previewCustTransHistory'])->name('cust_trans_history.preview');

    // Teknik (Delivery Note, Garantie Card Release, Maintenance Contract, Invoice Release)
    Route::get('/delivery-note/index', [DeliveryNoteController::class, 'index'])->name('delivery_note.index');
    Route::get('/delivery-note/create', [DeliveryNoteController::class, 'create'])->name('delivery_note.create');
    Route::post('/delivery-note/store', [DeliveryNoteController::class, 'store'])->name('delivery_note.store');
    Route::get('/get-bill-address-dn', [DeliveryNoteController::class, 'getBillAddress'])->name('get-bill-address-dn');
    Route::get('/get-currency-rate-dn', [DeliveryNoteController::class, 'getCrate'])->name('get-currency-rate-dn');
    Route::get('/get-lotno-dn', [DeliveryNoteController::class, 'getLotnoSparepart'])->name('get-lotno-dn');
    Route::get('/delivery-note/detail/{dnid}', [DeliveryNoteController::class, 'show'])->name('delivery_note.show');
    Route::get('/delivery-note/edit/{dnid}', [DeliveryNoteController::class, 'edit'])->name('delivery_note.edit');
    Route::put('/delivery-note/update/{dnid}', [DeliveryNoteController::class, 'update'])->name('delivery_note.update');
    Route::patch('/delivery-note/cancel/{dnid}', [DeliveryNoteController::class, 'cancel'])->name('delivery_note.cancel');
    Route::get('/delivery-note/preview/{id}', [DeliveryNoteController::class, 'preview'])->name('delivery_note.preview');
    Route::get('/delivery-note/print/{id}', [DeliveryNoteController::class, 'print'])->name('delivery_note.print');

    Route::get('/maintenance-contract/index', [MaintenanceContractController::class, 'index'])->name('maintenance_contract.index');
    Route::get('/maintenance-contract/create', [MaintenanceContractController::class, 'create'])->name('maintenance_contract.create');
    Route::get('/get-customer-address-mc', [MaintenanceContractController::class, 'getCustomerAddress'])->name('get-customer-address-mc');
    Route::post('/maintenance-contract/store', [MaintenanceContractController::class, 'store'])->name('maintenance_contract.store');
    Route::get('/maintenance-contract/detail/{mcid}', [MaintenanceContractController::class, 'show'])->where('mcid', '.*')->name('maintenance_contract.show');
    Route::get('/maintenance-contract/edit/{mcid}', [MaintenanceContractController::class, 'edit'])->where('mcid', '.*')->name('maintenance_contract.edit');
    Route::put('/maintenance-contract/update/{mcid}', [MaintenanceContractController::class, 'update'])->where('mcid', '.*')->name('maintenance_contract.update');
    Route::patch('/maintenance-contract/cancel/{mcid}', [MaintenanceContractController::class, 'cancel'])->where('mcid', '.*')->name('maintenance_contract.cancel');

    Route::get('/service-invoice-release/index', [ServiceInvoiceReleaseController::class, 'index'])->name('service_invoice_release.index');
    Route::get('/service-invoice-release/create', [ServiceInvoiceReleaseController::class, 'create'])->name('service_invoice_release.create');
    Route::get('/search-dn', [ServiceInvoiceReleaseController::class, 'searchDn'])->name('service_invoice_release.search-dn');
    Route::get('/get-dn/{dnid}', [ServiceInvoiceReleaseController::class, 'getDn'])->name('service_invoice_release.get-dn');
    Route::get('/get-dn-detail/{dnid}', [ServiceInvoiceReleaseController::class, 'getDnDetail'])->name('service_invoice_release.get-dn-detail');
    Route::post('/service-invoice-release/store', [ServiceInvoiceReleaseController::class, 'store'])->name('service_invoice_release.store');
    Route::get('/service-invoice-release/preview/{id}', [ServiceInvoiceReleaseController::class, 'preview'])->name('service_invoice_release.preview');
    Route::get('/service-invoice-release/print/{id}', [ServiceInvoiceReleaseController::class, 'print'])->name('service_invoice_release.print');

    Route::get('/mc-invoice-release/index', [McInvoiceReleaseController::class, 'index'])->name('mc_invoice_release.index');
    Route::get('/mc-invoice-release/create', [McInvoiceReleaseController::class, 'create'])->name('mc_invoice_release.create');
    Route::get('/generate-invno-mc-invoice-release', [McInvoiceReleaseController::class, 'generateInvno'])->name('mc_invoice_release.generate-invno');
    Route::get('/search-mc', [McInvoiceReleaseController::class, 'searchMc'])->name('mc_invoice_release.search-mc');
    Route::get('/get-mc/{mcid}', [McInvoiceReleaseController::class, 'getMc'])->where('mcid', '.*')->name('mc_invoice_release.get-mc');
    Route::get('/get-mc-product/{mcid}', [McInvoiceReleaseController::class, 'getMcProduct'])->where('mcid', '.*')->name('get-mc-product');
    Route::get('/get-mc-detail/{mcid}', [McInvoiceReleaseController::class, 'getMcDetail'])->where('mcid', '.*')->name('get-mc-detail');
    Route::post('/mc-invoice-release/store', [McInvoiceReleaseController::class, 'store'])->name('mc_invoice_release.store');
    Route::get('/mc-invoice-release/preview/{id}', [McInvoiceReleaseController::class, 'preview'])->name('mc_invoice_release.preview');
    Route::get('/mc-invoice-release/print/{id}', [McInvoiceReleaseController::class, 'print'])->name('mc_invoice_release.print');

    // Reports & Closing
    Route::get('/outstanding-po', [ReportOutstandingPOController::class, 'create'])->name('outstandingpo.create');
    Route::get('/outstanding-po/preview', [ReportOutstandingPOController::class, 'previewOutstandingPO'])->name('outstandingpo.preview');

    Route::get('/national-stock-position', [NationalStockPositionController::class, 'create'])->name('nsp.create');
    Route::get('/national-stock-position/preview', [NationalStockPositionController::class, 'preview'])->name('nsp.preview');

    Route::get('/outstanding-wo', [ReportOutstandingWOController::class, 'create'])->name('outstandingwo.create');
    Route::get('/outstanding-wo/preview', [ReportOutstandingWOController::class, 'preview'])->name('outstandingwo.preview');

    Route::get('/close-period', [ClosePeriodController::class, 'create'])->name('close_period.create');
    Route::post('/close-period-store', [ClosePeriodController::class, 'store'])->name('close_period.store');

    // Garantie Card Release (GR)
    Route::get('/garantie-card-release', [GarantieCardReleaseController::class, 'index'])->name('gr.index');
    Route::get('/garantie-card-release/create', [GarantieCardReleaseController::class, 'create'])->name('gr.create');
    Route::get('/gr/get-do', [GarantieCardReleaseController::class, 'getDo'])->name('gr.get-do');
    Route::get('/gr/get-do-detail/{id}', [GarantieCardReleaseController::class, 'getDetailDo'])->name('gr.get-detail-do');
    Route::post('/garantie-card-release/store', [GarantieCardReleaseController::class, 'store'])->name('gr.store');
    Route::get('/gr/{id}', [GarantieCardReleaseController::class, 'show'])->name('gr.show');
    Route::get('/garantie-card-release/detail/{id}', [GarantieCardReleaseController::class, 'detail'])->name('gr.detail');

    // AP Payment & Report Outstanding AP Payment
    Route::get('/ap-payment', [ApPaymentController::class, 'index'])->name('ap_payment.index');
    Route::get('/get-currency-rate-ap/{curco}', [ApPaymentController::class, 'getCurrencyRate'])->name('get-currency-rate-ap-payment');
    Route::get('/ap-payment/get-invoices/{supno}', [ApPaymentController::class, 'getInvoicesBySupplier'])->name('ap-payment.get-invoices');
    Route::get('/ap-payment/create', [ApPaymentController::class, 'create'])->name('ap_payment.create');
    Route::post('/ap-payment/store', [ApPaymentController::class, 'store'])->name('ap_payment.store');
    Route::get('/ap-payment/{id}/detail', [ApPaymentController::class, 'show'])->name('ap_payment.detail');
    Route::get('/ap-payment/{id}/edit', [ApPaymentController::class, 'edit'])->name('ap_payment.edit');
    Route::put('/ap-payment/{id}', [ApPaymentController::class, 'update'])->name('ap_payment.update');
    // Route::get('/ap-payment/previewAp/{id}', [ApPaymentController::class, 'previewAp'])->name('ap_payment.previewAp');
    // Route::get('/ap-payment/printAp/{id}', [ApPaymentController::class, 'printAp'])->name('ap_payment.printAp');
    // Route::put('/ap-payment/{id}/cancel', [ApPaymentController::class, 'cancel'])->name('ap_payment.cancel');
    // Route::delete('/ap-payment/{id}/delete', [ApPaymentController::class, 'destroy'])->name('ap_payment.delete');

    Route::get('/outstanding-ap-payment', [ReportOutstandingApPaymentController::class, 'index'])->name('outstanding_ap_payment.create');
    Route::get('/outstanding-ap-payment/preview', [ReportOutstandingApPaymentController::class, 'preview'])->name('outstanding_ap_payment.preview');
});
