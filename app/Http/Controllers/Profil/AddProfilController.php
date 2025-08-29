<?php

namespace App\Http\Controllers\Profil;

use Illuminate\Http\Request;
use App\Models\Profil;

class AddProfilController
{
    //

        /**
     * @OA\Post(
     *     path="/api/profils",
     *     summary="Créer un profil",
     *     tags={"Profils"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"nom","prenom","numero_telephone","email"},
     *             @OA\Property(property="nom", type="string"),
     *             @OA\Property(property="prenom", type="string"),
     *             @OA\Property(property="numero_telephone", type="string"),
     *             @OA\Property(property="adresse", type="string"),
     *             @OA\Property(property="email", type="string"),
     *             @OA\Property(property="photo_profil", type="string"),
     *             @OA\Property(property="bio", type="string")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Profil créé avec succès"
     *     )
     * )
     */
    public function AddProfil(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero_telephone' => 'required|string|max:20',
            'adresse' => 'nullable|string|max:255',
            'email' => 'required|email|unique:profils,email',
            'photo_profil' => 'nullable|string',
            'bio' => 'nullable|string'
        ]);

        $profil = Profil::create($data);
        return response()->json([
            'data'=>$profil,
            'status'=>200,
            'message'=>"profil ajouté avec success"
        ]
           
        );
    }

}
