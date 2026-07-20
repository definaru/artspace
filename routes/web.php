<?php
use App\Livewire\HomePage;
use App\Livewire\AboutPage;
use App\Livewire\ContactPage;
use App\Livewire\CatalogPage;
use App\Livewire\EventsPage;
use App\Livewire\OrderPage;
use App\Livewire\Event;
use App\Livewire\Ticket;
use App\Livewire\FAQPage;
use App\Livewire\DocPage;
use App\Livewire\DocumentList;
use App\Livewire\PriceList;
use App\Livewire\CompanyPage;
use App\Http\Controllers\OrderPayController;
// use App\Http\Controllers\ApiController;
use Illuminate\Support\Facades\Route;



Route::get('/', HomePage::class)->name('home');
Route::get('/about', AboutPage::class)->name('about');
Route::get('/contacts', ContactPage::class)->name('contact');
Route::get('/catalog/{href?}', CatalogPage::class)->name('catalog');
Route::get('/events', EventsPage::class)->name('events');
Route::get('/event/{uuid}', Event::class)->name('event');
Route::get('/ticket/{uuid}', Ticket::class)->name('ticket');
Route::get('/faq', FAQPage::class)->name('faq');
Route::get('/docs/{href?}', DocPage::class)->name('doc');
Route::get('/documents', DocumentList::class)->name('documents');
Route::get('/order/{uuid?}', OrderPage::class)->name('order');
Route::post('/buy/order', [OrderPayController::class, 'handle'])->name('pay');
Route::get('/pricelist', PriceList::class)->name('pricelist');
Route::get('/company', CompanyPage::class)->name('company');

// Route::get('/api', [ApiController::class, 'getProduct'])->name('api');