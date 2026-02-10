<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        try{
            $applications = Application::with('panelists:id,name')->get();
            return response()->json([
                'message' => 'Post is retrieved successful',
                'applications' => $applications,
            ],200);
        }catch(\Exception $e){
            return response()->json([
                'error' => $e->getMessage(),
            ],500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Post $post)
    {
        try {
            $request->validate([
                'position' => 'required',
                'resume' => 'required',
            ]);

            $loc = strtolower($post->location);

           if (str_contains($loc, 'remote')) {
                $locationScore = 3;
            } elseif (str_contains($loc, 'dar es salaam')) {
                $locationScore = 2;
            } else {
                $locationScore = 1;
            }


            $randomScore = rand(1, 10);
            $finalScore = $locationScore + $randomScore;

            $application = $post->applications()->create([
                'position' => $request->position,
                'resume' => $request->resume,
                'resume_score' => $randomScore,
                'final_score' => $finalScore,
            ]);

            return response()->json([
                'message' => 'Application saved successfully',
                'final_score' => $finalScore,
                'application' => $application,
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage()
            ], 500);
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(Application $application)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Application $application)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Application $application)
    {
        try {
            $request->validate([
                'status' => 'required|string',
            ]);

            $application->update([
                'status' => $request->status,
            ]);

            return response()->json([
                'message' => 'Status updated successfully',
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Application $application)
    {
        //
    }
    
    public function getAssignedPanelists(Application $application)
    {
        $panelists = $application->panelists()->get();

        return response()->json([
            'application_id' => $application->id,
            'panelists' => $panelists,
        ],);
    }

    public function assignPanelist(Request $request, Application $application)
    {
        DB::transaction(function() use ($application, $request){
            if($application->user->roles !== 'student'){
                throw new \Exception('Application is not belong to the studenyt');

            }

            $panelists = User::where('roles','panelist')
                            ->whereDoesntHave('panelistApplications', function ($query) use ($application) {
                                $query->where('application_id', $application->id);
                                })
                            ->inRandomOrder()
                            ->take(3)
                            ->get();

            if($panelists->count() < 3){
                throw new \Exception('Not enough panelist available');

            }

            foreach($panelists as $panelist){
                $application->panelists()->attach($panelist->id,[
                    'comments' => $request->comments ?? '',
                ]);
            }
        });
    }
}
