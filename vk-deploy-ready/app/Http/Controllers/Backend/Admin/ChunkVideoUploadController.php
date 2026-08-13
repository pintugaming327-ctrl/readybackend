<?php

namespace App\Http\Controllers\Backend\Admin;

use Illuminate\Support\Facades\Storage;
use App\Models\Auth\User;
use App\Models\Media;
use App\Models\Ministry;
use App\Models\Departments; 
use App\Models\SubCategories;
use App\Models\CourseMinistry;
use App\Models\CourseDepartment;
use DB;
use function foo\func;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCoursesRequest;
use App\Http\Requests\Admin\UpdateCoursesRequest;
use App\Http\Controllers\Traits\FileUploadTrait;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Designations;
use Carbon\Carbon;

class ChunkVideoUploadController extends Controller
{
    public function uploadVideoChunk(Request $request)
    {

        // Start Delete Previous Temp Upload video
        $folderPath = public_path() . '/video_chunks/';
        // Get a list of all files in the folder
        $files = File::files($folderPath);
        // Calculate the date two days ago
        $twoDaysAgo = Carbon::now()->subDays(2);
        // Loop through each file and delete if it's older than two days
        foreach ($files as $file) {
            $fileLastModified = Carbon::createFromTimestamp(File::lastModified($file));
            if ($fileLastModified->lte($twoDaysAgo)) {
                File::delete($file);
                echo 'File deleted: ' . $file . '<br>';
            }
        }
        // End Delete Previous Temp Upload video

        $chunkIndex = $request->input('chunkIndex');
        $totalChunks = $request->input('totalChunks');
        $file = $request->file('file');
        $fileSize = $request->input('fileSize');
        $videoName = $request->input('videoname');
        $videofileName = preg_replace("/\.[^.]+$/", "", $videoName);
        $videoName = time() . '-' . $videoName;
        $fileName = $videofileName.'_' . $chunkIndex . '.part';
        $path = public_path() . '/video_chunks/';
        $file->move($path, $fileName);
        $get_videoName = '';
        if ($chunkIndex == $totalChunks - 1) {
            // If it's the last chunk, combine the chunks
            $combinedPath = $this->combineChunks($totalChunks, $videoName, $videofileName);
            $get_videoName = $combinedPath['videoName'];
        }
        return response()->json(['success' => true,'get_videoName' => $get_videoName,'get_fileSize' => $fileSize]);
    }


    private function combineChunks($totalChunks, $videoName, $videofileName)
    {
        $combinedPath = public_path('storage/uploads/'.$videoName);

        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkPath = public_path('video_chunks/'.$videofileName.'_' . $i . '.part');
            $chunkContent = file_get_contents($chunkPath);
            file_put_contents($combinedPath, $chunkContent, FILE_APPEND);
        }
        $this->deleteChunkFiles($totalChunks, $videofileName);
        return ['combinedPath' => $combinedPath, 'videoName'=> $videoName];
    }

    private function deleteChunkFiles($totalChunks, $videofileName)
    {
        for ($i = 0; $i < $totalChunks; $i++) {
            $chunkPath = public_path('video_chunks/'.$videofileName.'_' . $i . '.part');   
            // Delete the chunk file
            if (file_exists($chunkPath)) {
                unlink($chunkPath);
            }
        }
    }
}
