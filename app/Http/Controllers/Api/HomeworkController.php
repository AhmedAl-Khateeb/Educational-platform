<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\HomeworkRequest;
use App\Http\Resources\Api\HomeworkResource;
use App\Services\Api\HomeworkService;
use App\Traits\HttpResponse;

class HomeworkController extends Controller
{
    use HttpResponse;
    protected $homeworkService;

    public function __construct(HomeworkService $homeworkService)
    {
        $this->homeworkService = $homeworkService;
    }

    public function index()
    {
        $homework = $this->homeworkService->index();
        return $this->paginatedResponse($homework, HomeworkResource::class);
    }

    public function store(HomeworkRequest $request)
    {
        $this->homeworkService->store($request->validated());
        return $this->okResponse(message: translate_success_message('homework', 'created'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $homework = $this->homeworkService->show($id, $user->id);
        return $this->successResponse(new HomeworkResource($homework));
    }

    public function update(HomeworkRequest $request, $id)
    {
        $this->homeworkService->update($request->validated(), $id);
        return $this->okResponse(message: translate_success_message('homework', 'updated'));
    }

    public function destroy($id)
    {
        return $this->homeworkService->destroy($id);
    }
}
