<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserSettingsRequest;
use App\Http\Requests\UpdateUserSettingsRequest;
use App\Models\UserSettings;

class UserSettingsController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }

    public function store(StoreUserSettingsRequest $request)
    {

        if(auth()->user()->settings()->where('setting_id', $request->setting_id)->exists())
            {
                return $this->error('setting already exists');
            }

        $UserSettings = auth()->user()->settings()->create([
        'setting_id' => $request->setting_id,
        'value_id' => $request->value_id ?? null,
        'switch' => $request->switch ?? null,
    ]);
    return $this->success('user settings created successfully',  $UserSettings);
    }



    public function update(UpdateUserSettingsRequest $request, UserSettings $userSetting)
    {
        $userSetting->update([
            'switch' => $request->has('switch') ? (bool) $request->switch : null,
            'value_id' => $request->input('value_id'),
        ]);
        return $this->success('updated', $userSetting->fresh(['setting','value']));
    }


    public function destroy(UserSettings $user_setting)
    {
        $user_setting->delete();

        return $this->success('user settings deleted successfully');
    }

}
