<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Requests\Validate;
use App\Http\Requests\ValidationRules;
use App\Http\Requests\ValidationMessages;
use App\Http\Resources\ErrorResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use App\Helpers\Curl;
use App\Models\Forklift;
use App\Models\ForkliftInspection;
use Illuminate\Support\Facades\URL;
use PHPUnit\Framework\Constraint\Operator;
use stdClass;
use Laravel\Passport\Token;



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
                $forklift = Forklift::whereRaw("FIND_IN_SET(?, operator_id)", [$driver->id])->first();
                $data = new stdClass();
                $data->bearer_token = $driver->createToken('DriverLoginAuth')->accessToken;
                if($forklift == null){
                    $data->forklift_id = 0;
                }else{
                    $data->forklift_id = $forklift->id;
                }
                $inspection = ForkliftInspection::where('operator_id',$driver->id)->where('forklift_id',$data->forklift_id)->whereDate('created_at',now()->format('Y-m-d'))->first();
                if($inspection == null){
                    $data->inspection = 0;
                }else{
                    $data->inspection = 1;
                }
                return $this->apiJsonResponse(200, "Login Success", $data, "");
            } else {
                return $this->apiJsonResponse(400, "Invalid Login", '', "Driver Credentials do not match");
            }
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function logout(Request $request)
    {

        $accessToken = $request->user()->token();

        Token::where('id', $accessToken->id)->update(['revoked' => true]);

        $accessToken->revoke();

        return $this->apiJsonResponse(200, "Success", '', "Logout Successfully");
    }

    public function profile(Request $request)
    {
        try {
            $data = new stdClass();
            $data->name = $request->user()->name;
            $data->address = $request->user()->address;
            $data->email = $request->user()->email;
            $data->phone = $request->user()->phone;
            $data->date_of_joining = $request->user()->date_of_joining;
            $data->training_certificate = $request->user()->training_certificate;
            $data->license = $request->user()->license;
            $data->ibutton_key = $request->user()->ibutton_key;
            $data->image =  URL::asset('assets/media/user-profile-images/' . $request->user()->image);
            return $this->apiJsonResponse(200, "Success", $data, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }


    public function dashboard(Request $request)
    {
        try {
            $forklift = Forklift::whereRaw("FIND_IN_SET(?, operator_id)", [$request->user()->id])->with('warehouse','company')->first();
            if($forklift == null){
                return $this->apiJsonResponse(404, "No forklift attached contact your company admin", '', '');
            }
            $data = new stdClass();
            $data->make = $forklift->make;
            $data->model = $forklift->model;
            $data->electric = $forklift->electric;
            $data->reg_date = $forklift->reg_date;
            $data->reg_no = $forklift->reg_no;
            $data->serie = $forklift->serie;
            $data->warehouse = $forklift->warehouse != null ? $forklift->warehouse->name : '-';
            $data->company = $forklift->company != null ? $forklift->company->name : '-';
            return $this->apiJsonResponse(200, "Success", $data, "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }

    public function updateFcmToken(Request $request, Validate $validate)
    {
        $validationErrors = $validate->validate($request, $this->rules->driverFcmTokenUpdateValidationRules(), $this->validationMessages->driverFcmTokenUpdateValidationMessages());
        if ($validationErrors) {
            return (new ErrorResource($validationErrors))->response()->setStatusCode(400);
        }
        try {
            $operator = User::find($request->user()->id);
            $operator->fcm_token = $request->fcm_token;
            $operator->save();
            return $this->apiJsonResponse(200, "Token update successfully", "" , "");
        } catch (\Throwable $e) {
            return $this->apiJsonResponse(400, "Something went wrong", '', $e->getMessage());
        }
    }
}
