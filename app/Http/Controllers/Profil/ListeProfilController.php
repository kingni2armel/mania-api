<?php

namespace App\Http\Controllers\Profil;

use Illuminate\Http\Request;
use App\Models\Profil;

class ListeProfilController
{
 /**
     * @OA\Get(
     *     path="/api/liste-profil",
     *     summary="Liste tous les profils",
     *     tags={"Profils"},
     *     @OA\Response(
     *         response=200,
     *         description="Succès",
     *         @OA\JsonContent(type="array", @OA\Items(ref="#/components/schemas/Profil"))
     *     )
     * )
     */

    public function listeProfil(){
        $listeProfil = Profil::all();
        return response()->json([
            'data'=>$listeProfil,
            'status'=>200,
         ]);
    }
}
