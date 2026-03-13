<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\MochilaController;
use App\Http\Controllers\PrendasController;

Route::get('/', function () {
    return view('index');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
//acerca de nosotros
Route::get('/about', function () {
    return view('about');
})->name('about');
//--------------------------
//tienda----------------
Route::get('/shop', function () {
    return view('shop');
})->name('shop');
//-----------------------------------
//sobre nosotros
Route::get('/sobreno',function(){
    return view('sobreno');
})->name('sobreno');
//---------------------------------
//Producto
Route::get('/single-product', function () {
    return view('single-product');
})->name('single-product');
//----------------------------------
//carrito
Route::get('/cart', function () {
    return view('cart');
})->name('cart');
//------------------

//contacto
Route::get('/contact', function () {
    return view('contact');
})->name('contact');
//--------------------------------------
//LISTA DE DESEOS 
Route::get('/wishlist', function () {
    return view('wishlist');
})->name('wishlist');

//-----------
//Compra en linea
Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');
//-----------------------------------------------------------

// Blog
Route::get('/blog', function () {
    return view('blog');
})->name('blog');
//-----------------------------------------------------------
// Publicación única
Route::get('/single-post', function () {
    return view('single-post');
})->name('single-post');
//-----------------------------------------------------------

// Preguntas frecuentes
Route::get('/faqs', function () {
    return view('faqs');
})->name('faqs');
 
//-----------------------------------------------------------
Route::get('/productos', function(){
    return view('productos');
})->name('productos');
//---------------------------------------------------------------

//categorias
Route::get('/mochilas',[CategoryController::class,'mochilas'])->name('mochilas');
Route::get('/termos', [CategoryController::class, 'termos'])->name('termos');
Route::get('/bolsas', [CategoryController::class, 'bolsas'])->name('bolsas');
Route::get('/boligrafos', [CategoryController::class, 'boligrafos'])->name('boligrafos');
Route::get('/libretas', [CategoryController::class, 'libretas'])->name('libretas');
Route::get('/herramientas', [CategoryController::class, 'herramientas'])->name('herramientas');
Route::get('/hieleras', [CategoryController::class, 'hieleras'])->name('hieleras');
Route::get('/gorras', [CategoryController::class, 'gorras'])->name('gorras');
Route::get('/usb', [CategoryController::class, 'usb'])->name('usb');
Route::get('/cilindros', [CategoryController::class, 'cilindros'])->name('cilindros');
Route::get('/maletas', [CategoryController::class, 'maletas'])->name('maletas');
Route::get('/bocinas', [CategoryController::class, 'bocinas'])->name('bocinas');
Route::get('/Prendas', [CategoryController::class, 'Prendas'])->name('Prendas');
//-------------------------------------------------

//ofertas
Route::get('/oferta',function(){
    return view('oferta');
})->name('oferta');
//---------------------------------------------

//servicio
Route::get('/servicio', function(){
    return view('servicio');
})->name('servicio');
//---------------------------
//Promociones
Route::get('/promo',function(){
    
    return view('promo');
})->name('promo');
//----------------------------------------------------

//nuestros paquetes
Route::get('/paquetes',function(){
    return view('paquetes');
})->name('paquetes');
//-------------------------------------------------
//recomdaciones
Route::get('/recomedaciones',function(){
    return view('recomendaciones');
})->name('recomendaciones');
//--------------------------------
//funcion
Route::get('/funcion',function(){
    return view('funcion');
})->name('funcion');
//-------------------------------------------------------------

//pagos 
Route::get('/pagos',function(){
    return view('pagos');
})->name('pagos');
//-----------------------------------
//devolucion 
Route::get('/devolucion',function(){
    return view('devolucion');
})->name('devolucion');
//---------------------------------------------------
//otros problemas
Route::get('/otros',function(){
    return view('otros');
})->name('otros');
//--------------------------------------------------
//envio
Route::get('/envio',function(){
    return view('envio');
})->name('envio');

//registro y los login 

// vistas
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');

// acciones
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

// account

Route::get('/account', function () {
    return view('account');
})->name('account');

Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/register', [AuthController::class, 'register'])->name('register');
// personalizado
Route::get('/personalizado',function(){
    return view('personalizado');
})->name('personalizado');





Route::get('/mochilas', [MochilaController::class, 'index'])->name('mochilas');


Route::get('/nooyi', function () {
    return view('nooyi');
})->name('nooyi');

Route::get('/frome', function () {
    return view('frome');
})->name('frome');


Route::get('/termos/stanley', [CategoryController::class, 'stanley'])
    ->name('termos.stanley');
Route::get('/Prendas', [PrendasController::class, 'index'])->name('Prendas');

use App\Http\Controllers\TermosController;

Route::get('/termos', [TermosController::class, 'index'])->name('termos');
Route::get('/termos/stanley', [CategoryController::class, 'stanley'])
    ->name('termos.stanley');