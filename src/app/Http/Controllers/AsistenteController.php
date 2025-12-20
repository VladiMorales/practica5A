<?php

namespace App\Http\Controllers;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AsistenteController extends Controller
{    
    public function index()
    {
        //
        $asistentes = Asistente::all();

        $respuesta = [
            'asistentes' => $asistentes,
            'status'     => 200
        ];

        return response()->json($respuesta);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {        
        
        $validator = Validator::make($request->all() , [
            'nombre' => 'required',
            'email'  => 'required',
            'telefono' => 'required',
            'evento_id' => 'required'
        ]);

        if ($validator->fails())
        {
            $respuesta = [
                'message' => 'Datos Faltantes',
                'status'  => 400
            ];

            return response()->json($respuesta, 400);
        }

        $evento = Evento::find($request->evento_id);
        
        if(!$evento){
            $respuesta = [
                'message' => 'El ID del evento no existe',
                'status'  => 404
            ];

            return response()->json($respuesta, 400);
        }

        $asistente = Asistente::create([
            'nombre' => $request->nombre,
            'email'  => $request->email,
            'telefono' => $request->telefono,
            'evento_id' => $request->evento_id
        ]);

        if(!$asistente){
            $respuesta = [
                'message' => 'Error al crear al asistente',
                'status'  => 500
            ];

            return response()->json($respuesta, 500);
        }

        $respuesta = [
            'asistente' => $asistente,
            'status'    => 201
        ];

        return response()->json($respuesta, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        //
        $asistente = Asistente::find($id);

        if(!$asistente){
            $respuesta = [
                'message' => 'Asistente no encontrado',
                'status'  => 404, //No encontrado
            ];

            return response()->json($respuesta, 404);
        }

        $respuesta = [
            'ponente' => $asistente,
            'status' =>200, 
        ];
        return response()->json($respuesta, 200);
    }

    
    public function update(Request $request, $id)
    {
        $asistente = Asistente::find($id);

        if(!$asistente)
        {
            $respuesta = [
                'message'  => 'Asistente no encontrado',
                'status'   => 404
            ];

            return response()->json($respuesta, 404);
        }

        $validator = Validator::make($request->all() , [
            'nombre' => 'required',
            'email'  => 'required',
            'telefono' => 'required',
            'evento_id' => 'required'
        ]);

        if ($validator->fails())
        {
            $respuesta = [
                'message' => 'Datos Faltantes',
                'status'  => 400
            ];

            return response()->json($respuesta, 400);
        }
        $asistente->nombre = $request->nombre;
        $asistente->email = $request->email;
        $asistente->telefono = $request->telefono;
        $asistente->evento_id = $request->evento_id;
        $asistente->save();

        $respuesta = [
            'ponente' => $asistente,
            'status' => 200, //OK
        ];
        return response()->json($respuesta, 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $asistente = Asistente::find($id);

        if(!$asistente){
            $respuesta = [
                'message' => 'Asistente no encontrado',
                'status'  => 404, //No encontrado
            ];

            return response()->json($respuesta, 404);
        }

        $asistente->delete();

        $respuesta = [
            'message' => 'Asistente eliminado',
            'status'  => 200, //200
        ];
        return response()->json($respuesta, 200);
    }
}
