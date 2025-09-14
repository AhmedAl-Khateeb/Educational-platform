<?php

namespace App\Http\Controllers\Web;

use App\Models\User;
use App\Models\SendNotification;
use App\Http\Controllers\Controller;
use App\Helpers\SendNotificationHelper;
use App\Http\Requests\Web\SendNotificationRequest;
use Illuminate\Support\Facades\Notification;
use App\Notifications\DBFireBaseNotification;
use Illuminate\Http\Request;

class SendNotificationController extends Controller
{

    public function __construct(public SendNotification $model) {}


    public function index()
    {
        $data = $this->model->paginate(10);

        return view('admin.pages.privateShare.index', compact('data'));
    }


    public function create(Request $request)
    {
        $search = $request->input('search');

        $users = User::where('section_id', 1)->where('grade_id', 1)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_page');

        $usersSecond = User::where('section_id', 2)->where('grade_id', 1)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_second_page');

        $usersThird = User::where('section_id', 3)->where('grade_id', 1)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_third_page');

        $usersFirstsecondary = User::where('section_id', 4)->where('grade_id', 2)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_firstsecondary_page');

        $usersSecondsecondary = User::where('section_id', 5)->where('grade_id', 2)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_secondsecondary_page');

        $usersThirdsecondary = User::where('section_id', 6)->where('grade_id', 2)
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            })
            ->paginate(5, ['*'], 'users_thirdsecondary_page');

        return view('admin.pages.privateShare.share', compact(
            'users',
            'usersSecond',
            'usersThird',
            'usersFirstsecondary',
            'usersSecondsecondary',
            'usersThirdsecondary'
        ));
    }


    public function store(SendNotificationRequest $request)
    {
        $validation = $request->validated();

        $data = [
            "title" => $request->title,
            "body" => $request->body,
            'image' => null,
        ];

        $this->model->create($validation);

        if ($request->has('users')) {
            $users = User::whereIn('id', $request->users)->get();

            Notification::send($users, new DBFireBaseNotification(
                $data['title'],
                $data['body'],
            ));

            return redirect()->route('Admin.send_notifications')
                ->with('Add', __('dashboard.Notification Created Successfully'));
        }
    }

    public function destroy($id)
    {
        $sendNotification = $this->model->findOrFail($id);
        $sendNotification->delete();

        return redirect()->route('Admin.send_notifications')
            ->with('delete', __('dashboard.Notification Deleted Successfully'));
    }
}
