<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {

        try {
            $categoria = Categoria::orderBy('created_at', 'desc');

            if ($request->has('nombre')) {
                $categoria->where('nombre', 'ilike', "%$request->nombre%");
            }
            if ($request->has('estado')) {
                $categoria->where('estado', $request->estado);
            }

            $categoriaP = $categoria->paginate(10);
            $paginate = [
                'perPage' => $categoriaP->perPage(),
                'currentPage' => $categoriaP->currentPage(),
                'lastPage' => $categoriaP->lastPage(),
            ];

            $categoriaMap = $categoriaP->map(function ($q) {
                return [
                    'id' => $q->id,
                    'nombre' => $q->nombre,
                    'estado' => $q->estado,
                ];
            });
            return $this->success('Lista de categorias', 200, $categoriaMap, $paginate);
        } catch (\Throwable $th) {
            return $this->error('Error al obtener las categorias');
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
            $categoria = Categoria::create($validated);
            DB::commit();

            return $this->success('Categoria creada correctamente', 200, $categoria);
        } catch (\Exception $e) {
            return $this->error('Error al crear la categoria');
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
    public function update(Request $request, $idCategoria)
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
            $validated = $validators->validated();

            DB::beginTransaction();
            $categoria = Categoria::updateOrCreate(['id' => $idCategoria], $validated);
            DB::commit();

            return $this->success('Categoria actualizada correctamente', 200, $validated);
        } catch (\Exception $e) {
            return $this->error('Error al actualizar la categoria '.$e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($idCategoria)
    {
        try {
            DB::beginTransaction();
                $categoria = Categoria::find($idCategoria);
                $categoria->estado = !$categoria->estado;
            DB::commit();
            $categoria->save();
            return $this->success('Cambiaste el estado de la categoria', 200, $categoria);
        } catch (\Exception $e) {
            return $this->error('Error al eliminar la categoria');
        }
    }
}

