<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AutoHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use OpenApi\Annotations as OA;

/**
 * @OA\Info(
 *      version="1.0.0",
 *      title="Auto Histories API",
 *      description="API for managing auto histories",
 * )
 */

/**
 * @OA\Tag(
 *     name="Autos",
 *     description="Operations related to autos"
 * )
 */

/**
 * @OA\Schema(
 *     schema="AutoHistoryRequest",
 *     @OA\Property(property="auto_id", type="integer", example=1),
 *     @OA\Property(property="date_order", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
 *     @OA\Property(property="type_order", type="string", example="Service"),
 *     @OA\Property(property="request_order", type="string", nullable=true, example="Oil change"),
 *     @OA\Property(property="completed_works", type="string", nullable=true, example="Replaced oil filter"),
 *     @OA\Property(property="recommended_works", type="string", nullable=true, example="Check brakes"),
 *     @OA\Property(property="cost", type="number", format="float", example=150.00),
 *     @OA\Property(property="file", type="string", nullable=true, example="https://example.com/file.pdf "),
 * )
 */

class AutoHistoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/auto-histories",
     *     summary="Get all auto histories",
     *     tags={"Auto Histories"},
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *      @OA\Property(property="auto_id", type="integer", example=1),
     *      @OA\Property(property="date_order", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="type_order", type="string", example="Service"),
     *      @OA\Property(property="request_order", type="string", nullable=true, example="Oil change"),
     *      @OA\Property(property="completed_works", type="string", nullable=true, example="Replaced oil filter"),
     *      @OA\Property(property="recommended_works", type="string", nullable=true, example="Check brakes"),
     *      @OA\Property(property="cost", type="number", format="float", example=150.00),
     *      @OA\Property(property="file", type="string", nullable=true, example="https://example.com/file.pdf "),
     *      @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *         ),
     *     ),
     * )
     */
    public function index()
    {
        $autoHistories = AutoHistory::all();
        return response()->json(['data' => $autoHistories], 200);
    }

    /**
     * @OA\Post(
     *     path="/api/auto-histories",
     *     summary="Create a new auto history",
     *     tags={"Auto Histories"},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/AutoHistoryRequest")
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Auto history created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *      @OA\Property(property="auto_id", type="integer", example=1),
     *      @OA\Property(property="date_order", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="type_order", type="string", example="Service"),
     *      @OA\Property(property="request_order", type="string", nullable=true, example="Oil change"),
     *      @OA\Property(property="completed_works", type="string", nullable=true, example="Replaced oil filter"),
     *      @OA\Property(property="recommended_works", type="string", nullable=true, example="Check brakes"),
     *      @OA\Property(property="cost", type="number", format="float", example=150.00),
     *      @OA\Property(property="file", type="string", nullable=true, example="https://example.com/file.pdf "),
     *      @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="errors", type="object"),
     *         ),
     *     ),
     * )
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'auto_id' => 'required|integer',
            'date_order' => 'required|date',
            'type_order' => 'required|string|max:255',
            'request_order' => 'nullable|string|max:255',
            'completed_works' => 'nullable|string',
            'recommended_works' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'file' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $autoHistory = AutoHistory::create($request->all());
        return response()->json(['data' => $autoHistory], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/auto-histories/{id}",
     *     summary="Get a single auto history by ID",
     *     tags={"Auto Histories"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Successful operation",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *      @OA\Property(property="auto_id", type="integer", example=1),
     *      @OA\Property(property="date_order", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="type_order", type="string", example="Service"),
     *      @OA\Property(property="request_order", type="string", nullable=true, example="Oil change"),
     *      @OA\Property(property="completed_works", type="string", nullable=true, example="Replaced oil filter"),
     *      @OA\Property(property="recommended_works", type="string", nullable=true, example="Check brakes"),
     *      @OA\Property(property="cost", type="number", format="float", example=150.00),
     *      @OA\Property(property="file", type="string", nullable=true, example="https://example.com/file.pdf "),
     *      @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Auto history not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Auto History not found"),
     *         ),
     *     ),
     * )
     */
    public function show(string $id)
    {
        $autoHistory = AutoHistory::find($id);
        if (!$autoHistory) {
            return response()->json(['message' => 'Auto History not found'], 404);
        }
        return response()->json(['data' => $autoHistory], 200);
    }

    /**
     * @OA\Put(
     *     path="/api/auto-histories/{id}",
     *     summary="Update an existing auto history",
     *     tags={"Auto Histories"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(ref="#/components/schemas/AutoHistoryRequest")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Auto history updated successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="id", type="integer", example=1),
     *      @OA\Property(property="auto_id", type="integer", example=1),
     *      @OA\Property(property="date_order", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="type_order", type="string", example="Service"),
     *      @OA\Property(property="request_order", type="string", nullable=true, example="Oil change"),
     *      @OA\Property(property="completed_works", type="string", nullable=true, example="Replaced oil filter"),
     *      @OA\Property(property="recommended_works", type="string", nullable=true, example="Check brakes"),
     *      @OA\Property(property="cost", type="number", format="float", example=150.00),
     *      @OA\Property(property="file", type="string", nullable=true, example="https://example.com/file.pdf "),
     *      @OA\Property(property="created_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *      @OA\Property(property="updated_at", type="string", format="date-time", example="2023-01-01T12:00:00Z"),
     *         )
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Auto history not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Auto History not found"),
     *         ),
     *     ),
     * )
     */
    public function update(Request $request, string $id)
    {
        $autoHistory = AutoHistory::find($id);
        if (!$autoHistory) {
            return response()->json(['message' => 'Auto History not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'auto_id' => 'nullable|integer',
            'date_order' => 'nullable|date',
            'type_order' => 'nullable|string|max:255',
            'request_order' => 'nullable|string|max:255',
            'completed_works' => 'nullable|string',
            'recommended_works' => 'nullable|string',
            'cost' => 'nullable|numeric',
            'file' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $autoHistory->update($request->all());
        return response()->json(['data' => $autoHistory], 200);
    }

    /**
     * @OA\Delete(
     *     path="/api/auto-histories/{id}",
     *     summary="Delete an auto history",
     *     tags={"Auto Histories"},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Auto history deleted successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Auto History deleted"),
     *         ),
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Auto history not found",
     *         @OA\JsonContent(
     *             @OA\Property(property="message", type="string", example="Auto History not found"),
     *         ),
     *     ),
     * )
     */
    public function destroy(string $id)
    {
        $autoHistory = AutoHistory::find($id);
        if (!$autoHistory) {
            return response()->json(['message' => 'Auto History not found'], 404);
        }
        $autoHistory->delete();
        return response()->json(['message' => 'Auto History deleted'], 200);
    }
}
