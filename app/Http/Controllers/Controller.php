<?php

namespace App\Http\Controllers;

/**
 * @OA\Info(
 *     title="ANT Technology Training School",
 *     version="1.0.0"
 * )
 * @OA\Tag(
 *      name="Courses",
 *      description="All endpoints related to courses"
 * )
 **/

abstract class Controller
{
    protected function res_success($message = '', $data = null)
    {
        return response()->json([
            'result' => true,
            'message' => $message,
            'data' => $data
        ]);
    }

    protected function res_paginate($page, $message = '', $data = null)
    {
        return response()->json([
            'result' => true,
            'message' => $message,
            'data' => $data,
            'paginate' => [
                'has_pages' => $page->hasPages(),
                'has_more_pages' => $page->hasMorePages(),
                'total' => $page->total(),
                'total_page' => $page->lastPage(),
                'current_page' => $page->currentPage(),
            ]
        ]);
    }
}
