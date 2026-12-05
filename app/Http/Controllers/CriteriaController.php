<?php
namespace App\Http\Controllers;
use App\Models\Criteria; use Illuminate\Http\Request;
class CriteriaController extends Controller {
 public function index(){return view('criteria.index',['criteria'=>Criteria::orderBy('rank')->get()]);}
 public function updateOrder(Request $r){$r->validate(['order'=>'required|array|size:4','order.*'=>'required|exists:criteria,id']);foreach($r->order as $rank=>$id) Criteria::whereKey($id)->update(['rank'=>$rank+1]);return back()->with('ok','Urutan kriteria diperbarui.');}
}
