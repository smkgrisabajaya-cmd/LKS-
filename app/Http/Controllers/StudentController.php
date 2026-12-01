<?php

namespace App\Http\Controllers;

use App\Models\SiswaModel;
use Illuminate\Http\Request;


class StudentController extends Controller
{
    public function index()
    {
        $allData = SiswaModel::all();

        return response()->json([
            'message'=>'All Data',
            'data'=>$allData
        ],200);
    }

    public function show($id){
        $showData=SiswaModel::findOrFail($id);

        return response()->json([
            'message'=>'successfully retrieved student details',
            'data'=>$showData
        ],200);
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'name' => 'required|max:255|string',
            'major' => 'required|max:255|string',
        ]);

        SiswaModel::create($credentials);

        return response()->json([
            'message' => 'Siswa Ditambahkan',
            'data' => [
                'name' => $credentials['name'],
                'major' =>$credentials['major'],
            ]
        ],201);
    }

    public function update(Request $request, $id)
    {
        $dataUser = SiswaModel::findOrFail($id);

        $updateData = $request->validate([
            'name' => 'required|max:255|string',
            'major' => 'required|max:255|string',
        ]);

        $dataUser->update([
            'name' => $updateData['name'],
            'major' => $updateData['major'],
        ]);

        return response()->json([
            'message' => 'Has Been Updated',
            'data' => $dataUser
        ],200);
    }

    public function destroy($id)
    {
        $dataUser=SiswaModel::findOrFail($id);

        $dataUser->delete();

        return response()->json([
            'message'=>'Has Been Deleted'
        ],200);
    }
}
