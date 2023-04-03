<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationRules;
use App\Http\Requests\ValidationMessages;
use App\Http\Resources\ErrorResource;
use App\Notifications\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Config;
use App\Helpers\Curl;
use App\Models\Warehouse;
use App\Notifications\PasswordChanged;
use stdClass;



class AuthenticationController extends Controller
{

    protected $rules;
    protected $validationMessages;
    use curl;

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
        return $response;
    }

    public function apiJsonResponse($code, $message, $data, $error)
    {
        $response = new stdClass();
        $response->status_code = $code;
        $response->message = $message;
        $response->error = $error;
        $response->data = json_encode($data);
        return $response;
    }

    public function adminLogin()
    {
        try {
            $adminEmail =  Config::get('constants.Constants.adminEmail');
            $adminPassword = Config::get('constants.Constants.adminPassword');
            $data = 'email=' . $adminEmail . '&password=' . $adminPassword;
            $response = static::curl('/api/session', 'POST', '', $data, array(Config::get('constants.Constants.urlEncoded')));
            $res = json_decode($response->response);
            if (!isset($res->id)) {
                return $this->apiJsonResponse(408, "Something went wrong", '', 'Request timed out');
            }
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }



    public function login(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->driverLoginAuthenticationValidationRules(), $this->validationMessages->driverLoginAuthenticationValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $driver = User::where(['email' => $request->email])->first();
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                if (isset($request->fcm_token)) {
                    $driver->fcm_token = $request->fcm_token;
                    $driver->save();
                }
                $data = new stdClass();
                $data->bearer_token = $driver->createToken('DriverLoginAuth')->accessToken;
                return $this->apiJsonResponse(200, "Login Success", $data, "");
            } else {
                return $this->apiJsonResponse(400, "Invalid Login", '', "Driver Credentials do not match");
            }
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::logout();
        return $this->apiJsonResponse(200, "Success", '', "Logout Successfully");
    }


}
