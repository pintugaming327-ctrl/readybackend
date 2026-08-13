<?php

namespace App\Helpers\General;

use App\Jobs\ProcessSessionLog;
use App\Jobs\ProcessUserLog;
use App\Models\UserGeneralFeedbacks;
use App\Models\UserSpeakerFeedbackFinal;
use App\Models\UserSpeakerFeedbacks;
use Carbon\Carbon;
use Illuminate\Support\HtmlString;
use Illuminate\Contracts\Routing\UrlGenerator;
use App\Models\Auth\UserDetails;
use App\Models\EmpUserFunction;
use DB;
use Session;
/**
 * Class HtmlHelper.
 */
class HtmlHelper
{
    /**
     * The URL generator instance.
     *
     * @var \Illuminate\Contracts\Routing\UrlGenerator
     */
    protected $url;

    /**
     * HtmlHelper constructor.
     *
     * @param UrlGenerator|null $url
     */
    public function __construct(UrlGenerator $url = null)
    {
        $this->url = $url;
    }

    /**
     * @param       $url
     * @param array $attributes
     * @param null  $secure
     *
     * @return mixed
     */
    public function style($url, $attributes = [], $secure = null)
    {
        $defaults = ['media' => 'all', 'type' => 'text/css', 'rel' => 'stylesheet'];

        $attributes = $attributes + $defaults;

        $attributes['href'] = $this->url->asset($url, $secure);

        return $this->toHtmlString('<link'.$this->attributes($attributes).'>'.PHP_EOL);
    }

    /**
     * Generate a link to a JavaScript file.
     *
     * @param string $url
     * @param array  $attributes
     * @param bool   $secure
     *
     * @return \Illuminate\Support\HtmlString
     */
    public function script($url, $attributes = [], $secure = null)
    {
        $attributes['src'] = $this->url->asset($url, $secure);

        return $this->toHtmlString('<script'.$this->attributes($attributes).'></script>'.PHP_EOL);
    }

    /**
     * @param        $cancel_to
     * @param        $title
     * @param string $classes
     *
     * @return HtmlString
     */
    public function formCancel($cancel_to, $title, $classes = 'btn btn-danger btn-sm')
    {
        return html()->a($cancel_to, $title)->class($classes);
    }

    /**
     * @param        $title
     * @param string $classes
     *
     * @return HtmlString
     */
    public function formSubmit($title, $classes = 'btn btn-success btn-sm pull-right')
    {
        return html()->submit($title)->class($classes);
    }

    /**
     * Build an HTML attribute string from an array.
     *
     * @param array $attributes
     *
     * @return string
     */
    public function attributes($attributes)
    {
        $html = [];

        foreach ((array) $attributes as $key => $value) {
            $element = $this->attributeElement($key, $value);

            if (! is_null($element)) {
                $html[] = $element;
            }
        }

        return count($html) > 0 ? ' '.implode(' ', $html) : '';
    }

    /**
     * Build a single attribute element.
     *
     * @param string $key
     * @param string $value
     *
     * @return string
     */
    protected function attributeElement($key, $value)
    {
        // For numeric keys we will assume that the value is a boolean attribute
        // where the presence of the attribute represents a true value and the
        // absence represents a false value.
        // This will convert HTML attributes such as "required" to a correct
        // form instead of using incorrect numerics.
        if (is_numeric($key)) {
            return $value;
        }

        // Treat boolean attributes as HTML properties
        if (is_bool($value) && $key != 'value') {
            return $value ? $key : '';
        }

        if (! is_null($value)) {
            return $key.'="'.e($value).'"';
        }
    }

    /**
     * Transform the string to an Html serializable object.
     *
     * @param $html
     *
     * @return \Illuminate\Support\HtmlString
     */
    protected function toHtmlString($html)
    {
        return new HtmlString($html);
    }
	
	public static function createUserLogs()
    {
        $user_log_data = array();
        $user_log_data['ip'] = request()->ip();
        $user_log_data['user_id'] = auth()->check() ? auth()->user()->id : NULL;
        $user_log_data['Identifier'] = auth()->check() ? 'user_id' : 'ip';
        $user_log_data['pageurl'] = request()->url();
        $user_log_data['prev-route'] = isset(session()->get('_previous')['url']) ? session()->get('_previous')['url'] : request()->url();
        $user_log_data['session_logs_key'] = session()->getId();
        $user_log_data['created_at'] = Carbon::now();
        $user_log_data['updated_at'] = Carbon::now();

        ProcessUserLog::dispatch($user_log_data);
        
        if(isset(session()->get('_previous')['url'])){
            session(['prev-route'=>$user_log_data['prev-route']]);
        }

    }
	
	public static function set_session_log()
    {
        $session_log_data = array();

        $session_log_data['ip'] = request()->ip();
        $session_log_data['session_logs_key'] = Session::getId();
        $session_log_data['session_logs_type'] = auth()->check() ? 'user' : 'ip';
        $session_log_data['session_id'] = auth()->check() ? auth()->user()->id : request()->ip();
        $session_log_data['user_agent'] = serialize([ request()->header('user-agent') !== null ? request()->header('user-agent') : null]);
        $session_log_data['updated_at'] = Carbon::now();

        ProcessSessionLog::dispatch($session_log_data);
    }
	
	public static function trainingnotification(){
		
	$studentid = auth()->user()->id;
        $studentdetail = DB::table('user_details')->where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;    
         $feedbacks = DB::table('feedbacks')->where('department_id', $departmentid)->where('login_user_id', $studentid)->pluck('training_id')->toArray();
        $generalfeddback=UserGeneralFeedbacks::where('user_id',$studentid)->groupBy('training_id')->pluck('training_id')->toArray();
         $spekerfeedback=UserSpeakerFeedbacks::where('user_id',$studentid)->groupBy('training_id')->pluck('training_id')->toArray();
        $finalSpekaerFeedback=UserSpeakerFeedbackFinal::where('user_id',$studentid)->where('final_submit',1)->pluck('training_id')->toArray();
		    $attendance = DB::table("crttrainings")
                       ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
                       ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
                       ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
                       ->join('categories','categories.id','=','crttrainings.category_id')
                       ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
                       ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
                       ->join('locations', 'user_details.office_id', '=', 'locations.id')
                       ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id','crttrainings.training_for','categories.name as trainingcategory','crttrainings.description as desc','crttrainings.mode_of_training','attendances_history.user_id as userid')
                       ->where('crttrainings.department_id', $departmentid)
                       ->where('crttrainings.status', 1)
                       ->where('attendances_history.present', 1)
                       ->where('attendances_history.user_id', $studentid)
                       ->whereNotIn('attendances.training_id',$finalSpekaerFeedback)
                       //->where('crttrainings.nomination_required','1')
                       ->groupby('crttrainings.id')
                       ->orderBy('crttrainings.id','desc')
                       ->get();

		 	$attendencecount=count($attendance);
			return $attendencecount;
	}
	public static function trainingnotificationlist(){
		
		$studentid = auth()->user()->id;
        $studentdetail = DB::table('user_details')->where('user_id', $studentid)->first();
        $departmentid = $studentdetail->department_id;

 $generalfeddback=UserGeneralFeedbacks::where('user_id',$studentid)->pluck('training_id')->toArray();
         $spekerfeedback=UserSpeakerFeedbacks::where('user_id',$studentid)->pluck('training_id')->toArray();

        $finalSpekaerFeedback=UserSpeakerFeedbackFinal::where('user_id',$studentid)->where('final_submit',1)->pluck('training_id')->toArray();


		 $attendance = DB::table("crttrainings")
         ->join('attendances', 'attendances.training_id', '=', 'crttrainings.id')
         ->join('attendances_history', 'attendances.id', '=', 'attendances_history.attendance_id')
         ->join('crt_designations', 'crt_designations.crt_id', '=', 'crttrainings.id')
         ->join('categories','categories.id','=','crttrainings.category_id')
         ->join('venues', 'crttrainings.venue_id', '=', 'venues.id')
         ->join('user_details', 'crttrainings.created_by', '=', 'user_details.user_id')
         ->join('locations', 'user_details.office_id', '=', 'locations.id')
         ->select('crttrainings.id','crttrainings.title', 'crttrainings.start_date', 'crttrainings.end_date', 'crttrainings.lastnominne', 'venues.address', 'locations.parent_office_id','crttrainings.training_for','categories.name as trainingcategory','crttrainings.description as desc','crttrainings.mode_of_training','attendances_history.user_id as userid')
         ->where('crttrainings.department_id', $departmentid)
         ->where('crttrainings.status', 1)
         ->where('attendances_history.present', 1)
         ->where('attendances_history.user_id', $studentid)
         ->whereNotIn('attendances.training_id', $finalSpekaerFeedback)
         //->where('crttrainings.nomination_required','1')
         ->groupby('crttrainings.id')
         ->orderBy('crttrainings.id','desc')
         ->get();
		 	$attendencecount=count($attendance);
			
			return $attendance;
	}

    public static function removeTitleFromName($name)
    {
         // Define an array of titles to remove
    $titlesToRemove = ['श्री','श्रीमती','सुश्री'];

    // Replace titles with an empty string
    $nameWithoutTitles = str_replace($titlesToRemove, '', $name);

    // Remove extra spaces resulting from title removal
    $nameWithoutTitles = trim(preg_replace('/\s+/', ' ', $nameWithoutTitles));

    
        return $nameWithoutTitles;
    }

        //  Get First Word
    public static function getFirstWord($str) {
        $str = trim($str); 
        if (empty($str)) return ''; 
        $words = explode(' ', $str); 
        return $words[0]; 
    }

    // Add ect word after 3 word 
    public  static function addEtcAfterThirdComma($string) {
        $lines = explode("\n", $string);
        $processedLines = array_map(function($line) {
            $line = trim($line);
                $parts = explode(',', $line);
                if (count($parts) > 3) {
                $parts = array_slice($parts, 0, 3);
                $result = implode(',', $parts) . ' etc.';
            } else {
                $result = implode(',', $parts);
            }
            return $result;
        }, $lines);
        return implode("\n", $processedLines);
    }

    public static function getSioByStateAdminId($stateAdminId){
        $stateAdminRM = UserDetails::where('user_id', $stateAdminId)->pluck('reportingmanager_id');
        $UserSIOEmailIds = EmpUserFunction::whereIn('empcode', $stateAdminRM)->where('function_as_id', 6)->pluck('email')->first();
        return $UserSIOEmailIds;
    }
	
}
