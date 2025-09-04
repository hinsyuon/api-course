<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Resources\CourseResource;

class CourseController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/courses",
     *     tags={"Courses"},
     *     summary="Get list of courses",
     *     @OA\Parameter(
     *         name="scol",
     *         in="query",
     *         description="Sort column (id, course_name)",
     *         @OA\Schema(type="string", example="id")
     *     ),
     *     @OA\Parameter(
     *         name="sdir",
     *         in="query",
     *         description="Sort direction (asc, desc)",
     *         @OA\Schema(type="string", example="desc")
     *     ),
     *     @OA\Parameter(
     *         name="search",
     *         in="query",
     *         description="Search term",
     *         @OA\Schema(type="string", example="C++ OOP")
     *     ),
     *     @OA\Parameter(
     *         name="per_page",
     *         in="query",
     *         description="Number of items per page",
     *         @OA\Schema(type="integer", example=10)
     *     ),
     *     @OA\Parameter(
     *         name="page",
     *         in="query",
     *         description="Page number",
     *         @OA\Schema(type="integer", example=1)
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Get all courses successfully"
     *         )
     *     )
     * )    
     */
    public function index( Request $req)
    {
        $req->validate([
            'scol' => ['nullable', 'string', 'in:id,first_name'],
            'sdir' => ['nullable', 'string', 'in:asc,desc'],
            'search' => ['nullable', 'string', 'max:50'],
            'per_page' => ['nullable', 'integer', 'min:1'],
            'page' => ['nullable', 'integer', 'min:1']
        ]);

        // get course data & setup data default
        $scol = $req->filled('scol') ? $req->input('scol') : 'id';
        $sdir = $req->filled('sdir') ? $req->input('sdir') : 'desc';
        $perPage = $req->filled('per_page') ? intval($req->input('per_page')) : 10;
        $course = new Course();

        // add search option
        if ($req->filled('search')) {
            // get search
            $s = $req->input('search');

            // build search
            $course = $course->where(function ($q) use ($s) {
                $q->where('course_name', 'like', '%' . $s . '%')
                    ->orWhere('start_time', 'like', '%' . $s . '%')
                    ->orWhere('start_date', 'like', '%' . $s . '%')
                    ->orWhere('description', 'like', '%' . $s . '%');
            });
        }

        $temp = $course->with('schedule_day:id,name')
                       ->orderBy($scol, $sdir)
                       ->paginate($perPage, ['*']);

        // resposne back
        return $this->res_paginate($temp, 'Get all courses successfully', CourseResource::collection($temp));
    }

    /**
     * @OA\Delete(
     *     path="/api/courses/{id}",
     *     tags={"Courses"},
     *     summary="Delete a course",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Course deleted successfully"
     *     )
     * )    
     */
    public function destroy(Request $req, $id)
    {
        $req->merge(['id' => $id]);
        $req->validate([
            'id' => ['required', 'min:1', 'exists:courses,id']
        ]);

        $course = Course::where('id', $id)->first();
        $course->delete();

        return $this->res_success('Course deleted successfully');
    }
    /**
     * @OA\Post(
     *     path="/api/courses",
     *     tags={"Courses"},
     *     summary="Create a new course",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_name","schedule_day_id","start_time","end_time","start_date"},
     *             @OA\Property(property="course_name", type="string", example="C++ OOP"),
     *             @OA\Property(property="schedule_day_id", type="integer", example=1),
     *             @OA\Property(property="start_time", type="string", format="time", example="11:00"),
     *             @OA\Property(property="end_time", type="string", format="time", example="12:20"),
     *             @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2025-11-07"),
     *             @OA\Property(property="description", type="string", example="Learn the Advanced of C++")
     *         )
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Course created successfully"
     *     )
     * )    
     */
    public function store(Request $req)
    {
        $req->validate([
            'course_name' => ['required', 'string', 'max:250'],
            'schedule_day_id' => ['required', 'integer', 'min:1', 'exists:schedule_days,id'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after:start_date'],
            'description' => ['nullable', 'string', 'min:5', 'max:1000']
        ]);

        $course = new Course($req->only([
            'course_name', 'schedule_day_id', 'start_time', 'end_time', 'start_date', 'end_date', 'description'
        ]));

        $course->save();

        return $this->res_success('Course created successfully', $course);
    }
    /**
     * @OA\Put(
     *     path="/api/courses/{id}",
     *     tags={"Courses"},
     *     summary="Update an existing course",
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"course_name","schedule_day_id","start_time","end_time","start_date"},
     *             @OA\Property(property="course_name", type="string", example="HTML & CSS"),
     *             @OA\Property(property="schedule_day_id", type="integer", example=2),
     *             @OA\Property(property="start_time", type="string", format="time", example="13:50"),
     *             @OA\Property(property="end_time", type="string", format="time", example="15:20"),        
     *             @OA\Property(property="start_date", type="string", format="date", example="2025-09-01"),
     *             @OA\Property(property="end_date", type="string", format="date", example="2025-11-07"),
     *             @OA\Property(property="description", type="string", example="Learn the basics of HTML & CSS")
     *        )
     *    ),
     *    @OA\Response(
     *       response=200,
     *      description="Course updated successfully"
     *   )
     * )
     */
    public function update(Request $req, $id)
    {
        $req->merge(['id' => $id]);
        $req->validate([
            'id' => ['required', 'integer', 'min:1', 'exists:courses,id'],
            'course_name' => [ 'required', 'string', 'max:250'],
            'schedule_day_id' => [ 'required', 'integer', 'min:1', 'exists:schedule_days,id'],
            'start_time' => [ 'required', 'date_format:H:i'],
            'end_time' => [ 'required', 'date_format:H:i', 'after:start_time'],
            'start_date' => [ 'required', 'date_format:Y-m-d'],
            'end_date' => ['nullable', 'date_format:Y-m-d', 'after:start_date'],
            'description' => ['nullable', 'string', 'min:5', 'max:1000']
        ]);

        $course = new Course();
        // update data
        $data = $req->only([
            'course_name', 'schedule_day_id', 'start_time', 'end_time', 'start_date', 'end_date', 'description'
        ]);

        $course->where('id', $id)->update($data);

        return $this->res_success('Update course successfully', []);
    }
}
