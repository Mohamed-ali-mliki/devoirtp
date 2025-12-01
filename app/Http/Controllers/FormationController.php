<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class FormationController extends Controller
{
    public function index()
    {
        // جلب جميع المستخدمين الذين لديهم formations
        $formations = User::select('username', 'titre_formation', 'contenu_formation')->get();
        return view('formations.index', compact('formations'));
    }
}
