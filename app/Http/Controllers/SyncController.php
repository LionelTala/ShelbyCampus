<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SyncController extends Controller
{
    private array $modelMap = [
        'Course' => \App\Models\Course::class,
    ];
    public function receive(Request $request){

        if($request->header('X-Sync-Token') !== config('sync.secret_token') ){
            return response()->json(['error' => 'Unauthorized'],401);
        }
        $changes = $request->input('changes',[]);
        $syncedIds = [];
        $errors = [];
        return response()->json($changes);
            DB::beginTransaction();
            try{
                foreach($changes as $change){
                    try{
                        $this->applyChange($change);
                        $syncedIds[] = $change['id'];
                    }catch(\Exception $e){
                        $errors[] = [
                            'id' => $change['id'],
                            'error'=> $e->getMessage(),
                        ];
                    }
                }
                DB::commit();
            }catch(\Exception $e){
                DB::rollBack();
                return response()->json(['error' => $e->getMessage()],500);

            }
            return response()->json([
                'success' => true,
                'count' => count($syncedIds),
                'synced_ids' => $syncedIds,
                'errors' => $errors,
            ]);
    }

    private function applyChange(array $change):void{
        $modelClass = $this->modelMap[$change['model_type']] ?? null;

        if(!$modelClass){
            throw new \Exception("Modele Inconnu : {$change['modele_type']}");
        }

        $payload = json_decode($change['payload'],true) ;
        match ($change['action']){
            'create' => $modelClass::updateOrCreate(
                ['id' =>  $payload['id']],
                $payload
            ),
            'update' => $modelClass::where('id',$payload['id'])->update($payload),
            'delete' => $modelClass::where('id',$payload['id'])->delete,
        };
    }

}
