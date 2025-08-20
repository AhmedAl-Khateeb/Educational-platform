<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CommentRequest;
use App\Http\Resources\Api\CommentResource;
use App\Models\Comment;
use App\Services\Api\CommentService;
use App\Traits\HttpResponse;

class CommentController extends Controller
{
    use HttpResponse;

    public function __construct(private readonly CommentService $commentService) {}

    public function index($courseId = null)
    {
        $comments = $this->commentService->index($courseId);
        return $this->paginatedResponse($comments, CommentResource::class);
    }

    public function store(CommentRequest $request)
    {
        $data = $request->validated();
        $this->commentService->store($data);
        return $this->okResponse(message: translate_success_message('comment', 'created'),);
    }


    public function update(CommentRequest $request, Comment $comment)
    {
        // يتأكد ان الكومنت بتاع اليوزر نفسه
        if ($comment->user_id !== auth()->id()) {

            return $this->forbiddenResponse('You are not allowed to edit this comment');
        }
        $comment->update([
            'comment' => $request->validated()['comment'],
        ]);
        return $this->okResponse(
            message: translate_success_message('comment', 'updated')
        );
    }


    public function destroy($id)
    {
        $this->commentService->destroy($id);
        return $this->okResponse(message: translate_success_message('comment', 'deleted'));
    }
}
