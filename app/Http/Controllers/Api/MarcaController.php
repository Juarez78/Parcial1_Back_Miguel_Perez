<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Marca;
use App\Traits\ApiResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MarcaController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $marca = Marca::orderBy('created_at', 'desc');

            if ($request->has('nombre')) {
                $marca->where('nombre', 'ilike', "%$request->nombre%");
            }
            if ($request->has('estado')) {
                $marca->where('estado', $request->estado);
            }

            $marca = $marca->paginate(10);
            $paginate = [
                'perPage' => $marca->perPage(),
                'currentPage' => $marca->currentPage(),
                'lastPage' => $marca->lastPage(),
            ];

            $marcaMap = $marca->map(function ($q) {
                return [
                    'id' => $q->id,
                    'nombre' => $q->nombre,
                    'estado' => $q->estado,
                ];
            });
            return $this->success('Lista de marcas', 200, $marcaMap, $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error al obtener las marcas');
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validators = Validator::make($request->all(), [
                'nombre' => 'required|min:2|max:255|string',
                'estado' => 'nullable|boolean'
            ],[
                'nombre.required' => 'El nombre es requerido',
                'nombre.string' => 'El nombre debe ser una cadena de texto',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'nombre.max' => 'El nombre no debe exceder los 255 caracteres',
                'estado.boolean' => 'El estado debe ser un valor booleano'
            ]);

            if ($validators->fails()) {
                return response()->json([
                    'error' => $validators->errors()->first()], 500);
            }
            $validated = $validators->validated();

            DB::beginTransaction();
            $marca = Marca::create($validated);
            DB::commit();

            return $this->success('Marca creada correctamente', 200, $marca);
        } catch (\Exception $e) {
            return $this->error('Error al crear la marca');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $idMarca)
    {
        try {
            $validators = Validator::make($request->all(), [
                'nombre' => 'nullable|min:2|max:255|string',
                'estado' => 'nullable|boolean'
            ],[
                'nombre.string' => 'El nombre debe ser una cadena de texto',
                'nombre.min' => 'El nombre debe tener al menos 2 caracteres',
                'nombre.max' => 'El nombre no debe exceder los 255 caracteres',
                'estado.boolean' => 'El estado debe ser un valor booleano'
            ]);

            if ($validators->fails()) {
                return response()->json([
                    'error' => $validators->errors()->first()], 500);
            }
            $validated = $validators->validate();

            DB::beginTransaction();
            $marca = Marca::updateOrCreate(['id' => $idMarca], $validated);
            DB::commit();

            return $this->success('Marca actualizada correctamente', 200, $validated);
        } catch (\Exception $e) {
            return $this->error('Error al actualizar la marca '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($idMarca)
    {
        try {
            DB::beginTransaction();
                $marca = Marca::find($idMarca);
                $marca->estado = !$marca->estado;
            DB::commit();
            $marca->save();
            return $this->success('Marca eliminada correctamente', 200, $marca);
        } catch (\Throwable $th) {
            return $this->error('Error al eliminar la marca');
        }
    }
}
