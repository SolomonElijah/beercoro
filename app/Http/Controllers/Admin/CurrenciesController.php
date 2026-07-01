<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Services\CurrencyService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
class CurrenciesController extends Controller {
    public function index() { return view('admin.currencies.index',['currencies'=>Currency::orderBy('code')->get()]); }
    public function store(Request $r) { $r->validate(['name'=>'required','code'=>'required|size:3|unique:currencies,code','symbol'=>'required','rate_to_usd'=>'required|numeric|min:0.000001','decimal_places'=>'required|integer']); Currency::create($r->only('name','code','symbol','rate_to_usd','decimal_places')); return back()->with('success','Currency added.'); }
    public function update(Request $r,Currency $currency) { $currency->update($r->only('name','symbol','rate_to_usd','decimal_places')); Cache::forget("currency_{$currency->code}"); return back()->with('success','Updated.'); }
    public function setDefault(Currency $currency,CurrencyService $svc) { $svc->setDefault($currency->code); return back()->with('success','Default set.'); }
    public function toggle(Currency $currency) { $currency->update(['is_active'=>!$currency->is_active]); Cache::forget("currency_{$currency->code}"); return back()->with('success','Status updated.'); }
    public function destroy(Currency $currency) { $currency->delete(); return back()->with('success','Removed.'); }
}
