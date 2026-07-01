<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\CryptoWallet;
use Illuminate\Http\Request;
class CryptoWalletsController extends Controller {
    public function index() { return view('admin.crypto.index',['wallets'=>CryptoWallet::orderBy('name')->get()]); }
    public function create() { return view('admin.crypto.form',['wallet'=>new CryptoWallet()]); }
    public function store(Request $r) { CryptoWallet::create($this->vld($r)); return redirect()->route('admin.crypto.index')->with('success','Wallet added.'); }
    public function edit(CryptoWallet $cryptoWallet) { return view('admin.crypto.form',['wallet'=>$cryptoWallet]); }
    public function update(Request $r,CryptoWallet $cryptoWallet) { $cryptoWallet->update($this->vld($r)); return redirect()->route('admin.crypto.index')->with('success','Wallet updated.'); }
    public function destroy(CryptoWallet $cryptoWallet) { $cryptoWallet->delete(); return back()->with('success','Deleted.'); }
    public function toggle(CryptoWallet $cryptoWallet) { $cryptoWallet->update(['is_active'=>!$cryptoWallet->is_active]); return back()->with('success','Status updated.'); }
    private function vld(Request $r): array { return $r->validate(['name'=>'required|string','symbol'=>'required|string|max:20','network'=>'nullable|string','wallet_address'=>'required|string','logo'=>'nullable|string','is_active'=>'nullable|boolean','for_deposit'=>'nullable|boolean','for_withdrawal'=>'nullable|boolean','instructions'=>'nullable|string']); }
}
