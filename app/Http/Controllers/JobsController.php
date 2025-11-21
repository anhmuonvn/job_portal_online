<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\JobType;
use App\Models\Job;

class JobsController extends Controller
{
    //
    public function index(Request $request)
    {
         $categories = Category::orderBy('name','asc')->where('status',1)->get();
        $jobTypes = JobType::orderBy('name','asc')->where('status',1)->get();
        $jobs=Job::where('status',1);
        if(!empty($request->keyword)) {
            $jobs = $jobs->where(function($query) use ($request) 
            {
                $query->orWhere('title','like','%'.$request->keyword.'%');
                $query->orWhere('keywords','like','%'.$request->keyword.'%');
            });
        }
        //tim kiem loacation
        if(!empty($request->location)) {
            $jobs = $jobs->where('location',$request->location) ;
            
        };
        if(!empty($request->category)) {
            $jobs = $jobs->where('category_id',$request->category) ;
            
        };
        if(!empty($request->jobType)) {
            //1,2,3
            $jobTypeArray = explode(',',$request->jobType);
            $jobs = $jobs->whereIn('job_type_id',$jobTypeArray) ;
            
        };
        if(!empty($request->experience)) {
            //1,2,3
            $jobs = $jobs->where('experience',$request->experience) ;
            
        };
        $jobs = $jobs->with(['jobType','category'])->orderBy('created_at','DESC')
        ->paginate(9);
        return view("front.jobs",[
            "categories"=> $categories,
            "jobTypes"=> $jobTypes,
            'jobs'=>$jobs
        ]);
    }
}
