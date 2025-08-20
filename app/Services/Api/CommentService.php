<?php

namespace App\Services\Api;

use App\Models\Comment;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Exception;
use Illuminate\Validation\ValidationException;

class CommentService
{


    public function index($courseId = null)
    {
        $query = Comment::with('user')->latest();

        if ($courseId) {
            $query->where('course_id', $courseId);
        }

        return $query->paginate(10);
    }



    public function store(array $data)
    {
        $course = Course::findOrFail($data['course_id']);

        if (!empty($data['parent_id'])) {
            $parent = Comment::where('course_id', $course->id)
                ->find($data['parent_id']);

            if (!$parent) {
                throw ValidationException::withMessages([
                    'parent_id' => __('Invalid parent comment'),
                ]);
            }
        }
        $comment = Comment::create([
            'user_id'   => Auth::id(),
            'course_id' => $course->id,
            'comment'   => $data['comment'],
            'parent_id' => $data['parent_id'] ?? null,
        ]);

        return $comment->load('user', 'replies.user', 'replies.replies.user');
    }



    public function update(Comment $comment, array $data)
    {
        $comment->update([
            'comment' => $data['comment'],
        ]);

        return $comment;
    }


    public function destroy($id)
    {
        $comment = Comment::where('user_id', Auth::id())->findOrFail($id);
        $comment->delete();
        return true;
    }
}
