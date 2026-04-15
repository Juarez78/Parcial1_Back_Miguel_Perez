<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Proveedor;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class ProveedorController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $proveedor = Proveedor::orderBy('created_at','desc');
            if($request->has('nombre')){
                $proveedor->where('nombre','ilike',"%$request->nombre%");
            }
            if($request->has('estado')){
                $proveedor->where('estado',$request->estado);
            }
            $proveedor = $proveedor->paginate(10);
            $paginate=[
                'perPage'=>$proveedor->perPage(),
                'currentPage'=>$proveedor->currentPage(),
                'lastpage' => $proveedor->lastPage()
            ];
            $proveedorMap = $proveedor->map(function($q){
                return [
                    'id'=>$q->id,
                    'nombre'=>$q->nombre,
                    'telefono'=>$q->telefono,
                    'estado'=>$q->estado
                ];
            });
            return $this->success('Lista Proveedores',200, $proveedorMap, $paginate);
        } catch (\Throwable $th) {
            //throw $th;
            return $this->error('Error al obtener los proveedores');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validators = Validator::make($request->all(),[
                'nombre'=>'required|min:2|max:255|string',
                'telefono'=>'nullable|string|min:8|max:20',
                'estado'=>'nullable|boolean',
            ],[
                'nombre.required'=>'El nombre es requerido',
                'nombre.string'=>'El nombre debe de ser un texto',
                'nombre.min'=>'El nombre debe tener por lo menos dos caracteres',
                'nombre.max'=>'El nombre debe tener maximo 255 caracteres',

                'telefono.string'=>'El telefono debe de ser un texto',
                'telefono.min'=>'El telefono debe tener por lo menos 8 caracteres',
                'telefono.max'=>'El telefono debe tener maximo 20 caracteres',
                'estado.boolean'=>'El estado debe ser un valor booleano',
            ]);
            if($validators->fails()){
                return response()->json(['error'=>$validators->errors()->first()],500
                );
            }
            $validated = $validators->validated();
            DB::beginTransaction();
            $proveedor = Proveedor::create($validated);
            DB::commit();
            return $this->success('Proveedor creado correctamente',200, $proveedor);
        } catch (\Exception $e) {
            return $this->error('Error al crear el proveedor');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $idProveedor)
    {
        try {
            $validators = Validator::make($request->all(),[
                'nombre'=>'nullable|min:2|max:255|string',
                'telefono'=>'nullable|string|min:8|max:20',
                'estado'=>'nullable|boolean',
            ],[
                'nombre.string'=>'El nombre debe de ser un texto',
                'nombre.min'=>'El nombre debe tener por lo menos dos caracteres',
                'nombre.max'=>'El nombre debe tener maximo 255 caracteres',

                'telefono.string'=>'El telefono debe de ser un texto',
                'telefono.min'=>'El telefono debe tener por lo menos 8 caracteres',
                'telefono.max'=>'El telefono debe tener maximo 20 caracteres',
                'estado.boolean'=>'El estado debe ser un valor booleano',
            ]);
            if($validators->fails()){
                return response()->json(
                    ['error'=>$validators->errors()->first()],500
                );
            }
            $validated = $validators->validated();
            DB::beginTransaction();
            $proveedor = Proveedor::updateOrCreate(['id'=>$idProveedor], $validated);
            DB::commit();
            return $this->success('Proveedor actualizado correctamente',200, $validated);
        } catch (\Exception $e) {
            return $this->error('Error al actualizar el proveedor '.$e->getMessage());
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($idProveedor)
    {
        try {
            DB::beginTransaction();
                $proveedor = Proveedor::find($idProveedor);
                $proveedor->estado = !$proveedor->estado;
            DB::commit();
            $proveedor->save();
            return $this->success('Cambiaste el estado del proveedor', 200, $proveedor);
        } catch (\Throwable $th) {
            return $this->error('Error al eliminar la proveedor');
        }
    }
}
