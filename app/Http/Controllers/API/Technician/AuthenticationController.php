<?php

namespace App\Http\Controllers\API\Technician;

use App\Http\Controllers\Controller;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationMessages;
use App\Http\Requests\ValidationRules;
use App\Http\Resources\ErrorResource;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use App\Models\User;
use Auth;
use Hash;
use Illuminate\Http\Request;
use Laravel\Passport\Token;
use stdClass;
use URL;

class AuthenticationController extends Controller
{
    protected $rules;
    protected $validationMessages;

    public function __construct(ValidationRules $rules, ValidationMessages $validationMessages)
    {
        $this->rules = $rules;
        $this->validationMessages = $validationMessages;
    }

    public function noTokenFound()
    {
        $response = new stdClass();
        $response->status_code = "401";
        $response->message = "Unauthorized";
        $response->error = "user access token is required";
        $response->data = "";
        return response()->json($response, $response->status_code);
    }

    public function apiJsonResponse($code, $message, $data, $error)
    {
        $response = new stdClass();
        $response->status_code = $code;
        $response->message = $message;
        $response->error = $error;
        $response->data = $data;
        return response()->json($response, $response->status_code);
    }

    public function apiJsonResponseError($code, $message, $data, $error)
    {
        $response = new stdClass();
        $response->status_code = $code;
        $response->message = $message;
        $response->errors = $error;
        $response->data = $data;
        return response()->json($response, $response->status_code);
    }

    public function login(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->technicianLogInValidationRules(), $this->validationMessages->technicianLogInValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $user = User::where('email', $request->email)->first();
            if (!$user) {
                return $this->apiJsonResponse(400, "Invalid Email", '', '');
            }
            if (Hash::check($request->password, $user->password)) {
                if (isset($request->fcm_token)) {
                    $user->fcm_token = $request->fcm_token;
                    $user->save();
                }
                $data = new stdClass();
                $data->bearer_token = $user->createToken('TechnicianLoginAuth')->accessToken;
                $data->user_id = $user->id;
                $data->created_at = $user->created_at;
                return $this->apiJsonResponseError(200, "Successfully Login", $data, '');
            }
            return $this->apiJsonResponse(400, "wrong password", '', '');
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function profile(Request $request)
    {
        try {
            $user = User::where('id', $request->user()->id)->first();
            if($user->image) {
                $user->image = URL::asset($request->user()->image);
            }
            return $this->apiJsonResponseError(200, "Success", $user, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function updateProfile(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->updateProfileValidationRules(), $this->validationMessages->updateProfileValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $user = User::where('email', $request->email)->whereNot('id', $request->user()->id)->first();
            if ($user) {
                return $this->apiJsonResponse(400, "Email already exist", '', "");
            }
            $user = User::where('id', $request->user()->id)->first();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;
            $user->address = $request->address;
            if ($request->image) {
                $base64image = $request->input('image');
                if ($base64image) {
                    $base64image = preg_replace('#^data:image/[^;]+;base64,#', '', $base64image);
                    $imageData = base64_decode($base64image);
                    if ($imageData !== false) {
                        $filename = uniqid() . '.jpg';
                        $savePath = public_path('assets/media/user-profile-images');
                        if (!file_exists($savePath)) {
                            mkdir($savePath, 0777, true);
                        }
                        $fullPath = $savePath . '/' . $filename;
                        file_put_contents($fullPath, $imageData);
                        $user->image = 'assets/media/user-profile-images/' . $filename;
                    }
                }
            }
            $user->save();
            return $this->apiJsonResponse(200, "User update successfully", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function updatePassword(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->updatePasswordValidationRules(), $this->validationMessages->updatePasswordValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $user = User::where('id', $request->user()->id)->first();
            if (!Hash::check($request->old_password, $user->password)) {
                return $this->apiJsonResponse(400, "Old password is wrong", "", "");
            }
            $user->password = Hash::make($request->password);
            $user->save();
            return $this->apiJsonResponse(200, "password update successfully", "", "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponseError(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {
        $accessToken = $request->user()->token();

        Token::where('id', $accessToken->id)->update(['revoked' => true]);

        $accessToken->revoke();

        return $this->apiJsonResponse(200, "Logout Successfully", '', "");
    }
}
