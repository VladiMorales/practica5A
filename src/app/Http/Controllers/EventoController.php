<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Illuminate\Http\Request;
//use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;


class EventoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $eventos = Evento::all();

        $respuesta = [
            'eventos' => $eventos,
            'status'  => 200,
        ];

        return response()->json($respuesta);
    }

    public function store(Request $request)
    {
        //Validar que la peticion contenga todos los datos
        $validator = Validator::make($request->all(), [
            'titulo' => 'required',
            'descripcion' => 'required',
            'fecha_inicio' => 'required|date',
            'fecha_fin' => 'required|date',
            'ubicacion' => 'required',
        ]);

        //Si la peticion no contiene todos los datos, error
        if($validator->fails()) {
            $respuesta = [
                'message' => 'Datos Faltantes',
                'status' => 400, //Petición Inválida
            ];
            return response()->json($respuesta, 400);
        }

        //Crea un evento con los datos de la peticion
        $evento = Evento::create([
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'fecha_inicio' => $request->fecha_inicio,
            'fecha_fin' => $request->fecha_fin,
            'ubicacion' => $request->ubicacion,
        ]);

        //Si el recurso no se pudo crear, retorna mensaje de error
        if(!$evento) {
            $respuesta = [
                'message' => 'Error al crear Evento',
                'status' => 500, //Error interno del servidor
            ];
        }

        $respuesta = [
            'evento' => $evento,
            'status' => 201,
        ];

        return response()->json($respuesta, 201);
    }

    public function show($id)
    {
        //
        $evento = Evento::find($id);

        if(!$evento){
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status'  => 404, //No encontrado
            ];

            return response()->json($respuesta, 404);
        }

        $respuesta = [
            'evento' => $evento,
            'status' =>200, 
        ];
        return response()->json($respuesta, 200);
    }

    public function update(Request $request, $id)
    {
        
        //Recuperar el recurso especificado
        $evento = Evento::find($id);

        //Si no esta, Error
        if(!$evento){
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status'  => 404, //No encontrado
            ];
            return response()->json($respuesta, 404);
        }

        

        //Validar que los datos de la peticion vengan completos
        $validator = Validator::make($request->all(), [
            'titulo' => 'required',
            'descripcion' => 'required',
            'fecha_inicio' => 'required',
            'fecha_fin' => 'required',
            'ubicacion' => 'required'
        ]);

        //Si la peticion no contiene, Error
        if($validator->fails()) {
            $respuesta = [
                'message' => 'Datos faltantes',
                'status' => 400, //Petición inválida
            ];
            return response()->json($respuesta, 400);            
        }

        //Actualizar registro en BD
        $evento->titulo = $request->titulo;
        $evento->descripcion = $request->descripcion;
        $evento->fecha_inicio = $request->fecha_inicio;
        $evento->fecha_fin = $request->fecha_fin;
        $evento->ubicacion = $request->ubicacion;
        $evento->save();

        // Retorna el recurso actualizado
        $respuesta = [
            'evento' => $evento,
            'status' => 200, //OK
        ];
        return response()->json($respuesta);        
    }

    public function destroy($id)
    {
        //
        $evento = Evento::find($id);

        //Si el recurso no se pudo recuperar
        if (!$evento) {
            $respuesta = [
                'message' => 'Evento no encontrado',
                'status' => 404, //No encontrad
            ];

            return response()->json($respuesta, 404);
        }

        //Eliminar el recurso especificado
        $evento->delete();

        //Respuesta exito
        $respuesta = [
            'message' => 'Evento eliminado',
            'status'  => 200, //200
        ];
        return response()->json($respuesta);
    }
}
