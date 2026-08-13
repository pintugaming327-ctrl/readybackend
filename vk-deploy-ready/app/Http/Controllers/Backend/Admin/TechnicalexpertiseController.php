<?php
/**
* @description: resources management
*/

namespace App\Http\Controllers\Backend\Admin;


use App\Models\Technicalexpertise;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DomainTechnicalexpertise;
use App\Models\FacultyTechnicalexpertise;
use App\Models\ProjectTechnicalexpertise;
use App\Models\Professionalexpertise;
use App\Models\Professionalnicprojectexpertise;
use App\Models\Professionalprojectexpertise;
use DB;
use Auth;
use DataTables;
use Illuminate\Support\Arr;




class TechnicalexpertiseController extends Controller
{



        public function index()
        {
            return view('backend.expertise.index');
        }

        public function getData(Request $request)
        {
            // $data = TechnicalExpertise::with('projects', 'faculty', 'domain')->get();
            // $data = TechnicalExpertise::get();
           $data = TechnicalExpertise::join('users', 'users.id', '=', 'technicalexpertise.user_id')
            ->select('technicalexpertise.id','technicalexpertise.track_id','technicalexpertise.user_id','technicalexpertise.interested')->where('users.active', '=', '1')->get();

            return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('user', function ($q) {
                $user = DB::table('users')
                                ->where('active', '=', '1')
                                ->where('id', '=', $q->user_id)
                                ->select('first_name','last_name','emp_code')
                                ->first();
        
                            $name = $user->first_name . ' ' . $user->last_name . ' ' .'[' .$user->emp_code. ']';
                            return $name;
            })

            ->addColumn('designation', function ($q) {
                $userData = DB::table('users')
                    ->join('digital_user_details', 'users.emp_code', '=', 'digital_user_details.empcode')
                    ->where('users.active', 1)
                    ->where('users.id', $q->user_id)
                    ->select('digital_user_details.emp_title', 'digital_user_details.fullname', 'digital_user_details.designation', 'digital_user_details.empcode')
                    ->first();
            
                return isset($userData->designation) ? $userData->designation : '';
            })

                ->addColumn('title', function ($q) {
                    $projects = ProjectTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($projects as $index => $project) {
                        if ($projects->count() == 1) {
                            $html .= '<td>' . $project->title . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $project->title . '</td><br>';
                        }
                    }
                    return $html;
                })
                ->addColumn('role', function ($q) {
                    $projects = ProjectTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($projects as $index => $project) {
                        if ($projects->count() == 1) {
                            $html .= '<td>' . $project->role . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $project->role . '</td><br>';
                        }
                    }
                    return $html;
                })
                ->addColumn('frontend', function ($q) {
                    $projects = ProjectTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($projects as $index => $project) {
                        if ($projects->count() == 1) {
                            $html .= '<td>' . $project->frontendproject . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $project->frontendproject . '</td><br>';
                        }
                    }
                    return $html;

                })
                ->addColumn('backend', function ($q) {
                    $projects = ProjectTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($projects as $index => $project) {
                        if ($projects->count() == 1) {
                            $html .= '<td>' . $project->backendproject . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $project->backendproject . '</td><br>';
                        }
                    }
                    return $html;
                })
                ->addColumn('database', function ($q) {
                    $projects = ProjectTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($projects as $index => $project) {
                        if ($projects->count() == 1) {
                            $html .= '<td>' . $project->databaseproject . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $project->databaseproject . '</td><br>';
                        }
                    }
                    return $html;
                })
                

                ->addColumn('domain', function ($q) {
                    $domainsT = DomainTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                
                    $html = '';
                    foreach ($domainsT as $index => $domains) {
                        $domainname = DB::table('categories')
                            ->where('status', '=', '1')
                            ->where('id', '=', $domains->domains)
                            ->value('name');
                        if ($domainsT->count() == 1) {
                            $html .= '<td>' . $domainname . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $domainname . '</td><br>';
                        }
                    }
                    return $html;

                })

                ->addColumn('subdomain', function ($q) {
                    $domainsT = DomainTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                
                    $html = '';
                    foreach ($domainsT as $index => $domains) {
                        $subdomainname = DB::table('sub_categories')
                            ->where('status', '=', '1')
                            ->where('id', '=', $domains->subresourcetype)
                            ->value('name');
                        if ($domainsT->count() == 1) {
                            $html .= '<td>' . $subdomainname . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $subdomainname . '</td><br>';
                        }
                    }
                    return $html;

                })

                ->addColumn('other_training', function ($q) {
                    $domainsT = DomainTechnicalexpertise::where('technicalexpertise_id', $q->id)->first();
                
                    return  $domainsT->other_domain_training;

                })


                ->addColumn('interested', function ($q) {
                    $interested ='';
                    if($q->interested == 1){
                        $interested = 'Yes';
                    } else {
                        $interested = 'No';
                    }
                    return $interested ;
                })

                

                ->addColumn('domain_expertise', function ($q) {
                    $facultys = FacultyTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($facultys as $index => $faculty) {
                        $domainname = DB::table('categories')
                        ->where('status', '=', '1')
                        ->where('id', '=', $faculty->domains)
                        ->value('name');
                        if ($facultys->count() == 1) {
                            $html .= '<td>' . $domainname . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $domainname . '</td><br>';
                        }
                    }
                    return $html;
                })

                ->addColumn('subdomain_expertise', function ($q) {
                    $facultys = FacultyTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $html = '';
                    foreach ($facultys as $index => $faculty) {
                        $subdomainname = DB::table('sub_categories')
                        ->where('status', '=', '1')
                        ->where('id', '=', $faculty->sub_domain)
                        ->value('name');
                        if ($facultys->count() == 1) {
                            $html .= '<td>' . $subdomainname . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $subdomainname . '</td><br>';
                        }
                    }
                    return $html;
                })

                ->addColumn('remarks', function ($q) {
                    $html = '';
                    $facultys = FacultyTechnicalexpertise::where('technicalexpertise_id', $q->id)->get();
                    $filteredFacultys = $facultys->filter(function ($faculty) {
                        return !empty($faculty->remarks);
                        });

                    foreach ($filteredFacultys as $index => $faculty) {
                        if ($filteredFacultys->count() == 1) {
                            $html .= '<td>' . $faculty->remarks . '</td><br>';
                        } else {
                            $html .= '<td><b>' . ($index + 1) . ': </b>' . $faculty->remarks . '</td><br>';
                        }
                    }
                    return $html;

                })
                ->rawColumns(['name','designation','title','role','frontend','backend','database','domain','subdomain','interested','domain_expertise','subdomain_expertise','remarks'])
                ->make();

        }
     
        public function submitexpertise()
        {           
            $resourcetrack = DB::table('tracks')->where('status', '=', '1')->pluck('name', 'id')->prepend('Please select', '');
            // $resourcecat = array("Please Select");

            $sub_resource_title = DB::table('sub_categories')->select('slug','cat_id')->get();
            $categorytrack = DB::table('categories')->where('status', '=', '1')->where('track_id', '=', 1)->select('id','name')->get();
            return view('backend.expertise.submitexpertise', compact('resourcetrack','sub_resource_title','categorytrack'));
        }  


        public function store(Request $request)
        {

            if (DB::table('technicalexpertise')->where('user_id', Auth::user()->id)->exists()) {
                return redirect()->route('admin.mycourse.index')->with('success', 'You have already submitted your expertise successfully!');
            }

            // Validate the request data
            $validatedData = $request->validate([
                'resourceperson' => 'required|integer',
                'resource_title' => 'required|array',
                'roletype' => 'required|array',
                'frontendproject' => 'required|array',
                'backendproject' => 'required|array',
                'databaseproject' => 'required|array',
                'resourcecat' => 'required|array',
                'subresourcetype' => 'required|array',
                'faculty_domains' => 'required|array',
                'faculty_subresourcetype' => 'required|array',
                'expertise' => 'required|array',
                'other_domain_training' => 'required|array',
            ]);

            try {
                // Create a new technical expertise entry
                $techData = TechnicalExpertise::create([
                    'user_id' => Auth::user()->id,
                    'track_id' => 1,
                    'interested' => $validatedData['resourceperson'],
                ]);

                // Get the ID of the newly created 'technicalexpertise' record
                $techDataid = $techData->id;

                // Insert data into the project_technicalexpertise table
                $this->insertProjectData($techDataid, $validatedData);

                // Insert data into the domains_technicalexpertise table
                $this->insertDomainData($techDataid, $validatedData);

                // Insert data into the faculty_technicalexpertise table if resourceperson is 1
                if ($validatedData['resourceperson'] == 1) {
                    $this->insertFacultyData($techDataid, $validatedData);
                }

                // Redirect with success message
                return redirect()->route('admin.mycourse.index')->with('success', 'Your expertise has been submitted successfully!');
            } catch (\Exception $e) {
                // Handle the exception
                return redirect()->back()->withFlashError($e->getMessage());
            }
        }

private function insertProjectData($techDataid, $data)
{
    foreach ($data['resource_title'] as $index => $title) {
        $frontendProjects = isset($data['frontendproject'][$index]) && is_array($data['frontendproject'][$index]) 
                            ? implode(',', $data['frontendproject'][$index]) 
                            : $data['frontendproject'][$index];

        $backendProjects = isset($data['backendproject'][$index]) && is_array($data['backendproject'][$index]) 
                            ? implode(',', $data['backendproject'][$index]) 
                            : $data['backendproject'][$index];

        $databaseProjects = isset($data['databaseproject'][$index]) && is_array($data['databaseproject'][$index]) 
                            ? implode(',', $data['databaseproject'][$index]) 
                            : $data['databaseproject'][$index];

        ProjectTechnicalexpertise::create([
            'technicalexpertise_id' => $techDataid,
            'title' => $title,
            'role' => $data['roletype'][$index] ?? null,
            'frontendproject' => $frontendProjects,
            'backendproject' => $backendProjects,
            'databaseproject' => $databaseProjects,
        ]);
    }
}

private function insertDomainData($techDataid, $data)
{
    
    foreach ($data['resourcecat'] as $index => $title) {
        if($data['resourcecat'][$index] === 'Other'){
            DomainTechnicalexpertise::create([
            'technicalexpertise_id' => $techDataid,
            'domains' => 0,
            'subresourcetype' => 0,
            'other_domain_training' => $data['other_domain_training'][$index],
        ]);
        }else{
        DomainTechnicalexpertise::create([
            'technicalexpertise_id' => $techDataid,
            'domains' => base64_decode($data['resourcecat'][$index]),
            'subresourcetype' => base64_decode($data['subresourcetype'][$index] ?? ''),
        ]);
        }

    }
   
}

private function insertFacultyData($techDataid, $data)
{
    foreach ($data['faculty_domains'] as $index => $title) {
        FacultyTechnicalexpertise::create([
            'technicalexpertise_id' => $techDataid,
            'domains' => base64_decode($data['faculty_domains'][$index]),
            'sub_domain' => base64_decode($data['faculty_subresourcetype'][$index] ?? ''),
            'remarks' => $data['expertise'][$index] ?? null,
        ]);
    }
}


public function SubcategoryFilter($id)
{
    $id = base64_decode($id);
    $subcategorytrack = DB::table('sub_categories')->where('status', '=', '1')->where('cat_id', '=', $id)->select('id','name')->get();

    $subcatgorylistid =array();
    $subcatgorylistname =array();
    $subcatgorylist = array();
    foreach ($subcategorytrack as $value) {
        $subcatgorylistid[]=base64_encode($value->id);
        $subcatgorylistname[]=$value->name;
    }
    $subcatgorylist = array_combine($subcatgorylistid,$subcatgorylistname);

    return json_encode($subcatgorylist);
}

 public function submitprofile()
        {           
            if (DB::table('professional_expertise')->where('user_id', Auth::user()->id)->exists()) {
                return redirect()->route('admin.mycourse.index')->with('success', 'You have already submitted your professional successfully!');
            }
            return view('backend.expertise.submitprofile');
        }  


 public function storeprofile(Request $request)
        {

            // Validate the request data
            $validatedData = $request->validate([
                'degree_type' => 'required',
                'branch_type' => 'required',
                'year_passing' => 'required',
                'name_university' => 'required',
                'marks' => 'required',
                'frontendproject' => 'required|array',
                'backendproject' => 'required|array',
                'databaseproject' => 'required|array',
                'othertechnologies' => 'required|array',
                'area_of_interest' => 'required',
                'project_company_title' => 'array',
                'duration' => 'array',
                'responsibilities_describe' => 'array',
                'project_title' => 'array',
                'duration_nic' => 'array',
                'responsibilities_describe_nic' => 'array',
                
            ]);

            try {
                // Create a new technical expertise entry
                $frontendproject  = implode(',', $validatedData['frontendproject']);
                $backendproject  = implode(',', $validatedData['backendproject']);
                $databaseproject  = implode(',', $validatedData['databaseproject']);
                $othertechnologies  = implode(',', $validatedData['othertechnologies']);

                $techData = Professionalexpertise::create([
                    'user_id' => Auth::user()->id,
                    'degree_type' => $validatedData['degree_type'],
                    'branch_type' => $validatedData['branch_type'],
                    'year_passing' => $validatedData['year_passing'],
                    'name_university' => $validatedData['name_university'],
                    'marks' => $validatedData['marks'],
                    'frontendproject' => $frontendproject,
                    'backendproject' => $backendproject,
                    'databaseproject' => $databaseproject,
                    'othertechnologies' => $othertechnologies,
                    'area_of_interest' => $validatedData['area_of_interest'],
                ]);

                // Get the ID of the newly created 'technicalexpertise' record
                $techDataid = $techData->id;
                // Insert data into the project_technicalexpertise table
                $this->insertExperienceData($techDataid, $validatedData);

                // Insert data into the domains_technicalexpertise table
                $this->insertExperienceNICData($techDataid, $validatedData);

                // Redirect with success message
                return redirect()->route('admin.profile.submitprofile')->with('success', 'Your professional details has been submitted successfully!');
            } catch (\Exception $e) {
                // Handle the exception
                return redirect()->back()->withFlashError($e->getMessage());
            }
        }

        private function insertExperienceData($techDataid, $data)
{
    
    foreach ($data['project_company_title'] as $index => $title) {
        if($data['project_company_title'][$index] !=''){
        Professionalprojectexpertise::create([
            'professionalexpertise_id' => $techDataid,
            'project_company_title' => $data['project_company_title'][$index],
            'duration' => $data['duration'][$index],
            'responsibilities_describe' => $data['responsibilities_describe'][$index],
        ]);
    }
    }
}


  private function insertExperienceNICData($techDataid, $data)
{
    foreach ($data['project_title'] as $index => $title) {
        if($data['project_title'][$index] != ''){
        Professionalnicprojectexpertise::create([
            'professionalexpertise_id' => $techDataid,
            'project_title' => $data['project_title'][$index],
            'duration_nic' => $data['duration_nic'][$index],
            'responsibilities_describe_nic' => $data['responsibilities_describe_nic'][$index],
        ]);
    }
    }
}

       
}
